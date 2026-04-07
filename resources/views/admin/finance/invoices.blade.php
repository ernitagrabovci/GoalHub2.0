@extends('layouts.admin')
@section('title', 'Faturat')
@section('module-label', 'Financat')

@section('sidebar-nav')
@include('admin.finance._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Faturat</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Faturat zyrtare të klubit</div>
    </div>
    <button class="btn" onclick="document.getElementById('modal-fature').style.display='flex'">+ Krijo faturë</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card">
        <div class="stat-label">Faturat aktive</div>
        <div class="stat-val">{{ $stats['active'] }}</div>
        <div class="stat-sub">€{{ number_format($stats['total'],0) }} total</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Të paguara</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['paid'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Të vonuara</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['overdue'] }}</div>
    </div>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.finance.invoices') }}" style="display:flex;gap:8px;margin-bottom:14px;">
    <select name="status" class="select" onchange="this.form.submit()">
        <option value="">Të gjitha</option>
        <option value="unpaid"  {{ request('status')==='unpaid'?'selected':'' }}>E papaguar</option>
        <option value="paid"    {{ request('status')==='paid'?'selected':'' }}>E paguar</option>
        <option value="overdue" {{ request('status')==='overdue'?'selected':'' }}>E vonuar</option>
    </select>
    @if(request('status'))
    <a href="{{ route('admin.finance.invoices') }}" class="btn-o">Pastro</a>
    @endif
</form>

{{-- Table --}}
<div class="card">
    <div class="card-head">
        <span class="card-title">Lista e faturave</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $invoices->total() }} rekorde</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">Nr. Faturës</th>
                <th>Klienti</th><th>Shuma</th><th>Data</th>
                <th>Afati</th><th>Statusi</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @php
                    $sp = ['paid'=>'pill-g','unpaid'=>'pill-gr','overdue'=>'pill-r'];
                    $sl = ['paid'=>'E paguar','unpaid'=>'E papaguar','overdue'=>'E vonuar'];
                @endphp
                @forelse($invoices as $inv)
                <tr>
                    <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;">{{ $inv->invoice_number }}</td>
                    <td class="name">{{ $inv->client }}</td>
                    <td style="font-size:13px;font-weight:600;color:#1a9e5c;">€{{ number_format($inv->amount,2) }}</td>
                    <td style="font-size:11px;color:#9a9a9a;">{{ $inv->invoice_date->format('d/m/Y') }}</td>
                    <td style="font-size:11px;color:{{ $inv->due_date->isPast() && $inv->status !== 'paid' ? '#e24b4a' : '#6b6b6b' }};">
                        {{ $inv->due_date->format('d/m/Y') }}
                    </td>
                    <td><span class="pill {{ $sp[$inv->status] ?? 'pill-gr' }}">{{ $sl[$inv->status] ?? '—' }}</span></td>
                    <td style="padding-right:14px;">
                        @if($inv->status !== 'paid')
                        <form method="POST" action="{{ route('admin.finance.invoices.pay', $inv) }}" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-o" style="font-size:11px;padding:3px 9px;">Shëno paguar</button>
                        </form>
                        @else
                        <span style="font-size:10px;color:#9a9a9a;">{{ $inv->paid_at?->format('d/m/Y') }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                    Nuk ka fatura.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div style="padding:10px 14px;border-top:1px solid #f5f5f5;">
        {{ $invoices->links() }}
    </div>
    @endif
</div>

{{-- Modal: Krijo faturë --}}
<div id="modal-fature" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;">
    <div style="background:#fff;border-radius:12px;border:0.5px solid #e0e0e0;padding:20px;width:420px;max-height:90vh;overflow-y:auto;">
        <div style="font-size:14px;font-weight:500;color:#1a1a1a;margin-bottom:14px;">Krijo faturë të re</div>
        <form method="POST" action="{{ route('admin.finance.invoices.store') }}">
        @csrf
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Klienti / Destinatari *</label>
            <input type="text" name="client" class="input" style="width:100%;" placeholder="p.sh. Bashkia e Prishtinës" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Shuma (€) *</label>
                <input type="number" name="amount" step="0.01" min="0.01" class="input" style="width:100%;" placeholder="500" required>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Afati i pagesës *</label>
                <input type="date" name="due_date" class="input" style="width:100%;" required>
            </div>
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Përshkrimi i shërbimit</label>
            <textarea name="description" class="input" rows="3" placeholder="Shërbime sportive..." style="width:100%;resize:vertical;"></textarea>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="document.getElementById('modal-fature').style.display='none'">Anulo</button>
            <button type="submit" class="btn">Krijo faturën</button>
        </div>
        </form>
    </div>
</div>

<script>
document.getElementById('modal-fature').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

@endsection
