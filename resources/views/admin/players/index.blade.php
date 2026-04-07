@extends('layouts.admin')
@section('title', 'Lojtarët')
@section('module-label', 'Lojtarët')

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

@php
$posPills    = ['PO'=>'pill-gr','MB'=>'pill-g','ML'=>'pill-b','SU'=>'pill-y'];
$healthLabels= ['active'=>'Aktiv','injured'=>'Lënduar','rehabilitation'=>'Rehabilitim','suspended'=>'Pezulluar'];
$healthPills = ['active'=>'pill-g','injured'=>'pill-r','rehabilitation'=>'pill-y','suspended'=>'pill-r'];
@endphp

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Lista e lojtarëve</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $stats['total'] }} lojtarë gjithsej</div>
    </div>
    <a href="{{ route('admin.players.create') }}" class="btn">+ Regjistro lojtar</a>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card">
        <div class="stat-label">Gjithsej</div>
        <div class="stat-val">{{ $stats['total'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">të gjitha ekipet</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Aktivë</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['active'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">gati për lojë</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Lënduar</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['injured'] }}</div>
        <div class="stat-sub" style="color:#e24b4a;">+ {{ $stats['rehabilitation'] }} rehab</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pezulluar</div>
        <div class="stat-val" style="color:#f5a623;">{{ $stats['suspended'] }}</div>
        <div class="stat-sub" style="color:#f5a623;">nga loja</div>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <span class="card-title">Të gjithë lojtarët</span>
        <a href="#" class="btn-o" onclick="window.print()">Eksporto listën</a>
    </div>
    <form method="GET" action="{{ route('admin.players.index') }}"
          style="padding:10px 14px;border-bottom:1px solid #f0f0f0;display:flex;gap:8px;flex-wrap:wrap;">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Kërko emër..." class="input" style="flex:1;min-width:150px;">
        <select name="team_id" class="select" onchange="this.form.submit()">
            <option value="">Të gjitha ekipet</option>
            @foreach($teams as $t)
            <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
            @endforeach
        </select>
        <select name="position" class="select" onchange="this.form.submit()">
            <option value="">Të gjitha pozicionet</option>
            @foreach(['PO','MB','ML','SU'] as $pos)
            <option value="{{ $pos }}" {{ request('position')===$pos?'selected':'' }}>{{ $pos }}</option>
            @endforeach
        </select>
        <select name="health_status" class="select" onchange="this.form.submit()">
            <option value="">Të gjitha statuset</option>
            @foreach($healthLabels as $val=>$lbl)
            <option value="{{ $val }}" {{ request('health_status')===$val?'selected':'' }}>{{ $lbl }}</option>
            @endforeach
        </select>
        @if(request()->hasAny(['search','team_id','position','health_status']))
        <a href="{{ route('admin.players.index') }}" class="btn-o">Pastro</a>
        @endif
    </form>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;width:32px;"></th>
                <th>Nr.</th><th>Emri</th><th>Pozicioni</th><th>Ekipi</th>
                <th>Statusi</th><th>Kontr. skadon</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @forelse($players as $p)
                <tr>
                    <td style="padding-left:14px;">
                        <div class="av-sm" style="background:#f0f0f0;color:#6b6b6b;font-size:10px;">
                            {{ strtoupper(substr($p->user->name,0,2)) }}
                        </div>
                    </td>
                    <td style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ $p->jersey_number ?? '—' }}</td>
                    <td class="name">{{ $p->user->name }}</td>
                    <td><span class="pill {{ $posPills[$p->position] ?? 'pill-gr' }}">{{ $p->position }}</span></td>
                    <td style="font-size:11px;">{{ $p->team?->name ?? '—' }}</td>
                    <td><span class="pill {{ $healthPills[$p->health_status] ?? 'pill-gr' }}">{{ $healthLabels[$p->health_status] ?? '—' }}</span></td>
                    <td style="font-size:11px;color:{{ $p->contract_end?->isPast() ? '#e24b4a' : '#6b6b6b' }};">
                        {{ $p->contract_end?->format('d/m/Y') ?? '—' }}
                    </td>
                    <td style="padding-right:14px;">
                        <div style="display:flex;gap:5px;justify-content:flex-end;">
                            <a href="{{ route('admin.players.show', $p) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Shiko</a>
                            <a href="{{ route('admin.players.edit', $p) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Edito</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                    Nuk u gjet asnjë lojtar.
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
