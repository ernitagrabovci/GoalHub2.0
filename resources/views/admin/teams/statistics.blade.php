@extends('layouts.admin')
@section('title', __('Statistikat e ekipeve'))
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
<a href="{{ route('admin.teams.transfers') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 4.5h9M8 2l3 2.5-3 2.5M11 8.5H2M5 6l-3 2.5 3 2.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    {{ __('Transferimet') }}
</a>
<a href="{{ route('admin.teams.statistics') }}" class="sitem act">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 11V7M5 11V4M8 11V6M11 11V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Statistikat') }}
</a>
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Statistikat e ekipeve') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Performanca e sezonit') }} {{ $stats['season'] }}</div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="#" class="btn-o" onclick="window.print()">{{ __('Eksporto') }}</a>
    </div>
</div>

{{-- Summary cards --}}
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Ekipet') }}</div>
        <div class="stat-val">{{ $stats['total_teams'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('aktive') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Lojtarët') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['total_players'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">{{ __('gjithsej') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #534ab7;">
        <div class="stat-label">{{ __('Ndeshje luajtur') }}</div>
        <div class="stat-val" style="color:#185fa5;">{{ $tableData->sum('matches') }}</div>
        <div class="stat-sub" style="color:#185fa5;">{{ __('të gjitha ekipet') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #f5a623;">
        <div class="stat-label">{{ __('Gola shënuar') }}</div>
        <div class="stat-val" style="color:#f5a623;">{{ $tableData->sum('gf') }}</div>
        <div class="stat-sub" style="color:#f5a623;">{{ __('sezoni aktual') }}</div>
    </div>
</div>

{{-- Comparison table --}}
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head"><span class="card-title">{{ __('Krahasimi i ekipeve') }}</span></div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead>
                <tr>
                    <th style="padding-left:14px;">{{ __('Ekipi') }}</th>
                    <th>{{ __('Lojtarët') }}</th>
                    <th>{{ __('Nd') }}</th>
                    <th style="color:#1a9e5c;">{{ __('F') }}</th>
                    <th style="color:#e24b4a;">{{ __('H') }}</th>
                    <th style="color:#9a9a9a;">{{ __('B') }}</th>
                    <th>{{ __('Gola +') }}</th>
                    <th>{{ __('Gola -') }}</th>
                    <th>{{ __('Diferenca') }}</th>
                    <th style="padding-right:14px;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($tableData as $row)
                @php
                    $color = $row['team']->color_hex ?: '#1a9e5c';
                    $diff  = $row['gf'] - $row['ga'];
                @endphp
                <tr>
                    <td style="padding-left:14px;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:26px;height:26px;border-radius:6px;background:{{ $color }}22;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:500;color:{{ $color }};">
                                {{ strtoupper(substr($row['team']->name,0,3)) }}
                            </div>
                            <span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $row['team']->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:12px;">{{ $row['players'] }}</td>
                    <td style="font-size:12px;font-weight:500;">{{ $row['matches'] }}</td>
                    <td style="font-size:12px;font-weight:500;color:#1a9e5c;">{{ $row['wins'] }}</td>
                    <td style="font-size:12px;font-weight:500;color:#e24b4a;">{{ $row['losses'] }}</td>
                    <td style="font-size:12px;color:#9a9a9a;">{{ $row['draws'] }}</td>
                    <td style="font-size:12px;">{{ $row['gf'] }}</td>
                    <td style="font-size:12px;">{{ $row['ga'] }}</td>
                    <td>
                        <span style="font-size:12px;font-weight:500;color:{{ $diff >= 0 ? '#1a9e5c' : '#e24b4a' }};">
                            {{ $diff >= 0 ? '+' : '' }}{{ $diff }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                        {{ __('Nuk ka ekipe të regjistruara.') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Per-team mini cards --}}
@if($tableData->isNotEmpty())
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:10px;margin-top:14px;">
    @foreach($tableData as $row)
    @php $color = $row['team']->color_hex ?: '#1a9e5c'; @endphp
    <div style="background:#fff;border-left:2px solid {{ $color }};border-radius:10px;overflow:hidden;">
        <div style="padding:12px 14px;">
            <div style="font-size:12px;font-weight:500;color:#1a1a1a;margin-bottom:8px;">{{ $row['team']->name }}</div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px;text-align:center;">
                <div>
                    <div style="font-size:18px;font-weight:500;color:#1a9e5c;">{{ $row['wins'] }}</div>
                    <div style="font-size:9px;color:#9a9a9a;text-transform:uppercase;">{{ __('Fitore') }}</div>
                </div>
                <div>
                    <div style="font-size:18px;font-weight:500;color:#e24b4a;">{{ $row['losses'] }}</div>
                    <div style="font-size:9px;color:#9a9a9a;text-transform:uppercase;">{{ __('Humbje') }}</div>
                </div>
                <div>
                    <div style="font-size:18px;font-weight:500;color:#185fa5;">{{ $row['gf'] }}</div>
                    <div style="font-size:9px;color:#9a9a9a;text-transform:uppercase;">{{ __('Gola') }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
