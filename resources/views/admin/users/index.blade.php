@extends('layouts.admin')
@section('title', __('Përdoruesit'))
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
   class="sitem {{ request()->routeIs('admin.users.activity') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1.5" width="11" height="10" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M3.5 5h6M3.5 7.5h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Loga e aktivitetit') }}
</a>

<div class="shead" style="margin-top:10px;">{{ __('Modulet tjera') }}</div>
<a href="{{ route('admin.club.edit') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="3" width="11" height="9" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M4.5 3V1.5h4V3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><path d="M5 7h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Klubi') }}
</a>
<a href="{{ route('admin.teams.index') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="4" cy="4.5" r="1.8" stroke="currentColor" stroke-width="1.2"/><circle cx="9" cy="4.5" r="1.8" stroke="currentColor" stroke-width="1.2"/><path d="M1 11c0-1.7 1.3-3 3-3s3 1.3 3 3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><path d="M8 9c.5-.3 1-.5 1.5-.5 1.5 0 2.5 1 2.5 2.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Ekipet') }}
</a>
<a href="{{ route('admin.finance.index') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2.5" width="11" height="8" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M1 5.5h11" stroke="currentColor" stroke-width="1.2"/><path d="M4 8h1.5M7.5 8H9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Pagesat') }}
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
$rolePills = [
    'administrator'    => 'pill-g',
    'trainer'          => 'pill-g',
    'assistant_trainer'=> 'pill-g',
    'technical_staff'  => 'pill-y',
    'player'           => 'pill-y',
    'parent'           => 'pill-p',
    'financier'        => 'pill-b',
];
$roleAvatarColors = [
    'administrator'    => ['#e8f7f0','#1a9e5c'],
    'trainer'          => ['#e8f7f0','#1a9e5c'],
    'assistant_trainer'=> ['#e8f7f0','#1a9e5c'],
    'technical_staff'  => ['#efefe6','#7a7a40'],
    'player'           => ['#fff3e0','#c25a00'],
    'parent'           => ['#f0f0ff','#534ab7'],
    'financier'        => ['#e6f1fb','#185fa5'],
];
@endphp

{{-- Page header --}}
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Lista e përdoruesve') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $stats['total'] }} {{ __('përdorues gjithsej në platformë') }}</div>
    </div>
</div>

{{-- Rreshti 1: Gjendja e llogarive --}}
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:10px;">
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Gjithsej') }}</div>
        <div class="stat-val">{{ $stats['total'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('të gjitha rolet') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Aktivë') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['active'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">{{ __('në platformë') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #e24b4a;">
        <div class="stat-label">{{ __('Çaktivizuar') }}</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['blocked'] }}</div>
        <div class="stat-sub" style="color:#e24b4a;">{{ __('akses i ndaluar') }}</div>
    </div>
</div>
{{-- Rreshti 2: Ndarja sipas roleve --}}
<div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Administratorë') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['by_role']['administrator'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('akses i plotë') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Trajnerë') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['by_role']['trainer'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('ekipi + stërvitjet') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #f5a623;">
        <div class="stat-label">{{ __('Lojtarë') }}</div>
        <div class="stat-val" style="color:#f5a623;">{{ $stats['by_role']['player'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('të regjistruar') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #534ab7;">
        <div class="stat-label">{{ __('Prindër') }}</div>
        <div class="stat-val" style="color:#534ab7;">{{ $stats['by_role']['parent'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('kujdestarë') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Financierë') }}</div>
        <div class="stat-val" style="color:#185fa5;">{{ $stats['by_role']['financier'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('financat') }}</div>
    </div>
</div>

{{-- Table card --}}
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Të gjithë përdoruesit') }}</span>
        <a href="#" class="btn-o" onclick="window.print()">{{ __('Eksporto listën') }}</a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.users.index') }}"
          style="padding:10px 14px;border-bottom:1px solid #f0f0f0;display:flex;gap:8px;flex-wrap:wrap;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Kërko me emër ose email...') }}"
               class="input" style="flex:1;min-width:160px;">
        <select name="role" class="select" onchange="this.form.submit()">
            <option value="">{{ __('Të gjitha rolet') }}</option>
            @foreach($roleLabels as $val => $lbl)
            <option value="{{ $val }}" {{ request('role')===$val ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
        </select>
        <select name="team_id" class="select" onchange="this.form.submit()">
            <option value="">{{ __('Të gjitha ekipet') }}</option>
            @foreach($teams as $t)
            <option value="{{ $t->id }}" {{ request('team_id')==$t->id ? 'selected' : '' }}>{{ $t->name }}</option>
            @endforeach
        </select>
        <select name="status" class="select" onchange="this.form.submit()">
            <option value="">{{ __('Të gjitha statuset') }}</option>
            <option value="active"   {{ request('status')==='active'   ? 'selected' : '' }}>{{ __('Aktiv') }}</option>
            <option value="inactive" {{ request('status')==='inactive'  ? 'selected' : '' }}>{{ __('Bllokuar / Në pritje') }}</option>
        </select>
        @if(request()->hasAny(['search','role','status','team_id']))
        <a href="{{ route('admin.users.index') }}" class="btn-o">{{ __('Pastro') }}</a>
        @endif
    </form>

    {{-- Table --}}
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead>
                <tr>
                    <th style="padding-left:14px;"></th>
                    <th>{{ __('Emri') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Roli') }}</th>
                    <th>{{ __('Ekipi') }}</th>
                    <th>{{ __('Statusi') }}</th>
                    <th>{{ __('Hyrja e fundit') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                @php
                    $av = $roleAvatarColors[$user->role] ?? ['#f5f5f4','#6b6b6b'];
                    $pill = $rolePills[$user->role] ?? 'pill-gr';
                    $playerTeam = $user->player?->team?->name
                        ?? $user->trainerTeam?->name
                        ?? $user->assistantTeam?->name
                        ?? null;
                @endphp
                <tr>
                    <td style="padding-left:14px;width:36px;">
                        <div class="av-sm" style="background:{{ $av[0] }};color:{{ $av[1] }};">
                            {{ strtoupper(substr($user->name,0,2)) }}
                        </div>
                    </td>
                    <td class="name">{{ $user->name }}</td>
                    <td style="font-size:11px;">{{ $user->email }}</td>
                    <td><span class="pill {{ $pill }}">{{ $user->role_label ?? $roleLabels[$user->role] ?? $user->role }}</span></td>
                    <td>{{ $playerTeam ?? ($user->role === 'administrator' ? __('Të gjitha') : '—') }}</td>
                    <td>
                        @if($user->is_active)
                            <span class="pill pill-g">{{ __('Aktiv') }}</span>
                        @else
                            <span class="pill pill-r">{{ __('Çaktivizuar') }}</span>
                        @endif
                    </td>
                    <td style="font-size:11px;">{{ $user->last_login_at?->diffForHumans() ?? '—' }}</td>
                    <td style="padding-right:14px;">
                        <div style="display:flex;gap:5px;justify-content:flex-end;">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">{{ __('Edito') }}</a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-o" style="font-size:11px;padding:3px 9px;{{ !$user->is_active ? 'color:#1a9e5c;border-color:#1a9e5c44;' : 'color:#e24b4a;border-color:#e24b4a44;' }}">
                                    {{ $user->is_active ? __('Çaktivizo') : __('Aktivizo') }}
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                        {{ __('Nuk u gjet asnjë përdorues.') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div style="padding:10px 14px;border-top:1px solid #f0f0f0;">{{ $users->links() }}</div>
    @endif
</div>

@endsection
