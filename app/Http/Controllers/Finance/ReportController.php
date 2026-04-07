<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\MembershipFee;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $year  = $request->integer('year', now()->year);
        $month = $request->integer('month', 0); // 0 = all months

        $query = MembershipFee::with('player.user', 'player.team')
            ->whereYear('due_date', $year);

        if ($month > 0) {
            $query->whereMonth('due_date', $month);
        }

        $fees = $query->orderBy('due_date')->get();

        $summary = [
            'total_amount' => $fees->sum('amount'),
            'paid_amount'  => $fees->where('status', 'paid')->sum('amount'),
            'unpaid_amount'=> $fees->whereIn('status', ['unpaid', 'delayed', 'critical'])->sum('amount'),
            'paid_count'   => $fees->where('status', 'paid')->count(),
            'unpaid_count' => $fees->whereIn('status', ['unpaid', 'delayed', 'critical'])->count(),
        ];

        $years = range(now()->year - 3, now()->year + 1);

        return view('finance.reports.index', compact('fees', 'summary', 'year', 'month', 'years'));
    }
}
