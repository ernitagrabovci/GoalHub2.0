@extends('layouts.finance')

@section('title', 'Kuotat')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ __('Kuotat e Anëtarësisë') }}</h1>
    <p class="text-gray-500 text-sm">{{ $fees->total() }} {{ __('rekorde') }}</p>
</div>

{{-- Filters --}}
<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5 flex gap-3 items-end flex-wrap" style="border:1.5px solid #1a9e5c;">
    <div>
        <label class="block text-xs text-gray-500 mb-1">{{ __('Statusi') }}</label>
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none">
            <option value="">{{ __('Të gjitha') }}</option>
            @foreach(['paid'=>__('Paguar'),'unpaid'=>__('Pa paguar'),'delayed'=>__('Me vonesë'),'critical'=>__('Kritike')] as $val => $lbl)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs text-gray-500 mb-1">{{ __('Kërko lojtarin') }}</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Emri...') }}"
               class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none">
    </div>
    <button type="submit" class="px-4 py-2 rounded-lg text-white text-sm font-semibold" style="background:#185fa5;">{{ __('Filtro') }}</button>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($fees->isEmpty())
        <div class="p-8 text-center text-gray-400">{{ __('Asnjë kuotë e gjetur.') }}</div>
    @else
    <div style="overflow-x:auto;">
        <table class="w-full text-sm" style="min-width:580px;">
            <thead style="background:#e8f0fb;">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Lojtari') }}</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Ekipi') }}</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Periudha') }}</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">{{ __('Shuma') }}</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Afati') }}</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Statusi') }}</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($fees as $fee)
                @php
                    $statusColor = match($fee->status) {
                        'paid'     => '#1a9e5c',
                        'unpaid'   => '#6b6b6b',
                        'delayed'  => '#f5a623',
                        'critical' => '#e24b4a',
                        default    => '#6b6b6b',
                    };
                    $statusLabel = match($fee->status) {
                        'paid'     => __('Paguar'),
                        'unpaid'   => __('Pa paguar'),
                        'delayed'  => __('Me vonesë'),
                        'critical' => __('Kritike'),
                        default    => $fee->status,
                    };
                @endphp
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $fee->player->user->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $fee->player->team->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $fee->month }}</td>
                    <td class="px-5 py-3 text-right font-semibold">{{ number_format($fee->amount, 2) }} €</td>
                    <td class="px-5 py-3 text-center text-gray-500">{{ $fee->due_date }}</td>
                    <td class="px-5 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold text-white"
                              style="background:{{ $statusColor }};">{{ $statusLabel }}</span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('finance.fees.show', $fee) }}"
                           class="text-xs font-medium px-3 py-1.5 rounded-lg text-white"
                           style="background:{{ $fee->status !== 'paid' ? '#185fa5' : '#6b6b6b' }};">
                            {{ $fee->status !== 'paid' ? __('Regjistro pagesë') : __('Shiko') }}
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
        <div class="p-4">{{ $fees->links() }}</div>
    @endif
</div>
@endsection
