@extends('layouts.trainer')
@section('title', 'Ndeshja')
@section('content')
@php
    $homeTeam = $match->venue === 'home' ? ($club?->name ?? $match->team->name) : $match->opponent;
    $awayTeam = $match->venue === 'home' ? $match->opponent : ($club?->name ?? $match->team->name);
@endphp
<div class="mb-6 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <a href="{{ route('trainer.matches.index') }}" class="text-sm" style="color:#1a9e5c">← Kthehu</a>
        <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ $homeTeam }} — {{ $awayTeam }}</h1>
    </div>
    @if($match->scheduled_at->isPast() && auth()->user()->role !== 'assistant_trainer')
    <a href="{{ route('trainer.matches.stats', $match) }}" class="px-4 py-2 rounded-lg text-sm font-medium" style="background:#e8f7f0;color:#1a9e5c">📊 {{ $match->status === 'played' ? 'Edito statistikat' : 'Fut rezultatin' }}</a>
    @endif
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
        <h2 class="font-semibold mb-4" style="color:#1a1a1a">Informacioni</h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between"><span style="color:#6b6b6b">Kundërshtari</span><span class="font-bold" style="color:#1a1a1a">{{ $match->opponent }}</span></div>
            <div class="flex justify-between"><span style="color:#6b6b6b">Gara</span><span>{{ $match->competition ?? '—' }}</span></div>
            <div class="flex justify-between"><span style="color:#6b6b6b">Data</span><span>{{ $match->scheduled_at->format('d M Y, H:i') }}</span></div>
            <div class="flex justify-between"><span style="color:#6b6b6b">Vendndodhja</span><span>{{ $match->venue === 'home' ? 'Shtëpi' : 'Mysafir' }}</span></div>
            @if($match->transport_at)
            <div class="flex justify-between"><span style="color:#6b6b6b">Transporti</span><span>{{ $match->transport_at->format('d M, H:i') }}</span></div>
            @endif
        </div>

        @if($match->status === 'played')
        <div class="mt-4 pt-4 border-t text-center">
            <div class="text-3xl font-bold" style="color:#1a1a1a">{{ $match->goals_for }} — {{ $match->goals_against }}</div>
            <div class="text-sm mt-1" style="color:{{ $match->goals_for > $match->goals_against ? '#1a9e5c' : ($match->goals_for < $match->goals_against ? '#e24b4a' : '#f5a623') }}">
                {{ $match->goals_for > $match->goals_against ? 'Fitoi' : ($match->goals_for < $match->goals_against ? 'Humbi' : 'Barazim') }}
            </div>
        </div>
        @endif
    </div>

    <div class="md:col-span-2 bg-white rounded-xl p-6 shadow-sm">
        <h2 class="font-semibold mb-4" style="color:#1a1a1a">Statistikat e Lojtarëve</h2>
        @if($match->playerStats->isEmpty())
        <p class="text-sm" style="color:#6b6b6b">Nuk ka statistika ende. <a href="{{ route('trainer.matches.stats', $match) }}" style="color:#1a9e5c">Shto →</a></p>
        @else
        <table class="w-full text-sm">
            <thead><tr style="background:#f8f8f8">
                <th class="px-3 py-2 text-left font-medium" style="color:#6b6b6b">Lojtari</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">⚽</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">🅰️</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">Min</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">🟨</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">🟥</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">Nota</th>
                @if($match->status === 'played' && auth()->user()->role !== 'assistant_trainer')
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">Vlerëso</th>
                @endif
            </tr></thead>
            <tbody>
                @foreach($match->playerStats as $s)
                <tr class="border-b">
                    <td class="px-3 py-2 font-medium" style="color:#1a1a1a">{{ $s->player->user->name }}</td>
                    <td class="px-3 py-2 text-center">{{ $s->goals }}</td>
                    <td class="px-3 py-2 text-center">{{ $s->assists }}</td>
                    <td class="px-3 py-2 text-center" style="color:#6b6b6b">{{ $s->minutes_played ?? '—' }}</td>
                    <td class="px-3 py-2 text-center">{{ $s->yellow_cards ?: '—' }}</td>
                    <td class="px-3 py-2 text-center">{{ $s->red_cards ?: '—' }}</td>
                    <td class="px-3 py-2 text-center font-bold" style="color:#1a9e5c">{{ $s->rating ?? '—' }}</td>
                    @if($match->status === 'played' && auth()->user()->role !== 'assistant_trainer')
                    <td class="px-3 py-2 text-center">
                        <a href="{{ route('trainer.team.rate', $s->player) }}?context_type=match&context_id={{ $match->id }}"
                           class="text-xs px-3 py-1.5 rounded-lg font-medium border"
                           style="border-color:#1a9e5c;color:#1a9e5c;background:#fff">
                            ⭐ Vlerëso
                        </a>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
