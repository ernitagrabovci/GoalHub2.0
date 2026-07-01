@extends('layouts.trainer')
@section('title', __('Ndeshja'))
@section('content')
@php
    $homeTeam  = $match->venue === 'home' ? ($club?->name ?? $match->team->name) : $match->opponent;
    $awayTeam  = $match->venue === 'home' ? $match->opponent : ($club?->name ?? $match->team->name);
    $allPos    = \App\Models\Position::orderBy('id')->get();
    $posLabels = $allPos->pluck('name', 'code')->all();
    $posColors = array_merge(config('positions.colors'), $allPos->whereNotNull('color')->pluck('color', 'code')->all());
    $starters  = $match->lineup->where('type','starter');
    $subs      = $match->lineup->where('type','substitute');
@endphp
<div class="mb-6 flex items-center justify-between flex-wrap gap-3">
    <div class="flex items-center gap-3">
        <a href="{{ route('trainer.matches.index') }}" class="btn-back" style="margin-bottom:12px;">← {{ __('Kthehu') }}</a>
        <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ $homeTeam }} — {{ $awayTeam }}</h1>
    </div>
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('trainer.matches.lineup', $match) }}" class="px-4 py-2 rounded-lg text-sm font-medium" style="background:#e8f7f0;color:#1a9e5c">
            ⚽ {{ $match->lineup->isEmpty() ? __('Cakto formacionin') : __('Edito formacionin') }}
        </a>
        @if($match->scheduled_at->isPast() && auth()->user()->role !== 'assistant_trainer')
        <a href="{{ route('trainer.matches.stats', $match) }}" class="px-4 py-2 rounded-lg text-sm font-medium" style="background:#e8f7f0;color:#1a9e5c">📊 {{ $match->status === 'played' ? __('Edito statistikat') : __('Fut rezultatin') }}</a>
        @endif
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
        <h2 class="font-semibold mb-4" style="color:#1a1a1a">{{ __('Informacioni') }}</h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between"><span style="color:#6b6b6b">{{ __('Kundërshtari') }}</span><span class="font-bold" style="color:#1a1a1a">{{ $match->opponent }}</span></div>
            <div class="flex justify-between"><span style="color:#6b6b6b">{{ __('Gara') }}</span><span>{{ $match->competition ?? '—' }}</span></div>
            <div class="flex justify-between"><span style="color:#6b6b6b">{{ __('Data') }}</span><span>{{ $match->scheduled_at->format('d M Y, H:i') }}</span></div>
            <div class="flex justify-between"><span style="color:#6b6b6b">{{ __('Vendndodhja') }}</span><span>{{ $match->venue === 'home' ? __('Shtëpi') : __('Mysafir') }}</span></div>
            @if($match->transport_at)
            <div class="flex justify-between"><span style="color:#6b6b6b">{{ __('Transporti') }}</span><span>{{ $match->transport_at->format('d M, H:i') }}</span></div>
            @endif
        </div>

        @if($match->status === 'played')
        <div class="mt-4 pt-4 border-t text-center">
            <div class="text-3xl font-bold" style="color:#1a1a1a">{{ $match->goals_for }} — {{ $match->goals_against }}</div>
            <div class="text-sm mt-1" style="color:{{ $match->goals_for > $match->goals_against ? '#1a9e5c' : ($match->goals_for < $match->goals_against ? '#e24b4a' : '#f5a623') }}">
                {{ $match->goals_for > $match->goals_against ? __('Fitoi') : ($match->goals_for < $match->goals_against ? __('Humbi') : __('Barazim')) }}
            </div>
        </div>
        @endif
    </div>

    <div class="md:col-span-2 bg-white rounded-xl p-6 shadow-sm">
        <h2 class="font-semibold mb-4" style="color:#1a1a1a">{{ __('Statistikat e Lojtarëve') }}</h2>
        @if($match->playerStats->isEmpty())
        <p class="text-sm" style="color:#6b6b6b">{{ __('Nuk ka statistika ende.') }} <a href="{{ route('trainer.matches.stats', $match) }}" style="color:#1a9e5c">{{ __('Shto') }} →</a></p>
        @else
        <table class="w-full text-sm">
            <thead><tr style="background:#f8f8f8">
                <th class="px-3 py-2 text-left font-medium" style="color:#6b6b6b">{{ __('Lojtari') }}</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">⚽</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">🅰️</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">{{ __('Min') }}</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">🟨</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">🟥</th>
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">{{ __('Nota') }}</th>
                @if($match->status === 'played' && auth()->user()->role !== 'assistant_trainer')
                <th class="px-3 py-2 text-center font-medium" style="color:#6b6b6b">{{ __('Vlerëso') }}</th>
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
                            ⭐ {{ __('Vlerëso') }}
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

{{-- Formacioni --}}
<div class="mt-6 bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
    <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
        <h2 class="font-semibold" style="color:#1a1a1a">{{ __('Formacioni') }}</h2>
        <a href="{{ route('trainer.matches.lineup', $match) }}" class="text-xs px-3 py-1.5 rounded-lg font-medium" style="background:#e8f7f0;color:#1a9e5c">
            {{ $match->lineup->isEmpty() ? '+ ' . __('Cakto formacionin') : __('Edito') }}
        </a>
    </div>
    @if($match->lineup->isEmpty())
    <p class="text-sm text-center py-4" style="color:#9b9b9b">{{ __('Formacioni nuk është caktuar ende.') }}</p>
    @else
    {{-- Startuesit --}}
    @if($starters->isNotEmpty())
    <div class="mb-4">
        <div class="text-xs font-semibold uppercase mb-2" style="color:#6b7280">{{ __('Startuesit') }} ({{ $starters->count() }})</div>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
            @foreach($starters as $entry)
            <div class="flex items-center gap-2 px-3 py-2 rounded-lg" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                <div style="width:26px;height:26px;border-radius:50%;background:#1a9e5c;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;flex-shrink:0;">
                    {{ $entry->player->jersey_number }}
                </div>
                <div style="min-width:0;">
                    <div class="text-sm font-medium truncate" style="color:#1a1a1a">{{ $entry->player->user->name }}</div>
                    @if($entry->position)
                    <div class="text-xs" style="color:{{ $posColors[$entry->position] ?? '#6b7280' }}">{{ $posLabels[$entry->position] ?? $entry->position }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    {{-- Rezervat --}}
    @if($subs->isNotEmpty())
    <div>
        <div class="text-xs font-semibold uppercase mb-2" style="color:#6b7280">{{ __('Rezervat') }} ({{ $subs->count() }})</div>
        <div class="flex flex-wrap gap-2">
            @foreach($subs as $entry)
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg" style="background:#eff6ff;border:1px solid #bfdbfe;">
                <div style="width:22px;height:22px;border-radius:50%;background:#185fa5;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;flex-shrink:0;">
                    {{ $entry->player->jersey_number }}
                </div>
                <span class="text-sm" style="color:#1a1a1a">{{ $entry->player->user->name }}</span>
                @if($entry->position)
                <span class="text-xs" style="color:{{ $posColors[$entry->position] ?? '#6b7280' }}">{{ $posLabels[$entry->position] ?? $entry->position }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif
    @endif
</div>
@endsection
