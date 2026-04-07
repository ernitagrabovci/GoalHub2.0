<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user     = auth()->user();
        $children = $user->children()->with([
            'team',
            'fees'     => fn($q) => $q->whereIn('status', ['unpaid', 'overdue', 'delayed', 'critical']),
            'injuries' => fn($q) => $q->where('status', '!=', 'recovered')->latest()->limit(3),
        ])->get();

        $stats = Cache::remember("parent_dashboard_{$user->id}", 300, function () use ($children) {
            $unpaidFees     = $children->sum(fn($c) => $c->fees->count());
            $activeInjuries = $children->sum(fn($c) => $c->injuries->count());
            return compact('unpaidFees', 'activeInjuries');
        });

        return view('parent.dashboard', compact('children', 'stats'));
    }
}
