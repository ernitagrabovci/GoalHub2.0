@extends('layouts.admin')
@section('title', __('Transferimet'))
@section('module-label', __('Ekipet'))

@section('sidebar-nav')
<div class="shead">{{ __('Nënmodulet') }}</div>
<a href="{{ route('admin.teams.index') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4 5.5h5M4 7.5h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Lista e ekipeve') }}
</a>
<a href="{{ route('admin.teams.create') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1" width="11" height="11" rx="2" stroke="currentColor" stroke-width="1.2"/><path d="M6.5 4v5M4 6.5h5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Krijo ekip të ri') }}
</a>
<a href="{{ route('admin.teams.index') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="4" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M1.5 11.5c0-2.5 2.2-4.5 5-4.5s5 2 5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Menaxhimi i ekipit') }}
</a>
<a href="{{ route('admin.teams.transfers') }}" class="sitem act">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 4.5h9M8 2l3 2.5-3 2.5M11 8.5H2M5 6l-3 2.5 3 2.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    {{ __('Transferimet') }}
</a>
<a href="{{ route('admin.teams.statistics') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 11V7M5 11V4M8 11V6M11 11V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Statistikat') }}
</a>
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Transferimet e lojtarëve') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Lëviz lojtarë ndërmjet ekipeve') }}</div>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="background:#fff0f0;border:1px solid #f5c0c0;border-radius:8px;padding:10px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">
    {{ session('error') }}
</div>
@endif

{{-- Transfer form --}}
<div class="card" style="margin-bottom:12px;border:1.5px solid #1a9e5c;">
    <div class="card-head"><span class="card-title">{{ __('Transferim i shpejtë') }}</span></div>
    <div style="padding:14px;">
        <form method="POST" action="{{ route('admin.teams.doTransfer') }}" id="transferForm">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 40px 1fr 1fr auto;gap:10px;align-items:end;margin-bottom:12px;">
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Lojtari *') }}</label>
                <select name="player_id" id="tr-player" class="select" style="width:100%;" onchange="updateFromTeam(this)">
                    <option value="">{{ __('— Zgjidh lojtarin —') }}</option>
                    @foreach($teams as $team)
                    @foreach($team->players as $p)
                    <option value="{{ $p->id }}" data-team="{{ $team->name }}" data-team-id="{{ $team->id }}">
                        {{ $p->user->name }} ({{ $team->name }})
                    </option>
                    @endforeach
                    @endforeach
                </select>
            </div>
            <div style="text-align:center;padding-bottom:8px;font-size:18px;color:#9a9a9a;">→</div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Ekipi i ri *') }}</label>
                <select name="team_id" id="tr-team" class="select" style="width:100%;">
                    <option value="">{{ __('— Ekipi destinacion —') }}</option>
                    @foreach($teams as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Arsyeja') }}</label>
                <select name="reason" class="select" style="width:100%;">
                    <option>{{ __('Promovim') }}</option>
                    <option>{{ __('Degradim') }}</option>
                    <option>{{ __('Riorganizim i ekipit') }}</option>
                    <option>{{ __('Tjetër') }}</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn">{{ __('Transfero') }}</button>
            </div>
        </div>
        <div id="from-team-info" style="display:none;background:#f8f8f8;border-radius:7px;padding:8px 12px;font-size:11px;color:#6b6b6b;margin-top:4px;">
            {{ __('Ekipi aktual:') }} <strong id="from-team-name">—</strong>
        </div>
        </form>
    </div>
</div>

{{-- Player list per team --}}
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head"><span class="card-title">{{ __('Lojtarët sipas ekipit') }}</span></div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead>
                <tr>
                    <th style="padding-left:14px;"></th>
                    <th>{{ __('Emri') }}</th>
                    <th>{{ __('Ekipi aktual') }}</th>
                    <th>{{ __('Pozicioni') }}</th>
                    <th>{{ __('Nr.') }}</th>
                    <th style="padding-right:14px;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($players as $p)
                @php
                    $teamColor = $p->team?->color_hex ?: '#1a9e5c';
                    $posPills  = ['PO'=>'pill-gr','MB'=>'pill-g','ML'=>'pill-b','SU'=>'pill-y'];
                @endphp
                <tr>
                    <td style="padding-left:14px;width:32px;">
                        <div class="av-sm" style="background:#f0f0f0;color:#6b6b6b;font-size:10px;">
                            {{ strtoupper(substr($p->user->name,0,2)) }}
                        </div>
                    </td>
                    <td class="name">{{ $p->user->name }}</td>
                    <td>
                        <span style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:500;color:#1a1a1a;">
                            <span style="width:8px;height:8px;border-radius:50%;background:{{ $teamColor }};display:inline-block;"></span>
                            {{ $p->team?->name ?? '—' }}
                        </span>
                    </td>
                    <td><span class="pill {{ $posPills[$p->position] ?? 'pill-gr' }}">{{ $p->position }}</span></td>
                    <td style="font-size:12px;color:#6b6b6b;">{{ $p->jersey_number ?? '—' }}</td>
                    <td style="padding-right:14px;">
                        <button class="btn-o" style="font-size:11px;padding:3px 9px;"
                                onclick="quickSelect({{ $p->id }})">{{ __('Transfero') }}</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                        {{ __('Nuk ka lojtarë të regjistruar.') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function updateFromTeam(sel) {
    var opt = sel.options[sel.selectedIndex];
    var info = document.getElementById('from-team-info');
    var name = document.getElementById('from-team-name');
    if (opt && opt.value) {
        info.style.display = 'block';
        name.textContent   = opt.dataset.team || '—';
        // Filter out current team from destination
        var teamSel = document.getElementById('tr-team');
        for (var i = 0; i < teamSel.options.length; i++) {
            teamSel.options[i].disabled = (teamSel.options[i].value == opt.dataset.teamId);
        }
    } else {
        info.style.display = 'none';
    }
}

function quickSelect(playerId) {
    var sel = document.getElementById('tr-player');
    for (var i = 0; i < sel.options.length; i++) {
        if (sel.options[i].value == playerId) {
            sel.selectedIndex = i;
            updateFromTeam(sel);
            break;
        }
    }
    sel.scrollIntoView({behavior:'smooth', block:'center'});
}
</script>

@endsection
