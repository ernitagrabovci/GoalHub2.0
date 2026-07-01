@extends('layouts.trainer')
@section('title', 'Stërvitja — ' . $training->scheduled_at->format('d M Y'))
@section('content')

@php
    $posColors    = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'];
    $statusColors = ['present'=>'#1a9e5c','absent'=>'#e24b4a','unconfirmed'=>'#9b9b9b'];
    $statusLabels = ['present'=>__('Prezent'),'absent'=>__('Mungues'),'unconfirmed'=>__('Pa status')];
    $typeLabels   = ['tactical'=>__('Taktikë'),'physical'=>__('Fizike'),'recovery'=>__('Rikuperim'),'regular'=>__('Rregullt')];
    $finalized    = $training->attendance_finalized;
    $presentCount = $training->attendances->where('status','present')->count();
    $absentCount  = $training->attendances->where('status','absent')->count();
    $total        = $training->attendances->count();
    $isEdit       = request()->has('edit') && $finalized;
@endphp

{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <a href="{{ route('trainer.trainings.index') }}" class="btn-back" style="margin-bottom:12px;">{{ __('← Kthehu te lista') }}</a>
        <h1 class="text-xl font-bold mt-1" style="color:#1a1a1a">
            {{ __('Stërvitja') }} — {{ $training->scheduled_at->format('d M Y') }}
        </h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">
            {{ $training->scheduled_at->format('H:i') }}
            @if($training->field) · {{ $training->field }} @endif
            · {{ $typeLabels[$training->type] ?? $training->type }}
        </p>
    </div>
    @if(auth()->user()->role !== 'assistant_trainer')
    <div class="flex items-center gap-2">
        <a href="{{ route('trainer.trainings.edit', $training) }}"
           class="text-xs px-4 py-2 rounded-lg font-medium border"
           style="border-color:#1a9e5c;color:#1a9e5c;background:#fff">
            ✎ Edito stërvitjen
        </a>
        @if(!$finalized)
        <form method="POST" action="{{ route('trainer.trainings.destroy', $training) }}"
              onsubmit="return confirm('Je i sigurt që dëshiron ta fshish këtë stërvitje?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="text-xs px-4 py-2 rounded-lg font-medium border"
                    style="border-color:#e24b4a;color:#e24b4a;background:#fff">
                🗑 Fshi
            </button>
        </form>
        @endif
    </div>
    @endif
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

{{-- Info card --}}
<div class="bg-white rounded-xl p-5 shadow-sm mb-5" style="border:1.5px solid #1a9e5c">
    <div class="grid grid-cols-2 gap-x-8 gap-y-3 text-sm">
        <div class="flex justify-between">
            <span style="color:#9b9b9b">Lloji</span>
            <span class="font-medium" style="color:#1a1a1a">{{ $typeLabels[$training->type] ?? $training->type }}</span>
        </div>
        <div class="flex justify-between">
            <span style="color:#9b9b9b">Data</span>
            <span style="color:#1a1a1a">{{ $training->scheduled_at->format('d M Y, H:i') }}</span>
        </div>
        <div class="flex justify-between">
            <span style="color:#9b9b9b">Kohëzgjatja</span>
            <span style="color:#1a1a1a">{{ $training->duration_minutes }} min</span>
        </div>
        <div class="flex justify-between">
            <span style="color:#9b9b9b">Fusha</span>
            <span style="color:#1a1a1a">{{ $training->field ?? '—' }}</span>
        </div>
    </div>
    @if($training->notes)
    <div class="mt-3 pt-3 border-t text-sm" style="border-color:#f0f0f0">
        <span style="color:#9b9b9b">Shënime: </span>
        <span style="color:#1a1a1a">{{ $training->notes }}</span>
    </div>
    @endif
</div>

{{-- ══════════════════ PREZENCA ══════════════════ --}}

@if(!$finalized && now()->gte($training->scheduled_at))
{{-- Regjistrim i parë --}}
<div class="flex items-center justify-between mb-2">
    <h2 class="text-sm font-semibold tracking-wide" style="color:#1a1a1a">PREZENCA NË STËRVITJE</h2>
    <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#fff8e6;color:#f5a623">
        Nuk është regjistruar
    </span>
</div>

<form method="POST" action="{{ route('trainer.trainings.attendance.save', $training) }}"
      x-data="{
          statuses: {
              @foreach($training->attendances as $att)
              {{ $att->player_id }}: '{{ $att->status }}',
              @endforeach
          }
      }">
