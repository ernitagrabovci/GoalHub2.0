@extends('layouts.trainer')
@section('title', __('Detajet e Lëndimit'))
@section('content')
<div class="mb-6 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <a href="{{ route('trainer.medical.index') }}" class="btn-back" style="margin-bottom:12px;">← {{ __('Kthehu') }}</a>
        <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ $injury->player->user->name }} — {{ $injury->injury_type }}</h1>
    </div>
    <div class="flex gap-2">
        @if(auth()->user()->role !== 'assistant_trainer')
        @if($injury->status !== 'recovered')
        <a href="{{ route('trainer.medical.recover.form', $injury) }}"
           class="px-4 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
            ✓ {{ __('Regjistro Shërim') }}
        </a>
        @endif
        <a href="{{ route('trainer.medical.edit', $injury) }}" class="px-4 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">{{ __('Edito') }}</a>
        @endif
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-xl p-6 shadow-sm max-w-2xl" style="border:1.5px solid #1a9e5c">
    <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
        <div class="flex justify-between py-2 border-b"><span style="color:#6b6b6b">{{ __('Lojtari') }}</span><span class="font-medium">{{ $injury->player->user->name }}</span></div>
        <div class="flex justify-between py-2 border-b"><span style="color:#6b6b6b">{{ __('Lloji') }}</span><span class="font-medium">{{ $injury->injury_type }}</span></div>
        <div class="flex justify-between py-2 border-b"><span style="color:#6b6b6b">{{ __('Ndodhi gjatë') }}</span><span>{{ __(ucfirst($injury->occurred_during)) }}</span></div>
        <div class="flex justify-between py-2 border-b"><span style="color:#6b6b6b">{{ __('Data') }}</span><span>{{ $injury->injury_date->format('d M Y') }}</span></div>
        <div class="flex justify-between py-2 border-b"><span style="color:#6b6b6b">{{ __('Kthimi i pritshëm') }}</span><span>{{ $injury->expected_return?->format('d M Y') ?? '—' }}</span></div>
        @if($injury->recovered_at)
        <div class="flex justify-between py-2 border-b"><span style="color:#6b6b6b">{{ __('Data e shërimit') }}</span><span class="font-medium" style="color:#1a9e5c">{{ $injury->recovered_at->format('d M Y') }}</span></div>
        @endif
        <div class="flex justify-between py-2 border-b"><span style="color:#6b6b6b">{{ __('Statusi') }}</span>
            @php $sc=['injured'=>['#fff0f0','#e24b4a',__('I Lënduar')],'rehabilitation'=>['#fff8e6','#f5a623',__('Rehabilitim')],'recovered'=>['#e8f7f0','#1a9e5c',__('Shëruar')]]; $s=$sc[$injury->status]??['#f0f0f0','#6b6b6b','?']; @endphp
            <span class="px-2 py-1 rounded-full text-xs" style="background:{{ $s[0] }};color:{{ $s[1] }}">{{ $s[2] }}</span>
        </div>
    </div>
    @if($injury->description)
    <div class="mb-4"><p class="text-xs font-medium mb-1" style="color:#6b6b6b">{{ __('Përshkrimi') }}</p><p class="text-sm" style="color:#1a1a1a">{{ $injury->description }}</p></div>
    @endif
    @if($injury->treatment)
    <div><p class="text-xs font-medium mb-1" style="color:#6b6b6b">{{ __('Trajnimi') }}</p><p class="text-sm" style="color:#1a1a1a">{{ $injury->treatment }}</p></div>
    @endif
    @if($injury->medical_notes)
    <div class="mt-4 pt-4 border-t" style="border-color:#f0f0f0">
        <p class="text-xs font-medium mb-1" style="color:#1a9e5c">{{ __('Raporti i Mjekut') }}</p>
        <p class="text-sm" style="color:#1a1a1a">{{ $injury->medical_notes }}</p>
    </div>
    @endif
</div>
@endsection
