@extends('layouts.admin')
@section('title', 'Ndeshjet')
@section('module-label', 'Ndeshjet')

@section('content')
<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Ndeshjet</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Orari dhe rezultatet e të gjitha ekipeve</div>
    </div>
    <a href="{{ route('admin.matches.create') }}" class="btn">+ Shto Ndeshje</a>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">{{ session('success') }}</div>
@endif

{{-- Filter --}}
<form method="GET" style="display:flex;gap:8px;margin-bottom:14px;">
    <select name="team_id" class="select" style="min-width:160px;" onchange="this.form.submit()">
        <option value="">Të gjitha ekipet</option>
        @foreach($teams as $t)
        <option value="{{ $t->id }}" {{ request('team_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
        @endforeach
    </select>
    @if(request('team_id'))
    <a href="{{ route('admin.matches.index') }}" class="btn-o" style="font-size:11px;padding:5px 12px;">✕ Pastro</a>
    @endif
</form>

{{-- Upcoming --}}
<div style="margin-bottom:8px;display:flex;align-items:center;justify-content:space-between;">
    <div style="font-size:11px;font-weight:600;color:#1a1a1a;letter-spacing:.06em;">NDESHJET E ARDHSHME</div>
    <span style="font-size:11px;background:#e6f0ff;color:#185fa5;padding:2px 8px;border-radius:20px;font-weight:500;">{{ $upcoming->count() }}</span>
</div>

@if($upcoming->isEmpty())
<div class="card" style="text-align:center;padding:20px;font-size:12px;color:#9a9a9a;margin-bottom:16px;">Nuk ka ndeshje të planifikuara.</div>
@else
<div style="display:flex;flex-direction:column;gap:6px;margin-bottom:16px;">
    @foreach($upcoming as $m)
    @php
        $daysLeft = now()->startOfDay()->diffInDays($m->scheduled_at->startOfDay(), false);
        $homeTeam = $m->venue === 'home' ? $club?->name : $m->opponent;
        $awayTeam = $m->venue === 'home' ? $m->opponent : $club?->name;
    @endphp
    <div style="background:#fff;border-radius:10px;border-left:4px solid #185fa5;box-shadow:0 1px 4px rgba(0,0,0,.06);display:flex;align-items:center;justify-content:space-between;padding:12px 16px;">
        <div style="display:flex;align-items:center;gap:14px;">
            <div style="text-align:center;min-width:36px;">
                <div style="font-size:16px;font-weight:700;color:#185fa5;">{{ $m->scheduled_at->format('d') }}</div>
                <div style="font-size:10px;color:#9b9b9b;text-transform:uppercase;">{{ $m->scheduled_at->format('M') }}</div>
            </div>
            <div style="width:1px;height:30px;background:#f0f0f0;"></div>
            <div>
                <div style="font-size:13px;font-weight:600;color:#1a1a1a;">{{ $homeTeam }} — {{ $awayTeam }}</div>
                <div style="font-size:11px;color:#9b9b9b;margin-top:1px;">
                    {{ $m->scheduled_at->format('H:i') }} ·
                    <span style="color:{{ $m->venue === 'home' ? '#1a9e5c' : '#f5a623' }}">{{ $m->venue === 'home' ? 'Shtëpi' : 'Mysafir' }}</span>
                    · <span style="color:#6b6b6b">{{ $m->team->name }}</span>
                    @if($m->competition) · {{ $m->competition }} @endif
                </div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
            @if($daysLeft >= 0)
            <span style="font-size:11px;background:#e6f0ff;color:#185fa5;padding:3px 8px;border-radius:20px;font-weight:500;">
                {{ $daysLeft === 0 ? 'Sot' : ($daysLeft === 1 ? 'Nesër' : 'Pas '.$daysLeft.' ditëve') }}
            </span>
            @endif
            <a href="{{ route('admin.matches.show', $m) }}" class="pill pill-g">Shiko</a>
            <a href="{{ route('admin.matches.edit', $m) }}" class="pill" style="background:#f0f0f0;color:#6b6b6b;">Edito</a>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Played --}}
<div style="margin-bottom:8px;display:flex;align-items:center;justify-content:space-between;">
    <div style="font-size:11px;font-weight:600;color:#1a1a1a;letter-spacing:.06em;">NDESHJET E LUAJTURA</div>
    <span style="font-size:11px;background:#e8f7f0;color:#1a9e5c;padding:2px 8px;border-radius:20px;font-weight:500;">{{ $played->total() }}</span>
</div>

@if($played->isEmpty())
<div class="card" style="text-align:center;padding:20px;font-size:12px;color:#9a9a9a;">Nuk ka ndeshje të luajtura.</div>
@else
<div class="card" style="padding:0;">
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">Ndeshja</th>
                <th>Ekipi</th>
                <th>Data</th>
                <th style="text-align:center;">Rezultati</th>
                <th>Veprimet</th>
            </tr></thead>
            <tbody>
            @foreach($played as $m)
            @php
                $isWin  = $m->goals_for > $m->goals_against;
                $isDraw = $m->goals_for == $m->goals_against;
                $resColor = $isWin ? '#1a9e5c' : ($isDraw ? '#f5a623' : '#e24b4a');
                $resBg    = $isWin ? '#e8f7f0' : ($isDraw ? '#fff8e6' : '#fef2f2');
                $resLabel = $isWin ? 'F' : ($isDraw ? 'B' : 'H');
                $homeTeam = $m->venue === 'home' ? $club?->name : $m->opponent;
                $awayTeam = $m->venue === 'home' ? $m->opponent : $club?->name;
            @endphp
            <tr>
                <td style="padding-left:14px;">
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $homeTeam }} — {{ $awayTeam }}</div>
                    @if($m->competition)<div style="font-size:11px;color:#9b9b9b;">{{ $m->competition }}</div>@endif
                </td>
                <td style="font-size:11px;color:#6b6b6b;">{{ $m->team->name }}</td>
                <td style="font-size:11px;color:#9b9b9b;white-space:nowrap;">{{ $m->scheduled_at->format('d M Y') }}</td>
                <td style="text-align:center;">
                    <div style="display:inline-flex;align-items:center;gap:6px;">
                        <span style="font-size:13px;font-weight:700;color:#1a1a1a;">{{ $m->goals_for }} — {{ $m->goals_against }}</span>
                        <span style="font-size:10px;font-weight:700;padding:2px 5px;border-radius:4px;background:{{ $resBg }};color:{{ $resColor }}">{{ $resLabel }}</span>
                    </div>
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.matches.show', $m) }}" class="pill pill-g">Shiko</a>
                        <a href="{{ route('admin.matches.edit', $m) }}" class="pill" style="background:#f0f0f0;color:#6b6b6b;">Edito</a>
                        <form method="POST" action="{{ route('admin.matches.destroy', $m) }}"
                              onsubmit="return confirm('A je i sigurt?')" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="pill" style="background:#fff0f0;color:#e24b4a;border:none;cursor:pointer;">Fshi</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:10px 14px;">{{ $played->links() }}</div>
</div>
@endif

@endsection