@csrf
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <div class="px-5 py-3 border-b flex items-center justify-between" style="border-color:#f0f0f0">
        <span class="text-sm" style="color:#9b9b9b">{{ $total }} lojtarë</span>
        <button type="submit" class="text-xs px-4 py-1.5 rounded-lg font-medium text-white" style="background:#1a9e5c">
            Ruaj Prezencën
        </button>
    </div>
    @foreach($training->attendances->sortBy('player.jersey_number') as $att)
    @php $posColor = $posColors[$att->player->position] ?? '#6b6b6b'; @endphp
    <div class="flex items-center justify-between px-5 py-3 border-b last:border-0" style="border-color:#f5f5f5">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                 style="background:{{ $posColor }}">
                {{ strtoupper(substr($att->player->user->name, 0, 2)) }}
            </div>
            <div>
                <div class="text-sm font-medium" style="color:#1a1a1a">{{ $att->player->user->name }}</div>
                <div class="text-xs" style="color:#9b9b9b">{{ $att->player->position }} · Nr.{{ $att->player->jersey_number }}</div>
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
                Prezent
            </button>
            <button type="button"
                    @click="statuses[{{ $att->player_id }}] = 'absent'"
                    :style="statuses[{{ $att->player_id }}] === 'absent'
                        ? 'background:#e24b4a;color:#fff;border-color:#e24b4a'
                        : 'background:#fff;color:#1a1a1a;border-color:#e5e5e5'"
                    class="text-xs px-4 py-1.5 rounded-lg font-medium border transition-colors">
                Mungues
            </button>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-4 flex justify-end">
    <button type="submit" class="px-6 py-2.5 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
        Ruaj Prezencën
    </button>
</div>
</form>

@elseif(!$finalized && now()->lt($training->scheduled_at))
{{-- Stërvitja nuk ka filluar ende --}}
@php
    $reportedAbsences = $training->attendances->where('status', 'absent')->filter(fn($a) => $a->reason);
@endphp

{{-- Mungesat e lajmëruara --}}
@if($reportedAbsences->count())
<div class="mb-4">
    <div class="flex items-center justify-between mb-2">
        <h2 class="text-sm font-semibold tracking-wide" style="color:#1a1a1a">MUNGESAT E LAJMËRUARA</h2>
        <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#fff7ed;color:#ea580c;">
            {{ $reportedAbsences->count() }} lojtar
        </span>
    </div>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
        @foreach($reportedAbsences->sortBy('player.jersey_number') as $att)
        @php $posColor = $posColors[$att->player->position] ?? '#6b6b6b'; @endphp
        <div class="px-5 py-3 border-b last:border-0" style="border-color:#f5f5f5">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                     style="background:{{ $posColor }}">
                    {{ strtoupper(substr($att->player->user->name, 0, 2)) }}
                </div>
                <div class="flex-1">
                    <div class="text-sm font-medium" style="color:#1a1a1a">{{ $att->player->user->name }}</div>
                    <div class="text-xs mt-0.5" style="color:#9b9b9b">{{ $att->player->position }} · Nr.{{ $att->player->jersey_number }}</div>
                </div>
            </div>
            <div class="mt-1.5 ml-11 text-xs px-3 py-1.5 rounded-lg" style="background:#fff7ed;color:#9a3412;">
                {{ $att->reason }}
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="flex items-center justify-between mb-2">
    <h2 class="text-sm font-semibold tracking-wide" style="color:#1a1a1a">PREZENCA NË STËRVITJE</h2>
    <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#f0f0f0;color:#9b9b9b">
        Nuk ka filluar
    </span>
</div>
<div class="bg-white rounded-xl p-5 shadow-sm text-center" style="border:1.5px solid #1a9e5c">
    <p class="text-sm" style="color:#9b9b9b">
        Prezenca mund të regjistrohet nga ora
        <span class="font-semibold" style="color:#1a1a1a">{{ $training->scheduled_at->format('H:i') }}</span>
        në datën
        <span class="font-semibold" style="color:#1a1a1a">{{ $training->scheduled_at->format('d M Y') }}</span>.
    </p>
</div>

