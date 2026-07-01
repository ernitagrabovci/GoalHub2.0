@extends('layouts.player')

@section('title', __('Ndeshja vs') . ' ' . $match->opponent)

@php
    $allPos     = \App\Models\Position::orderBy('id')->get();
    $posLabels  = $allPos->pluck('name', 'code')->all();
    $posColors  = array_merge(config('positions.colors'), $allPos->whereNotNull('color')->pluck('color', 'code')->all());
    $myPlayerId = $player?->id;
    $starters   = $match->lineup->where('type','starter');
    $subs       = $match->lineup->where('type','substitute');
    $myEntry    = $match->lineup->firstWhere('player_id', $myPlayerId);
@endphp

@section('content')
<div class="mb-6">
    <a href="{{ route('player.matches.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← {{ __('Kthehu') }}</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">vs {{ $match->opponent }}</h1>
    <p class="text-gray-500 text-sm">{{ $match->scheduled_at->format('d M Y, H:i') }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Match details --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
            <h2 class="font-semibold text-gray-700 mb-4">{{ __('Rezultati') }}</h2>
            <div class="flex items-center justify-center gap-8 py-6">
                <div class="text-center">
                    <div class="text-sm text-gray-500 mb-1">FC Prishtina</div>
                    <div class="text-5xl font-bold" style="color:#1a9e5c;">{{ $match->score_home ?? '—' }}</div>
                </div>
                <div class="text-2xl text-gray-300 font-light">—</div>
                <div class="text-center">
                    <div class="text-sm text-gray-500 mb-1">{{ $match->opponent }}</div>
                    <div class="text-5xl font-bold" style="color:#e24b4a;">{{ $match->score_away ?? '—' }}</div>
                </div>
            </div>
            <dl class="grid grid-cols-2 gap-3 text-sm mt-4">
                <div>
                    <dt class="text-gray-400 text-xs uppercase">{{ __('Vendndodhja') }}</dt>
                    <dd class="font-medium text-gray-800 mt-0.5">{{ $match->venue ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-400 text-xs uppercase">{{ __('Kompeticion') }}</dt>
                    <dd class="font-medium text-gray-800 mt-0.5">{{ $match->competition ?? '—' }}</dd>
                </div>
            </dl>
            @if($match->notes)
            <div class="mt-4 p-3 bg-gray-50 rounded-lg text-sm text-gray-600">{{ $match->notes }}</div>
            @endif
        </div>

        {{-- Team stats --}}
        @if($match->playerStats->count())
        <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
            <h2 class="font-semibold text-gray-700 mb-4">{{ __('Statistikat e lojtarëve') }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 text-gray-500 font-medium">{{ __('Lojtari') }}</th>
                            <th class="text-center py-2 text-gray-500 font-medium">{{ __('Gola') }}</th>
                            <th class="text-center py-2 text-gray-500 font-medium">{{ __('Asiste') }}</th>
                            <th class="text-center py-2 text-gray-500 font-medium">{{ __('Min.') }}</th>
                            <th class="text-center py-2 text-gray-500 font-medium">{{ __('K.verdhë') }}</th>
                            <th class="text-center py-2 text-gray-500 font-medium">{{ __('K.kuqe') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($match->playerStats as $ps)
                        <tr class="border-b hover:bg-gray-50 {{ $ps->player_id === auth()->user()->player?->id ? 'font-semibold' : '' }}"
                            style="{{ $ps->player_id === auth()->user()->player?->id ? 'background:#fff8f0;' : '' }}">
                            <td class="py-2">{{ $ps->player->user->name ?? '—' }}</td>
                            <td class="py-2 text-center">{{ $ps->goals }}</td>
                            <td class="py-2 text-center">{{ $ps->assists }}</td>
                            <td class="py-2 text-center">{{ $ps->minutes_played ?? '—' }}</td>
                            <td class="py-2 text-center">{{ $ps->yellow_cards ?? 0 }}</td>
                            <td class="py-2 text-center">{{ $ps->red_cards ?? 0 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    {{-- My stats --}}
    <div class="bg-white rounded-xl shadow-sm p-6 h-fit" style="border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold text-gray-700 mb-4">{{ __('Statistikat e mia') }}</h2>
        @if($stat)
            <div class="space-y-3">
                @php
                    $items = [
                        ['label'=>__('Minuta të luajtura'), 'value'=>$stat->minutes_played ?? '—', 'color'=>'#185fa5'],
                        ['label'=>__('Gola'),               'value'=>$stat->goals,               'color'=>'#1a9e5c'],
                        ['label'=>__('Asiste'),             'value'=>$stat->assists,              'color'=>'#f5a623'],
                        ['label'=>__('Kartonë të verdhë'),  'value'=>$stat->yellow_cards ?? 0,    'color'=>'#f5a623'],
                        ['label'=>__('Kartonë të kuq'),     'value'=>$stat->red_cards ?? 0,       'color'=>'#e24b4a'],
                    ];
                @endphp
                @foreach($items as $item)
                <div class="flex justify-between items-center py-2 border-b">
                    <span class="text-sm text-gray-500">{{ $item['label'] }}</span>
                    <span class="font-bold text-lg" style="color:{{ $item['color'] }};">{{ $item['value'] }}</span>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400 text-sm">{{ __('Nuk keni statistika për këtë ndeshje.') }}</p>
        @endif
    </div>

</div>

{{-- Formacioni --}}
@if($match->lineup->isNotEmpty())
<div class="mt-6 bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
    <div class="flex items-center gap-3 mb-4 flex-wrap">
        <h2 class="font-semibold text-gray-700">{{ __('Formacioni') }}</h2>
        @if($myEntry)
        <span class="text-xs font-semibold px-3 py-1 rounded-full" style="background:{{ $myEntry->type === 'starter' ? '#f0fdf4' : '#eff6ff' }};color:{{ $myEntry->type === 'starter' ? '#1a9e5c' : '#185fa5' }};">
            {{ $myEntry->type === 'starter' ? __('Ti je startues') : __('Ti je rezervë') }}
        </span>
        @endif
    </div>

    @if($starters->isNotEmpty())
    <div class="mb-4">
        <div class="text-xs font-semibold uppercase mb-3" style="color:#6b7280;">{{ __('Startuesit') }} ({{ $starters->count() }})</div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2">
            @foreach($starters as $entry)
            @php $isMe = $entry->player_id === $myPlayerId; @endphp
            <div class="flex items-center gap-2 px-3 py-2 rounded-lg transition-all"
                 style="background:{{ $isMe ? '#dcfce7' : '#f0fdf4' }};border:{{ $isMe ? '2px solid #1a9e5c' : '1px solid #bbf7d0' }};">
                <div style="width:26px;height:26px;border-radius:50%;background:{{ $isMe ? '#1a9e5c' : '#6b7280' }};display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;flex-shrink:0;">
                    {{ $entry->player->jersey_number }}
                </div>
                <div style="min-width:0;">
                    <div class="text-sm font-medium truncate" style="color:{{ $isMe ? '#0d5c36' : '#1a1a1a' }};">
                        {{ $isMe ? __('Unë') : $entry->player->user->name }}
                    </div>
                    @if($entry->position)
                    <div class="text-xs" style="color:{{ $posColors[$entry->position] ?? '#6b7280' }};">{{ $posLabels[$entry->position] ?? $entry->position }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($subs->isNotEmpty())
    <div>
        <div class="text-xs font-semibold uppercase mb-2" style="color:#6b7280;">{{ __('Rezervat') }} ({{ $subs->count() }})</div>
        <div class="flex flex-wrap gap-2">
            @foreach($subs as $entry)
            @php $isMe = $entry->player_id === $myPlayerId; @endphp
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg"
                 style="background:{{ $isMe ? '#dbeafe' : '#eff6ff' }};border:{{ $isMe ? '2px solid #185fa5' : '1px solid #bfdbfe' }};">
                <div style="width:22px;height:22px;border-radius:50%;background:{{ $isMe ? '#185fa5' : '#93c5fd' }};display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;flex-shrink:0;">
                    {{ $entry->player->jersey_number }}
                </div>
                <span class="text-sm" style="color:{{ $isMe ? '#1e3a5f' : '#1a1a1a' }};font-weight:{{ $isMe ? '600' : '400' }};">
                    {{ $isMe ? __('Unë') : $entry->player->user->name }}
                </span>
                @if($entry->position)
                <span class="text-xs" style="color:{{ $posColors[$entry->position] ?? '#6b7280' }};">{{ $posLabels[$entry->position] ?? $entry->position }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@elseif($match->status === 'upcoming')
<div class="mt-6 bg-white rounded-xl shadow-sm p-5 text-center text-sm" style="border:1px solid #f0f0f0;color:#9b9b9b;">
    {{ __('Formacioni nuk është caktuar ende nga trajneri.') }}
</div>
@endif
@endsection
