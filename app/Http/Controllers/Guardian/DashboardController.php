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
            'fees'     => fn($q) => $q->whereIn('status', ['unpaid', 'overdue']),
            'injuries' => fn($q) => $q->whereIn('status', ['injured','rehabilitation'])->latest()->limit(3),
        ])->get();

        $stats = Cache::remember("parent_dashboard_{$user->id}", 300, function () use ($children) {
            $unpaidFees     = $children->sum(fn($c) => $c->fees->where('status', 'unpaid')->count());
            $overdueFees    = $children->sum(fn($c) => $c->fees->where('status', 'overdue')->count());
            $activeInjuries = $children->sum(fn($c) => $c->injuries->count());
            return compact('unpaidFees', 'overdueFees', 'activeInjuries');
        });

        return view('parent.dashboard', compact('children', 'stats'));
    }
}
