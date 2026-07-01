@extends('layouts.admin')
@section('title', __('Lojtarët'))
@section('module-label', __('Lojtarët'))

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

@php
$posPills    = ['PO'=>'pill-gr','MB'=>'pill-g','ML'=>'pill-b','SU'=>'pill-y'];
$posColors   = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'];
$healthLabels= ['active'=>__('Aktiv'),'injured'=>__('Lënduar'),'rehabilitation'=>__('Rehabilitim'),'suspended'=>__('Pezulluar')];
$healthPills = ['active'=>'pill-g','injured'=>'pill-r','rehabilitation'=>'pill-y','suspended'=>'pill-r'];
@endphp

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="margin-bottom:14px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Lista e lojtarëve') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $stats['total'] }} {{ __('lojtarë gjithsej') }}</div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Gjithsej') }}</div>
        <div class="stat-val">{{ $stats['total'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('të gjitha ekipet') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Aktivë') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['active'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">{{ __('gati për lojë') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #e24b4a;">
        <div class="stat-label">{{ __('Lënduar') }}</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['injured'] }}</div>
        <div class="stat-sub" style="color:#e24b4a;">+ {{ $stats['rehabilitation'] }} {{ __('rehab') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #f5a623;">
        <div class="stat-label">{{ __('Pezulluar') }}</div>
        <div class="stat-val" style="color:#f5a623;">{{ $stats['suspended'] }}</div>
        <div class="stat-sub" style="color:#f5a623;">{{ __('nga loja') }}</div>
    </div>
</div>

<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Të gjithë lojtarët') }}</span>
        <a href="#" class="btn-o" onclick="window.print()">{{ __('Eksporto listën') }}</a>
    </div>
    <form method="GET" action="{{ route('admin.players.index') }}"
          style="padding:10px 14px;border-bottom:1px solid #f0f0f0;display:flex;gap:8px;flex-wrap:wrap;">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="{{ __('Kërko emër...') }}" class="input" style="flex:1;min-width:150px;">
        <select name="team_id" class="select" onchange="this.form.submit()">
            <option value="">{{ __('Të gjitha ekipet') }}</option>
            @foreach($teams as $t)
            <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
            @endforeach
        </select>
        <select name="position" class="select" onchange="this.form.submit()">
            <option value="">{{ __('Të gjitha pozicionet') }}</option>
            @foreach($positions as $pos)
            <option value="{{ $pos }}" {{ request('position')===$pos?'selected':'' }}>{{ $pos }}</option>
            @endforeach
        </select>
        <select name="health_status" class="select" onchange="this.form.submit()">
            <option value="">{{ __('Të gjitha statuset') }}</option>
            @foreach($healthLabels as $val=>$lbl)
            <option value="{{ $val }}" {{ request('health_status')===$val?'selected':'' }}>{{ $lbl }}</option>
            @endforeach
        </select>
        <select name="account_status" class="select" onchange="this.form.submit()">
            <option value="">{{ __('Të gjitha llogaritë') }}</option>
            <option value="active"   {{ request('account_status')==='active'   ? 'selected' : '' }}>{{ __('Aktiv') }}</option>
            <option value="inactive" {{ request('account_status')==='inactive' ? 'selected' : '' }}>{{ __('Çaktivizuar') }}</option>
        </select>
        @if(request()->hasAny(['search','team_id','position','health_status','account_status']))
        <a href="{{ route('admin.players.index') }}" class="btn-o">{{ __('Pastro') }}</a>
        @endif
    </form>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Nr.') }}</th><th>{{ __('Emri') }}</th><th>{{ __('Pozicioni') }}</th><th>{{ __('Ekipi') }}</th>
                <th>{{ __('Statusi') }}</th><th>{{ __('Kontr. skadon') }}</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @forelse($players as $p)
                @php $pc = $posColors[$p->position] ?? '#6b6b6b'; @endphp
                <tr style="{{ !$p->user->is_active ? 'background:#fff5f5;' : '' }}">
                    <td style="padding-left:14px;font-size:12px;font-weight:600;color:#1a1a1a;">{{ $p->jersey_number ?? '—' }}</td>
                    <td class="name">
                        <div style="display:flex;align-items:center;gap:9px;">
                            @if($p->user->avatar)
                            <img src="{{ Storage::url($p->user->avatar) }}" style="width:30px;height:30px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                            @else
                            <div style="width:30px;height:30px;border-radius:50%;background:{{ $pc }}22;color:{{ $pc }};font-size:10px;font-weight:600;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                {{ strtoupper(substr($p->user->name,0,2)) }}
                            </div>
                            @endif
                            <div>
                                <span>{{ $p->user->name }}</span>
                                @if(!$p->user->is_active)
                                <span style="display:inline-block;margin-left:5px;font-size:9px;font-weight:600;padding:1px 6px;border-radius:10px;background:#fee2e2;color:#dc2626;">{{ __('Çaktivizuar') }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td><span class="pill {{ $posPills[$p->position] ?? 'pill-gr' }}">{{ $p->position }}</span></td>
                    <td style="font-size:11px;">{{ $p->team?->name ?? '—' }}</td>
                    <td><span class="pill {{ $healthPills[$p->health_status] ?? 'pill-gr' }}">{{ $healthLabels[$p->health_status] ?? '—' }}</span></td>
                    <td style="font-size:11px;color:{{ $p->contract_end?->isPast() ? '#e24b4a' : '#6b6b6b' }};">
                        {{ $p->contract_end?->format('d/m/Y') ?? '—' }}
                    </td>
                    <td style="padding-right:14px;">
                        <div style="display:flex;gap:5px;justify-content:flex-end;">
                            <a href="{{ route('admin.players.show', $p) . (request('team_id') ? '?team_id='.request('team_id') : '') }}" class="btn-o" style="font-size:11px;padding:3px 9px;">{{ __('Shiko') }}</a>
                            <a href="{{ route('admin.players.edit', $p) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">{{ __('Edito') }}</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                    {{ __('Nuk u gjet asnjë lojtar.') }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($players->hasPages())
    <div style="padding:10px 14px;border-top:1px solid #f0f0f0;">{{ $players->links() }}</div>
    @endif
</div>

@endsection
