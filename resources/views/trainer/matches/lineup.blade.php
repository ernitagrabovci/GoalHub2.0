@extends('layouts.trainer')
@section('title', __('Formacioni'))

@push('styles')
<style>
.player-row{display:flex;align-items:center;gap:10px;padding:8px 12px;border-radius:8px;border:1px solid #f0f0f0;background:#fff;margin-bottom:6px;transition:border-color .15s;}
.player-row:hover{border-color:#d1d5db;}
.player-row.is-starter{border-color:#1a9e5c;background:#f0fdf4;}
.player-row.is-substitute{border-color:#185fa5;background:#eff6ff;}
.player-row.is-out{border-color:#e5e7eb;background:#f9fafb;}
.type-select{padding:5px 8px;border-radius:6px;border:1px solid #e5e7eb;font-size:12px;color:#1a1a1a;background:#fff;cursor:pointer;outline:none;}
.pos-select{padding:5px 8px;border-radius:6px;border:1px solid #e5e7eb;font-size:12px;color:#1a1a1a;background:#fff;cursor:pointer;outline:none;width:110px;}
.counter{font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;}
</style>
@endpush

@section('content')
@php
    $allPositions = \App\Models\Position::orderBy('id')->get();
    $positions = $allPositions->pluck('name', 'code')->all();
    $posColors = array_merge(config('positions.colors'), $allPositions->whereNotNull('color')->pluck('color', 'code')->all());
    $starters  = $lineup->where('type','starter');
    $subs      = $lineup->where('type','substitute');
@endphp

<div class="mb-5 flex items-center gap-3">
    <a href="{{ route('trainer.matches.show', $match) }}" class="btn-back" style="margin-bottom:12px;">← {{ __('Kthehu') }}</a>
    <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Formacioni') }} — vs {{ $match->opponent }}</h1>
    <span class="text-sm" style="color:#9b9b9b">{{ $match->scheduled_at->format('d M Y, H:i') }}</span>
</div>

@if(session('error'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#fef2f2;color:#dc2626">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('trainer.matches.lineup.save', $match) }}" id="lineup-form">
@csrf

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
    {{-- Statistika --}}
    <div style="background:#fff;border:1.5px solid #1a9e5c;border-radius:10px;padding:14px;">
        <div class="text-xs font-semibold uppercase mb-3" style="color:#6b7280;">{{ __('Përmbledhje') }}</div>
        <div class="flex justify-between items-center mb-2">
            <span class="text-sm" style="color:#1a1a1a;">{{ __('Startuesit') }}</span>
            <span id="cnt-starter" class="counter" style="background:#f0fdf4;color:#1a9e5c;">0 / 11</span>
        </div>
        <div class="flex justify-between items-center mb-2">
            <span class="text-sm" style="color:#1a1a1a;">{{ __('Rezervat') }}</span>
            <span id="cnt-sub" class="counter" style="background:#eff6ff;color:#185fa5;">0</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm" style="color:#1a1a1a;">{{ __('Jashtë') }}</span>
            <span id="cnt-out" class="counter" style="background:#f3f4f6;color:#6b7280;">0</span>
        </div>
        <div class="mt-4 pt-4" style="border-top:1px solid #f0f0f0;">
            <button type="submit" class="btn w-full justify-center">
                {{ __('Publiko formacionin') }}
            </button>
        </div>
    </div>

    {{-- Legjenda --}}
    <div class="lg:col-span-2" style="background:#fff;border:1px solid #f0f0f0;border-radius:10px;padding:14px;">
        <div class="text-xs font-semibold uppercase mb-3" style="color:#6b7280;">{{ __('Udhëzim') }}</div>
        <div class="grid grid-cols-2 gap-2 text-xs" style="color:#6b7280;">
            <div>— {{ __('Zgjedh') }} <strong>{{ __('Startues') }}</strong> {{ __('për 11 lojtarët kryesorë') }}</div>
            <div>— {{ __('Zgjedh') }} <strong>{{ __('Rezervë') }}</strong> {{ __('për lojtarët e bankës') }}</div>
            <div>— {{ __('Zgjedh') }} <strong>{{ __('Jashtë') }}</strong> {{ __('për lojtar të pa thirrur') }}</div>
            <div>— {{ __('Kliko') }} <strong>{{ __('Publiko') }}</strong> {{ __('për t\'i njoftuar lojtarët') }}</div>
        </div>
    </div>
</div>

{{-- Lista e lojtarëve --}}
<div style="background:#fff;border:1.5px solid #1a9e5c;border-radius:10px;padding:16px;">
    <div class="text-xs font-semibold uppercase mb-4" style="color:#6b7280;">{{ __('Lojtarët e ekipit') }} ({{ $players->count() }})</div>

    @forelse($players as $player)
    @php
        $existing    = $lineup[$player->id] ?? null;
        $currentType = $existing?->type ?? 'out';
        $currentPos  = $existing?->position ?? '';
    @endphp
    <div class="player-row {{ $currentType === 'starter' ? 'is-starter' : ($currentType === 'substitute' ? 'is-substitute' : 'is-out') }}" id="row-{{ $player->id }}">
        {{-- Jersey + Name --}}
        <div style="width:28px;height:28px;border-radius:50%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#6b7280;flex-shrink:0;">
            {{ $player->jersey_number }}
        </div>
        <div style="flex:1;min-width:0;">
            <div class="font-medium text-sm" style="color:#1a1a1a;">{{ $player->user->name }}</div>
            @if($player->position)
            <div class="text-xs" style="color:{{ $posColors[$player->position] ?? '#6b7280' }};">{{ $positions[$player->position] ?? $player->position }}</div>
            @endif
        </div>

        {{-- Tipi --}}
        <select name="lineup[{{ $player->id }}][type]"
                class="type-select"
                onchange="onTypeChange({{ $player->id }}, this.value)">
            <option value="out"       {{ $currentType === 'out'       ? 'selected' : '' }}>{{ __('Jashtë') }}</option>
            <option value="starter"   {{ $currentType === 'starter'   ? 'selected' : '' }}>{{ __('Startues') }}</option>
            <option value="substitute"{{ $currentType === 'substitute'? 'selected' : '' }}>{{ __('Rezervë') }}</option>
        </select>

        {{-- Pozicioni --}}
        <select name="lineup[{{ $player->id }}][position]"
                class="pos-select pos-sel-{{ $player->id }}"
                {{ in_array($currentType, ['starter','substitute']) ? '' : 'disabled' }}>
            <option value="">{{ __('Pozicioni') }}</option>
            @foreach($positions as $code => $label)
            <option value="{{ $code }}" {{ $currentPos === $code ? 'selected' : '' }}>{{ $code }} — {{ $label }}</option>
            @endforeach
        </select>
    </div>
    @empty
    <p class="text-sm text-center py-6" style="color:#9b9b9b;">{{ __('Nuk ka lojtarë në ekip.') }}</p>
    @endforelse
</div>

</form>
@endsection

@push('scripts')
<script>
function onTypeChange(playerId, val) {
    var row    = document.getElementById('row-' + playerId);
    var posSel = document.querySelector('.pos-sel-' + playerId);

    row.classList.remove('is-starter', 'is-substitute', 'is-out');
    if (val === 'starter')    { row.classList.add('is-starter');    posSel.disabled = false; }
    else if (val === 'substitute') { row.classList.add('is-substitute'); posSel.disabled = false; }
    else                      { row.classList.add('is-out'); posSel.disabled = true; posSel.value = ''; }

    updateCounters();
}

function updateCounters() {
    var cntS = 0, cntSub = 0, cntOut = 0;
    document.querySelectorAll('.type-select').forEach(function(sel) {
        if (sel.value === 'starter')    cntS++;
        else if (sel.value === 'substitute') cntSub++;
        else cntOut++;
    });
    var starter = document.getElementById('cnt-starter');
    starter.textContent = cntS + ' / 11';
    starter.style.background = cntS > 11 ? '#fef2f2' : '#f0fdf4';
    starter.style.color      = cntS > 11 ? '#dc2626' : '#1a9e5c';
    document.getElementById('cnt-sub').textContent = cntSub;
    document.getElementById('cnt-out').textContent = cntOut;
}

document.getElementById('lineup-form').addEventListener('submit', function(e) {
    var cntS = 0;
    document.querySelectorAll('.type-select').forEach(function(s){ if(s.value==='starter') cntS++; });
    if (cntS > 11) { e.preventDefault(); alert('{{ __("Maksimumi 11 startues!") }}'); }
});

updateCounters();
</script>
@endpush
