@extends('layouts.player')

@section('title', __('Stërvitjet'))

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ __('Stërvitjet') }}</h1>
    <p class="text-gray-500 text-sm">{{ __('Orari i stërvitjeve të ekipit tuaj') }}</p>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($trainings->isEmpty())
        <div class="p-8 text-center text-gray-400">{{ __('Asnjë stërvitje e regjistruar.') }}</div>
    @else
        <div style="overflow-x:auto;">
        <table class="w-full text-sm" style="min-width:520px;">
            <thead style="background:#fff8f0;">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Lloji') }}</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Data & Ora') }}</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Lokacioni') }}</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Prezenca') }}</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($trainings as $training)
                @php
                    $typeLabels = ['tactical'=>__('Taktike'),'physical'=>__('Fizike'),'recovery'=>__('Rikuperim'),'regular'=>__('E rregullt')];
                    $status     = $attendanceMap[$training->id] ?? 'unconfirmed';
                    $isFuture   = $training->scheduled_at->isFuture();
                @endphp
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $typeLabels[$training->type] ?? $training->type }}</td>
                    <td class="px-5 py-3 text-gray-600" style="white-space:nowrap;">{{ $training->scheduled_at->format('d.m.Y H:i') }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $training->field ?? '—' }}</td>
                    <td class="px-5 py-3 text-center" style="white-space:nowrap;">
                        @if($status === 'present')
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold" style="background:#ecfdf5;color:#1a9e5c;">✓ {{ __('Prezent') }}</span>
                        @elseif($status === 'absent' && $isFuture)
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold" style="background:#fff7ed;color:#ea580c;">{{ __('Mungesa lajmëruar') }}</span>
                        @elseif($status === 'absent')
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold" style="background:#fef2f2;color:#dc2626;">{{ __('Munguar') }}</span>
                        @elseif($isFuture)
                            <span class="text-xs" style="color:#9ca3af;">{{ __('E ardhshme') }}</span>
                        @else
                            <span class="text-xs" style="color:#9ca3af;">{{ __('Pa finalizuar') }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right" style="white-space:nowrap;">
                        <a href="{{ route('player.trainings.show', $training) }}"
                           class="text-xs font-medium px-3 py-1.5 rounded-lg text-white"
                           style="background:#f5a623;">{{ __('Shiko') }}</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="p-4">{{ $trainings->links() }}</div>
    @endif
</div>
@endsection
