@extends('layouts.trainer')
@section('title', __('Ndeshjet'))
@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>

{{-- Header --}}
<div class="flex justify-between items-center mb-5">
    <div>
        <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Ndeshjet') }}</h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ $team->name }} · {{ __('Sezoni 2024/25') }}</p>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

{{-- Stat cards --}}
@php
    $totalPlayed   = $played->count();
    $wins          = $played->filter(fn($m) => $m->goals_for > $m->goals_against)->count();
    $draws         = $played->filter(fn($m) => $m->goals_for == $m->goals_against)->count();
    $losses        = $played->filter(fn($m) => $m->goals_for < $m->goals_against)->count();
    $goalsFor      = $played->sum('goals_for');
    $goalsAgainst  = $played->sum('goals_against');
@endphp
<div class="grid grid-cols-5 gap-3 mb-5">
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #185fa5">
        <div class="text-2xl font-bold" style="color:#1a1a1a">{{ $totalPlayed }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('LUAJTURA') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #1a9e5c">
        <div class="text-2xl font-bold" style="color:#1a9e5c">{{ $wins }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('FITORE') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #f5a623">
        <div class="text-2xl font-bold" style="color:#f5a623">{{ $draws }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('BARAZIME') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #e24b4a">
        <div class="text-2xl font-bold" style="color:#e24b4a">{{ $losses }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('HUMBJE') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #185fa5">
        <div class="text-2xl font-bold" style="color:#185fa5">{{ $goalsFor }}:{{ $goalsAgainst }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('GOLAT') }}</div>
    </div>
</div>

{{-- ═══════════════════════ NDESHJET E ARDHSHME ═══════════════════════ --}}
<div class="mb-2 flex items-center justify-between">
    <h2 class="text-sm font-semibold tracking-wide" style="color:#1a1a1a">{{ __('NDESHJET E ARDHSHME') }}</h2>
    <span class="text-xs px-2 py-0.5 rounded-full font-medium"
          style="background:#e6f0ff;color:#185fa5">{{ $upcoming->count() }} {{ __('ndeshje') }}</span>
</div>

@if($upcoming->isEmpty())
<div class="bg-white rounded-xl p-6 shadow-sm text-center mb-6" style="border:1.5px solid #1a9e5c">
    <p class="text-sm" style="color:#9b9b9b">{{ __('Nuk ka ndeshje të planifikuara.') }}</p>
</div>
@else
<div class="space-y-2 mb-6">
    @foreach($upcoming as $m)
    @php
        $daysLeft = now()->startOfDay()->diffInDays($m->scheduled_at->startOfDay(), false);
        $homeTeam = $m->venue === 'home' ? ($club?->name ?? $team->name) : $m->opponent;
        $awayTeam = $m->venue === 'home' ? $m->opponent : ($club?->name ?? $team->name);
    @endphp
    <div class="bg-white rounded-xl shadow-sm overflow-hidden"
         style="border-left:2px solid #185fa5">
        <div class="flex items-center justify-between px-5 py-4">
            <div class="flex items-center gap-4">
                {{-- Date block --}}
                <div class="text-center" style="min-width:44px">
                    <div class="text-lg font-bold" style="color:#185fa5">{{ $m->scheduled_at->format('d') }}</div>
                    <div class="text-xs uppercase" style="color:#9b9b9b">{{ $m->scheduled_at->format('M') }}</div>
                </div>
                <div style="width:1px;height:36px;background:#f0f0f0"></div>
                {{-- Match info --}}
                <div>
                    <div class="font-semibold text-sm" style="color:#1a1a1a">{{ $homeTeam }} — {{ $awayTeam }}</div>
                    <div class="text-xs mt-0.5" style="color:#9b9b9b">
                        {{ $m->scheduled_at->format('H:i') }} ·
                        <span style="color:{{ $m->venue === 'home' ? '#1a9e5c' : '#f5a623' }}">
                            {{ $m->venue === 'home' ? __('Shtëpi') : __('Mysafir') }}
                        </span>
                        @if($m->competition) · {{ $m->competition }} @endif
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if($daysLeft >= 0)
                <span class="text-xs px-2 py-1 rounded-full font-medium"
                      style="background:#e6f0ff;color:#185fa5">
                    {{ $daysLeft === 0 ? __('Sot') : ($daysLeft === 1 ? __('Nesër') : __('Pas') . ' ' . $daysLeft . ' ' . __('ditëve')) }}
                </span>
                @else
                <span class="text-xs px-2 py-1 rounded-full font-medium"
                      style="background:#fff0f0;color:#e24b4a">{{ __('Pa rezultat') }}</span>
                @endif
                <a href="{{ route('trainer.matches.show', $m) }}"
                   class="text-xs px-3 py-1.5 rounded-lg font-medium"
                   style="background:#e6f0ff;color:#185fa5">{{ __('Shiko') }} →</a>
                @if($daysLeft < 0 && auth()->user()->role !== 'assistant_trainer')
                <a href="{{ route('trainer.matches.stats', $m) }}"
                   class="text-xs px-3 py-1.5 rounded-lg font-medium"
                   style="background:#fff0f0;color:#e24b4a">{{ __('Fut rezultatin') }}</a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- ═══════════════════════ NDESHJET E LUAJTURA ═══════════════════════ --}}
<div class="mb-2 flex items-center justify-between">
    <h2 class="text-sm font-semibold tracking-wide" style="color:#1a1a1a">{{ __('NDESHJET E LUAJTURA') }}</h2>
    <span class="text-xs px-2 py-0.5 rounded-full font-medium"
          style="background:#e8f7f0;color:#1a9e5c">{{ $played->count() }} {{ __('ndeshje') }}</span>
</div>

@if($played->isEmpty())
<div class="bg-white rounded-xl p-6 shadow-sm text-center" style="border:1.5px solid #1a9e5c">
    <p class="text-sm" style="color:#9b9b9b">{{ __('Nuk ka ndeshje të luajtura.') }}</p>
</div>
@else
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <table class="w-full text-sm">
        <thead>
            <tr style="background:#f8f8f8;border-bottom:2px solid #f0f0f0">
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('DATA') }}</th>
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('KUNDËRSHTARI') }}</th>
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('VENDNDODHJA') }}</th>
                <th class="px-4 py-3 text-center font-medium text-xs" style="color:#9b9b9b">{{ __('REZULTATI') }}</th>
                <th class="px-4 py-3 text-center font-medium text-xs" style="color:#9b9b9b">{{ __('GOL') }}</th>
                <th class="px-4 py-3 text-center font-medium text-xs" style="color:#9b9b9b">{{ __('ASIST') }}</th>
                <th class="px-4 py-3 text-center font-medium text-xs" style="color:#9b9b9b">{{ __('KARTA') }}</th>
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('VEPRIMET') }}</th>
            </tr>
        </thead>
        <tbody>
        @foreach($played as $m)
        @php
            $homeTeam = $m->venue === 'home' ? ($club?->name ?? $team->name) : $m->opponent;
            $awayTeam = $m->venue === 'home' ? $m->opponent : ($club?->name ?? $team->name);
            $isWin  = $m->goals_for > $m->goals_against;
            $isDraw = $m->goals_for == $m->goals_against;
            $resColor = $isWin ? '#1a9e5c' : ($isDraw ? '#f5a623' : '#e24b4a');
            $resBg    = $isWin ? '#e8f7f0' : ($isDraw ? '#fff8e6' : '#fef2f2');
            $resLabel = $isWin ? __('F') : ($isDraw ? __('B') : __('H'));
            $totalGoals   = $m->playerStats->sum('goals');
            $totalAssists = $m->playerStats->sum('assists');
            $totalYellow  = $m->playerStats->sum('yellow_cards');
            $totalRed     = $m->playerStats->sum('red_cards');
        @endphp
        <tr style="border-bottom:1px solid #f5f5f5;cursor:pointer"
            onmouseover="this.style.background='#f9f9f9'"
            onmouseout="this.style.background=''"
            onclick="window.location.href='{{ route('trainer.matches.show', $m) }}'">
            <td class="px-4 py-3 text-xs" style="color:#9b9b9b;white-space:nowrap">
                {{ $m->scheduled_at->format('d M Y') }}
            </td>
            <td class="px-4 py-3">
                <div class="font-medium text-sm" style="color:#1a1a1a">{{ $homeTeam }} — {{ $awayTeam }}</div>
                @if($m->competition)
                <div class="text-xs" style="color:#9b9b9b">{{ $m->competition }}</div>
                @endif
            </td>
            <td class="px-4 py-3">
                <span class="text-xs px-2 py-1 rounded-full font-medium"
                      style="background:{{ $m->venue==='home' ? '#e8f7f0' : '#fff8e6' }};color:{{ $m->venue==='home' ? '#1a9e5c' : '#f5a623' }}">
                    {{ $m->venue === 'home' ? __('Shtëpi') : __('Mysafir') }}
                </span>
            </td>
            <td class="px-4 py-3 text-center">
                <div class="inline-flex items-center gap-1.5">
                    <span class="text-sm font-bold" style="color:#1a1a1a">
                        {{ $m->goals_for }} — {{ $m->goals_against }}
                    </span>
                    <span class="text-xs font-bold px-1.5 py-0.5 rounded"
                          style="background:{{ $resBg }};color:{{ $resColor }}">{{ $resLabel }}</span>
                </div>
            </td>
            <td class="px-4 py-3 text-center">
                <span class="text-sm font-semibold" style="color:#1a9e5c">{{ $totalGoals }}</span>
            </td>
            <td class="px-4 py-3 text-center">
                <span class="text-sm" style="color:#185fa5">{{ $totalAssists }}</span>
            </td>
            <td class="px-4 py-3 text-center">
                @if($totalYellow || $totalRed)
                <span class="text-xs">
                    @if($totalYellow)<span style="color:#f5a623">{{ $totalYellow }}🟨</span>@endif
                    @if($totalRed)<span class="ml-1" style="color:#e24b4a">{{ $totalRed }}🟥</span>@endif
                </span>
                @else
                <span style="color:#c0c0c0">—</span>
                @endif
            </td>
            <td class="px-4 py-3">
                <div class="flex gap-2" onclick="event.stopPropagation()">
                    <a href="{{ route('trainer.matches.show', $m) }}"
                       class="text-xs px-3 py-1 rounded-lg"
                       style="background:#e8f7f0;color:#1a9e5c">{{ __('Shiko') }}</a>
                    @if(auth()->user()->role !== 'assistant_trainer')
                    <a href="{{ route('trainer.matches.stats', $m) }}"
                       class="text-xs px-3 py-1 rounded-lg"
                       style="background:#f0f0f0;color:#6b6b6b">{{ __('Statistikat') }}</a>
                    @endif
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif

@endsection
