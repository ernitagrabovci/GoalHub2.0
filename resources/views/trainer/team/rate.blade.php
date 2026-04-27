@extends('layouts.trainer')
@section('title', 'Vlerëso Lojtarin')
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.team.ratings') }}" class="text-sm" style="color:#1a9e5c">← Kthehu te Vlerësimet</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">Vlerëso: {{ $player->user->name }}</h1>
</div>

@if($errors->any())
<div class="mb-4 p-4 rounded-lg" style="background:#fff0f0"><p class="text-sm" style="color:#e24b4a">{{ $errors->first() }}</p></div>
@endif

<form method="POST" action="{{ route('trainer.team.rate.store', $player) }}" class="bg-white rounded-xl p-6 shadow-sm max-w-lg"
      x-data="{
          technique:   {{ old('technique',   5) }},
          physical:    {{ old('physical',    5) }},
          tactics:     {{ old('tactics',     5) }},
          consistency: {{ old('consistency', 5) }},
          teamwork:    {{ old('teamwork',    5) }}
      }">
    @csrf
    <div class="space-y-5">
        @foreach(['technique'=>'Teknikë','physical'=>'Fizik','tactics'=>'Taktikë','consistency'=>'Vazhdimësi','teamwork'=>'Punë Ekipi'] as $field => $label)
        <div>
            <div class="flex justify-between items-center mb-2">
                <label class="text-sm font-medium" style="color:#1a1a1a">{{ $label }}</label>
                <span class="text-sm font-bold" style="color:#1a9e5c" x-text="parseFloat({{ $field }}).toFixed(1)"></span>
            </div>
            <input type="range" name="{{ $field }}" x-model="{{ $field }}"
                   min="1" max="10" step="0.1"
                   class="w-full accent-green-600">
            <div class="flex justify-between text-xs mt-1" style="color:#6b6b6b"><span>1.0</span><span>5.0</span><span>10.0</span></div>
        </div>
        @endforeach

        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Data e Vlerësimit *</label>
            <input type="date" name="rated_at" value="{{ old('rated_at', today()->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Koment</label>
            <textarea name="comment" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none" placeholder="Vërejtje, rekomandime...">{{ old('comment') }}</textarea>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.team.ratings') }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">Anulo</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">⭐ Ruaj Vlerësimin</button>
    </div>
</form>
@endsection
