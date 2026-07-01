@extends('layouts.admin')
@section('title', __('Kartela mjekësore'))
@section('module-label', __('Mjeku'))

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="margin-bottom:14px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Kartela mjekësore') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Statusi shëndetësor i lojtarëve') }}</div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Aktivë') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['active'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">{{ __('gati për lojë') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #e24b4a;">
        <div class="stat-label">{{ __('Lënduar') }}</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['injured'] }}</div>
        <div class="stat-sub" style="color:#e24b4a;">{{ __('pa lojë') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #f5a623;">
        <div class="stat-label">{{ __('Rehabilitim') }}</div>
        <div class="stat-val" style="color:#f5a623;">{{ $stats['rehabilitation'] }}</div>
        <div class="stat-sub" style="color:#f5a623;">{{ __('kthim në progres') }}</div>
    </div>
</div>

{{-- Players with issues --}}
<div class="card" style="margin-bottom:12px;border:1.5px solid #1a9e5c;">
    <div class="card-head"><span class="card-title">{{ __('Lojtarët me probleme mjekësore') }}</span></div>
    @if($injured->isEmpty())
    <div style="padding:24px;text-align:center;color:#9a9a9a;font-size:12px;">
        {{ __('Të gjithë lojtarët janë aktivë. Asnjë lëndim i regjistruar.') }}
    </div>
    @else
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;"></th>
                <th>{{ __('Emri') }}</th><th>{{ __('Ekipi') }}</th><th>{{ __('Statusi') }}</th>
                <th>{{ __('Lëndimi i fundit') }}</th><th>{{ __('Kthimi i pritshëm') }}</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @foreach($injured as $p)
                @php
                    $latestInj = $p->injuries->first();
                    $pill = $p->health_status==='injured' ? 'pill-r' : 'pill-y';
                    $label= $p->health_status==='injured' ? __('Lënduar') : ($p->health_status==='rehabilitation' ? __('Rehabilitim') : __('Pezulluar'));
                @endphp
                <tr>
                    <td style="padding-left:14px;">
                        <div class="av-sm" style="background:#f0f0f0;color:#6b6b6b;font-size:10px;">
                            {{ strtoupper(substr($p->user->name,0,2)) }}
                        </div>
                    </td>
                    <td class="name">{{ $p->user->name }}</td>
                    <td style="font-size:11px;">{{ $p->team?->name ?? '—' }}</td>
                    <td><span class="pill {{ $pill }}">{{ $label }}</span></td>
                    <td style="font-size:11px;">{{ $latestInj?->injury_type ?? '—' }}</td>
                    <td style="font-size:11px;color:{{ $latestInj?->expected_return?->isPast() ? '#e24b4a' : '#6b6b6b' }};">
                        {{ $latestInj?->expected_return?->format('d/m/Y') ?? '—' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Lëndimet --}}
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Lëndimet') }}</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $injuries->total() }} {{ __('gjithsej') }}</span>
    </div>
    <form method="GET" action="{{ route('admin.players.medical') }}"
          style="padding:10px 14px;border-bottom:1px solid #f0f0f0;display:flex;gap:8px;flex-wrap:wrap;">
        <select name="team_id" class="select" onchange="this.form.submit()">
            <option value="">{{ __('Të gjitha ekipet') }}</option>
            @foreach($teams as $t)
            <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
            @endforeach
        </select>
        <select name="status" class="select" onchange="this.form.submit()">
            <option value="">{{ __('Të gjitha statuset') }}</option>
            <option value="injured"        {{ request('status')==='injured'        ?'selected':'' }}>{{ __('I Lënduar') }}</option>
            <option value="rehabilitation" {{ request('status')==='rehabilitation' ?'selected':'' }}>{{ __('Rehabilitim') }}</option>
            <option value="recovered"      {{ request('status')==='recovered'      ?'selected':'' }}>{{ __('Shëruar') }}</option>
        </select>
    </form>
    @if($injuries->isEmpty())
    <div style="padding:24px;text-align:center;color:#9a9a9a;font-size:12px;">{{ __('Asnjë lëndim i regjistruar.') }}</div>
    @else
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Lojtari') }}</th>
                <th>{{ __('Ekipi') }}</th><th>{{ __('Lloji') }}</th><th>{{ __('Ndodhi gjatë') }}</th>
                <th>{{ __('Data') }}</th><th>{{ __('Statusi') }}</th><th>{{ __('Kthimi') }}</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @foreach($injuries as $inj)
                @php
                    $sl = ['injured'=>'pill-r','rehabilitation'=>'pill-y','recovered'=>'pill-g'];
                    $ll = ['injured'=>__('Lënduar'),'rehabilitation'=>__('Rehabilitim'),'recovered'=>__('Shëruar')];
                    $dl = ['training'=>__('Stërvitje'),'match'=>__('Ndeshje'),'other'=>__('Tjetër')];
                @endphp
                <tr>
                    <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;">{{ $inj->player?->user?->name ?? '—' }}</td>
                    <td style="font-size:11px;color:#6b6b6b;">{{ $inj->player?->team?->name ?? '—' }}</td>
                    <td style="font-size:11px;">{{ $inj->injury_type }}</td>
                    <td style="font-size:11px;">{{ $dl[$inj->occurred_during] ?? $inj->occurred_during }}</td>
                    <td style="font-size:11px;color:#9a9a9a;">{{ $inj->injury_date->format('d/m/Y') }}</td>
                    <td><span class="pill {{ $sl[$inj->status] ?? 'pill-gr' }}">{{ $ll[$inj->status] ?? '—' }}</span></td>
                    <td style="font-size:11px;color:#9a9a9a;">{{ $inj->expected_return?->format('d/m/Y') ?? '—' }}</td>
                    <td style="padding-right:14px;">
                        <a href="{{ route('admin.medical.show', $inj) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">{{ __('Shiko') }}</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($injuries->hasPages())
    <div style="padding:10px 14px;border-top:1px solid #f0f0f0;">{{ $injuries->links() }}</div>
    @endif
    @endif
</div>

@endsection
