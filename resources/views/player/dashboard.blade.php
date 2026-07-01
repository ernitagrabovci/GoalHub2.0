@extends('layouts.player')

@section('title', __('Dashboard'))

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ __('Dashboard') }}</h1>
    <p class="text-gray-500 text-sm">{{ __('Mirë se vini') }}, {{ auth()->user()->name }}</p>
</div>

@if(!$player)
<div class="bg-white rounded-xl p-8 shadow-sm text-center text-gray-500" style="border:1.5px solid #1a9e5c;">
    {{ __('Profili i lojtarit nuk u gjet. Kontaktoni administratorin.') }}
</div>
@else

{{-- Stats cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #f5a623;">
        <div class="text-2xl font-bold" style="color:#f5a623;">{{ __('Nr.') }} {{ $player->jersey_number }}</div>
        <div class="text-gray-500 text-xs mt-1">{{ __('Numri i fanellës') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #1a9e5c;">
        <div class="text-2xl font-bold" style="color:#1a9e5c;">{{ $stats['attendanceRate'] }}%</div>
        <div class="text-gray-500 text-xs mt-1">{{ __('Prezenca') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #185fa5;">
        <div class="text-2xl font-bold" style="color:#185fa5;">
            {{ $stats['latestRating'] ? number_format($stats['latestRating']->average, 1) : '—' }}
        </div>
        <div class="text-gray-500 text-xs mt-1">{{ __('Vlerësimi i fundit') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid {{ $stats['activeInjuries'] > 0 ? '#e24b4a' : '#1a9e5c' }};">
        <div class="text-2xl font-bold capitalize"
             style="color:{{ $stats['activeInjuries'] > 0 ? '#e24b4a' : '#1a9e5c' }};">
            {{ $stats['activeInjuries'] > 0 ? __('I lënduar') : __('Aktiv') }}
        </div>
        <div class="text-gray-500 text-xs mt-1">{{ __('Statusi shëndetësor') }}</div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Upcoming training --}}
    <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold text-gray-700 mb-4">🏃 {{ __('Stërvitja e ardhshme') }}</h2>
        @if($stats['upcomingTraining'])
            <div class="p-4 rounded-lg" style="background:#fff8f0;">
                <div class="font-medium text-gray-800 capitalize">{{ $stats['upcomingTraining']->type }}</div>
                <div class="text-sm text-gray-500 mt-1">
                    {{ $stats['upcomingTraining']->scheduled_at->format('d M Y, H:i') }}
                </div>
                @if($stats['upcomingTraining']->field)
                    <div class="text-sm text-gray-500">📍 {{ $stats['upcomingTraining']->field }}</div>
                @endif
            </div>
        @else
            <p class="text-gray-400 text-sm">{{ __('Asnjë stërvitje e planifikuar.') }}</p>
        @endif
    </div>

    {{-- Fee alert --}}
    <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold mb-4" style="color:#1a1a1a;">{{ __('Kuota anëtarësie') }}</h2>
        @if($stats['overdueFees'] > 0)
            <div class="flex items-center gap-3 p-4 rounded-lg mb-2" style="background:#fff0f0;border:1px solid #f5c0c0;">
                <div style="width:36px;height:36px;border-radius:50%;background:#e24b4a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 5v4M8 11h.01" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/><circle cx="8" cy="8" r="6.5" stroke="#fff" stroke-width="1.5"/></svg>
                </div>
                <div>
                    <div class="font-semibold text-sm" style="color:#e24b4a;">{{ $stats['overdueFees'] }} {{ __('kuotë e skaduar') }}</div>
                    <div class="text-xs" style="color:#9a9a9a;">{{ __('Kontaktoni zyrën e klubit sa më shpejt') }}</div>
                </div>
            </div>
        @elseif($stats['unpaidFees'] > 0)
            <div class="flex items-center gap-3 p-4 rounded-lg" style="background:#fff8e6;border:1px solid #f5d88a;">
                <div style="width:36px;height:36px;border-radius:50%;background:#f5a623;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 5v4M8 11h.01" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/><circle cx="8" cy="8" r="6.5" stroke="#fff" stroke-width="1.5"/></svg>
                </div>
                <div>
                    <div class="font-semibold text-sm" style="color:#c27a00;">{{ $stats['unpaidFees'] }} {{ __('kuotë pa paguar') }}</div>
                    <div class="text-xs" style="color:#9a9a9a;">{{ __('Brenda afatit — kryejeni pagesën në kohë') }}</div>
                </div>
            </div>
        @else
            <div class="flex items-center gap-3 p-4 rounded-lg" style="background:#e8f7f0;border:1px solid #a8dfc4;">
                <div style="width:36px;height:36px;border-radius:50%;background:#1a9e5c;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M4 8l3 3 5-5" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="font-semibold text-sm" style="color:#0d5c36;">{{ __('Të gjitha kuotat janë të paguara') }}</div>
            </div>
        @endif
    </div>
</div>
@endif
@endsection
