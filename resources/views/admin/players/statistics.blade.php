@extends('layouts.admin')
@section('title', 'Statistikat e lojtarëve')
@section('module-label', 'Lojtarët')

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Statistikat e lojtarëve</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Performanca individuale e sezonit</div>
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
    <form method="GET" action="{{ route('admin.players.statistics') }}" style="display:flex;gap:8px;">
        <select name="team_id" class="select" onchange="this.form.submit()">
            <option value="">Të gjitha ekipet</option>
            @foreach($teams as $t)
            <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
            @endforeach
        </select>
    </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card">
        <div class="stat-label">Lojtarët</div>
        <div class="stat-val">{{ $players->count() }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">me statistika</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Gola total</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $players->sum(fn($p) => $p->ms->goals ?? 0) }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">sezoni aktual</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Asiste</div>
        <div class="stat-val" style="color:#185fa5;">{{ $players->sum(fn($p) => $p->ms->assists ?? 0) }}</div>
        <div class="stat-sub" style="color:#185fa5;">sezoni aktual</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Minuta</div>
        <div class="stat-val" style="color:#f5a623;font-size:16px;">{{ number_format($players->sum(fn($p) => $p->ms->minutes ?? 0)) }}</div>
        <div class="stat-sub" style="color:#f5a623;">luajtura</div>
    </div>
</div>

<div class="card">
    <div class="card-head"><span class="card-title">Statistikat individuale</span></div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;"></th>
                <th>Lojtari</th><th>Ekipi</th>
                <th>Nd</th><th>Min</th>
                <th style="color:#1a9e5c;">Gola</th>
                <th>Asiste</th>
                <th style="color:#f5a623;">KV</th>
                <th style="color:#e24b4a;">KK</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @forelse($players as $p)
                @php $ms = $p->ms; @endphp
                <tr>
                    <td style="padding-left:14px;">
                        <div class="av-sm" style="background:#f0f0f0;color:#6b6b6b;font-size:10px;">
                            {{ strtoupper(substr($p->user->name,0,2)) }}
                        </div>
                    </td>
                    <td class="name">
                        {{ $p->user->name }}
                        <span style="font-size:10px;color:#9a9a9a;margin-left:4px;">Nr.{{ $p->jersey_number }}</span>
                    </td>
                    <td style="font-size:11px;">{{ $p->team?->name ?? '—' }}</td>
                    <td style="font-size:12px;">{{ $ms->matches ?? 0 }}</td>
                    <td style="font-size:12px;color:#6b6b6b;">{{ $ms->minutes ?? 0 }}</td>
                    <td style="font-size:13px;font-weight:600;color:#1a9e5c;">{{ $ms->goals ?? 0 }}</td>
                    <td style="font-size:12px;">{{ $ms->assists ?? 0 }}</td>
                    <td style="font-size:12px;color:{{ ($ms->yellow ?? 0) > 3 ? '#e24b4a' : '#f5a623' }};">{{ $ms->yellow ?? 0 }}</td>
                    <td style="font-size:12px;color:#e24b4a;">{{ $ms->red ?? 0 }}</td>
                    <td style="padding-right:14px;">
                        <a href="{{ route('admin.players.show', $p) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Profili</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                    Nuk ka lojtarë të regjistruar.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
