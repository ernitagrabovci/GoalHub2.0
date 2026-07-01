@extends('layouts.admin')
@section('title', __('Pasqyra financiare'))
@section('module-label', __('Pagesat'))

@section('sidebar-nav')
@include('admin.finance._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Pasqyra financiare') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">FC Prishtina · {{ now()->format('F Y') }}</div>
    </div>
</div>

{{-- 4 kryekartela --}}
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card">
        <div class="stat-label">{{ __('Të ardhura') }} ({{ now()->format('M') }})</div>
        <div class="stat-val" style="color:#1a9e5c;">€{{ number_format($incomeMonth,0) }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">{{ __('kuota të mbledhura') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">{{ __('Shpenzime') }} ({{ now()->format('M') }})</div>
        <div class="stat-val" style="color:#e24b4a;">€{{ number_format($expenseMonth,0) }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('muaji aktual') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">{{ __('Bilanci') }}</div>
        @php $balance = $incomeMonth - $expenseMonth; @endphp
        <div class="stat-val" style="color:{{ $balance >= 0 ? '#1a9e5c' : '#e24b4a' }};">
            {{ $balance >= 0 ? '+' : '' }}€{{ number_format($balance,0) }}
        </div>
        <div class="stat-sub" style="color:{{ $balance >= 0 ? '#1a9e5c' : '#e24b4a' }};">{{ $balance >= 0 ? __('Fitim') : __('Humbje') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">{{ __('Kuota të vonuara') }}</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $overdueCount }}</div>
        <div class="stat-sub" style="color:#e24b4a;">{{ __('lojtarë') }}</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">

    {{-- Statuset e kuotave --}}
    <div class="card">
        <div class="card-head"><span class="card-title">{{ __('Statuset e kuotave') }}</span>
            <a href="{{ route('admin.finance.fees') }}" class="btn-o" style="font-size:11px;padding:3px 9px;">{{ __('Shiko të gjitha') }}</a>
        </div>
        <div style="padding:14px;">
            @foreach([
                ['paid',     __('Paguar'),    '#1a9e5c', $feeStats['paid']],
                ['unpaid',   __('Papaguar'),  '#6b6b6b', $feeStats['unpaid']],
                ['delayed',  __('Vonuar'),    '#f5a623', $feeStats['delayed']],
                ['critical', __('Kritike'),   '#e24b4a', $feeStats['critical']],
            ] as [$s, $lbl, $col, $cnt])
            @php $total = array_sum($feeStats); $pct = $total > 0 ? round($cnt/$total*100) : 0; @endphp
            <div style="margin-bottom:10px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:3px;">
                    <span style="font-size:11px;color:#6b6b6b;">{{ $lbl }}</span>
                    <span style="font-size:11px;font-weight:500;color:{{ $col }};">{{ $cnt }}</span>
                </div>
                <div style="height:5px;border-radius:3px;background:#f0f0f0;">
                    <div style="height:5px;border-radius:3px;background:{{ $col }};width:{{ $pct }}%;"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Trendi 6-mujor --}}
    <div class="card">
        <div class="card-head"><span class="card-title">{{ __('Trendi 6-mujor') }}</span>
            <div style="display:flex;gap:10px;font-size:10px;">
                <span style="display:flex;align-items:center;gap:4px;color:#6b6b6b;"><span style="width:8px;height:8px;border-radius:2px;background:#1a9e5c;display:inline-block;"></span>{{ __('Të ardhura') }}</span>
                <span style="display:flex;align-items:center;gap:4px;color:#6b6b6b;"><span style="width:8px;height:8px;border-radius:2px;background:#e24b4a;display:inline-block;"></span>{{ __('Shpenzime') }}</span>
            </div>
        </div>
        <div style="padding:14px;">
            @php $maxVal = $trend->flatMap(fn($t) => [$t['income'], $t['expense']])->max() ?: 1; @endphp
            @foreach($trend as $t)
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:7px;">
                <span style="font-size:10px;color:#9a9a9a;min-width:52px;">{{ $t['label'] }}</span>
                <div style="flex:1;display:flex;flex-direction:column;gap:2px;">
                    <div style="height:5px;border-radius:2px;background:#f0f0f0;">
                        <div style="height:5px;border-radius:2px;background:#1a9e5c;width:{{ round($t['income']/$maxVal*100) }}%;"></div>
                    </div>
                    <div style="height:5px;border-radius:2px;background:#f0f0f0;">
                        <div style="height:5px;border-radius:2px;background:#e24b4a;width:{{ round($t['expense']/$maxVal*100) }}%;"></div>
                    </div>
                </div>
                <span style="font-size:10px;color:#1a9e5c;min-width:40px;text-align:right;">€{{ number_format($t['income'],0) }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Kuotat e vonuara --}}
@if($overdueFees->isNotEmpty())
<div class="card">
    <div class="card-head">
        <span class="card-title" style="color:#a32d2d;">{{ __('Kuotat e vonuara') }}</span>
        <a href="{{ route('admin.finance.fees') }}?status=delayed" class="btn-o" style="font-size:11px;padding:3px 9px;">{{ __('Shiko të gjitha') }}</a>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Lojtari') }}</th>
                <th>{{ __('Ekipi') }}</th><th>{{ __('Shuma') }}</th><th>{{ __('Afati') }}</th><th>{{ __('Statusi') }}</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @foreach($overdueFees as $fee)
                <tr>
                    <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;">{{ $fee->player->user->name }}</td>
                    <td style="font-size:11px;">{{ $fee->player->team?->name ?? '—' }}</td>
                    <td style="font-size:12px;font-weight:600;">€{{ number_format($fee->amount,2) }}</td>
                    <td style="font-size:11px;color:#e24b4a;">{{ $fee->due_date->format('d/m/Y') }}</td>
                    <td>
                        <span class="pill {{ $fee->status === 'critical' ? 'pill-r' : 'pill-y' }}">
                            {{ $fee->status === 'critical' ? __('Kritike') : __('Vonuar') }}
                        </span>
                    </td>
                    <td style="padding-right:14px;">
                        <a href="{{ route('admin.finance.show', $fee) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">{{ __('Detajet') }}</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
