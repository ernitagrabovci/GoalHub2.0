@extends('layouts.trainer')
@section('title', __('Lista e Lojtarëve'))
@section('content')
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>

<style>
.filter-select {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    font-size: 13px;
    color: #1a1a1a;
    background: #fff;
    outline: none;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%236b6b6b' stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' fill='none'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    padding-right: 30px;
    cursor: pointer;
}
.filter-select:focus { border-color: #1a9e5c; box-shadow: 0 0 0 3px #1a9e5c18; }
.search-input {
    width: 100%;
    padding: 9px 12px 9px 36px;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    font-size: 13px;
    color: #1a1a1a;
    outline: none;
}
.search-input:focus { border-color: #1a9e5c; box-shadow: 0 0 0 3px #1a9e5c18; }
.search-wrap { position: relative; }
.search-wrap svg { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); pointer-events: none; }
</style>

{{-- Header --}}
<div class="mb-1">
    <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Lista e lojtarëve') }}</h1>
    <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ $team->name }} · {{ __(':count lojtarë', ['count' => $team->players->count()]) }} · {{ __('Sezoni 2024/25') }}</p>
</div>

{{-- Stat cards --}}
@php
    $totalPlayers    = $team->players->count();
    $activePlayers   = $team->players->where('health_status', 'active')->count();
    $injuredPlayers  = $team->players->where('health_status', 'injured')->count();
    $suspendedPlayers = $team->players->where('health_status', 'suspended')->count();