@elseif($isEdit)
{{-- Edit mode --}}
<div class="flex items-center justify-between mb-2">
    <h2 class="text-sm font-semibold tracking-wide" style="color:#1a1a1a">PREZENCA NË STËRVITJE</h2>
    <a href="{{ route('trainer.trainings.show', $training) }}"
       class="text-xs px-3 py-1 rounded-lg border" style="border-color:#e5e5e5;color:#6b6b6b">
        Anulo
    </a>
</div>

<form method="POST" action="{{ route('trainer.trainings.attendance.update', $training) }}"
      x-data="{
          statuses: {
              @foreach($training->attendances as $att)
              {{ $att->player_id }}: '{{ $att->status }}',
              @endforeach
          }
      }">
@csrf
@method('PUT')
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <div class="px-5 py-3 border-b flex items-center justify-between" style="border-color:#f0f0f0">
        <span class="text-sm" style="color:#9b9b9b">{{ $total }} lojtarë</span>
        <button type="submit" class="text-xs px-4 py-1.5 rounded-lg font-medium text-white" style="background:#1a9e5c">
            Ruaj ndryshimet
        </button>
    </div>
    @foreach($training->attendances->sortBy('player.jersey_number') as $att)
    @php $posColor = $posColors[$att->player->position] ?? '#6b6b6b'; @endphp
    <div class="flex items-center justify-between px-5 py-3 border-b last:border-0" style="border-color:#f5f5f5">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                 style="background:{{ $posColor }}">
                {{ strtoupper(substr($att->player->user->name, 0, 2)) }}
            </div>
            <div>
                <div class="text-sm font-medium" style="color:#1a1a1a">{{ $att->player->user->name }}</div>
                <div class="text-xs" style="color:#9b9b9b">{{ $att->player->position }} · Nr.{{ $att->player->jersey_number }}</div>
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
                Prezent
            </button>
            <button type="button"
                    @click="statuses[{{ $att->player_id }}] = 'absent'"
                    :style="statuses[{{ $att->player_id }}] === 'absent'
                        ? 'background:#e24b4a;color:#fff;border-color:#e24b4a'
                        : 'background:#fff;color:#1a1a1a;border-color:#e5e5e5'"
                    class="text-xs px-4 py-1.5 rounded-lg font-medium border transition-colors">
                Mungues
            </button>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-4 flex justify-end">
    <button type="submit" class="px-6 py-2.5 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
        Ruaj ndryshimet
    </button>
</div>
</form>

@else
{{-- Read-only (finalized) --}}
<div class="flex items-center justify-between mb-2">
    <h2 class="text-sm font-semibold tracking-wide" style="color:#1a1a1a">PREZENCA NË STËRVITJE</h2>
    <div class="flex items-center gap-3">
        <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#e8f7f0;color:#1a9e5c">
            {{ $presentCount }}/{{ $total }} prezent
        </span>
        @if(auth()->user()->role !== 'assistant_trainer')
        <a href="{{ route('trainer.trainings.show', $training) }}?edit=1"
           class="text-xs px-3 py-1 rounded-lg border"
           style="border-color:#1a9e5c;color:#1a9e5c;background:#fff">
            ✎ Edito
        </a>
        @endif
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    @foreach($training->attendances->sortBy('player.jersey_number') as $att)
    @php $posColor = $posColors[$att->player->position] ?? '#6b6b6b'; @endphp
    <div class="flex items-center justify-between px-5 py-3 border-b last:border-0" style="border-color:#f5f5f5">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                 style="background:{{ $posColor }}">
                {{ strtoupper(substr($att->player->user->name, 0, 2)) }}
            </div>
            <div>
                <div class="text-sm font-medium" style="color:#1a1a1a">{{ $att->player->user->name }}</div>
                <div class="text-xs" style="color:#9b9b9b">{{ $att->player->position }} · Nr.{{ $att->player->jersey_number }}</div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-medium px-3 py-1.5 rounded-lg"
                  style="background:{{ ($statusColors[$att->status] ?? '#9b9b9b') }}18;color:{{ $statusColors[$att->status] ?? '#9b9b9b' }}">
                {{ $statusLabels[$att->status] ?? $att->status }}
            </span>
            @if(auth()->user()->role !== 'assistant_trainer' && $att->status === 'present')
            <a href="{{ route('trainer.team.rate', $att->player) }}?context_type=training&context_id={{ $training->id }}"
               class="text-xs px-3 py-1.5 rounded-lg font-medium border"
               style="border-color:#1a9e5c;color:#1a9e5c;background:#fff">
                ⭐ Vlerëso
            </a>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
