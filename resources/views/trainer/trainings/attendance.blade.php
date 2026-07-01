@extends('layouts.trainer')
@section('title', 'Prezenca — ' . $training->scheduled_at->format('d M Y'))
@section('content')

@php
    $posColors    = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'];
    $statusColors = ['present'=>'#1a9e5c','absent'=>'#e24b4a','unconfirmed'=>'#9b9b9b'];
    $statusLabels = ['present'=>__('Prezent'),'absent'=>__('Mungues'),'unconfirmed'=>__('Pa status')];
    $presentCount = $training->attendances->where('status','present')->count();
    $absentCount  = $training->attendances->where('status','absent')->count();
    $total        = $training->attendances->count();
    $finalized    = $training->attendance_finalized;
    $editMode     = request('edit') && !$finalized === false && $finalized;
    $isEdit       = request()->has('edit') && $finalized;
@endphp

{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <a href="{{ route('trainer.trainings.show', $training) }}" class="btn-back" style="margin-bottom:12px;">← Kthehu te stërvitja</a>
        <h1 class="text-xl font-bold mt-1" style="color:#1a1a1a">
            Prezenca — {{ $training->scheduled_at->format('d M Y') }}
        </h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">
            {{ $training->scheduled_at->format('H:i') }}
            @if($training->field) · {{ $training->field }} @endif
            · {{ ucfirst($training->type) }}
        </p>
    </div>
    @if($finalized && auth()->user()->role !== 'assistant_trainer' && !$isEdit)
    <a href="{{ route('trainer.trainings.attendance', $training) }}?edit=1"
       class="text-xs px-4 py-2 rounded-lg font-medium border"
       style="border-color:#1a9e5c;color:#1a9e5c;background:#fff">
        ✎ Edito
    </a>
    @endif
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

{{-- Stat cards --}}
<div class="grid grid-cols-3 gap-3 mb-5">
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #1a9e5c">
        <div class="text-2xl font-bold" style="color:#1a9e5c">{{ $presentCount }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">PREZENT</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #e24b4a">
        <div class="text-2xl font-bold" style="color:#e24b4a">{{ $absentCount }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">MUNGUES</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #185fa5">
        <div class="text-2xl font-bold" style="color:#9b9b9b">{{ $total }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">GJITHSEJ</div>
    </div>
</div>

@if(!$finalized)
{{-- ══════════ MODALITETI I REGJISTRIMIT (hera e parë) ══════════ --}}
<form method="POST" action="{{ route('trainer.trainings.attendance.save', $training) }}"
      x-data="{
          statuses: {
              @foreach($training->attendances as $att)
              {{ $att->player_id }}: '{{ $att->status }}',
              @endforeach
          },
          get present() { return Object.values(this.statuses).filter(s => s === 'present').length },
          get absent()  { return Object.values(this.statuses).filter(s => s === 'absent').length },
      }">
@csrf
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <div class="px-5 py-3 border-b flex items-center justify-between" style="border-color:#f0f0f0">
        <span class="text-sm font-medium" style="color:#1a1a1a">Lista e lojtarëve</span>
        <button type="submit" class="text-xs px-4 py-1.5 rounded-lg font-medium text-white" style="background:#1a9e5c">
            Ruaj Prezencën
        </button>
    </div>

    @foreach($training->attendances->sortBy('player.jersey_number') as $att)
    @php $posColor = $posColors[$att->player->position] ?? '#6b6b6b'; @endphp
    <div class="px-5 py-3 border-b last:border-0" style="border-color:#f5f5f5">
        <div class="flex items-center justify-between">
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
        @if($att->reason && $att->status === 'absent')
        <div class="mt-1.5 ml-12 text-xs px-3 py-1.5 rounded-lg" style="background:#fff7ed;color:#9a3412;">
            Arsyeja: {{ $att->reason }}
        </div>
        @endif
    </div>
    @endforeach
</div>

<div class="mt-4 flex justify-end">
    <button type="submit" class="px-6 py-2.5 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
        Ruaj Prezencën
    </button>
</div>
</form>

@elseif($isEdit)
{{-- ══════════ MODALITETI I EDITIMIT ══════════ --}}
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
        <span class="text-sm font-medium" style="color:#1a1a1a">Lista e lojtarëve</span>
        <div class="flex gap-2">
            <a href="{{ route('trainer.trainings.attendance', $training) }}"
               class="text-xs px-3 py-1.5 rounded-lg font-medium border"
               style="border-color:#e5e5e5;color:#6b6b6b;background:#fff">
                Anulo
            </a>
            <button type="submit" class="text-xs px-4 py-1.5 rounded-lg font-medium text-white" style="background:#1a9e5c">
                Ruaj ndryshimet
            </button>
        </div>
    </div>

    @foreach($training->attendances->sortBy('player.jersey_number') as $att)
    @php $posColor = $posColors[$att->player->position] ?? '#6b6b6b'; @endphp
    <div class="px-5 py-3 border-b last:border-0" style="border-color:#f5f5f5">
        <div class="flex items-center justify-between">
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
        @if($att->reason && $att->status === 'absent')
        <div class="mt-1.5 ml-12 text-xs px-3 py-1.5 rounded-lg" style="background:#fff7ed;color:#9a3412;">
            Arsyeja: {{ $att->reason }}
        </div>
        @endif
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
{{-- ══════════ MODALITETI I LEXIMIT (e finalizuar) ══════════ --}}
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <div class="px-5 py-3 border-b" style="border-color:#f0f0f0">
        <span class="text-sm font-medium" style="color:#1a1a1a">Lista e lojtarëve</span>
    </div>

    @foreach($training->attendances->sortBy('player.jersey_number') as $att)
    @php $posColor = $posColors[$att->player->position] ?? '#6b6b6b'; @endphp
    <div class="px-5 py-3 border-b last:border-0" style="border-color:#f5f5f5">
        <div class="flex items-center justify-between">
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
            <span class="text-xs font-medium px-3 py-1.5 rounded-lg"
                  style="background:{{ ($statusColors[$att->status] ?? '#9b9b9b') }}18;color:{{ $statusColors[$att->status] ?? '#9b9b9b' }}">
                {{ $statusLabels[$att->status] ?? $att->status }}
            </span>
        </div>
        @if($att->reason && $att->status === 'absent')
        <div class="mt-1.5 ml-12 text-xs px-3 py-1.5 rounded-lg" style="background:#fff7ed;color:#9a3412;">
            Arsyeja: {{ $att->reason }}
        </div>
        @endif
    </div>
    @endforeach
</div>
@endif

@endsection
