<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RegisterPaymentRequest;
use App\Models\Club;
use App\Models\MembershipFee;
use App\Models\Player;
use App\Models\Team;
use App\Services\FeeService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function __construct(private FeeService $feeService) {}

    public function index()
    {
        return redirect()->route('admin.finance.fees');
    }

    // ── Lista e kuotave ───────────────────────────────────────────────
    public function fees(Request $request)
    {
        // Statistikat globale (gjithmonë)
        $stats = [
            'paid'      => MembershipFee::where('status', 'paid')->count(),
            'unpaid'    => MembershipFee::where('status', 'unpaid')->count(),
            'overdue'   => MembershipFee::where('status', 'overdue')->count(),
            'collected' => MembershipFee::where('status', 'paid')->selectRaw('SUM(amount - COALESCE(discount,0)) as total')->value('total') ?? 0,
            'pending'   => MembershipFee::whereIn('status', ['unpaid', 'overdue'])->sum('amount'),
        ];

        $teams     = Team::orderBy('name')->get();
        $allPlayers = Player::with(['user', 'team'])->orderBy('id')->get();
        $graceDays = Club::graceDays();

        // ── Mënyra drill-down: fees të një lojtari specifik ──
        if ($request->player_id) {
            $player = Player::with(['user', 'team'])->findOrFail($request->player_id);
            $fees   = MembershipFee::where('player_id', $player->id)
                ->when($request->status, fn($q) => $q->where('status', $request->status))
                ->orderBy('month', 'desc')
                ->get();

            $stats = [
                'paid'      => MembershipFee::where('player_id', $player->id)->where('status', 'paid')->count(),
                'unpaid'    => MembershipFee::where('player_id', $player->id)->where('status', 'unpaid')->count(),
                'overdue'   => MembershipFee::where('player_id', $player->id)->where('status', 'overdue')->count(),
                'collected' => MembershipFee::where('player_id', $player->id)->where('status', 'paid')->selectRaw('SUM(amount - COALESCE(discount,0)) as total')->value('total') ?? 0,
                'pending'   => MembershipFee::where('player_id', $player->id)->whereIn('status', ['unpaid', 'overdue'])->sum('amount'),
            ];

            return view('admin.finance.fees', compact(
                'fees', 'player', 'stats', 'teams', 'allPlayers', 'graceDays'
            ));
        }

        // ── Mënyra kryesore: lista e lojtarëve me fees të grumbulluara ──
        $players = Player::with(['user', 'team', 'fees'])
            ->when($request->team_id, fn($q) => $q->where('team_id', $request->team_id))
            ->when($request->search,  fn($q) => $q->whereHas('user',
                fn($u) => $u->where('name', 'like', '%'.$request->search.'%')
            ))
            ->orderBy('id')
            ->get();

        return view('admin.finance.fees', compact(
            'players', 'stats', 'teams', 'allPlayers', 'graceDays'
        ));
    }

    // ── Regjistro pagesën ────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'player_id'            => 'required|exists:players,id',
            'fee_ids'              => 'nullable|array',
            'fee_ids.*'            => 'integer|exists:membership_fees,id',
            'new_periods'          => 'nullable|array',
            'new_periods.*'        => 'string', // "period_start|period_end"
            'paid_at'              => 'required|date|before_or_equal:today',
            'payment_method'       => 'required|in:cash,bank_transfer,card',
            'invoice_number'       => 'nullable|string|max:50',
            'transaction_number'   => 'nullable|string|max:100',
            'authorization_number' => 'nullable|string|max:100',
            'document'             => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // At least one fee or one new period must be selected
        if (empty($request->fee_ids) && empty($request->new_periods)) {
            return back()->withErrors(['fee_ids' => 'Zgjedh të paktën një kuotë.']);
        }

        $player       = Player::findOrFail($request->player_id);
        $documentPath = $request->hasFile('document')
            ? $request->file('document')->store('payments', 'public')
            : null;

        $data = [
            'paid_at'              => $request->paid_at,
            'payment_method'       => $request->payment_method,
            'invoice_number'       => $request->invoice_number,
            'transaction_number'   => $request->transaction_number,
            'authorization_number' => $request->authorization_number,
            'document_path'        => $documentPath,
        ];

        $count = 0;

        // Mark existing unpaid fees as paid
        if (!empty($request->fee_ids)) {
            MembershipFee::whereIn('id', $request->fee_ids)
                ->where('player_id', $player->id)
                ->get()
                ->each(function ($fee) use ($data, &$count) {
                    $this->feeService->registerPayment($fee, $data);
                    $count++;
                });
        }

        // Create and mark new future periods as paid
        if (!empty($request->new_periods)) {
            foreach ($request->new_periods as $periodStr) {
                [$periodStart, $periodEnd] = explode('|', $periodStr);
                $this->feeService->registerPaymentForPeriod($player, array_merge($data, [
                    'period_start' => $periodStart,
                    'period_end'   => $periodEnd,
                ]));
                $count++;
            }
        }

        return redirect()->route('admin.finance.fees')
            ->with('success', "U regjistruan {$count} pagesa për {$player->user->name}.");
    }

    // ── Shiko detajet e një kuote ─────────────────────────────────────
    public function show(MembershipFee $fee)
    {
        $fee->load(['player.user', 'player.team', 'player.fees']);
        return view('admin.finance.show', compact('fee'));
    }

    // ── Regjistro pagesën për kuotë ekzistuese ────────────────────────
    public function registerPayment(RegisterPaymentRequest $request, MembershipFee $fee)
    {
        $data = $request->validated();

        if ($request->hasFile('document')) {
            $data['document'] = $request->file('document')->store('payments', 'public');
        }

        $this->feeService->registerPayment($fee, $data);
        return back()->with('success', 'Pagesa u regjistrua.');
    }

    // ── Raportet ──────────────────────────────────────────────────────
    public function reports()
    {
        $months = collect(range(0, 11))->map(function ($i) {
            $m = now()->subMonths($i);
            return [
                'label'     => $m->format('M Y'),
                'month'     => $m->month,
                'year'      => $m->year,
                'collected' => MembershipFee::where('status', 'paid')
                    ->whereMonth('paid_at', $m->month)->whereYear('paid_at', $m->year)->sum('amount'),
                'pending'   => MembershipFee::whereIn('status', ['unpaid', 'overdue'])
                    ->whereMonth('due_date', $m->month)->whereYear('due_date', $m->year)->sum('amount'),
                'overdue'   => MembershipFee::where('status', 'overdue')
                    ->whereMonth('due_date', $m->month)->whereYear('due_date', $m->year)->count(),
            ];
        });

        $seasonCollected = MembershipFee::where('status', 'paid')->sum('amount');
        $seasonPending   = MembershipFee::whereIn('status', ['unpaid', 'overdue'])->sum('amount');
        $seasonOverdue   = MembershipFee::where('status', 'overdue')->count();

        return view('admin.finance.reports', compact('months', 'seasonCollected', 'seasonPending', 'seasonOverdue'));
    }

    // ── API: kuotat e hapura + periudhat e ardhshme (AJAX) ───────────
    public function playerUnpaidMonths(Player $player)
    {
        // 1. Existing unpaid/overdue fees
        $existing = MembershipFee::where('player_id', $player->id)
            ->whereIn('status', ['unpaid', 'overdue'])
            ->orderBy('month')
            ->get()
            ->map(fn($f) => [
                'id'           => $f->id,
                'period'       => $f->month->format('d/m/Y') . ($f->period_end ? ' — ' . $f->period_end->format('d/m/Y') : ''),
                'final_amount' => $f->final_amount,
                'due_date'     => $f->due_date->format('d/m/Y'),
                'status'       => $f->status,
                'is_new'       => false,
            ]);

        // 2. Future periods — generated by FeeService based on billing_cycle
        $futurePeriods = $this->feeService->generateFuturePeriods($player, 12);

        $future = collect($futurePeriods)->map(fn($p) => [
            'id'           => null,
            'period'       => Carbon::parse($p['period_start'])->format('d/m/Y')
                            . ' — '
                            . Carbon::parse($p['period_end'])->format('d/m/Y')
                            . ($p['note'] ? ' (' . $p['note'] . ')' : ''),
            'period_start' => $p['period_start'],
            'period_end'   => $p['period_end'],
            'due_date'     => Carbon::parse($p['due_date'])->format('d/m/Y'),
            'final_amount' => $p['final_amount'],
            'status'       => 'future',
            'is_new'       => true,
        ]);

        return response()->json([
            'player' => ['name' => $player->user->name],
            'unpaid' => $existing->values(),
            'future' => $future->values(),
        ]);
    }
}
