@extends('layouts.admin')
@section('title', __('Raportet e lojtarëve'))
@section('module-label', __('Raportet'))

@section('sidebar-nav')
@include('admin.reports._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="margin-bottom:14px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Raportet e lojtarëve') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Statistikat individuale dhe prezenca') }}</div>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('admin.reports.index') }}" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
    <select name="team_id" class="select" onchange="this.form.submit()">
        <option value="">{{ __('Të gjitha ekipet') }}</option>
        @foreach($teams as $t)
        <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
        @endforeach
    </select>
    <select name="position" class="select" onchange="this.form.submit()">
        <option value="">{{ __('Të gjitha pozicionet') }}</option>
        @foreach(['PO'=>__('Portier'),'MB'=>__('Mbrojtës'),'ML'=>__('Mesfushor'),'SU'=>__('Sulmues')] as $v=>$l)
        <option value="{{ $v }}" {{ request('position')===$v?'selected':'' }}>{{ $l }} ({{ $v }})</option>
        @endforeach
    </select>
</form>

{{-- Players table --}}
<div class="card" style="margin-bottom:12px;border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Raporti individual i lojtarëve') }}</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $players->count() }} {{ __('lojtarë') }}</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl" style="min-width:760px;">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Lojtari') }}</th>
                <th>{{ __('Ekipi') }}</th><th>{{ __('Poz') }}</th>
                <th>{{ __('Nd') }}</th><th style="color:#1a9e5c;">{{ __('Gola') }}</th>
                <th style="color:#185fa5;">{{ __('Asiste') }}</th><th>{{ __('Min') }}</th>
                <th style="color:#f5a623;">{{ __('KV') }}</th>
                <th style="color:#e24b4a;">{{ __('KK') }}</th>
                <th>{{ __('Prani') }}</th><th>{{ __('Vlerësimi') }}</th>
            </tr></thead>
            <tbody>
                @forelse($players as $p)
                @php
                    $ms  = $p->ms;
                    $vlr = $p->latest_rating?->average ?? null;
                    $vc  = $vlr ? ($vlr >= 8 ? '#1a9e5c' : ($vlr >= 7 ? '#f5a623' : '#e24b4a')) : '#9a9a9a';
                @endphp
                <tr>
                    <td style="padding-left:14px;" class="name">{{ $p->user->name }}</td>
                    <td style="font-size:11px;">{{ $p->team?->name ?? '—' }}</td>
                    <td><span class="pill pill-gr" style="font-size:9px;">{{ $p->position }}</span></td>
                    <td style="font-size:12px;">{{ $ms->matches ?? 0 }}</td>
                    <td style="font-size:13px;font-weight:600;color:#1a9e5c;">{{ $ms->goals ?? 0 }}</td>
                    <td style="font-size:12px;font-weight:500;color:#185fa5;">{{ $ms->assists ?? 0 }}</td>
                    <td style="font-size:11px;color:#6b6b6b;">{{ $ms->minutes ?? 0 }}</td>
                    <td style="font-size:12px;color:{{ ($ms->yellow ?? 0) > 3 ? '#e24b4a' : '#f5a623' }};">{{ $ms->yellow ?? 0 }}</td>
                    <td style="font-size:12px;color:#e24b4a;">{{ $ms->red ?? 0 }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:5px;">
                            <div style="width:44px;height:4px;border-radius:2px;background:#f0f0f0;">
                                <div style="height:4px;border-radius:2px;background:#1a9e5c;width:{{ $p->attendance }}%;"></div>
                            </div>
                            <span style="font-size:11px;">{{ $p->attendance }}%</span>
                        </div>
                    </td>
                    <td style="font-size:12px;font-weight:600;color:{{ $vc }};">
                        {{ $vlr ? number_format($vlr,1) : '—' }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="11" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                    {{ __('Nuk ka lojtarë me statistika.') }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

    {{-- Attendance by team --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head">
            <span class="card-title">{{ __('Prezenca në stërvitje') }}</span>
            <span style="font-size:11px;color:#9a9a9a;">{{ __('sipas ekipit') }}</span>
        </div>
        <div style="padding:14px;">
            @forelse($attendanceByTeam as $at)
            @php $total = ($at['present'] + $at['absent']) ?: 1; $pct = round($at['present']/$total*100); @endphp
            <div style="margin-bottom:12px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:3px;">
                    <span style="font-size:11px;color:#6b6b6b;">{{ $at['name'] }}</span>
                    <span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $pct }}%</span>
                </div>
                <div style="height:7px;border-radius:4px;background:#f0f0f0;display:flex;overflow:hidden;">
                    <div style="background:#1a9e5c;width:{{ $pct }}%;"></div>
                    <div style="background:#e24b4a;width:{{ 100-$pct }}%;"></div>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:2px;">
                    <span style="font-size:9px;color:#1a9e5c;">{{ $at['present'] }} {{ __('prezent') }}</span>
                    <span style="font-size:9px;color:#e24b4a;">{{ $at['absent'] }} {{ __('mungesë') }}</span>
                </div>
            </div>
            @empty
            <div style="padding:20px;text-align:center;font-size:12px;color:#9a9a9a;">{{ __('Nuk ka të dhëna prezence.') }}</div>
            @endforelse
        </div>
    </div>

    {{-- Goals by position --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Golat sipas pozicionit') }}</span></div>
        <div style="padding:14px;">
            @php
                $posColors = ['SU'=>'#f5a623','ML'=>'#185fa5','MB'=>'#1a9e5c','PO'=>'#888780'];
                $posLabels = ['SU'=>__('Sulmues'),'ML'=>__('Mesfushor'),'MB'=>__('Mbrojtës'),'PO'=>__('Portier')];
                $maxGoals  = $goalsByPosition->max() ?: 1;
            @endphp
            @foreach(['SU','ML','MB','PO'] as $pos)
            @php $g = $goalsByPosition[$pos] ?? 0; @endphp
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:5px;">
                    <div style="display:flex;align-items:center;gap:6px;">
                        <span style="width:8px;height:8px;border-radius:2px;background:{{ $posColors[$pos] }};display:inline-block;"></span>
                        <span style="font-size:11px;color:#6b6b6b;">{{ $posLabels[$pos] }}</span>
                    </div>
                    <span style="font-size:13px;font-weight:600;color:{{ $posColors[$pos] }};">{{ $g }}</span>
                </div>
                <div style="height:8px;border-radius:4px;background:#f0f0f0;">
                    <div style="height:8px;border-radius:4px;background:{{ $posColors[$pos] }};width:{{ $maxGoals > 0 ? round($g/$maxGoals*100) : 0 }}%;"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
