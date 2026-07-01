@extends('layouts.admin')
@section('title', __('Raporti i pagesave'))
@section('module-label', __('Pagesat'))

@section('sidebar-nav')
@include('admin.finance._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="margin-bottom:14px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Raporti i pagesave') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Përmbledhje e kuotave të mbledhura') }}</div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">

    {{-- Raporti mujor --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Raporti mujor') }}</span></div>
        <div style="padding:14px;">
            @php $currentMonth = $months->first(); @endphp
            <div style="margin-bottom:12px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Muaji') }}</label>
                <select class="select" style="width:100%;" id="month-select" onchange="updateMonthReport(this.value)">
                    @foreach($months as $i => $m)
                    <option value="{{ $i }}">{{ $m['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div style="background:#f8f8f8;border-radius:8px;padding:10px 12px;">
                <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #f0f0f0;font-size:12px;">
                    <span style="color:#6b6b6b;">{{ __('Pagesa të mbledhura') }}</span>
                    <span style="font-weight:500;color:#1a9e5c;" id="m-collected">€{{ number_format($currentMonth['collected'],2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:12px;">
                    <span style="color:#6b6b6b;">{{ __('Pagesa në pritje') }}</span>
                    <span style="font-weight:500;color:#e24b4a;" id="m-pending">€{{ number_format($currentMonth['pending'],2) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Raporti i sezonit --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Sezoni aktual') }}</span></div>
        <div style="padding:14px;">
            <div style="background:#f8f8f8;border-radius:8px;padding:10px 12px;">
                <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #f0f0f0;font-size:12px;">
                    <span style="color:#6b6b6b;">{{ __('Gjithsej të mbledhura') }}</span>
                    <span style="font-weight:500;color:#1a9e5c;">€{{ number_format($seasonCollected,2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:12px;">
                    <span style="color:#6b6b6b;">{{ __('Gjithsej në pritje') }}</span>
                    <span style="font-weight:500;color:#e24b4a;">€{{ number_format($seasonPending,2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabela mujore --}}
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Detajet mujore — 12 muajt e fundit') }}</span>
        <button class="btn-o" style="font-size:11px;" onclick="window.print()">{{ __('Eksporto') }}</button>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Muaji') }}</th>
                <th style="color:#1a9e5c;">{{ __('Të mbledhura') }}</th>
                <th style="color:#e24b4a;">{{ __('Në pritje') }}</th>
            </tr></thead>
            <tbody>
                @foreach($months as $m)
                <tr>
                    <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;">{{ $m['label'] }}</td>
                    <td style="font-size:12px;color:#1a9e5c;font-weight:500;">€{{ number_format($m['collected'],2) }}</td>
                    <td style="font-size:12px;color:#e24b4a;">€{{ number_format($m['pending'],2) }}</td>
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
    document.getElementById('m-collected').textContent = '€' + parseFloat(m.collected).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('m-pending').textContent   = '€' + parseFloat(m.pending).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}
</script>

@endsection
