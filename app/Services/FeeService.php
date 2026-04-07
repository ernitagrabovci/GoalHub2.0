<?php

namespace App\Services;

use App\Models\MembershipFee;

class FeeService
{
    public function registerPayment(MembershipFee $fee, array $data): void
    {
        $fee->update([
            'paid_at'              => now()->toDateString(),
            'status'               => 'paid',
            'payment_method'       => $data['method'],
            'invoice_number'       => $data['invoice_number'] ?? null,
            'transaction_number'   => $data['transaction_number'] ?? null,
            'authorization_number' => $data['authorization_number'] ?? null,
            'document_path'        => $data['document'] ?? null,
        ]);
    }

    public function updateStatuses(): void
    {
        MembershipFee::where('status', '!=', 'paid')
            ->where('due_date', '<', today())
            ->each(function ($fee) {
                $days = today()->diffInDays($fee->due_date, absolute: true);
                $fee->update([
                    'status' => $days > 30 ? 'critical' : 'delayed',
                ]);
            });
    }
}
