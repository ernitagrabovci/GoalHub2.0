@extends('layouts.admin')
@section('title', 'Raportet financiare')
@section('module-label', 'Financat')

@section('sidebar-nav')
@include('admin.finance._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Raportet financiare</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Analizë e plotë financiare</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">

    {{-- Raporti mujor --}}
    <div class="card">
        <div class="card-head"><span class="card-title">Raporti mujor</span></div>
        <div style="padding:14px;">
            @php $currentMonth = $months->first(); @endphp
            <div style="margin-bottom:12px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Muaji</label>
                <select class="select" style="width:100%;" id="month-select" onchange="updateMonthReport(this.value)">
                    @foreach($months as $i => $m)
                    <option value="{{ $i }}">{{ $m['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div style="background:#f8f8f8;border-radius:8px;padding:10px 12px;margin-bottom:12px;" id="month-summary">
                <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #f0f0f0;font-size:12px;">
                    <span style="color:#6b6b6b;">Të ardhura</span>
                    <span style="font-weight:500;color:#1a9e5c;" id="m-income">€{{ number_format($currentMonth['income'],2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #f0f0f0;font-size:12px;">
                    <span style="color:#6b6b6b;">Shpenzime</span>
                    <span style="font-weight:500;color:#e24b4a;" id="m-expense">€{{ number_format($currentMonth['expense'],2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:12px;">
                    <span style="color:#6b6b6b;">Bilanci neto</span>
                    @php $mBalance = $currentMonth['income'] - $currentMonth['expense']; @endphp
                    <span style="font-weight:500;color:{{ $mBalance >= 0 ? '#1a9e5c' : '#e24b4a' }};" id="m-balance">
                        {{ $mBalance >= 0 ? '+' : '' }}€{{ number_format($mBalance,2) }}
                    </span>
                </div>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('admin.finance.fees') }}" class="btn" style="flex:1;text-align:center;text-decoration:none;">Shiko kuotat</a>
                <a href="{{ route('admin.finance.expenses') }}" class="btn-o" style="flex:1;text-align:center;text-decoration:none;">Shiko shpenzimet</a>
            </div>
        </div>
    </div>

    {{-- Raporti i sezonit --}}
    <div class="card">
        <div class="card-head"><span class="card-title">Raporti i sezonit</span></div>
        <div style="padding:14px;">
            <div style="background:#f8f8f8;border-radius:8px;padding:10px 12px;margin-bottom:12px;">
                @foreach([
                    ['Të ardhura totale',    $seasonIncome,              '#1a9e5c'],
                    ['Shpenzime totale',     $seasonExpense,             '#e24b4a'],
                    ['Bilanci neto',         $seasonIncome-$seasonExpense, ($seasonIncome-$seasonExpense >= 0 ? '#1a9e5c' : '#e24b4a')],
                ] as [$lbl, $val, $col])
                <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #f0f0f0;font-size:12px;">
                    <span style="color:#6b6b6b;">{{ $lbl }}</span>
                    <span style="font-weight:500;color:{{ $col }};">{{ $val >= 0 ? '' : '-' }}€{{ number_format(abs($val),2) }}</span>
                </div>
                @endforeach
                <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:12px;">
                    <span style="color:#6b6b6b;">Kuota të mbledhura</span>
                    <span style="font-weight:500;">€{{ number_format($seasonIncome,2) }}</span>
                </div>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('admin.finance.fees') }}" class="btn" style="flex:1;text-align:center;text-decoration:none;">Detajet</a>
                <a href="{{ route('admin.finance.invoices') }}" class="btn-o" style="flex:1;text-align:center;text-decoration:none;">Faturat</a>
            </div>
        </div>
    </div>
</div>

{{-- Trendi mujor --}}
<div class="card">
    <div class="card-head">
        <span class="card-title">Trendet mujore — 12 muajt e fundit</span>
        <div style="display:flex;gap:12px;font-size:10px;">
            <span style="display:flex;align-items:center;gap:4px;color:#6b6b6b;"><span style="width:8px;height:8px;border-radius:2px;background:#1a9e5c;display:inline-block;"></span>Të ardhura</span>
            <span style="display:flex;align-items:center;gap:4px;color:#6b6b6b;"><span style="width:8px;height:8px;border-radius:2px;background:#e24b4a;display:inline-block;"></span>Shpenzime</span>
        </div>
    </div>
    <div style="padding:14px;overflow-x:auto;">
        @php $maxVal = $months->flatMap(fn($m) => [$m['income'], $m['expense']])->max() ?: 1; @endphp
        <div style="display:flex;gap:6px;align-items:flex-end;min-width:600px;">
            @foreach($months->reverse() as $m)
            @php
                $incH = max(4, round($m['income']/$maxVal*120));
                $expH = max(4, round($m['expense']/$maxVal*120));
            @endphp
            <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:2px;">
                <div style="display:flex;gap:2px;align-items:flex-end;height:130px;">
                    <div style="width:10px;height:{{ $incH }}px;background:#1a9e5c;border-radius:2px 2px 0 0;" title="€{{ number_format($m['income'],0) }}"></div>
                    <div style="width:10px;height:{{ $expH }}px;background:#e24b4a;border-radius:2px 2px 0 0;" title="€{{ number_format($m['expense'],0) }}"></div>
                </div>
                <span style="font-size:9px;color:#9a9a9a;white-space:nowrap;writing-mode:vertical-rl;transform:rotate(180deg);height:36px;line-height:1;">{{ $m['label'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">Muaji</th>
                <th style="color:#1a9e5c;">Të ardhura</th>
                <th style="color:#e24b4a;">Shpenzime</th>
                <th>Bilanci</th>
            </tr></thead>
            <tbody>
                @foreach($months as $m)
                @php $bal = $m['income'] - $m['expense']; @endphp
                <tr>
                    <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;">{{ $m['label'] }}</td>
                    <td style="font-size:12px;color:#1a9e5c;font-weight:500;">€{{ number_format($m['income'],2) }}</td>
                    <td style="font-size:12px;color:#e24b4a;">€{{ number_format($m['expense'],2) }}</td>
                    <td style="font-size:12px;font-weight:600;color:{{ $bal >= 0 ? '#1a9e5c' : '#e24b4a' }};">
                        {{ $bal >= 0 ? '+' : '' }}€{{ number_format($bal,2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
var monthData = @json($months->values());
function updateMonthReport(idx) {
    var m = monthData[idx];
    document.getElementById('m-income').textContent  = '€' + parseFloat(m.income).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('m-expense').textContent = '€' + parseFloat(m.expense).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    var bal = m.income - m.expense;
    var el  = document.getElementById('m-balance');
    el.textContent = (bal >= 0 ? '+' : '') + '€' + Math.abs(bal).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    el.style.color = bal >= 0 ? '#1a9e5c' : '#e24b4a';
}
</script>

@endsection
