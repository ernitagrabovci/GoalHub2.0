@extends('layouts.admin')
@section('title', __('Loga e aktivitetit'))
@section('module-label', __('Përdoruesit'))

@section('sidebar-nav')
<div class="shead">{{ __('Nënmodulet') }}</div>
<a href="{{ route('admin.users.index') }}"
   class="sitem {{ request()->routeIs('admin.users.index') && !request()->hasAny(['status','role','team_id','search']) ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="5" cy="4" r="2" stroke="currentColor" stroke-width="1.2"/><path d="M1 11c0-2.2 1.8-4 4-4s4 1.8 4 4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><path d="M9.5 6.5c1 .4 1.8 1.4 1.8 2.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><circle cx="9.5" cy="3.5" r="1.5" stroke="currentColor" stroke-width="1.2"/></svg>
    {{ __('Lista e përdoruesve') }}
</a>
<a href="{{ route('admin.users.create') }}"
   class="sitem {{ request()->routeIs('admin.users.create') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="5" cy="4" r="2" stroke="currentColor" stroke-width="1.2"/><path d="M1 11c0-2.2 1.8-4 4-4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><path d="M9 7v4M7 9h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Krijo llogarinë') }}
</a>
<a href="{{ route('admin.users.roles') }}"
   class="sitem {{ request()->routeIs('admin.users.roles') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="3" width="11" height="8" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M4 3V2M9 3V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Menaxhimi i roleve') }}
</a>
<a href="{{ route('admin.users.activity') }}"
   class="sitem act">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1.5" width="11" height="10" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M3.5 5h6M3.5 7.5h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Loga e aktivitetit') }}
</a>
@endsection

@section('content')

@php
$roleLabels = [
    'administrator'    => __('Administrator'),
    'trainer'          => __('Trajner kryesor'),
    'assistant_trainer'=> __('Asistent Trajner'),
    'technical_staff'  => __('Staf Teknik'),
    'player'           => __('Lojtar'),
    'parent'           => __('Prind'),
    'financier'        => __('Financier'),
];
$roleColors = [
    'administrator'    => '#1a9e5c',
    'trainer'          => '#1a9e5c',
    'assistant_trainer'=> '#1a9e5c',
    'technical_staff'  => '#ba7517',
    'player'           => '#ba7517',
    'parent'           => '#185fa5',
    'financier'        => '#534ab7',
];
@endphp

{{-- Page header --}}
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Loga e aktivitetit') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Historiku i hyrjeve dhe veprimeve të përdoruesve') }}</div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.users.index') }}" class="btn-o" onclick="window.print()">{{ __('Eksporto log') }}</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

    {{-- Recent logins --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head">
            <span class="card-title">{{ __('Hyrjet e fundit') }}</span>
            <span style="font-size:11px;color:#9a9a9a;">{{ $recentLogins->count() }} {{ __('regjistrime') }}</span>
        </div>
        <div>
            @forelse($recentLogins as $u)
            @php $color = $roleColors[$u->role] ?? '#6b6b6b'; @endphp
            <div style="display:flex;align-items:center;gap:10px;padding:9px 14px;border-bottom:1px solid #f5f5f5;">
                <div style="width:6px;height:6px;border-radius:50%;background:{{ $color }};flex-shrink:0;"></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $u->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $roleLabels[$u->role] ?? $u->role }} · {{ __('Hyrje në sistem') }}</div>
                </div>
                <div style="font-size:10px;color:#9a9a9a;white-space:nowrap;">{{ $u->last_login_at->diffForHumans() }}</div>
            </div>
            @empty
            <div style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                {{ __('Asnjë hyrje e regjistruar.') }}
            </div>
            @endforelse
        </div>
    </div>

    {{-- Recent registrations --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head">
            <span class="card-title">{{ __('Llogaritë e reja') }}</span>
            <span style="font-size:11px;color:#9a9a9a;">{{ $recentUsers->count() }} {{ __('të fundit') }}</span>
        </div>
        <div>
            @forelse($recentUsers as $u)
            @php $color = $roleColors[$u->role] ?? '#6b6b6b'; @endphp
            <div style="display:flex;align-items:center;gap:10px;padding:9px 14px;border-bottom:1px solid #f5f5f5;">
                <div style="width:6px;height:6px;border-radius:50%;background:{{ $color }};flex-shrink:0;"></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $u->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $roleLabels[$u->role] ?? $u->role }} · {{ __('Llogari e krijuar') }}</div>
                </div>
                <div style="display:flex;align-items:center;gap:6px;">
                    <span class="pill {{ $u->is_active ? 'pill-g' : 'pill-r' }}" style="font-size:9px;padding:2px 6px;">
                        {{ $u->is_active ? __('Aktiv') : __('Bllokuar') }}
                    </span>
                    <div style="font-size:10px;color:#9a9a9a;white-space:nowrap;">{{ $u->created_at->diffForHumans() }}</div>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                {{ __('Asnjë llogari e re.') }}
            </div>
            @endforelse
        </div>
        <div style="padding:10px 14px;border-top:1px solid #f5f5f5;text-align:center;">
            <a href="{{ route('admin.users.index') }}" style="font-size:11px;color:#1a9e5c;text-decoration:none;">
                {{ __('Shiko të gjithë përdoruesit') }} →
            </a>
        </div>
    </div>

</div>

@endsection
