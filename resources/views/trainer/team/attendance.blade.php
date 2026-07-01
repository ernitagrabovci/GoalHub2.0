@extends('layouts.trainer')
@section('title', __('Prezenca në Stërvitje'))
@section('content')
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>

@php
    $typeLabels = ['tactical' => __('Taktikë'), 'physical' => __('Fizike'), 'recovery' => __('Rikuperim'), 'regular' => __('Rregullt')];
@endphp

{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Prezenca në stërvitje') }}</h1>
        @if($selected)
        <p class="text-xs mt-0.5" style="color:#9b9b9b">
            {{ $selected->scheduled_at->format('d M Y') }}
            {{ $selected->scheduled_at->format('H:i') }}
            @if($selected->field) · {{ $selected->field }} @endif
            · {{ $typeLabels[$selected->type] ?? $selected->type }}
        </p>
        @endif
    </div>
    <a href="{{ route('trainer.team.attendance.history') }}"
       class="text-xs px-4 py-2 rounded-lg font-medium border"
       style="border-color:#e5e5e5;color:#6b6b6b;background:#fff">
        {{ __('Historia e prezencës') }}
    </a>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

@if($trainings->isEmpty())
    <div class="bg-white rounded-xl p-10 shadow-sm text-center" style="border:1.5px solid #1a9e5c;color:#9b9b9b">
        <div class="text-3xl mb-2">✅</div>
        <p class="text-sm font-medium" style="color:#1a1a1a">{{ __('Të gjitha stërvitjet kanë prezencë të regjistruar.') }}</p>
        <p class="text-xs mt-1" style="color:#9b9b9b">{{ __('Shiko historikun për prezencën e stërvitjeve të kaluara.') }}</p>
        <a href="{{ route('trainer.team.attendance.history') }}"
           class="inline-block mt-3 text-xs px-4 py-2 rounded-lg font-medium"
           style="background:#1a9e5c;color:#fff">
            {{ __('Historia e prezencës') }}
        </a>
    </div>
@else

@if($selected)
<div
    x-data="{
        statuses: {
            @foreach($selected->attendances as $att)
            {{ $att->player_id }}: '{{ $att->status }}',
            @endforeach
        },
        get prezent()   { return Object.values(this.statuses).filter(s => s === 'present').length; },
        get mungues()   { return Object.values(this.statuses).filter(s => s === 'absent').length; },
        get paStatus()  { return Object.values(this.statuses).filter(s => s === 'unconfirmed').length; },
        setAll(status)  { for (let id in this.statuses) { this.statuses[id] = status; } }
    }"
>

{{-- Dropdown + Ruaj --}}
<form id="form-prezenca" method="POST" action="{{ route('trainer.team.attendance.save') }}">
@csrf
<input type="hidden" name="training_id" value="{{ $selected->id }}">

<div class="flex items-center gap-3 mb-5">
    <select onchange="window.location.href='{{ route('trainer.team.attendance') }}?training_id=' + this.value"
            class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none"
            style="color:#1a1a1a;background:#fff">
        @foreach($trainings as $t)
        @php
            $label  = $t->scheduled_at->format('d M Y');
            $label .= ' — ' . ($typeLabels[$t->type] ?? $t->type) . ' (' . $t->scheduled_at->format('H:i') . ')';
        @endphp
        <option value="{{ $t->id }}" {{ $t->id === $selected->id ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>

    <button type="submit"
            class="px-5 py-2 rounded-lg text-white text-sm font-medium flex-shrink-0"
            style="background:#1a9e5c">
        {{ __('Ruaj prezencën') }}
    </button>
</div>

{{-- Stat cards --}}
<div class="grid grid-cols-3 gap-3 mb-5">
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #1a9e5c">
        <div class="text-2xl font-bold" style="color:#1a9e5c" x-text="prezent"></div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('PREZENT') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #f5a623">
        <div class="text-2xl font-bold" style="color:#f5a623" x-text="mungues"></div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('MUNGUES') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #185fa5">
        <div class="text-2xl font-bold" style="color:#9b9b9b" x-text="paStatus"></div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('PA STATUS') }}</div>
    </div>
</div>

{{-- Lista lojtarëve --}}
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <div class="px-5 py-3 border-b flex items-center justify-between" style="border-color:#f0f0f0">
        <span class="text-sm font-medium" style="color:#1a1a1a">{{ __('Lista e lojtarëve') }}</span>
        <div class="flex gap-2">
            <button type="button" @click="setAll('present')"
                    class="text-xs px-3 py-1.5 rounded-lg font-medium border"
                    style="border-color:#1a9e5c;color:#1a9e5c;background:#fff">
                {{ __('Të gjithë prezent') }}
            </button>
            <button type="button" @click="setAll('unconfirmed')"
                    class="text-xs px-3 py-1.5 rounded-lg font-medium border"
                    style="border-color:#e5e5e5;color:#6b6b6b;background:#fff">
                {{ __('Pastro të gjitha') }}
            </button>
        </div>
    </div>

    @foreach($selected->attendances->sortBy('player.jersey_number') as $att)
    @php
        $posColors = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'];
        $posColor  = $posColors[$att->player->position] ?? '#6b6b6b';
    @endphp
    <div class="flex items-center justify-between px-5 py-3 border-b last:border-0"
         style="border-color:#f5f5f5">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                 style="background:{{ $posColor }}">
                {{ strtoupper(substr($att->player->user->name, 0, 2)) }}
            </div>
            <div>
                <div class="text-sm font-medium" style="color:#1a1a1a">{{ $att->player->user->name }}</div>
                <div class="text-xs" style="color:#9b9b9b">
                    {{ $att->player->position }} · Nr.{{ $att->player->jersey_number }}
                </div>
            </div>
        </div>
        <div class="flex gap-2 items-center">
            <input type="hidden" :name="`attendance[{{ $att->player_id }}][status]`" :value="statuses[{{ $att->player_id }}]">
            <button type="button"
                    @click="statuses[{{ $att->player_id }}] = 'present'"
                    :style="statuses[{{ $att->player_id }}] === 'present'
                        ? 'background:#1a9e5c;color:#fff;border-color:#1a9e5c'
                        : 'background:#fff;color:#1a1a1a;border-color:#e5e5e5'"
                    class="text-xs px-4 py-1.5 rounded-lg font-medium border transition-colors">
                {{ __('Prezent') }}
            </button>
            <button type="button"
                    @click="statuses[{{ $att->player_id }}] = 'absent'"
                    :style="statuses[{{ $att->player_id }}] === 'absent'
                        ? 'background:#e24b4a;color:#fff;border-color:#e24b4a'
                        : 'background:#fff;color:#1a1a1a;border-color:#e5e5e5'"
                    class="text-xs px-4 py-1.5 rounded-lg font-medium border transition-colors">
                {{ __('Mungues') }}
            </button>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4 flex justify-end">
    <button type="submit" class="px-6 py-2.5 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
        {{ __('Ruaj prezencën') }}
    </button>
</div>

</form>
</div>{{-- end x-data --}}

@else
<div class="bg-white rounded-xl p-10 shadow-sm text-center" style="border:1.5px solid #1a9e5c;color:#9b9b9b">
    <div class="text-3xl mb-2">📋</div>
    <p class="text-sm">{{ __('Zgjidh një stërvitje nga lista.') }}</p>
</div>
@endif

@endif

@endsection
