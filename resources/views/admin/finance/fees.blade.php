@extends('layouts.admin')
@section('title', 'Kuotat e anëtarësisë')
@section('module-label', 'Financat')

@section('sidebar-nav')
@include('admin.finance._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Kuotat e anëtarësisë</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Menaxhimi i pagesave të lojtarëve</div>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card">
        <div class="stat-label">Kuota të mbledhura</div>
        <div class="stat-val" style="color:#1a9e5c;">€{{ number_format($stats['collected'],0) }}</div>
        <div class="stat-sub">{{ $stats['paid'] }} kuota të paguara</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kuota të vonuara</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['delayed'] + $stats['critical'] }}</div>
        <div class="stat-sub" style="color:#e24b4a;">lojtarë</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kuota të papaguara</div>
        <div class="stat-val" style="color:#f5a623;">{{ $stats['unpaid'] }}</div>
        <div class="stat-sub">€{{ number_format($stats['pending'],0) }} total</div>
    </div>
</div>


{{-- Filters --}}
<form method="GET" action="{{ route('admin.finance.fees') }}" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
    <select name="team_id" class="select" onchange="this.form.submit()">
        <option value="">Të gjitha ekipet</option>
        @foreach($teams as $t)
        <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
        @endforeach
    </select>
    <select name="status" class="select" onchange="this.form.submit()">
        <option value="">Të gjitha statuset</option>
        <option value="paid"     {{ request('status')==='paid'?'selected':'' }}>Paguar</option>
        <option value="unpaid"   {{ request('status')==='unpaid'?'selected':'' }}>Papaguar</option>
        <option value="delayed"  {{ request('status')==='delayed'?'selected':'' }}>Vonuar</option>
        <option value="critical" {{ request('status')==='critical'?'selected':'' }}>Kritike</option>
    </select>
    @if(request('team_id') || request('status'))
    <a href="{{ route('admin.finance.fees') }}" class="btn-o">Pastro</a>
    @endif
</form>

{{-- Table --}}
<div class="card">
    <div class="card-head">
        <span class="card-title">Lista e kuotave</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $fees->total() }} rekorde</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">Lojtari</th>
                <th>Ekipi</th><th>Muaji</th>
                <th>Shuma</th><th>Zbritja</th><th>Finale</th>
                <th>Afati</th><th>Statusi</th>
                <th>Pagesa</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @forelse($fees as $fee)
                @php
                    $sp = ['paid'=>'pill-g','unpaid'=>'pill-gr','delayed'=>'pill-y','critical'=>'pill-r'];
                    $sl = ['paid'=>'Paguar','unpaid'=>'Papaguar','delayed'=>'Vonuar','critical'=>'Kritike'];
                @endphp
                <tr>
                    <td style="padding-left:14px;" class="name">{{ $fee->player->user->name }}</td>
                    <td style="font-size:11px;">{{ $fee->player->team?->name ?? '—' }}</td>
                    <td style="font-size:11px;">{{ $fee->month->format('M Y') }}</td>
                    <td style="font-size:12px;color:#1a1a1a;">€{{ number_format($fee->amount,2) }}</td>
                    <td style="font-size:11px;color:{{ $fee->discount > 0 ? '#534ab7' : '#9a9a9a' }};">
                        {{ $fee->discount > 0 ? '-€'.number_format($fee->discount,2) : '—' }}
                        @if($fee->discount_note)
                        <div style="font-size:10px;color:#9a9a9a;">{{ $fee->discount_note }}</div>
                        @endif
                    </td>
                    <td style="font-size:13px;font-weight:600;color:#1a1a1a;">€{{ number_format($fee->final_amount,2) }}</td>
                    <td style="font-size:11px;color:{{ $fee->due_date->isPast() && $fee->status !== 'paid' ? '#e24b4a' : '#6b6b6b' }};">
                        {{ $fee->due_date->format('d/m/Y') }}
                    </td>
                    <td><span class="pill {{ $sp[$fee->status] ?? 'pill-gr' }}">{{ $sl[$fee->status] ?? '—' }}</span></td>
                    <td style="font-size:11px;color:#9a9a9a;">{{ $fee->paid_at ? $fee->paid_at->format('d/m/Y') : '—' }}</td>
                    <td style="padding-right:14px;">
                        <a href="{{ route('admin.finance.show', $fee) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Detajet</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">Nuk ka kuota.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($fees->hasPages())
    <div style="padding:10px 14px;border-top:1px solid #f5f5f5;">
        {{ $fees->links() }}
    </div>
    @endif
</div>


@endsection
