<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\MembershipFee;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('finance_dashboard', 300, function () {
            return [
                'total_paid'     => MembershipFee::where('status', 'paid')->sum('amount'),
                'total_unpaid'   => MembershipFee::whereIn('status', ['unpaid', 'delayed', 'critical'])->sum('amount'),
                'paid_count'     => MembershipFee::where('status', 'paid')->count(),
                'unpaid_count'   => MembershipFee::where('status', 'unpaid')->count(),
                'delayed_count'  => MembershipFee::where('status', 'delayed')->count(),
                'critical_count' => MembershipFee::where('status', 'critical')->count(),
            ];
        });

        $recentPayments = MembershipFee::with('player.user')
            ->where('status', 'paid')
            ->orderBy('paid_at', 'desc')
            ->limit(10)
            ->get();

        $criticalFees = MembershipFee::with('player.user')
            ->where('status', 'critical')
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        return view('finance.dashboard', compact('stats', 'recentPayments', 'criticalFees'));
    }
}
