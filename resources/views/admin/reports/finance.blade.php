@extends('layouts.admin')
@section('title', 'Raportet financiare')
@section('module-label', 'Raportet')

@section('sidebar-nav')
@include('admin.reports._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Raportet financiare</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Analiza financiare e klubit</div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.finance.index') }}" class="btn-o">Shiko financat</a>
    </div>
</div>

{{-- 4 stat cards --}}
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card">
        <div class="stat-label">Të ardhura totale</div>
        <div class="stat-val" style="color:#1a9e5c;">€{{ number_format($seasonIncome,0) }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">sezoni aktual</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Shpenzime totale</div>
        <div class="stat-val" style="color:#e24b4a;">€{{ number_format($seasonExpense,0) }}</div>
        <div class="stat-sub">sezoni aktual</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kuota të mbledhura</div>
        <div class="stat-val">€{{ number_format($feeStats['paid'],0) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Bilanci neto</div>
        @php $net = $seasonIncome - $seasonExpense; @endphp
        <div class="stat-val" style="color:{{ $net >= 0 ? '#1a9e5c' : '#e24b4a' }};">
            {{ $net >= 0 ? '+' : '' }}€{{ number_format($net,0) }}
        </div>
    </div>
</div>

{{-- Trend chart (bar) --}}
<div class="card" style="margin-bottom:12px;">
    <div class="card-head">
        <span class="card-title">Trendet financiare — 12 muajt e fundit</span>
        <div style="display:flex;gap:12px;font-size:10px;">
            <span style="display:flex;align-items:center;gap:4px;color:#6b6b6b;"><span style="width:8px;height:8px;border-radius:2px;background:#1a9e5c;display:inline-block;"></span>Të ardhura</span>
            <span style="display:flex;align-items:center;gap:4px;color:#6b6b6b;"><span style="width:8px;height:8px;border-radius:2px;background:#e24b4a;display:inline-block;"></span>Shpenzime</span>
        </div>
    </div>
    <div style="overflow-x:auto;">
        @php $maxVal = $trend->flatMap(fn($t) => [$t['income'],$t['expense']])->max() ?: 1; @endphp
        <div style="display:flex;gap:4px;align-items:flex-end;padding:14px;min-width:580px;">
            @foreach($trend as $t)
            @php
                $ih = max(3, round($t['income'] /$maxVal*110));
                $eh = max(3, round($t['expense']/$maxVal*110));
            @endphp
            <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:2px;">
                <div style="display:flex;gap:2px;align-items:flex-end;height:120px;">
                    <div style="width:10px;height:{{ $ih }}px;background:#1a9e5c;border-radius:2px 2px 0 0;" title="€{{ number_format($t['income'],0) }}"></div>
                    <div style="width:10px;height:{{ $eh }}px;background:#e24b4a;border-radius:2px 2px 0 0;" title="€{{ number_format($t['expense'],0) }}"></div>
                </div>
                <span style="font-size:8.5px;color:#9a9a9a;writing-mode:vertical-rl;transform:rotate(180deg);height:32px;">{{ $t['label'] }}</span>
            </div>
            @endforeach
        </div>
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">Muaji</th>
                <th style="color:#1a9e5c;">Të ardhura</th>
                <th style="color:#e24b4a;">Shpenzime</th>
                <th>Bilanci</th>
            </tr></thead>
            <tbody>
                @foreach($trend as $t)
                @php $b = $t['income'] - $t['expense']; @endphp
                <tr>
                    <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;">{{ $t['label'] }}</td>
                    <td style="font-size:12px;color:#1a9e5c;font-weight:500;">€{{ number_format($t['income'],2) }}</td>
                    <td style="font-size:12px;color:#e24b4a;">€{{ number_format($t['expense'],2) }}</td>
                    <td style="font-size:12px;font-weight:600;color:{{ $b >= 0 ? '#1a9e5c' : '#e24b4a' }};">
                        {{ $b >= 0 ? '+' : '' }}€{{ number_format($b,2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

    {{-- Fee summary --}}
    <div class="card">
        <div class="card-head">
            <span class="card-title">Kuotat e anëtarësisë</span>
            <a href="{{ route('admin.finance.fees') }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Detajet</a>
        </div>
        <div style="padding:12px 14px;">
            @foreach([
                ['Kuota të mbledhura',  $feeStats['paid'],    '#1a9e5c'],
                ['Kuota të vonuara',    $feeStats['delayed'], '#e24b4a'],
                ['Kuota të papaguara',  $feeStats['unpaid'],  '#f5a623'],
            ] as [$lbl,$val,$col])
            <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid #f5f5f5;font-size:12px;">
                <span style="color:#6b6b6b;">{{ $lbl }}</span>
                <span style="font-weight:500;color:{{ $col }};">€{{ number_format($val,2) }}</span>
            </div>
            @endforeach
            <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 0;font-size:12px;">
                <span style="color:#6b6b6b;">Norma e mbledhjes</span>
                <span style="font-weight:600;color:#1a9e5c;">{{ $feeStats['rate'] }}%</span>
            </div>
        </div>
    </div>

    {{-- Expenses by category --}}
    <div class="card">
        <div class="card-head">
            <span class="card-title">Shpenzimet sipas kategorisë</span>
            <a href="{{ route('admin.finance.expenses') }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Detajet</a>
        </div>
        <div style="padding:12px 14px;">
            @php
                $catLabels = ['salary'=>'Paga stafi','equipment'=>'Pajisjet','travel'=>'Udhëtimi','maintenance'=>'Mirëmbajtja','other'=>'Të tjera'];
                $catColors = ['salary'=>'#185fa5','equipment'=>'#f5a623','travel'=>'#1a9e5c','maintenance'=>'#ba7517','other'=>'#888780'];
            @endphp
            @foreach(['salary','equipment','travel','maintenance','other'] as $cat)
            @php
                $val = $expByCategory[$cat] ?? 0;
                $pct = $totalExp > 0 ? round($val/$totalExp*100) : 0;
            @endphp
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span style="font-size:11px;color:#6b6b6b;min-width:90px;">{{ $catLabels[$cat] }}</span>
                <div style="flex:1;height:5px;border-radius:3px;background:#f0f0f0;">
                    <div style="height:5px;border-radius:3px;background:{{ $catColors[$cat] }};width:{{ $pct }}%;"></div>
                </div>
                <span style="font-size:11px;font-weight:500;color:{{ $catColors[$cat] }};min-width:36px;text-align:right;">{{ $pct }}%</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
