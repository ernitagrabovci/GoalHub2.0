@extends('layouts.admin')
@section('title', __('Raporti i pagesave'))
@section('module-label', __('Raportet'))

@section('sidebar-nav')
@include('admin.reports._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="margin-bottom:14px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Raporti i pagesave') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Gjendja e kuotave të anëtarësisë') }}</div>
</div>

{{-- 4 stat cards --}}
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Kuota të mbledhura') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">€{{ number_format($feeStats['paid'],0) }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">{{ __('të paguara') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #e24b4a;">
        <div class="stat-label">{{ __('Kuota të vonuara') }}</div>
        <div class="stat-val" style="color:#e24b4a;">€{{ number_format($feeStats['delayed'],0) }}</div>
        <div class="stat-sub">{{ __('me vonesë / kritike') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #f5a623;">
        <div class="stat-label">{{ __('Kuota të papaguara') }}</div>
        <div class="stat-val" style="color:#f5a623;">€{{ number_format($feeStats['unpaid'],0) }}</div>
        <div class="stat-sub">{{ __('borxh aktiv') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Norma e mbledhjes') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $feeStats['rate'] }}%</div>
        <div class="stat-sub">{{ __('kuota të paguara') }}</div>
    </div>
</div>

{{-- Trend chart --}}
<div class="card" style="margin-bottom:12px;border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Kuotat e mbledhura — 12 muajt e fundit') }}</span>
    </div>
    <div style="overflow-x:auto;">
        @php $maxVal = $trend->max('income') ?: 1; @endphp
        <div style="display:flex;gap:4px;align-items:flex-end;padding:14px;min-width:580px;">
            @foreach($trend as $t)
            @php $ih = max(3, round($t['income']/$maxVal*110)); @endphp
            <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:2px;">
                <div style="display:flex;align-items:flex-end;height:120px;">
                    <div style="width:14px;height:{{ $ih }}px;background:#1a9e5c;border-radius:2px 2px 0 0;" title="€{{ number_format($t['income'],0) }}"></div>
                </div>
                <span style="font-size:8.5px;color:#9a9a9a;writing-mode:vertical-rl;transform:rotate(180deg);height:32px;">{{ $t['label'] }}</span>
            </div>
            @endforeach
        </div>
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Muaji') }}</th>
                <th style="color:#1a9e5c;">{{ __('Kuota të mbledhura') }}</th>
                <th>{{ __('Numri i pagesave') }}</th>
            </tr></thead>
            <tbody>
                @foreach($trend as $t)
                <tr>
                    <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;">{{ $t['label'] }}</td>
                    <td style="font-size:12px;color:#1a9e5c;font-weight:500;">€{{ number_format($t['income'],2) }}</td>
                    <td style="font-size:12px;color:#6b6b6b;">{{ $t['count'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Fee breakdown --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Gjendja e kuotave') }}</span></div>
        <div style="padding:12px 14px;">
            @foreach([
                [__('Të paguara'),   $feeStats['paid'],    '#1a9e5c'],
                [__('Me vonesë'),    $feeStats['delayed'], '#e24b4a'],
                [__('Të papaguara'), $feeStats['unpaid'],  '#f5a623'],
            ] as [$lbl,$val,$col])
            @php $total = ($feeStats['paid'] + $feeStats['delayed'] + $feeStats['unpaid']) ?: 1; $pct = round($val/$total*100); @endphp
            <div style="margin-bottom:10px;">
                <div style="display:flex;justify-content:space-between;font-size:11px;margin-bottom:4px;">
                    <span style="color:#6b6b6b;">{{ $lbl }}</span>
                    <span style="font-weight:600;color:{{ $col }};">€{{ number_format($val,2) }} ({{ $pct }}%)</span>
                </div>
                <div style="height:5px;border-radius:3px;background:#f0f0f0;">
                    <div style="height:5px;border-radius:3px;background:{{ $col }};width:{{ $pct }}%;"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Pagesat sipas ekipit') }}</span></div>
        <div style="padding:12px 14px;">
            @forelse($feesByTeam as $row)
            @php $pct = $row->total > 0 ? round($row->paid/$row->total*100) : 0; @endphp
            <div style="margin-bottom:10px;">
                <div style="display:flex;justify-content:space-between;font-size:11px;margin-bottom:4px;">
                    <span style="color:#1a1a1a;font-weight:500;">{{ $row->team_name }}</span>
                    <span style="color:#6b6b6b;">{{ $pct }}% · €{{ number_format($row->paid,0) }}</span>
                </div>
                <div style="height:5px;border-radius:3px;background:#f0f0f0;">
                    <div style="height:5px;border-radius:3px;background:#1a9e5c;width:{{ $pct }}%;"></div>
                </div>
            </div>
            @empty
            <div style="padding:20px;text-align:center;font-size:12px;color:#9a9a9a;">{{ __('Nuk ka të dhëna.') }}</div>
            @endforelse
        </div>
    </div>

</div>

@endsection
