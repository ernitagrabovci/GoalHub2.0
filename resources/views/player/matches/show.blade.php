@extends('layouts.player')

@section('title', 'Ndeshja vs ' . $match->opponent)

@section('content')
<div class="mb-6">
    <a href="{{ route('player.matches.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kthehu</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">vs {{ $match->opponent }}</h1>
    <p class="text-gray-500 text-sm">{{ $match->played_at ? \Carbon\Carbon::parse($match->played_at)->format('d M Y') : '—' }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Match details --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
            <h2 class="font-semibold text-gray-700 mb-4">Rezultati</h2>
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
                    <dt class="text-gray-400 text-xs uppercase">Vendndodhja</dt>
                    <dd class="font-medium text-gray-800 mt-0.5">{{ $match->venue ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-400 text-xs uppercase">Kompeticion</dt>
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
            <h2 class="font-semibold text-gray-700 mb-4">Statistikat e lojtarëve</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 text-gray-500 font-medium">Lojtari</th>
                            <th class="text-center py-2 text-gray-500 font-medium">Gola</th>
                            <th class="text-center py-2 text-gray-500 font-medium">Asiste</th>
                            <th class="text-center py-2 text-gray-500 font-medium">Min.</th>
                            <th class="text-center py-2 text-gray-500 font-medium">K.verdhë</th>
                            <th class="text-center py-2 text-gray-500 font-medium">K.kuqe</th>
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
        <h2 class="font-semibold text-gray-700 mb-4">Statistikat e mia</h2>
        @if($stat)
            <div class="space-y-3">
                @php
                    $items = [
                        ['label'=>'Minuta të luajtura', 'value'=>$stat->minutes_played ?? '—', 'color'=>'#185fa5'],
                        ['label'=>'Gola',               'value'=>$stat->goals,               'color'=>'#1a9e5c'],
                        ['label'=>'Asiste',             'value'=>$stat->assists,              'color'=>'#f5a623'],
                        ['label'=>'Kartonë të verdhë',  'value'=>$stat->yellow_cards ?? 0,    'color'=>'#f5a623'],
                        ['label'=>'Kartonë të kuq',     'value'=>$stat->red_cards ?? 0,       'color'=>'#e24b4a'],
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
            <p class="text-gray-400 text-sm">Nuk keni statistika për këtë ndeshje.</p>
        @endif
    </div>

</div>
@endsection
