@extends('layouts.admin')
@section('title', 'Detajet e kuotës')
@section('module-label', 'Financat')

@section('sidebar-nav')
@include('admin.finance._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Detajet e kuotës</div>
    <a href="{{ route('admin.finance.fees') }}" class="btn-o">← Kthehu</a>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:start;">

    {{-- Info --}}
    <div class="card">
        <div class="card-head"><span class="card-title">Informacioni i kuotës</span></div>
        <div style="padding:12px 14px;display:flex;flex-direction:column;gap:0;">
            @php
                function fRow($l,$v,$c='#1a1a1a'){
                    return '<div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f5f5f5;">
                        <span style="font-size:11px;color:#9a9a9a;">'.$l.'</span>
                        <span style="font-size:12px;font-weight:500;color:'.$c.';">'.$v.'</span></div>';
                }
                $sp = ['paid'=>'#1a9e5c','unpaid'=>'#6b6b6b','delayed'=>'#f5a623','critical'=>'#e24b4a'];
                $sl = ['paid'=>'Paguar','unpaid'=>'Papaguar','delayed'=>'Vonuar','critical'=>'Kritike'];
            @endphp
            {!! fRow('Lojtari',    $fee->player->user->name) !!}
            {!! fRow('Ekipi',      $fee->player->team?->name ?? '—') !!}
            {!! fRow('Muaji',      $fee->month->format('F Y')) !!}
            {!! fRow('Shuma',      '€'.number_format($fee->amount,2), '#1a9e5c') !!}
            {!! fRow('Afati',      $fee->due_date->format('d/m/Y')) !!}
            {!! fRow('Statusi',    $sl[$fee->status] ?? '—', $sp[$fee->status] ?? '#6b6b6b') !!}
            @if($fee->paid_at)
            {!! fRow('U pagua',         $fee->paid_at->format('d/m/Y'), '#1a9e5c') !!}
            {!! fRow('Metoda',          ucfirst(str_replace('_',' ',$fee->payment_method ?? '—'))) !!}
            @if($fee->invoice_number)
            {!! fRow('Nr. Fatura',      $fee->invoice_number) !!}
            @endif
            @if($fee->transaction_number)
            {!! fRow('Nr. Transaksioni',$fee->transaction_number) !!}
            @endif
            @if($fee->authorization_number)
            {!! fRow('Nr. Autorizimi',  $fee->authorization_number) !!}
            @endif
            @endif
        </div>
    </div>

    {{-- Regjistro pagesën --}}
    @if($fee->status !== 'paid')
    <div class="card">
        <div class="card-head"><span class="card-title">Regjistro pagesën</span></div>
        <div style="padding:14px;">
            <form method="POST" action="{{ route('admin.finance.pay', $fee) }}" enctype="multipart/form-data" id="payForm">
            @csrf @method('PATCH')
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Metoda e pagesës *</label>
                <select name="method" class="select" style="width:100%;" id="methodSel" onchange="toggleMethodFields(this.value)" required>
                    <option value="cash">Kesh</option>
                    <option value="bank_transfer">Transfer Bankar</option>
                    <option value="card">Kartë</option>
                </select>
            </div>
            <div id="field-cash" style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Nr. Fatura</label>
                <input type="text" name="invoice_number" class="input" style="width:100%;" placeholder="F-2025-001">
            </div>
            <div id="field-bank" style="display:none;margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Nr. Transaksioni</label>
                <input type="text" name="transaction_number" class="input" style="width:100%;" placeholder="TRX-...">
            </div>
            <div id="field-card" style="display:none;margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Nr. Autorizimi</label>
                <input type="text" name="authorization_number" class="input" style="width:100%;" placeholder="AUTH-...">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Dokumenti (opsional)</label>
                <input type="file" name="document" accept=".pdf,.jpg,.png" style="font-size:12px;width:100%;">
            </div>
            <button type="submit" class="btn" style="width:100%;">Regjistro pagesën</button>
            </form>
        </div>
    </div>
    @else
    <div class="card" style="display:flex;align-items:center;justify-content:center;min-height:200px;">
        <div style="text-align:center;">
            <div style="width:48px;height:48px;border-radius:50%;background:#e8f7f0;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path d="M5 11l4 4 8-8" stroke="#1a9e5c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div style="font-weight:500;color:#1a9e5c;font-size:14px;">Kuota është paguar</div>
            <div style="font-size:11px;color:#9a9a9a;margin-top:4px;">{{ $fee->paid_at->format('d M Y') }}</div>
        </div>
    </div>
    @endif

</div>

<script>
function toggleMethodFields(val) {
    document.getElementById('field-cash').style.display = val === 'cash' ? 'block' : 'none';
    document.getElementById('field-bank').style.display = val === 'bank_transfer' ? 'block' : 'none';
    document.getElementById('field-card').style.display = val === 'card' ? 'block' : 'none';
}
</script>

@endsection
