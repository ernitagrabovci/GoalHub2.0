@extends('layouts.trainer')
@section('title', 'Statistikat e Ndeshjes')
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.matches.show', $match) }}" class="text-sm" style="color:#1a9e5c">← Kthehu</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">Statistikat — vs {{ $match->opponent }}</h1>
</div>

@if($match->status === 'upcoming')
<div class="bg-white rounded-xl p-8 shadow-sm text-center">
    <p class="text-sm font-medium" style="color:#9b9b9b">Statistikat nuk mund të regjistrohen para se ndeshja të luhet.</p>
    <a href="{{ route('trainer.matches.show', $match) }}" class="inline-block mt-3 text-sm" style="color:#1a9e5c">← Kthehu te ndeshja</a>
</div>
@else

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('trainer.matches.stats.save', $match) }}" class="bg-white rounded-xl shadow-sm overflow-hidden">
    @csrf
    <div class="p-4 border-b flex justify-between items-center">
        <span class="text-sm font-medium" style="color:#6b6b6b">Plotëso statistikat për secilin lojtar</span>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">Ruaj Statistikat</button>
    </div>
    <div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead><tr style="background:#f8f8f8">
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">Lojtari</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">⚽ Gola</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">🅰️ Asiste</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">⏱ Minuta</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">🟨 Karton</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">🟥 Karton</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">⭐ Nota</th>
        </tr></thead>
        <tbody>
            @foreach($players as $p)
            @php $s = $match->playerStats->firstWhere('player_id', $p->id); @endphp
            <tr class="border-b">
                <td class="px-4 py-3">
                    <div class="font-medium" style="color:#1a1a1a">{{ $p->user->name }}</div>
                    <div class="text-xs" style="color:#6b6b6b">Nr.{{ $p->jersey_number }} · {{ $p->position }}</div>
                </td>
                <td class="px-4 py-2 text-center">
                    <input type="number" name="stats[{{ $p->id }}][goals]" value="{{ $s?->goals ?? 0 }}" min="0" max="20"
                           class="w-16 text-center px-2 py-1 border border-gray-200 rounded text-sm focus:outline-none">
                </td>
                <td class="px-4 py-2 text-center">
                    <input type="number" name="stats[{{ $p->id }}][assists]" value="{{ $s?->assists ?? 0 }}" min="0" max="20"
                           class="w-16 text-center px-2 py-1 border border-gray-200 rounded text-sm focus:outline-none">
                </td>
                <td class="px-4 py-2 text-center">
                    <input type="number" name="stats[{{ $p->id }}][minutes_played]" value="{{ $s?->minutes_played }}" min="0" max="120"
                           class="w-16 text-center px-2 py-1 border border-gray-200 rounded text-sm focus:outline-none">
                </td>
                <td class="px-4 py-2 text-center">
                    <input type="number" name="stats[{{ $p->id }}][yellow_cards]" value="{{ $s?->yellow_cards ?? 0 }}" min="0" max="2"
                           class="w-14 text-center px-2 py-1 border border-gray-200 rounded text-sm focus:outline-none">
                </td>
                <td class="px-4 py-2 text-center">
                    <input type="number" name="stats[{{ $p->id }}][red_cards]" value="{{ $s?->red_cards ?? 0 }}" min="0" max="1"
                           class="w-14 text-center px-2 py-1 border border-gray-200 rounded text-sm focus:outline-none">
                </td>
                <td class="px-4 py-2 text-center">
                    <input type="number" name="stats[{{ $p->id }}][rating]" value="{{ $s?->rating }}" min="1" max="10" step="0.1"
                           class="w-16 text-center px-2 py-1 border border-gray-200 rounded text-sm focus:outline-none" placeholder="—">
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <div class="p-4 border-t flex justify-end">
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">Ruaj Statistikat</button>
    </div>
</form>
@endif
@endsection
