@extends('layouts.player')

@section('title', $training->title)

@section('content')
<div class="mb-6">
    <a href="{{ route('player.trainings.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kthehu</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $training->title }}</h1>
    <p class="text-gray-500 text-sm">{{ $training->scheduled_at->format('d M Y, H:i') }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
        <h2 class="font-semibold text-gray-700 mb-4">Detajet e stërvitjes</h2>
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-gray-400 text-xs uppercase">Lokacioni</dt>
                <dd class="font-medium text-gray-800 mt-0.5">{{ $training->location ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase">Kohëzgjatja</dt>
                <dd class="font-medium text-gray-800 mt-0.5">{{ $training->duration_minutes ?? '—' }} min</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase">Lloji</dt>
                <dd class="font-medium text-gray-800 mt-0.5 capitalize">{{ $training->type ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-400 text-xs uppercase">Intensiteti</dt>
                <dd class="font-medium text-gray-800 mt-0.5 capitalize">{{ $training->intensity ?? '—' }}</dd>
            </div>
        </dl>
        @if($training->description)
        <div class="mt-4 p-4 rounded-lg bg-gray-50 text-sm text-gray-600">
            {{ $training->description }}
        </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="font-semibold text-gray-700 mb-4">Prezenca ime</h2>
        @if($attendance && $attendance->status === 'present')
            <div class="p-4 rounded-lg text-center" style="background:#e8f7f0;">
                <div class="text-3xl mb-2">✅</div>
                <div class="font-semibold" style="color:#1a9e5c;">Prezent</div>
                @if($attendance->note)
                    <div class="text-xs text-gray-500 mt-1">{{ $attendance->note }}</div>
                @endif
            </div>
        @elseif($attendance && $attendance->status === 'absent')
            <div class="p-4 rounded-lg text-center" style="background:#fde8e8;">
                <div class="text-3xl mb-2">❌</div>
                <div class="font-semibold" style="color:#e24b4a;">Munguar</div>
            </div>
        @elseif($training->scheduled_at->isFuture())
            <div class="p-4 rounded-lg text-center" style="background:#fff8f0;">
                <div class="text-3xl mb-2">📋</div>
                <div class="text-sm text-gray-600 mb-3">Konfirmo prezencën tënde për këtë stërvitje.</div>
                <form method="POST" action="{{ route('player.trainings.confirm', $training) }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-2 px-4 rounded-lg text-white text-sm font-semibold"
                            style="background:#1a9e5c;">
                        ✓ Konfirmo Prezencën
                    </button>
                </form>
            </div>
        @else
            <div class="p-4 rounded-lg text-center" style="background:#fde8e8;">
                <div class="text-3xl mb-2">⚠️</div>
                <div class="text-sm" style="color:#e24b4a;">Prezenca nuk u regjistrua.</div>
            </div>
        @endif
    </div>

</div>
@endsection
