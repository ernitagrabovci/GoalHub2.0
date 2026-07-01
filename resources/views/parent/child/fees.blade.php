@extends('layouts.parent')

@section('title', 'Kuotat — ' . ($child->user->name ?? ''))

@section('content')
<div class="mb-6">
    <a href="{{ route('parent.child.show', $child->id) }}" class="text-sm text-gray-500 hover:text-gray-700">{{ __('← Kthehu') }}</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ __('Kuotat e :name', ['name' => $child->user->name ?? '—']) }}</h1>
    <p class="text-gray-500 text-sm">{{ __('Pagesa kryhet në zyrën e klubit.') }}</p>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($fees->isEmpty())
        <div class="p-8 text-center text-gray-400">{{ __('Asnjë kuotë e regjistruar.') }}</div>
    @else
        <table class="w-full text-sm">
            <thead style="background:#f5f3ff;">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Periudha') }}</th>
                    <th class="text-right px-5 py-3 font-semibold text-gray-600">{{ __('Shuma') }}</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Afati') }}</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Statusi') }}</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Data e pagesës') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fees as $fee)
                @php
                    $statusColor = match($fee->status) {
                        'paid'    => '#1a9e5c',
                        'unpaid'  => '#f5a623',
                        'overdue' => '#e24b4a',
                        default   => '#6b6b6b',
                    };
                    $statusLabel = match($fee->status) {
                        'paid'    => __('Paguar'),
                        'unpaid'  => __('Pa paguar'),
                        'overdue' => __('Skaduar'),
                        default   => $fee->status,
                    };
                @endphp
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $fee->month ?? '—' }}</td>
                    <td class="px-5 py-3 text-right font-medium">{{ number_format($fee->amount, 2) }} €</td>
                    <td class="px-5 py-3 text-center text-gray-500">{{ $fee->due_date }}</td>
                    <td class="px-5 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold text-white"
                              style="background:{{ $statusColor }};">{{ $statusLabel }}</span>
                    </td>
                    <td class="px-5 py-3 text-center text-gray-500">{{ $fee->paid_at ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $fees->links() }}</div>
    @endif
</div>
@endsection
