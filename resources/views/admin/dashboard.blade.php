@extends('layouts.admin')
@section('title', __('Dashboard'))
@section('module-label', __('Dashboard'))

@section('sidebar-nav')
<div class="shead">{{ __('Kryesorja') }}</div>
<a href="{{ route('admin.dashboard') }}" class="sitem act">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1" width="5" height="5" rx="1" stroke="currentColor" stroke-width="1.2"/><rect x="7" y="1" width="5" height="5" rx="1" stroke="currentColor" stroke-width="1.2"/><rect x="1" y="7" width="5" height="5" rx="1" stroke="currentColor" stroke-width="1.2"/><rect x="7" y="7" width="5" height="5" rx="1" stroke="currentColor" stroke-width="1.2"/></svg>
    {{ __('Pasqyra') }}
</a>
<div class="shead">{{ __('Veprimet e shpejta') }}</div>
<a href="{{ route('admin.users.create') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="5" cy="4" r="2" stroke="currentColor" stroke-width="1.2"/><path d="M1 11c0-2.2 1.8-4 4-4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><path d="M9 7v4M7 9h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Shto përdorues') }}
</a>
<a href="{{ route('admin.players.create') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="4" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M1.5 11.5c0-2.8 2.2-5 5-5s5 2.2 5 5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Regjistro lojtar') }}
</a>
<a href="{{ route('admin.teams.create') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="3" width="11" height="8" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M4 3V2M9 3V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Krijo ekip') }}
</a>
<a href="{{ route('admin.reports.index') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1.5" y="1" width="10" height="11" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M3.5 4.5h6M3.5 6.5h6M3.5 8.5h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Eksporto raport') }}
</a>
@endsection

@section('content')

{{-- Alert bar: kërkesat në pritje --}}
@if($stats['pending_users'] > 0)
<div style="background:#fff8e6;border:1px solid #f5a62344;border-radius:8px;padding:9px 14px;display:flex;align-items:center;gap:9px;margin-bottom:16px;font-size:12px;color:#633806;">
    <div style="width:7px;height:7px;border-radius:50%;background:#f5a623;flex-shrink:0;"></div>
    <span>{{ $stats['pending_users'] }} {{ $stats['pending_users'] === 1 ? __('kërkesë regjistrimi pret') : __('kërkesa regjistrimi presin') }} {{ __('aprovimin —') }}</span>
    <a href="{{ route('admin.users.index') }}" style="font-weight:600;color:#633806;text-decoration:underline;">{{ __('shiko tani') }}</a>
</div>
@endif

