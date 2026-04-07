@extends('layouts.admin')
@section('title', $team->name)
@section('module-label', 'Ekipet')

@php $currentTeam = $team; @endphp

@section('sidebar-nav')
<div class="shead">Nënmodulet</div>
<a href="{{ route('admin.teams.index') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4 5.5h5M4 7.5h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Lista e ekipeve
</a>
<a href="{{ route('admin.teams.create') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1" width="11" height="11" rx="2" stroke="currentColor" stroke-width="1.2"/><path d="M6.5 4v5M4 6.5h5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Krijo ekip të ri
</a>
<a href="{{ route('admin.teams.show', $team) }}" class="sitem act">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="4" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M1.5 11.5c0-2.5 2.2-4.5 5-4.5s5 2 5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Menaxhimi i ekipit
</a>
<a href="{{ route('admin.teams.transfers') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 4.5h9M8 2l3 2.5-3 2.5M11 8.5H2M5 6l-3 2.5 3 2.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    Transferimet
</a>
<a href="{{ route('admin.teams.statistics') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 11V7M5 11V4M8 11V6M11 11V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Statistikat
</a>
@endsection

@section('content')

@php $color = $team->color_hex ?: '#1a9e5c'; @endphp

{{-- Team selector tabs --}}
<div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:14px;">
    @foreach($allTeams as $t)
    @php $tc = $t->color_hex ?: '#1a9e5c'; @endphp
    <a href="{{ route('admin.teams.show', $t) }}"
       style="padding:5px 14px;border-radius:0 7px 7px 0;border:0.5px solid #e0e0e0;border-left:3px solid {{ $tc }};font-size:12px;font-weight:{{ $t->id===$team->id ? '600' : '400' }};color:{{ $t->id===$team->id ? $tc : '#6b6b6b' }};background:{{ $t->id===$team->id ? $tc.'12' : '#fff' }};text-decoration:none;transition:all .15s;">
        {{ $t->name }}
    </a>
    @endforeach
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:260px 1fr;gap:12px;align-items:start;">

    {{-- Left: team info --}}
    <div style="display:flex;flex-direction:column;gap:12px;">
        <div class="card">
            <div class="card-head" style="border-left:3px solid {{ $color }};">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:28px;height:28px;border-radius:6px;background:{{ $color }}22;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:500;color:{{ $color }};">
                        {{ strtoupper(substr($team->name,0,3)) }}
                    </div>
                    <span class="card-title">{{ $team->name }}</span>
                </div>
                <span class="pill pill-g">Aktiv</span>
            </div>
            <div style="padding:12px 14px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0;border-bottom:1px solid #f5f5f5;">
                        <span style="font-size:11px;color:#9a9a9a;">Sezoni</span>
                        <span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $team->season }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0;border-bottom:1px solid #f5f5f5;">
                        <span style="font-size:11px;color:#9a9a9a;">Trajneri</span>
                        <span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $team->trainer?->name ?? '—' }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0;">
                        <span style="font-size:11px;color:#9a9a9a;">Lojtarët</span>
                        <span style="font-size:13px;font-weight:600;color:{{ $color }};">{{ $team->players->count() }}</span>
                    </div>
                </div>
            </div>
            <div style="padding:10px 14px;border-top:1px solid #f5f5f5;display:flex;gap:6px;">
                <a href="{{ route('admin.teams.edit', $team) }}" class="btn-o" style="flex:1;text-align:center;font-size:11px;padding:4px 8px;">Edito</a>
                <form method="POST" action="{{ route('admin.teams.destroy', $team) }}"
                      onsubmit="return confirm('Fshi ekipin {{ $team->name }}?')" style="flex:1;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-o" style="width:100%;font-size:11px;padding:4px 8px;color:#e24b4a;border-color:#e24b4a44;">Fshi</button>
                </form>
            </div>
        </div>

        {{-- Season stats mini --}}
        <div class="card">
            <div class="card-head"><span class="card-title">Statistikat e sezonit</span></div>
            <div style="padding:12px 14px;display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                <div style="text-align:center;">
                    <div style="font-size:9px;color:#9a9a9a;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Ndeshje</div>
                    <div style="font-size:20px;font-weight:500;color:#1a1a1a;">{{ $matchStats['total'] }}</div>
                </div>
                <div style="text-align:center;">
                    <div style="font-size:9px;color:#9a9a9a;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Fitore</div>
                    <div style="font-size:20px;font-weight:500;color:#1a9e5c;">{{ $matchStats['wins'] }}</div>
                </div>
                <div style="text-align:center;">
                    <div style="font-size:9px;color:#9a9a9a;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Gola +</div>
                    <div style="font-size:20px;font-weight:500;color:#185fa5;">{{ $matchStats['goalsFor'] }}</div>
                </div>
            </div>
            @if($matchStats['total'] > 0)
            <div style="padding:0 14px 12px;font-size:10px;color:#9a9a9a;text-align:center;">
                {{ $matchStats['losses'] }} humbje · {{ $matchStats['draws'] }} barazime · {{ $matchStats['goalsAgainst'] }} gola kundër
            </div>
            @endif
        </div>
    </div>

    {{-- Right: player list --}}
    <div class="card">
        <div class="card-head">
            <span class="card-title">Lojtarët ({{ $team->players->count() }})</span>
            <a href="{{ route('admin.players.create') }}" class="btn-o" style="font-size:11px;padding:3px 9px;">+ Shto lojtar</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead>
                    <tr>
                        <th style="padding-left:14px;"></th>
                        <th>Emri</th>
                        <th>Nr.</th>
                        <th>Pozicioni</th>
                        <th>Statusi</th>
                        <th style="padding-right:14px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($team->players as $p)
                    @php
                        $posPills = ['PO'=>'pill-gr','MB'=>'pill-g','ML'=>'pill-b','SU'=>'pill-y'];
                        $healthColors = [
                            'active'         => ['pill-g','Aktiv'],
                            'injured'        => ['pill-r','Lënduar'],
                            'rehabilitation' => ['pill-y','Rehab'],
                            'suspended'      => ['pill-r','Pezulluar'],
                        ];
                        [$hPill,$hLabel] = $healthColors[$p->health_status] ?? ['pill-gr','—'];
                    @endphp
                    <tr>
                        <td style="padding-left:14px;width:32px;">
                            <div class="av-sm" style="background:#f0f0f0;color:#6b6b6b;font-size:10px;">
                                {{ strtoupper(substr($p->user->name,0,2)) }}
                            </div>
                        </td>
                        <td class="name">{{ $p->user->name }}</td>
                        <td style="font-size:12px;color:#1a1a1a;font-weight:500;">{{ $p->jersey_number ?? '—' }}</td>
                        <td><span class="pill {{ $posPills[$p->position] ?? 'pill-gr' }}">{{ $p->position }}</span></td>
                        <td><span class="pill {{ $hPill }}">{{ $hLabel }}</span></td>
                        <td style="padding-right:14px;">
                            <a href="{{ route('admin.players.show', $p) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Profili</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                            Nuk ka lojtarë në këtë ekip.
                            <a href="{{ route('admin.players.create') }}" style="color:#1a9e5c;">Shto tani →</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
