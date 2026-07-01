@extends('layouts.admin')
@section('title', __('Raportet e ndeshjeve'))
@section('module-label', __('Raportet'))

@section('sidebar-nav')
@include('admin.reports._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="margin-bottom:14px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Raportet e ndeshjeve') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Statistikat dhe rezultatet e ndeshjeve') }}</div>
</div>

{{-- 4 stat cards --}}
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Ndeshje gjithsej') }}</div>
        <div class="stat-val">{{ $stats['total'] }}</div>
        <div class="stat-sub">{{ __('të luajtura') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Fitore') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['wins'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">
            {{ $stats['total'] > 0 ? round($stats['wins']/$stats['total']*100) : 0 }}%
        </div>
    </div>
    <div class="stat-card" style="border-left:2px solid #f5a623;">
        <div class="stat-label">{{ __('Gola shënuar') }}</div>
        <div class="stat-val">{{ $stats['gf'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">
            {{ $stats['total'] > 0 ? number_format($stats['gf']/$stats['total'],1) : 0 }}{{ __('/nd') }}
        </div>
    </div>
    <div class="stat-card" style="border-left:2px solid #e24b4a;">
        <div class="stat-label">{{ __('Gola pësuar') }}</div>
        <div class="stat-val">{{ $stats['ga'] }}</div>
        <div class="stat-sub">
            {{ $stats['total'] > 0 ? number_format($stats['ga']/$stats['total'],1) : 0 }}{{ __('/nd') }}
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

    {{-- Matches table --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head">
            <span class="card-title">{{ __('Rezultatet e ndeshjeve') }}</span>
            <form method="GET" action="{{ route('admin.reports.matches') }}" style="display:flex;gap:6px;">
                <select name="team_id" class="select" style="font-size:11px;padding:3px 8px;" onchange="this.form.submit()">
                    <option value="">{{ __('Të gjitha ekipet') }}</option>
                    @foreach($teams as $t)
                    <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
                <select name="result" class="select" style="font-size:11px;padding:3px 8px;" onchange="this.form.submit()">
                    <option value="">{{ __('Të gjitha') }}</option>
                    <option value="win"  {{ request('result')==='win'?'selected':'' }}>{{ __('Fitore') }}</option>
                    <option value="draw" {{ request('result')==='draw'?'selected':'' }}>{{ __('Barazim') }}</option>
                    <option value="loss" {{ request('result')==='loss'?'selected':'' }}>{{ __('Humbje') }}</option>
                </select>
            </form>
        </div>
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead><tr>
                    <th style="padding-left:14px;">{{ __('Ndeshja') }}</th>
                    <th>{{ __('Kompeticion') }}</th><th>{{ __('Rez') }}</th>
                    <th style="color:#1a9e5c;">+</th>
                    <th style="color:#e24b4a;">-</th>
                    <th>{{ __('Statusi') }}</th>
                </tr></thead>
                <tbody>
                    @forelse($matches as $m)
                    @php
                        $isWin  = $m->goals_for > $m->goals_against;
                        $isDraw = $m->goals_for === $m->goals_against;
                        $rColor = $isWin ? '#1a9e5c' : ($isDraw ? '#f5a623' : '#e24b4a');
                        $rLabel = $isWin ? __('Fitore') : ($isDraw ? __('Barazim') : __('Humbje'));
                        $rPill  = $isWin ? 'pill-g' : ($isDraw ? 'pill-y' : 'pill-r');
                        $home   = $m->venue === 'home' ? $m->team->name : $m->opponent;
                        $away   = $m->venue === 'home' ? $m->opponent   : $m->team->name;
                    @endphp
                    <tr>
                        <td style="padding-left:14px;" class="name">{{ $home }} — {{ $away }}</td>
                        <td style="font-size:11px;">{{ $m->competition }}</td>
                        <td style="font-size:13px;font-weight:700;color:{{ $rColor }};">
                            {{ $m->goals_for }}:{{ $m->goals_against }}
                        </td>
                        <td style="font-size:12px;color:#1a9e5c;font-weight:500;">{{ $m->goals_for }}</td>
                        <td style="font-size:12px;color:#e24b4a;">{{ $m->goals_against }}</td>
                        <td><span class="pill {{ $rPill }}">{{ $rLabel }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                        {{ __('Nuk ka ndeshje të luajtura.') }}
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Results by competition --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Rezultatet sipas kompeticionit') }}</span></div>
        <div style="padding:14px;">
            <div style="display:flex;gap:12px;margin-bottom:12px;font-size:10px;">
                <span style="display:flex;align-items:center;gap:4px;color:#6b6b6b;"><span style="width:8px;height:8px;border-radius:2px;background:#1a9e5c;display:inline-block;"></span>{{ __('Fitore') }}</span>
                <span style="display:flex;align-items:center;gap:4px;color:#6b6b6b;"><span style="width:8px;height:8px;border-radius:2px;background:#f5a623;display:inline-block;"></span>{{ __('Barazim') }}</span>
                <span style="display:flex;align-items:center;gap:4px;color:#6b6b6b;"><span style="width:8px;height:8px;border-radius:2px;background:#e24b4a;display:inline-block;"></span>{{ __('Humbje') }}</span>
            </div>
            @forelse($byComp as $bc)
            @php $total = ($bc->wins + $bc->draws + $bc->losses) ?: 1; @endphp
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                    <span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $bc->competition }}</span>
                    <span style="font-size:11px;color:#9a9a9a;">{{ $total }} {{ __('nd') }}</span>
                </div>
                <div style="height:8px;border-radius:4px;background:#f0f0f0;display:flex;overflow:hidden;">
                    <div style="background:#1a9e5c;width:{{ round($bc->wins/$total*100) }}%;" title="{{ $bc->wins }} fitore"></div>
                    <div style="background:#f5a623;width:{{ round($bc->draws/$total*100) }}%;" title="{{ $bc->draws }} barazim"></div>
                    <div style="background:#e24b4a;width:{{ round($bc->losses/$total*100) }}%;" title="{{ $bc->losses }} humbje"></div>
                </div>
                <div style="display:flex;gap:10px;margin-top:3px;font-size:9px;color:#9a9a9a;">
                    <span style="color:#1a9e5c;">{{ $bc->wins }}{{ __('F') }}</span>
                    <span style="color:#f5a623;">{{ $bc->draws }}{{ __('B') }}</span>
                    <span style="color:#e24b4a;">{{ $bc->losses }}{{ __('H') }}</span>
                </div>
            </div>
            @empty
            <div style="padding:20px;text-align:center;font-size:12px;color:#9a9a9a;">{{ __('Nuk ka të dhëna.') }}</div>
            @endforelse

            {{-- Win rate summary --}}
            @if($stats['total'] > 0)
            <div style="margin-top:14px;padding:10px 12px;background:#f8f8f8;border-radius:8px;">
                <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:8px;">{{ __('Përmbledhje sezonale') }}</div>
                @foreach([
                    [__('Fitore'), $stats['wins'],   '#1a9e5c'],
                    [__('Barazim'),$stats['draws'],  '#f5a623'],
                    [__('Humbje'), $stats['losses'], '#e24b4a'],
                ] as [$lbl,$cnt,$col])
                <div style="display:flex;justify-content:space-between;font-size:11px;margin-bottom:4px;">
                    <span style="color:#6b6b6b;">{{ $lbl }}</span>
                    <span style="font-weight:500;color:{{ $col }};">{{ $cnt }} ({{ round($cnt/$stats['total']*100) }}%)</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
