<?php

namespace App\Services;

use App\Models\Club;
use App\Models\MembershipFee;
use App\Models\Notification;
use App\Models\Player;
use Carbon\Carbon;

class FeeService
{
    /**
     * Generate the next N periods for a player based on their billing_cycle.
     * Respects contract_end for the last (possibly partial) period.
     *
     * Returns array of [ period_start, period_end, due_date, amount, discount, note ]
     */
    public function generateFuturePeriods(Player $player, int $count = 12): array
    {
        $amount       = $player->monthly_amount ?? 0;
        $deadlineDays = $player->payment_deadline_days ?? 7;
        $billingCycle = $player->billing_cycle ?? 'anniversary';
        $contractEnd  = $player->contract_end ? Carbon::parse($player->contract_end) : null;

        // Find where to start next period
        $lastFee = MembershipFee::where('player_id', $player->id)
            ->orderByDesc('month')
            ->first();

        if ($lastFee && $lastFee->period_end) {
            $nextStart = Carbon::parse($lastFee->period_end);
        } elseif ($player->contract_start) {
            $nextStart = Carbon::parse($player->contract_start);
        } else {
            $nextStart = now()->startOfDay();
        }

        $periods = [];

        for ($i = 0; $i < $count; $i++) {
            if ($billingCycle === 'calendar_month') {
                if ($i === 0) {
                    // First future period: from nextStart to end of that calendar month
                    $periodStart = $nextStart->copy();
                    $periodEnd   = $nextStart->copy()->endOfMonth()->startOfDay();

                    // Nëse nextStart është tashmë fundmuaji, periodStart == periodEnd (0 ditë)
                    // Kapërce këtë dhe fillo nga muaji i ardhshëm
                    if ($periodStart->eq($periodEnd)) {
                        $nextStart   = $nextStart->copy()->addMonth()->startOfMonth();
                        $periodStart = $nextStart->copy();
                        $periodEnd   = $nextStart->copy()->endOfMonth()->startOfDay();
                    }
                } else {
                    // Subsequent: full calendar months from 1st
                    $periodStart = $nextStart->copy()->addMonths($i)->startOfMonth();
                    $periodEnd   = $periodStart->copy()->endOfMonth()->startOfDay();
                }
                $dueDate = $periodStart->copy()->addDays($deadlineDays);
            } else {
                // Anniversary billing
                $periodStart = $i === 0 ? $nextStart->copy() : $nextStart->copy()->addMonths($i);
                $periodEnd   = $periodStart->copy()->addMonth();
                $dueDate     = $periodStart->copy()->addDays($deadlineDays);
            }

            // Cap at contract_end if set
            if ($contractEnd) {
                if ($periodStart->gte($contractEnd)) break; // no more periods
                if ($periodEnd->gt($contractEnd)) {
                    $periodEnd = $contractEnd->copy();
                }
            }

            // Proration for partial periods — always divide by 30
            $daysInPeriod = $periodStart->diffInDays($periodEnd);
            $discount     = 0;
            $note         = null;

            if ($i === 0 && $daysInPeriod < 30) {
                $prorated = round(($amount / 30) * $daysInPeriod, 2);
                $discount = round($amount - $prorated, 2);
                $note     = "{$daysInPeriod}/30 ditë";
            }

            // Nëse periudha ka 0 ditë dhe 0 shumë, mos e shfaq fare
            if ($daysInPeriod === 0 && $discount === $amount) {
                continue;
            }

            $periods[] = [
                'period_start' => $periodStart->toDateString(),
                'period_end'   => $periodEnd->toDateString(),
                'due_date'     => $dueDate->toDateString(),
                'amount'       => $amount,
                'discount'     => $discount,
                'note'         => $note,
                'final_amount' => round($amount - $discount, 2),
            ];
        }

        return $periods;
    }

    /**
     * Register a payment for a specific period (admin flow).
     *
     * Finds an existing unpaid fee that overlaps period_start,
     * or creates a new one. due_date = period_start + player.payment_deadline_days
     */
    public function registerPaymentForPeriod(Player $player, array $data): MembershipFee
    {
        $periodStart = Carbon::parse($data['period_start']);
        $periodEnd   = Carbon::parse($data['period_end']);
        $dueDate     = $periodStart->copy()->addDays($player->payment_deadline_days ?? 7);

        // Try to find an existing unpaid fee for this period start
        $fee = MembershipFee::where('player_id', $player->id)
            ->whereDate('month', $periodStart->toDateString())
            ->first();

        if ($fee) {
            $fee->update([
                'period_end'           => $periodEnd->toDateString(),
                'due_date'             => $dueDate->toDateString(),
                'status'               => 'paid',
                'paid_at'              => $data['paid_at'],
                'payment_method'       => $data['payment_method'],
                'invoice_number'       => $data['invoice_number'] ?? null,
                'transaction_number'   => $data['transaction_number'] ?? null,
                'authorization_number' => $data['authorization_number'] ?? null,
                'document_path'        => $data['document_path'] ?? null,
            ]);
        } else {
            // New fee record for this period
            $amount   = $player->monthly_amount ?? 0;
            $discount = 0;
            $note     = null;

            // Proration: if period is shorter than 30 days — always divide by 30
            $daysInPeriod = $periodStart->diffInDays($periodEnd);

            if ($daysInPeriod < 30 && $periodStart->day > 1) {
                $prorated = round(($amount / 30) * $daysInPeriod, 2);
                $discount = round($amount - $prorated, 2);
                $note     = "Periudhë e shkurtër {$periodStart->format('d/m/Y')}–{$periodEnd->format('d/m/Y')}";
            }

            $fee = MembershipFee::create([
                'player_id'            => $player->id,
                'month'                => $periodStart->toDateString(),
                'period_end'           => $periodEnd->toDateString(),
                'amount'               => $amount,
                'discount'             => $discount,
                'discount_note'        => $note,
                'due_date'             => $dueDate->toDateString(),
                'status'               => 'paid',
                'paid_at'              => $data['paid_at'],
                'payment_method'       => $data['payment_method'],
                'invoice_number'       => $data['invoice_number'] ?? null,
                'transaction_number'   => $data['transaction_number'] ?? null,
                'authorization_number' => $data['authorization_number'] ?? null,
                'document_path'        => $data['document_path'] ?? null,
            ]);
        }

        $fee->load('player.user', 'player.parents');
        $this->sendPaymentConfirmation($fee);

        return $fee;
    }