{{-- Titulli --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:18px;font-weight:600;color:#1a1a1a;">{{ __('Mirë se erdhe') }}, {{ explode(' ', auth()->user()->name)[0] }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">FC Prishtina · Administratori kryesor · Sezoni 2024/25</div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.reports.index') }}" style="padding:6px 12px;border-radius:8px;font-size:12px;font-weight:500;background:none;color:#6b6b6b;border:1px solid #d0d0d0;text-decoration:none;display:inline-flex;align-items:center;">{{ __('Raportet') }}</a>
        <a href="{{ route('admin.users.create') }}" style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;background:#1a9e5c;color:#fff;text-decoration:none;display:inline-flex;align-items:center;">{{ __('+ Shto përdorues') }}</a>
    </div>
</div>

{{-- 4 Karta statistikash --}}
<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <a href="{{ route('admin.players.index') }}" style="background:#f5f5f4;border-radius:8px;border-left:2px solid #1a9e5c;padding:13px 14px;cursor:pointer;text-decoration:none;display:block;transition:opacity .15s;" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
        <div style="font-size:10px;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">{{ __('Lojtarët aktivë') }}</div>
        <div style="font-size:26px;font-weight:600;color:#1a1a1a;line-height:1;">{{ $stats['players'] }}</div>
        <div style="font-size:10px;margin-top:3px;color:#1a9e5c;">{{ $stats['injured'] > 0 ? $stats['injured'].__(' të lënduar') : __('Të gjithë aktivë') }}</div>
    </a>
    <a href="{{ route('admin.teams.index') }}" style="background:#f5f5f4;border-radius:8px;border-left:2px solid #185fa5;padding:13px 14px;cursor:pointer;text-decoration:none;display:block;" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
        <div style="font-size:10px;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">{{ __('Ekipet') }}</div>
        <div style="font-size:26px;font-weight:600;color:#1a1a1a;line-height:1;">{{ $stats['teams'] }}</div>
        <div style="font-size:10px;margin-top:3px;color:#9a9a9a;">{{ __('Sezoni 2024/25') }}</div>
    </a>
    <a href="{{ route('admin.finance.index') }}" style="background:#f5f5f4;border-radius:8px;border-left:2px solid #1a9e5c;padding:13px 14px;cursor:pointer;text-decoration:none;display:block;" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
        <div style="font-size:10px;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">{{ __('Të ardhura') }} ({{ now()->translatedFormat('F') ?? now()->format('M') }})</div>
        <div style="font-size:26px;font-weight:600;color:#1a1a1a;line-height:1;">€{{ number_format($stats['monthly_income'], 0) }}</div>
        <div style="font-size:10px;margin-top:3px;color:{{ $stats['delayed_fees'] > 0 ? '#e24b4a' : '#1a9e5c' }};">{{ $stats['delayed_fees'] > 0 ? $stats['delayed_fees'].' pagesa të vonuara' : 'Të gjitha të rregullta' }}</div>
    </a>
    <a href="{{ route('admin.users.index') }}" style="background:#f5f5f4;border-radius:8px;border-left:2px solid #534ab7;padding:13px 14px;cursor:pointer;text-decoration:none;display:block;" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
        <div style="font-size:10px;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">{{ __('Përdoruesit total') }}</div>
        <div style="font-size:26px;font-weight:600;color:#1a1a1a;line-height:1;">{{ $stats['users'] }}</div>
        <div style="font-size:10px;margin-top:3px;color:{{ $stats['pending_users'] > 0 ? '#f5a623' : '#9a9a9a' }};">{{ $stats['pending_users'] > 0 ? $stats['pending_users'].__(' presin aprovim') : __('Të gjithë aktivë') }}</div>
    </a>
</div>

{{-- Rreshti 2: Aktiviteti + (Kërkesat & Statusi Ekipeve) --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">

    {{-- Aktiviteti i fundit --}}
    <div style="background:#fff;border:1.5px solid #1a9e5c;border-radius:12px;overflow:hidden;">
        <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Aktiviteti i fundit') }}</span>
            <a href="{{ route('admin.reports.index') }}" style="font-size:11px;padding:3px 8px;border-radius:6px;border:1px solid #e5e5e5;color:#6b6b6b;text-decoration:none;">{{ __('Shiko logjet') }}</a>
        </div>
        <div style="padding:12px 14px;">
            @forelse($recentActivity as $act)
            <div style="display:flex;gap:10px;align-items:flex-start;padding:7px 0;border-bottom:1px solid #f0f0f0;">
                <div style="width:7px;height:7px;border-radius:50%;margin-top:4px;flex-shrink:0;background:{{ $act['color'] }};"></div>
                <div style="flex:1;font-size:12px;color:#6b6b6b;line-height:1.5;">{!! $act['text'] !!}</div>
                <div style="font-size:10px;color:#9a9a9a;white-space:nowrap;">{{ $act['time']->diffForHumans() }}</div>
            </div>
            @empty
            <div style="font-size:12px;color:#9a9a9a;padding:8px 0;">{{ __('Nuk ka aktivitet të fundit.') }}</div>
            @endforelse
        </div>
    </div>

    {{-- Kolona djathtas --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Kërkesat që presin --}}
        <div style="background:#fff;border:1.5px solid #1a9e5c;border-radius:12px;overflow:hidden;">
            <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;display:flex;align-items:center;justify-content:space-between;">
                <span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Kërkesa që presin') }}</span>
                @if($stats['pending_users'] > 0)
                <span style="background:#fff3e0;color:#633806;font-size:10px;font-weight:600;border-radius:20px;padding:2px 8px;">{{ $stats['pending_users'] }} {{ __('të reja') }}</span>
                @endif
            </div>
            <div style="padding:12px 14px;">
                @forelse($pendingUsers as $pu)
                <div style="display:flex;align-items:center;gap:8px;padding:7px 0;border-bottom:1px solid #f0f0f0;">
                    <div style="width:28px;height:28px;border-radius:50%;background:#1a9e5c22;color:#1a9e5c;font-size:10px;font-weight:600;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        {{ strtoupper(substr($pu->name, 0, 2)) }}
                    </div>
                    <div style="flex:1;">
                        <div style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ $pu->name }}</div>
                        <div style="font-size:10px;color:#9a9a9a;">{{ ucfirst($pu->role) }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.users.toggle', $pu) }}">
                        @csrf @method('PATCH')
                        <button type="submit" style="padding:3px 9px;border-radius:6px;font-size:11px;font-weight:600;background:#1a9e5c;color:#fff;border:none;cursor:pointer;">{{ __('Aprovo') }}</button>
                    </form>
                </div>
                @empty
                <div style="font-size:12px;color:#9a9a9a;padding:6px 0;">{{ __('Nuk ka kërkesa në pritje.') }}</div>
                @endforelse
            </div>
        </div>

        {{-- Statusi i ekipeve --}}
        <div style="background:#fff;border:1.5px solid #1a9e5c;border-radius:12px;overflow:hidden;">
            <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;display:flex;align-items:center;justify-content:space-between;">
                <span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Statusi i ekipeve') }}</span>
                <a href="{{ route('admin.teams.index') }}" style="font-size:11px;padding:3px 8px;border-radius:6px;border:1px solid #e5e5e5;color:#6b6b6b;text-decoration:none;">{{ __('Menaxho') }}</a>
            </div>
            <div style="padding:12px 14px;">
                @forelse($teams as $team)
                @php $pct = $maxPlayers > 0 ? round($team->players_count / $maxPlayers * 100) : 0; @endphp
                <div style="display:flex;align-items:center;padding:5px 0;border-bottom:1px solid #f0f0f0;gap:8px;">
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;flex:1;">{{ $team->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;margin-right:4px;">{{ $team->players_count }} {{ __('lojt.') }}</div>
                    <div style="width:70px;height:4px;border-radius:4px;background:#eeede8;flex-shrink:0;">
                        <div style="height:4px;border-radius:4px;background:{{ $team->color_hex ?? '#1a9e5c' }};width:{{ $pct }}%;"></div>
                    </div>
                </div>
                @empty
                <div style="font-size:12px;color:#9a9a9a;">{{ __('Nuk ka ekipe.') }}</div>
                @endforelse
            </div>
        </div>

    </div>
</div>

{{-- Rreshti 3: Financat | Ndeshjet | Veprime të shpejta --}}
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">

    {{-- Financat --}}
    <div style="background:#fff;border:1.5px solid #1a9e5c;border-radius:12px;overflow:hidden;">
        <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Financat') }} — {{ now()->format('M Y') }}</span>
            <a href="{{ route('admin.finance.index') }}" style="font-size:11px;padding:3px 8px;border-radius:6px;border:1px solid #e5e5e5;color:#6b6b6b;text-decoration:none;">{{ __('Detajet') }}</a>
        </div>
        <div style="padding:12px 14px;">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f0f0f0;">
                <span style="font-size:12px;color:#6b6b6b;">{{ __('Kuota të mbledhura') }}</span>
                <span style="font-size:12px;font-weight:600;color:#1a9e5c;">€{{ number_format($stats['monthly_income'], 0) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f0f0f0;">
                <span style="font-size:12px;color:#6b6b6b;">{{ __('Pagesa të vonuara') }}</span>
                <span style="display:inline-block;border-radius:20px;font-size:10px;font-weight:600;padding:2px 8px;background:#fce8e8;color:#a32d2d;">{{ $stats['delayed_fees'] }} {{ __('lojtarë') }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f0f0f0;">
                <span style="font-size:12px;color:#6b6b6b;">{{ __('Kuota kritike') }}</span>
                <span style="font-size:12px;font-weight:600;color:#e24b4a;">{{ $stats['critical_fees'] }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;">
                <span style="font-size:12px;color:#6b6b6b;">{{ __('Totali sezoni') }}</span>
                <span style="font-size:13px;font-weight:600;color:#1a9e5c;">€{{ number_format($stats['total_paid'], 0) }}</span>
            </div>
        </div>
    </div>

    {{-- Ndeshjet e ardhshme --}}
    <div style="background:#fff;border:1.5px solid #1a9e5c;border-radius:12px;overflow:hidden;">
        <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;">
            <span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Ndeshjet e ardhshme') }}</span>
        </div>
        <div style="padding:12px 14px;">
            @forelse($upcomingMatches as $m)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f0f0f0;">
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">vs {{ $m->opponent }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $m->team->name }} · {{ $m->venue === 'home' ? __('Shtëpi') : __('Jashtë') }}</div>
                </div>
                <div style="font-size:11px;color:#185fa5;font-weight:500;">{{ $m->scheduled_at->format('d M') }}</div>
            </div>
            @empty
            <div style="font-size:12px;color:#9a9a9a;padding:6px 0;">{{ __('Nuk ka ndeshje të planifikuara.') }}</div>
            @endforelse
        </div>
    </div>

    {{-- Veprime të shpejta --}}
    <div style="background:#fff;border:1.5px solid #1a9e5c;border-radius:12px;overflow:hidden;">
        <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;">
            <span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Veprime të shpejta') }}</span>
        </div>
        <div style="padding:12px 14px;display:flex;flex-direction:column;gap:7px;">
            <a href="{{ route('admin.users.create') }}" style="display:block;width:100%;padding:7px 10px;border-radius:8px;font-size:12px;font-weight:600;background:#1a9e5c;color:#fff;text-decoration:none;text-align:left;">{{ __('+ Shto përdorues të ri') }}</a>
            <a href="{{ route('admin.teams.create') }}" style="display:block;width:100%;padding:7px 10px;border-radius:8px;font-size:12px;font-weight:500;background:none;color:#6b6b6b;border:1px solid #d0d0d0;text-decoration:none;text-align:left;">{{ __('+ Krijo ekip të ri') }}</a>
            <a href="{{ route('admin.players.create') }}" style="display:block;width:100%;padding:7px 10px;border-radius:8px;font-size:12px;font-weight:500;background:none;color:#6b6b6b;border:1px solid #d0d0d0;text-decoration:none;text-align:left;">{{ __('+ Regjistro lojtar') }}</a>
            <a href="{{ route('admin.reports.index') }}" style="display:block;width:100%;padding:7px 10px;border-radius:8px;font-size:12px;font-weight:500;background:none;color:#6b6b6b;border:1px solid #d0d0d0;text-decoration:none;text-align:left;">{{ __('Eksporto raportin mujor') }}</a>
        </div>
    </div>

</div>

@endsection
