@extends('layouts.finance')

@section('title', 'Raportet Financiare')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ __('Raportet Financiare') }}</h1>
</div>

{{-- Filters --}}
<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5 flex gap-3 items-end flex-wrap" style="border:1.5px solid #1a9e5c;">
    <div>
        <label class="block text-xs text-gray-500 mb-1">{{ __('Viti') }}</label>
        <select name="year" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none">
            @foreach($years as $y)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs text-gray-500 mb-1">{{ __('Muaji') }}</label>
        <select name="month" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none">
            <option value="0">{{ __('Të gjithë muajt') }}</option>
            @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($m)->locale('sq')->monthName }}
                </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="px-4 py-2 rounded-lg text-white text-sm font-semibold" style="background:#185fa5;">{{ __('Filtro') }}</button>
</form>

{{-- Summary --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #185fa5;">
        <div class="text-xl font-bold" style="color:#185fa5;">{{ number_format($summary['total_amount'], 2) }} €</div>
        <div class="text-xs text-gray-400 mt-1">{{ __('Totali') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #1a9e5c;">
        <div class="text-xl font-bold" style="color:#1a9e5c;">{{ number_format($summary['paid_amount'], 2) }} €</div>
        <div class="text-xs text-gray-400 mt-1">{{ __('Të paguara') }} ({{ $summary['paid_count'] }})</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #e24b4a;">
        <div class="text-xl font-bold" style="color:#e24b4a;">{{ number_format($summary['unpaid_amount'], 2) }} €</div>
        <div class="text-xs text-gray-400 mt-1">{{ __('Pa paguar') }} ({{ $summary['unpaid_count'] }})</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #f5a623;">
        @php
            $rate = $summary['total_amount'] > 0
                ? round($summary['paid_amount'] / $summary['total_amount'] * 100)
                : 0;
        @endphp
        <div class="text-xl font-bold" style="color:#f5a623;">{{ $rate }}%</div>
        <div class="text-xs text-gray-400 mt-1">{{ __('Shkalla e pagesës') }}</div>
    </div>
</div>

{{-- Table --}}
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($fees->isEmpty())
        <div class="p-8 text-center text-gray-400">{{ __('Asnjë rekord për periudhën e zgjedhur.') }}</div>
    @else
    <div style="overflow-x:auto;">
        <table class="w-full text-sm" style="min-width:580px;">
            <thead style="background:#e8f0fb;">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Lojtari') }}</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Ekipi') }}</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Muaji') }}</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">{{ __('Shuma') }}</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Statusi') }}</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Paguar më') }}</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Metoda') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fees as $fee)
                @php
                    $sc = ['paid'=>'#1a9e5c','unpaid'=>'#6b6b6b','delayed'=>'#f5a623','critical'=>'#e24b4a'];
                    $sl = ['paid'=>__('Paguar'),'unpaid'=>__('Pa paguar'),'delayed'=>__('Me vonesë'),'critical'=>__('Kritike')];
                    $methods = ['cash'=>__('Cash'),'bank_transfer'=>__('Transfer'),'card'=>__('Kartë')];
                @endphp
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $fee->player->user->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $fee->player->team->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $fee->month }}</td>
                    <td class="px-5 py-3 text-right font-semibold">{{ number_format($fee->amount, 2) }} €</td>
                    <td class="px-5 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold text-white"
                              style="background:{{ $sc[$fee->status] ?? '#6b6b6b' }};">{{ $sl[$fee->status] ?? $fee->status }}</span>
                    </td>
                    <td class="px-5 py-3 text-center text-gray-500">{{ $fee->paid_at ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $methods[$fee->payment_method] ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot style="background:#f8fafc;">
                <tr class="font-semibold text-sm border-t-2 border-gray-200">
                    <td colspan="3" class="px-5 py-3 text-gray-700">{{ __('Totali') }}</td>
                    <td class="px-5 py-3 text-right" style="color:#185fa5;">{{ number_format($summary['total_amount'], 2) }} €</td>
                    <td colspan="3" class="px-5 py-3"></td>
                </tr>
            </tfoot>
        </table>
    </div>
    @endif
</div>
@endsection
