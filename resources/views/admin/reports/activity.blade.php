@extends('layouts.admin')
@section('title', __('Aktiviteti i platformës'))
@section('module-label', __('Raportet'))

@section('sidebar-nav')
@include('admin.reports._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Aktiviteti i platformës') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Hyrjet dhe veprimet e përdoruesve') }}</div>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn-o">{{ __('Menaxho përdoruesit') }}</a>
</div>

{{-- 4 stat cards --}}
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Hyrje sot') }}</div>
        <div class="stat-val">{{ $stats['today'] }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Aktivë këtë javë') }}</div>
        <div class="stat-val">{{ $stats['week'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">
            {{ $stats['total'] > 0 ? round($stats['week']/$stats['total']*100) : 0 }}% {{ __('e total') }}
        </div>
    </div>
    <div class="stat-card" style="border-left:2px solid #f5a623;">
        <div class="stat-label">{{ __('Joaktivë (>30 ditë)') }}</div>
        <div class="stat-val" style="color:#f5a623;">{{ $stats['inactive'] }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #534ab7;">
        <div class="stat-label">{{ __('Gjithsej përdorues') }}</div>
        <div class="stat-val">{{ $stats['total'] }}</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

    {{-- Activity by role --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Aktiviteti sipas rolit') }}</span></div>
        <div style="padding:14px;">
            @php
                $roleColors = ['administrator'=>'#1a9e5c','trainer'=>'#1a9e5c','player'=>'#f5a623','parent'=>'#534ab7','financier'=>'#185fa5'];
                $roleLabels = ['administrator'=>__('Administrator'),'trainer'=>__('Trajner'),'player'=>__('Lojtar'),'parent'=>__('Prind'),'financier'=>__('Financier')];
            @endphp
            @foreach(['trainer','player','parent','financier','administrator'] as $role)
            @php
                $total  = $byRole[$role] ?? 0;
                $active = $activeByRole[$role] ?? 0;
                $pct    = $total > 0 ? round($active/$total*100) : 0;
                $col    = $roleColors[$role];
            @endphp
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                    <div style="display:flex;align-items:center;gap:6px;">
                        <span style="width:8px;height:8px;border-radius:50%;background:{{ $col }};display:inline-block;"></span>
                        <span style="font-size:11px;color:#6b6b6b;">{{ $roleLabels[$role] }}</span>
                    </div>
                    <div style="font-size:11px;color:#9a9a9a;">{{ $active }} / {{ $total }}</div>
                </div>
                <div style="height:7px;border-radius:4px;background:#f0f0f0;">
                    <div style="height:7px;border-radius:4px;background:{{ $col }};width:{{ $pct }}%;"></div>
                </div>
                <div style="font-size:9px;color:#9a9a9a;margin-top:2px;">{{ $pct }}% {{ __('aktiv këtë javë') }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Recent logins log --}}
    <div class="card">
        <div class="card-head">
            <span class="card-title">{{ __('Hyrjet e fundit') }}</span>
            <span style="font-size:11px;color:#9a9a9a;">{{ $recentLogins->count() }} {{ __('rekorde') }}</span>
        </div>
        <div style="padding:6px 14px;max-height:460px;overflow-y:auto;">
            @forelse($recentLogins as $u)
            @php $col = $roleColors[$u->role] ?? '#6b6b6b'; @endphp
            <div style="display:flex;align-items:flex-start;gap:10px;padding:7px 0;border-bottom:1px solid #f5f5f5;">
                <div style="width:7px;height:7px;border-radius:50%;margin-top:5px;flex-shrink:0;background:{{ $col }};"></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $u->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $roleLabels[$u->role] ?? $u->role }}</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:11px;color:#6b6b6b;">{{ $u->last_login_at->format('d/m/Y') }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $u->last_login_at->format('H:i') }}</div>
                </div>
            </div>
            @empty
            <div style="padding:24px;text-align:center;font-size:12px;color:#9a9a9a;">
                {{ __('Nuk ka të dhëna hyrjesh.') }}
            </div>
            @endforelse
        </div>
    </div>

</div>

@endsection
