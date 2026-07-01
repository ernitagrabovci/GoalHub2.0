@extends('layouts.player')

@php
    $typeLabels = ['tactical'=>__('Taktike'),'physical'=>__('Fizike'),'recovery'=>__('Rikuperim'),'regular'=>__('E rregullt')];
    $typeLabel  = $typeLabels[$training->type] ?? $training->type;
@endphp

@section('title', $typeLabel . ' — ' . $training->scheduled_at->format('d.m.Y'))

@section('content')
<div class="mb-6">
    <a href="{{ route('player.trainings.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← {{ __('Kthehu') }}</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ __('Stërvitje') }} {{ $typeLabel }}</h1>
    <p class="text-gray-500 text-sm">{{ $training->scheduled_at->format('d M Y, H:i') }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold text-gray-700 mb-4">{{ __('Detajet e stërvitjes') }}</h2>
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-gray-400 text-xs uppercase">{{ __('Lokacioni') }}</dt>
                <dd class="font-medium text-gray-800 mt-0.5">{{ $training->field ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase">{{ __('Kohëzgjatja') }}</dt>
                <dd class="font-medium text-gray-800 mt-0.5">{{ $training->duration_minutes ?? '—' }} min</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase">{{ __('Lloji') }}</dt>
                <dd class="font-medium text-gray-800 mt-0.5">{{ $typeLabel }}</dd>
            </div>
        </dl>
        @if($training->notes)
        <div class="mt-4 p-4 rounded-lg bg-gray-50 text-sm text-gray-600">
            {{ $training->notes }}
        </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold text-gray-700 mb-4">{{ __('Prezenca ime') }}</h2>

        @if($attendance && $attendance->status === 'present')
            {{-- Trajneri e konfirmoi prezencën --}}
            <div class="p-4 rounded-lg text-center" style="background:#ecfdf5;border:1px solid #bbf7d0;">
                <div class="text-2xl mb-2">✓</div>
                <div class="font-semibold" style="color:#1a9e5c;">{{ __('Prezent') }}</div>
                <div class="text-xs mt-1" style="color:#6b7280;">{{ __('Konfirmuar nga trajneri') }}</div>
            </div>

        @elseif($attendance && $attendance->status === 'absent' && $training->scheduled_at->isFuture())
            {{-- Lojtari lajmëroi mungesën, stërvitja ende nuk ka ndodhur --}}
            <div class="p-4 rounded-lg mb-4" style="background:#fff7ed;border:1px solid #fed7aa;">
                <div class="font-semibold text-sm mb-1" style="color:#ea580c;">{{ __('Mungesa lajmëruar') }}</div>
                <div class="text-xs" style="color:#6b7280;">{{ __('Arsyeja:') }} {{ $attendance->reason }}</div>
            </div>
            <form method="POST" action="{{ route('player.trainings.absence.cancel', $training) }}">
                @csrf
                <button type="submit" class="w-full py-2 px-4 rounded-lg text-sm font-medium border" style="border-color:#d1d5db;color:#6b7280;background:#fff;">
                    {{ __('Anulo lajmërimin') }}
                </button>
            </form>

        @elseif($attendance && $attendance->status === 'absent')
            {{-- Mungues — finalizuar nga trajneri --}}
            <div class="p-4 rounded-lg text-center" style="background:#fef2f2;border:1px solid #fecaca;">
                <div class="text-2xl mb-2">✗</div>
                <div class="font-semibold" style="color:#dc2626;">{{ __('Munguar') }}</div>
                @if($attendance->reason)
                <div class="text-xs mt-1" style="color:#6b7280;">{{ $attendance->reason }}</div>
                @endif
            </div>

        @elseif($training->scheduled_at->isFuture())
            {{-- Stërvitje e ardhshme — mund të lajmërojë mungesën --}}
            <div class="text-sm mb-4" style="color:#6b7280;">
                {{ __('Nëse nuk mund të vish, lajmëro mungesën dhe shkruaj arsyen.') }}
            </div>
            @if(session('success'))
            <div class="mb-3 p-3 rounded-lg text-xs font-medium" style="background:#ecfdf5;color:#065f46;">
                {{ session('success') }}
            </div>
            @endif
            @if($errors->any())
            <div class="mb-3 p-3 rounded-lg text-xs" style="background:#fef2f2;color:#dc2626;">
                {{ $errors->first() }}
            </div>
            @endif
            <form method="POST" action="{{ route('player.trainings.absence', $training) }}">
                @csrf
                <textarea name="reason" rows="3" placeholder="{{ __('Arsyeja e mungesës...') }}"
                          class="w-full rounded-lg border text-sm p-3 mb-3"
                          style="border-color:#d1d5db;resize:none;outline:none;font-family:inherit;">{{ old('reason') }}</textarea>
                <button type="submit" class="w-full py-2 px-4 rounded-lg text-white text-sm font-semibold"
                        style="background:#e24b4a;">
                    {{ __('Lajmëro mungesën') }}
                </button>
            </form>

        @else
            {{-- Stërvitje e kaluar, pa finalizim --}}
            <div class="p-4 rounded-lg text-center" style="background:#f9fafb;border:1px solid #e5e7eb;">
                <div class="text-sm" style="color:#9ca3af;">{{ __('Pa finalizuar nga trajneri.') }}</div>
            </div>
        @endif
    </div>

</div>
@endsection
