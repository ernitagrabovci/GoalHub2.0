@extends('layouts.trainer')
@section('title', __('Statistikat e Ndeshjes'))
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.matches.show', $match) }}" class="btn-back" style="margin-bottom:12px;">← {{ __('Kthehu') }}</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Statistikat') }} — vs {{ $match->opponent }}</h1>
</div>

@if(!$match->scheduled_at->isPast())
<div class="bg-white rounded-xl p-8 shadow-sm text-center" style="border:1.5px solid #1a9e5c">
    <p class="text-sm font-medium" style="color:#9b9b9b">{{ __('Statistikat nuk mund të regjistrohen para se ndeshja të luhet.') }}</p>
    <a href="{{ route('trainer.matches.show', $match) }}" class="inline-block mt-3 text-sm" style="color:#1a9e5c">← {{ __('Kthehu te ndeshja') }}</a>
</div>
@else

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#fff0f0;color:#e24b4a">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('trainer.matches.stats.save', $match) }}" class="space-y-4">
    @csrf

    {{-- Rezultati final --}}
    <div class="bg-white rounded-xl shadow-sm p-5" style="border:1.5px solid #1a9e5c">
        <h2 class="text-sm font-semibold mb-4" style="color:#1a1a1a">{{ __('Rezultati Final') }}</h2>
        <div class="flex items-center justify-center gap-6">
            <div class="text-center">
                <div class="text-xs mb-1 font-medium" style="color:#6b6b6b">{{ $club?->name ?? $match->team->name }}</div>
                <input type="number" name="goals_for" value="{{ old('goals_for', $match->goals_for ?? '') }}"
                       min="0" max="99" required
                       class="w-20 text-center text-2xl font-bold px-2 py-2 border-2 rounded-lg focus:outline-none"
                       style="border-color:#1a9e5c;color:#1a1a1a">
            </div>
            <div class="text-2xl font-bold" style="color:#9b9b9b">—</div>
            <div class="text-center">
                <div class="text-xs mb-1 font-medium" style="color:#6b6b6b">{{ $match->opponent }}</div>
                <input type="number" name="goals_against" value="{{ old('goals_against', $match->goals_against ?? '') }}"
                       min="0" max="99" required
                       class="w-20 text-center text-2xl font-bold px-2 py-2 border-2 rounded-lg focus:outline-none"
                       style="border-color:#e24b4a;color:#1a1a1a">
            </div>
        </div>
    </div>

    {{-- Statistikat e lojtarëve --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <div class="p-4 border-b flex justify-between items-center">
        <span class="text-sm font-medium" style="color:#6b6b6b">{{ __('Statistikat e lojtarëve') }}</span>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">{{ __('Ruaj') }}</button>
    </div>
    <div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead><tr style="background:#f8f8f8">
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Lojtari') }}</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">⚽ {{ __('Gola') }}</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">🅰️ {{ __('Asiste') }}</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">⏱ {{ __('Minuta') }}</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">🟨 {{ __('Karton') }}</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">🟥 {{ __('Karton') }}</th>
            <th class="px-4 py-3 text-center font-medium" style="color:#6b6b6b">⭐ {{ __('Nota') }}</th>
        </tr></thead>
        <tbody>
            @foreach($players as $p)
            @php $s = $match->playerStats->firstWhere('player_id', $p->id); @endphp
            <tr class="border-b">
                <td class="px-4 py-3">
                    <div class="font-medium" style="color:#1a1a1a">{{ $p->user->name }}</div>
                    <div class="text-xs" style="color:#6b6b6b">{{ __('Nr.') }}{{ $p->jersey_number }} · {{ $p->position }}</div>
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
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">{{ __('Ruaj Statistikat') }}</button>
    </div>
    </div>
</form>
@endif
@endsection