@endphp
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 my-5">
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #185fa5">
        <div class="text-2xl font-bold" style="color:#1a1a1a">{{ $totalPlayers }}</div>
        <div class="text-xs mt-1" style="color:#9b9b9b">{{ __('GJITHSEJ') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #1a9e5c">
        <div class="text-2xl font-bold" style="color:#1a9e5c">{{ $activePlayers }}</div>
        <div class="text-xs mt-1" style="color:#9b9b9b">{{ __('AKTIVË') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #e24b4a">
        <div class="text-2xl font-bold" style="color:#e24b4a">{{ $injuredPlayers }}</div>
        <div class="text-xs mt-1" style="color:#9b9b9b">{{ __('LËNDUAR') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #f5a623">
        <div class="text-2xl font-bold" style="color:#f5a623">{{ $suspendedPlayers }}</div>
        <div class="text-xs mt-1" style="color:#9b9b9b">{{ __('PEZULLUAR') }}</div>
    </div>
</div>

{{-- Filtrat --}}
<div class="bg-white rounded-xl p-4 shadow-sm mb-4 flex flex-col gap-3" style="border:1.5px solid #1a9e5c">
    <div class="search-wrap">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
            <circle cx="6" cy="6" r="4.5" stroke="#9b9b9b" stroke-width="1.3"/>
            <path d="M9.5 9.5l2.5 2.5" stroke="#9b9b9b" stroke-width="1.3" stroke-linecap="round"/>
        </svg>
        <input id="search-input" type="text" placeholder="{{ __('Kërko emër ose nr. fanelle...') }}"
               class="search-input">
    </div>

    <select id="filter-pos" class="filter-select">
        <option value="">{{ __('Të gjitha pozicionet') }}</option>
        <option value="PO">{{ __('Portier') }} (PO)</option>
        <option value="MB">{{ __('Mbrojtës') }} (MB)</option>
        <option value="ML">{{ __('Mesfushor') }} (ML)</option>
        <option value="SU">{{ __('Sulmues') }} (SU)</option>
    </select>

    <select id="filter-status" class="filter-select">
        <option value="">{{ __('Të gjitha statuset') }}</option>
        <option value="active">{{ __('Aktiv') }}</option>
        <option value="injured">{{ __('I Lënduar') }}</option>
        <option value="suspended">{{ __('I Pezulluar') }}</option>
        <option value="rehabilitation">{{ __('Rehabilitim') }}</option>
    </select>
</div>

{{-- Tabela --}}
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <div style="overflow-x:auto;">
    <table class="w-full text-sm" style="min-width:560px;">
        <thead>
            <tr style="background:#f8f8f8;border-bottom:2px solid #f0f0f0">
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('NR') }}</th>
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('EMRI') }}</th>
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('POZICIONI') }}</th>
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('PRANIA NË STËRVITJE') }}</th>
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('VLERËSIMI') }}</th>
                <th class="px-4 py-3 text-left font-medium text-xs" style="color:#9b9b9b">{{ __('STATUSI') }}</th>
            </tr>
        </thead>
        <tbody id="players-tbody">
        @foreach($team->players->sortBy('jersey_number') as $p)
        @php
            $avgRating    = $p->ratings->avg('average');
            $presentCount = $p->attendances->where('status','present')->count();
            $praniaRate   = $totalTrainings > 0 ? round(($presentCount / $totalTrainings) * 100) : 0;
            $posColors    = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'];
            $posColor     = $posColors[$p->position] ?? '#6b6b6b';
            $statusColors = ['active'=>'#1a9e5c','injured'=>'#e24b4a','rehabilitation'=>'#185fa5','suspended'=>'#f5a623'];
            $statusLabels = ['active'=>__('Aktiv'),'injured'=>__('Lënduar'),'rehabilitation'=>__('Rehabilitim'),'suspended'=>__('Pezulluar')];
            $praniaColor  = $praniaRate >= 75 ? '#1a9e5c' : ($praniaRate >= 50 ? '#f5a623' : '#e24b4a');
        @endphp
        <tr class="player-row"
            data-name="{{ strtolower($p->user->name) }}"
            data-jersey="{{ $p->jersey_number }}"
            data-position="{{ $p->position }}"
            data-status="{{ $p->health_status }}"
            onclick="window.location.href='{{ route('trainer.team.show', $p) }}'"
            style="border-bottom:1px solid #f5f5f5;cursor:pointer"
            onmouseover="this.style.background='#f9f9f9'"
            onmouseout="this.style.background=''"
            >

            {{-- NR --}}
            <td class="px-4 py-3">
                <span class="text-sm font-semibold" style="color:#9b9b9b">{{ $p->jersey_number }}</span>
            </td>

            {{-- EMRI --}}
            <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                    @if($p->user->avatar)
                    <img src="{{ Storage::url($p->user->avatar) }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                    @else
                    <div style="width:36px;height:36px;border-radius:50%;background:{{ $posColor }}22;color:{{ $posColor }};font-size:11px;font-weight:600;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        {{ strtoupper(substr($p->user->name, 0, 2)) }}
                    </div>
                    @endif
                    <span class="font-medium" style="color:#1a1a1a">{{ $p->user->name }}</span>
                </div>
            </td>

            {{-- POZICIONI --}}
            <td class="px-4 py-3">
                <span class="text-xs font-bold px-2 py-1 rounded-md"
                      style="background:{{ $posColor }}18;color:{{ $posColor }}">
                    {{ $p->position }}
                </span>
            </td>

            {{-- PRANI % --}}
            <td class="px-4 py-3" style="min-width:130px">
                <div class="flex items-center gap-2">
                    <div style="flex:1;height:6px;background:#f0f0f0;border-radius:4px;overflow:hidden">
                        <div style="width:{{ $praniaRate }}%;height:100%;background:{{ $praniaColor }};border-radius:4px"></div>
                    </div>
                    <span class="text-xs font-semibold" style="color:{{ $praniaColor }};min-width:32px">{{ $praniaRate }}%</span>
                </div>
            </td>

            {{-- VLERËSIMI --}}
            <td class="px-4 py-3">
                @if($avgRating)
                    <span class="font-bold text-sm" style="color:#1a9e5c">{{ number_format($avgRating, 1) }}</span>
                @else
                    <span style="color:#c0c0c0">—</span>
                @endif
            </td>

            {{-- STATUSI --}}
            <td class="px-4 py-3">
                <span class="text-xs font-medium px-2 py-1 rounded-full"
                      style="background:{{ ($statusColors[$p->health_status] ?? '#9a9a9a') }}18;color:{{ $statusColors[$p->health_status] ?? '#9a9a9a' }}">
                    {{ $statusLabels[$p->health_status] ?? $p->health_status }}
                </span>
            </td>

        </tr>
        @endforeach
        </tbody>
    </table>
    </div>

    <div id="no-results" style="display:none" class="text-center py-10">
        <div class="text-2xl mb-2">🔍</div>
        <p class="text-sm" style="color:#9b9b9b">{{ __('Nuk u gjet asnjë lojtar.') }}</p>
    </div>
</div>

<script>
let fSearch = '', fPos = '', fStatus = '';

function applyFilters() {
    let visible = 0;
    document.querySelectorAll('.player-row').forEach(row => {
        const ok = (!fSearch || row.dataset.name.includes(fSearch) || row.dataset.jersey.includes(fSearch))
                && (!fPos    || row.dataset.position === fPos)
                && (!fStatus || row.dataset.status   === fStatus);
        row.style.display = ok ? '' : 'none';
        if (ok) visible++;
    });
    document.getElementById('no-results').style.display = visible > 0 ? 'none' : 'block';
}

document.getElementById('search-input').addEventListener('input', function() {
    fSearch = this.value.toLowerCase().trim();
    applyFilters();
});
document.getElementById('filter-pos').addEventListener('change', function() {
    fPos = this.value;
    applyFilters();
});
document.getElementById('filter-status').addEventListener('change', function() {
    fStatus = this.value;
    applyFilters();
});
</script>

@endsection
