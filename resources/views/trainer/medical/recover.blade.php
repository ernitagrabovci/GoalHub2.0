@extends('layouts.trainer')
@section('title', 'Regjistro Shërim')
@section('content')

<div class="mb-5">
    <a href="{{ route('trainer.medical.show', $injury) }}" class="text-sm" style="color:#1a9e5c">← Kthehu</a>
    <h1 class="text-xl font-bold mt-1" style="color:#1a1a1a">Regjistro Shërim</h1>
    <p class="text-xs mt-0.5" style="color:#9b9b9b">
        {{ $injury->player->user->name }} · {{ $injury->injury_type }} · Lënduar {{ $injury->injury_date->format('d M Y') }}
    </p>
</div>

@if($errors->any())
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#fff0f0;color:#e24b4a">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('trainer.medical.recover', $injury) }}"
      class="bg-white rounded-xl p-6 shadow-sm max-w-xl space-y-5">
    @csrf @method('PATCH')

    {{-- Info lëndimit --}}
    <div class="p-4 rounded-lg" style="background:#f8f8f8">
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <span style="color:#9b9b9b">Lojtari</span>
                <div class="font-medium mt-0.5" style="color:#1a1a1a">{{ $injury->player->user->name }}</div>
            </div>
            <div>
                <span style="color:#9b9b9b">Lloji i lëndimit</span>
                <div class="font-medium mt-0.5" style="color:#1a1a1a">{{ $injury->injury_type }}</div>
            </div>
            <div>
                <span style="color:#9b9b9b">Data e lëndimit</span>
                <div class="font-medium mt-0.5" style="color:#1a1a1a">{{ $injury->injury_date->format('d M Y') }}</div>
            </div>
            <div>
                <span style="color:#9b9b9b">Kthimi i pritshëm</span>
                <div class="font-medium mt-0.5" style="color:#1a1a1a">{{ $injury->expected_return?->format('d M Y') ?? '—' }}</div>
            </div>
        </div>
    </div>

    {{-- Data e shërimit --}}
    <div>
        <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Data e shërimit *</label>
        <input type="date" name="recovered_at"
               value="{{ old('recovered_at', now()->toDateString()) }}"
               min="{{ $injury->injury_date->toDateString() }}"
               max="{{ now()->toDateString() }}"
               required
               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        <p class="text-xs mt-1" style="color:#9b9b9b">Nuk mund të jetë para datës së lëndimit.</p>
    </div>

    {{-- Shënimet nga raporti i mjekut --}}
    <div>
        <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">
            Shënime nga raporti i mjekut
            <span class="font-normal" style="color:#9b9b9b">(opsionale)</span>
        </label>
        <textarea name="medical_notes" rows="5"
                  placeholder="p.sh. Mjeku Dr. Krasniqi rekomandoi 2 javë stërvitje graduale. Rekomandohet ngrohje e zgjatur para çdo stërvitjeje..."
                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none">{{ old('medical_notes') }}</textarea>
    </div>

    <div class="flex gap-3 justify-end pt-2">
        <a href="{{ route('trainer.medical.show', $injury) }}"
           class="px-5 py-2 rounded-lg border text-sm" style="border-color:#e5e5e5;color:#6b6b6b">
            Anulo
        </a>
        <button type="submit" class="px-6 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
            ✓ Konfirmo Shërimin
        </button>
    </div>
</form>

@endsection