    /**
     * Register payment for a single existing fee record (detail page flow).
     */
    public function registerPayment(MembershipFee $fee, array $data): void
    {
        $fee->update([
            'paid_at'              => $data['paid_at'] ?? now()->toDateString(),
            'status'               => 'paid',
            'payment_method'       => $data['method'] ?? $data['payment_method'] ?? null,
            'invoice_number'       => $data['invoice_number'] ?? null,
            'transaction_number'   => $data['transaction_number'] ?? null,
            'authorization_number' => $data['authorization_number'] ?? null,
            'document_path'        => $data['document'] ?? null,
        ]);

        $fee->load('player.user', 'player.parents');
        $this->sendPaymentConfirmation($fee);
    }

    /**
     * Nightly cron — updates unpaid fees to overdue after grace period
     * and sends 2-stage notifications to player + parent.
     *
     * Stage 1 (notified_grace_at):   day after due_date        → grace period started
     * Stage 2 (notified_overdue_at): grace_days exceeded        → fee is now overdue
     */
    public function updateStatuses(): void
    {
        $graceDays = Club::graceDays();
        $today     = today();

        $fees = MembershipFee::where('status', 'unpaid')
            ->where('due_date', '<', $today)
            ->with(['player.user', 'player.parents'])
            ->get();

        foreach ($fees as $fee) {
            $daysLate = $today->diffInDays($fee->due_date);

            if ($daysLate > $graceDays && is_null($fee->notified_overdue_at)) {
                $fee->update([
                    'status'              => 'overdue',
                    'notified_overdue_at' => now(),
                ]);
                $this->sendFeeNotification($fee, 'overdue');
            } elseif ($daysLate >= 1 && is_null($fee->notified_grace_at)) {
                $fee->update(['notified_grace_at' => now()]);
                $this->sendFeeNotification($fee, 'grace');
            }
        }
    }

    /**
     * Send payment confirmation notification to player and parents.
     */
    private function sendPaymentConfirmation(MembershipFee $fee): void
    {
        $period = $fee->month->format('d/m/Y')
            . ($fee->period_end ? ' — ' . Carbon::parse($fee->period_end)->format('d/m/Y') : '');

        $finalAmount = round(($fee->amount ?? 0) - ($fee->discount ?? 0), 2);

        $methodLabel = match($fee->payment_method) {
            'cash'          => 'para në dorë',
            'bank_transfer' => 'transfertë bankare',
            'card'          => 'kartë',
            default         => $fee->payment_method ?? '—',
        };

        $title = "Pagesa për {$period} u regjistrua";
        $body  = "Pagesa prej {$finalAmount}€ është regjistruar me sukses. Metoda: {$methodLabel}.";

        $recipientIds = collect([$fee->player->user_id]);
        foreach ($fee->player->parents as $parent) {
            $recipientIds->push($parent->id);
        }

        foreach ($recipientIds->unique() as $userId) {
            Notification::create([
                'user_id'    => $userId,
                'type'       => 'fee_paid',
                'title'      => $title,
                'body'       => $body,
                'source'     => 'platform',
                'is_read'    => false,
                'created_at' => now(),
            ]);
        }
    }

    /**
     * Send fee notification (platform bell) to the player and their parents.
     */
    private function sendFeeNotification(MembershipFee $fee, string $type): void
    {
        $period = $fee->month->format('d/m/Y')
            . ($fee->period_end ? ' — ' . $fee->period_end->format('d/m/Y') : '');

        if ($type === 'grace') {
            $title = "Kuota për {$period} nuk është paguar";
            $body  = "Afati i pagesës ka kaluar. Ju lutem kryeni pagesën sa më shpejt.";
        } else {
            $title = "Kuota për {$period} ka skaduar";
            $body  = "Kuota ka tejkaluar periudhën e tolerancës dhe është shënuar si e skaduar. Kontaktoni klubin.";
        }

        $recipientIds = collect([$fee->player->user_id]);
        foreach ($fee->player->parents as $parent) {
            $recipientIds->push($parent->id);
        }

        foreach ($recipientIds->unique() as $userId) {
            Notification::create([
                'user_id'    => $userId,
                'type'       => 'fee_' . $type,
                'title'      => $title,
                'body'       => $body,
                'source'     => 'platform',
                'is_read'    => false,
                'created_at' => now(),
            ]);
        }
    }

    /**
     * Calculate prorated amount for a partial period.
     */
    public function proratedAmount(float $monthly, Carbon $startDate): array
    {
        $daysInMonth = $startDate->daysInMonth;
        $daysActive  = $daysInMonth - $startDate->day + 1;

        if ($daysActive >= 30) {
            return ['amount' => $monthly, 'discount' => 0, 'note' => null];
        }

        $prorated = round(($monthly / 30) * $daysActive, 2);
        $discount = round($monthly - $prorated, 2);

        return [
            'amount'   => $monthly,
            'discount' => $discount,
            'note'     => "Fillim {$startDate->format('d/m/Y')} ({$daysActive}/30 ditë)",
        ];
    }
}
