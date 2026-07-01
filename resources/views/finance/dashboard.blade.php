@extends('layouts.finance')

@section('title', 'Dashboard Financier')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ __('Dashboard Financiar') }}</h1>
    <p class="text-gray-500">{{ __('Mirë se vini, :name', ['name' => auth()->user()->name]) }}</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm" style="border-left:2px solid #1a9e5c;">
        <div class="text-3xl font-bold" style="color: #1a9e5c;">€{{ number_format($stats['total_paid'], 2) }}</div>
        <div class="text-gray-500 text-sm mt-1">{{ __('Totali i Paguar') }}</div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm" style="border-left:2px solid #e24b4a;">
        <div class="text-3xl font-bold" style="color: #e24b4a;">€{{ number_format($stats['total_unpaid'], 2) }}</div>
        <div class="text-gray-500 text-sm mt-1">{{ __('Totali i Papaguar') }}</div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm" style="border-left:2px solid #f5a623;">
        <div class="text-3xl font-bold" style="color: #f5a623;">{{ $stats['delayed_count'] + $stats['critical_count'] }}</div>
        <div class="text-gray-500 text-sm mt-1">{{ __('Vonesë / Kritike') }}</div>
    </div>
</div>

<div class="grid grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border:1.5px solid #1a9e5c;">
        <div class="text-2xl font-bold text-gray-800">{{ $stats['paid_count'] }}</div>
        <div class="text-xs mt-1" style="color:#1a9e5c;">{{ __('Të Paguara') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border:1.5px solid #1a9e5c;">
        <div class="text-2xl font-bold text-gray-800">{{ $stats['unpaid_count'] }}</div>
        <div class="text-xs text-gray-500 mt-1">{{ __('Pa paguar') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border:1.5px solid #1a9e5c;">
        <div class="text-2xl font-bold text-gray-800">{{ $stats['delayed_count'] }}</div>
        <div class="text-xs mt-1" style="color:#f5a623;">{{ __('Me vonesë') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border:1.5px solid #1a9e5c;">
        <div class="text-2xl font-bold text-gray-800">{{ $stats['critical_count'] }}</div>
        <div class="text-xs mt-1" style="color:#e24b4a;">{{ __('Kritike') }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Recent payments --}}
    <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-semibold text-gray-700">{{ __('Pagesat e fundit') }}</h2>
            <a href="{{ route('finance.fees.index', ['status'=>'paid']) }}" class="text-xs" style="color:#185fa5;">{{ __('Të gjitha') }} →</a>
        </div>
        @forelse($recentPayments as $fee)
        <div class="flex justify-between items-center py-2 border-b text-sm">
            <div>
                <span class="font-medium text-gray-800">{{ $fee->player->user->name ?? '—' }}</span>
                <span class="text-xs text-gray-400 ml-2">{{ $fee->paid_at }}</span>
            </div>
            <span class="font-semibold" style="color:#1a9e5c;">{{ number_format($fee->amount, 2) }} €</span>
        </div>
        @empty
            <p class="text-gray-400 text-sm">{{ __('Asnjë pagesë e regjistruar.') }}</p>
        @endforelse
    </div>

    {{-- Critical fees --}}
    <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-semibold text-gray-700">⚠ {{ __('Kuotat kritike') }}</h2>
            <a href="{{ route('finance.fees.index', ['status'=>'critical']) }}" class="text-xs" style="color:#e24b4a;">{{ __('Të gjitha') }} →</a>
        </div>
        @forelse($criticalFees as $fee)
        <div class="flex justify-between items-center py-2 border-b text-sm">
            <div>
                <span class="font-medium text-gray-800">{{ $fee->player->user->name ?? '—' }}</span>
                <span class="text-xs text-gray-400 ml-2">{{ $fee->month }}</span>
            </div>
            <span class="font-semibold" style="color:#e24b4a;">{{ number_format($fee->amount, 2) }} €</span>
        </div>
        @empty
            <p class="text-sm" style="color:#1a9e5c;">{{ __('Asnjë kuotë kritike.') }} ✓</p>
        @endforelse
    </div>
</div>
@endsection
