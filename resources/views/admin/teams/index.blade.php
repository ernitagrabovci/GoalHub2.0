@extends('layouts.admin')
@section('title', __('Ekipet'))
@section('module-label', __('Ekipet'))

@section('sidebar-nav')
<div class="shead">{{ __('Nënmodulet') }}</div>
<a href="{{ route('admin.teams.index') }}"
   class="sitem {{ request()->routeIs('admin.teams.index') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4 5.5h5M4 7.5h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Lista e ekipeve') }}
</a>
<a href="{{ route('admin.teams.create') }}"
   class="sitem {{ request()->routeIs('admin.teams.create') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1" width="11" height="11" rx="2" stroke="currentColor" stroke-width="1.2"/><path d="M6.5 4v5M4 6.5h5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Krijo ekip të ri') }}
</a>
<a href="{{ request()->routeIs('admin.teams.show','admin.teams.edit') && isset($currentTeam) ? route('admin.teams.show',$currentTeam) : route('admin.teams.index') }}"
   class="sitem {{ request()->routeIs('admin.teams.show','admin.teams.edit') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="4" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M1.5 11.5c0-2.5 2.2-4.5 5-4.5s5 2 5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Menaxhimi i ekipit') }}
</a>
<a href="{{ route('admin.teams.transfers') }}"
   class="sitem {{ request()->routeIs('admin.teams.transfers') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 4.5h9M8 2l3 2.5-3 2.5M11 8.5H2M5 6l-3 2.5 3 2.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    {{ __('Transferimet') }}
</a>
<a href="{{ route('admin.teams.statistics') }}"
   class="sitem {{ request()->routeIs('admin.teams.statistics') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 11V7M5 11V4M8 11V6M11 11V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Statistikat') }}
</a>
@endsection

@section('content')

{{-- Page header --}}
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Lista e ekipeve') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">
            @php $club = \App\Models\Club::first(); @endphp
            {{ $club?->name ?? __('FC Prishtina') }} — {{ __('Sezoni') }} {{ $stats['season'] }}
        </div>
    </div>
    <a href="{{ route('admin.teams.create') }}" class="btn">{{ __('+ Ekip i ri') }}</a>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- 4 Stat cards --}}
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Ekipet gjithsej') }}</div>
        <div class="stat-val">{{ $stats['total_teams'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('kategori aktive') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Lojtarët total') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['total_players'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">{{ __('të gjitha ekipet') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #534ab7;">
        <div class="stat-label">{{ __('Trajnerët') }}</div>
        <div class="stat-val" style="color:#185fa5;">{{ $stats['total_trainers'] }}</div>
        <div class="stat-sub" style="color:#185fa5;">{{ __('staf teknik') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #f5a623;">
        <div class="stat-label">{{ __('Sezoni') }}</div>
        <div class="stat-val" style="font-size:15px;">{{ $stats['season'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">{{ __('Aktiv') }}</div>
    </div>
</div>

{{-- Team cards grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px;">
    @forelse($teams as $team)
    @php $color = $team->color_hex ?: '#1a9e5c'; @endphp
    <div style="background:#fff;border:1.5px solid {{ $color }};border-left:4px solid {{ $color }};border-radius:10px;padding:14px;transition:box-shadow .15s;"
         onmouseover="this.style.boxShadow='0 4px 12px {{ $color }}33'" onmouseout="this.style.boxShadow='none'">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
            <div style="width:38px;height:38px;border-radius:9px;background:{{ $color }}22;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:500;color:{{ $color }};border:1px solid {{ $color }}44;flex-shrink:0;">
                {{ strtoupper(substr($team->name,0,3)) }}
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:500;color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $team->name }}</div>
                <div style="font-size:10px;color:#9a9a9a;">{{ $team->season }}</div>
            </div>
            <span class="pill pill-g" style="flex-shrink:0;">{{ __('Aktiv') }}</span>
        </div>
        <div style="border-top:1px solid #f5f5f5;padding-top:8px;display:flex;flex-direction:column;gap:4px;">
            <div style="display:flex;justify-content:space-between;font-size:11px;">
                <span style="color:#9a9a9a;">{{ __('Trajneri') }}</span>
                <span style="color:#1a1a1a;font-weight:500;">{{ $team->trainer?->name ?? '—' }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:11px;">
                <span style="color:#9a9a9a;">{{ __('Lojtarët') }}</span>
                <span style="color:#1a1a1a;font-weight:500;">{{ $team->players->count() }}</span>
            </div>
        </div>
        <div style="margin-top:10px;display:flex;gap:6px;">
            <a href="{{ route('admin.teams.edit', $team) }}"
               style="flex:1;text-align:center;font-size:11px;padding:4px 8px;border-radius:6px;border:1px solid #d0d0d0;background:#e8e8e8;color:#374151;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;transition:all .15s;"
               onmouseover="this.style.background='#e8f7f0';this.style.borderColor='#1a9e5c';this.style.color='#1a9e5c'"
               onmouseout="this.style.background='#e8e8e8';this.style.borderColor='#d0d0d0';this.style.color='#374151'">{{ __('Edito') }}</a>
            <a href="{{ route('admin.teams.show', $team) }}"
               style="flex:1;text-align:center;font-size:11px;padding:4px 8px;border-radius:6px;border:1px solid #d0d0d0;background:#e8e8e8;color:#374151;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;transition:all .15s;"
               onmouseover="this.style.background='#e8f7f0';this.style.borderColor='#1a9e5c';this.style.color='#1a9e5c'"
               onmouseout="this.style.background='#e8e8e8';this.style.borderColor='#d0d0d0';this.style.color='#374151'">{{ __('Shiko ekipin') }}</a>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:40px;color:#9a9a9a;font-size:13px;">
        {{ __('Nuk ka ekipe.') }} <a href="{{ route('admin.teams.create') }}" style="color:#1a9e5c;">{{ __('Shto ekipin e parë') }} →</a>
    </div>
    @endforelse
</div>

@endsection
