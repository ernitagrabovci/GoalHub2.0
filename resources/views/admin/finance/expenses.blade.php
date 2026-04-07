@extends('layouts.admin')
@section('title', 'Shpenzimet')
@section('module-label', 'Financat')

@section('sidebar-nav')
@include('admin.finance._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Shpenzimet</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Menaxhimi i shpenzimeve të klubit</div>
    </div>
    <button class="btn" onclick="document.getElementById('modal-shpenzim').style.display='flex'">+ Shto shpenzim</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card">
        <div class="stat-label">Gjithsej ({{ now()->format('M') }})</div>
        <div class="stat-val" style="color:#e24b4a;">€{{ number_format($stats['total'],0) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Paga stafi</div>
        <div class="stat-val">€{{ number_format($stats['salary'],0) }}</div>
        @if($stats['total'] > 0)
        <div class="stat-sub">{{ round($stats['salary']/$stats['total']*100) }}%</div>
        @endif
    </div>
    <div class="stat-card">
        <div class="stat-label">Pajisje</div>
        <div class="stat-val">€{{ number_format($stats['equipment'],0) }}</div>
        @if($stats['total'] > 0)
        <div class="stat-sub">{{ round($stats['equipment']/$stats['total']*100) }}%</div>
        @endif
    </div>
    <div class="stat-card">
        <div class="stat-label">Të tjera</div>
        <div class="stat-val">€{{ number_format($stats['other'],0) }}</div>
        @if($stats['pending'] > 0)
        <div class="stat-sub" style="color:#f5a623;">{{ $stats['pending'] }} në pritje</div>
        @endif
    </div>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('admin.finance.expenses') }}" style="display:flex;gap:8px;margin-bottom:14px;">
    <select name="category" class="select" onchange="this.form.submit()">
        <option value="">Të gjitha kategoritë</option>
        @foreach(['salary'=>'Paga','equipment'=>'Pajisjet','travel'=>'Udhëtimi','maintenance'=>'Mirëmbajtja','other'=>'Tjetër'] as $v=>$l)
        <option value="{{ $v }}" {{ request('category')===$v?'selected':'' }}>{{ $l }}</option>
        @endforeach
    </select>
    <select name="status" class="select" onchange="this.form.submit()">
        <option value="">Të gjitha statuset</option>
        <option value="approved" {{ request('status')==='approved'?'selected':'' }}>Aprovuar</option>
        <option value="pending"  {{ request('status')==='pending'?'selected':'' }}>Në pritje</option>
    </select>
    @if(request('category') || request('status'))
    <a href="{{ route('admin.finance.expenses') }}" class="btn-o">Pastro</a>
    @endif
</form>

{{-- Table --}}
<div class="card">
    <div class="card-head">
        <span class="card-title">Historia e shpenzimeve</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $expenses->total() }} rekorde</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">Përshkrimi</th>
                <th>Kategoria</th><th>Shuma</th><th>Data</th>
                <th>Aprovuar nga</th><th>Statusi</th>
            </tr></thead>
            <tbody>
                @php
                    $catLabels = ['salary'=>'Paga','equipment'=>'Pajisjet','travel'=>'Udhëtimi','maintenance'=>'Mirëmbajtja','other'=>'Tjetër'];
                    $catPills  = ['salary'=>'pill-b','equipment'=>'pill-y','travel'=>'pill-gr','maintenance'=>'pill-gr','other'=>'pill-gr'];
                @endphp
                @forelse($expenses as $exp)
                <tr>
                    <td style="padding-left:14px;" class="name">{{ $exp->description }}</td>
                    <td><span class="pill {{ $catPills[$exp->category] ?? 'pill-gr' }}">{{ $catLabels[$exp->category] ?? $exp->category }}</span></td>
                    <td style="font-size:13px;font-weight:600;color:#e24b4a;">€{{ number_format($exp->amount,2) }}</td>
                    <td style="font-size:11px;color:#9a9a9a;">{{ $exp->expense_date->format('d/m/Y') }}</td>
                    <td style="font-size:11px;">{{ $exp->approver?->name ?? '—' }}</td>
                    <td>
                        <span class="pill {{ $exp->status === 'approved' ? 'pill-g' : 'pill-y' }}">
                            {{ $exp->status === 'approved' ? 'Aprovuar' : 'Në pritje' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                    Nuk ka shpenzime të regjistruara.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($expenses->hasPages())
    <div style="padding:10px 14px;border-top:1px solid #f5f5f5;">
        {{ $expenses->links() }}
    </div>
    @endif
</div>

{{-- Modal: Shto shpenzim --}}
<div id="modal-shpenzim" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;">
    <div style="background:#fff;border-radius:12px;border:0.5px solid #e0e0e0;padding:20px;width:420px;max-height:90vh;overflow-y:auto;">
        <div style="font-size:14px;font-weight:500;color:#1a1a1a;margin-bottom:14px;">Shto shpenzim të ri</div>
        <form method="POST" action="{{ route('admin.finance.expenses.store') }}">
        @csrf
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Përshkrimi *</label>
            <input type="text" name="description" class="input" style="width:100%;" placeholder="p.sh. Blerje topash" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Shuma (€) *</label>
                <input type="number" name="amount" step="0.01" min="0.01" class="input" style="width:100%;" placeholder="150" required>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Data *</label>
                <input type="date" name="expense_date" class="input" style="width:100%;" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Kategoria *</label>
            <select name="category" class="select" style="width:100%;" required>
                <option value="salary">Paga</option>
                <option value="equipment">Pajisjet</option>
                <option value="travel">Udhëtimi</option>
                <option value="maintenance">Mirëmbajtja</option>
                <option value="other">Tjetër</option>
            </select>
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Shënime</label>
            <textarea name="notes" class="input" rows="3" placeholder="Opsional..." style="width:100%;resize:vertical;"></textarea>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="document.getElementById('modal-shpenzim').style.display='none'">Anulo</button>
            <button type="submit" class="btn">Shto shpenzimin</button>
        </div>
        </form>
    </div>
</div>

<script>
document.getElementById('modal-shpenzim').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

@endsection
