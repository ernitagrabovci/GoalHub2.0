@extends('layouts.admin')
@section('title', __('Emailet automatike'))
@section('module-label', __('Komunikimet'))

@section('sidebar-nav')
@include('admin.communication._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Emailet automatike') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Historia dhe cilësimet e emaileve të sistemit') }}</div>
    </div>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Njoftime sot') }}</div>
        <div class="stat-val">{{ $stats['today'] }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #534ab7;">
        <div class="stat-label">{{ __('Këtë muaj') }}</div>
        <div class="stat-val">{{ $stats['month'] }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Burimet aktive') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">6</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

    {{-- Email types --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Llojet e emaileve automatike') }}</span></div>
        <div style="padding:6px 14px;">
            @php
            $emailTypes = [
                [__('Ftesa e regjistrimit'),    __('Dërgohet automatikisht pas krijimit të llogarisë.'),          true,  'platform'],
                [__('Kujtesa e pagesës'),       __('Dërgohet 3 ditë para afatit të kuotës së anëtarësisë.'),    true,  'platform'],
                [__('Njoftimi i ndeshjes'),     __('24 orë para çdo ndeshje — data, ora dhe vendi.'),            true,  'platform'],
                [__('Njoftimi i stërvitjes'),   __('12 orë para çdo stërvitjeje të planifikuar.'),              true,  'platform'],
                [__('Aprovimi i llogarisë'),    __('Pas aprovimit të kërkesës së regjistrimit.'),                true,  'platform'],
                [__('Refuzimi i llogarisë'),    __('Pas refuzimit të kërkesës me arsyen e refuzimit.'),          true,  'platform'],
            ];
            @endphp
            @foreach($emailTypes as [$name, $desc, $active, $src])
            <div style="display:flex;align-items:flex-start;gap:10px;padding:10px 0;border-bottom:1px solid #f5f5f5;">
                <div style="width:8px;height:8px;border-radius:50%;background:{{ $active ? '#1a9e5c' : '#d0d0d0' }};margin-top:4px;flex-shrink:0;"></div>
                <div style="flex:1;">
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:2px;">{{ $desc }}</div>
                </div>
                <span class="pill {{ $active ? 'pill-g' : 'pill-gr' }}">{{ $active ? __('Aktive') : __('Joaktive') }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Recent notifications sent --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head">
            <span class="card-title">{{ __('Njoftimet e dërguara së fundmi') }}</span>
            <span style="font-size:11px;color:#9a9a9a;">{{ $recentNotifs->count() }} {{ __('rekorde') }}</span>
        </div>
        <div style="padding:6px 14px;">
            @forelse($recentNotifs as $n)
            @php
                $srcColor = ['admin'=>'#185fa5','trainer'=>'#1a9e5c','platform'=>'#6b6b6b'][$n->source] ?? '#6b6b6b';
                $srcLabel = ['admin'=>__('Admin'),'trainer'=>__('Trajner'),'platform'=>__('Sistem')][$n->source] ?? $n->source;
            @endphp
            <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #f5f5f5;">
                <div style="flex:1;min-width:0;">
                    <div style="font-size:12px;color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ Str::limit($n->title, 42) }}
                    </div>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:1px;">{{ $n->user?->name ?? '—' }}</div>
                </div>
                <span style="font-size:10px;color:{{ $srcColor }};background:{{ $srcColor }}18;padding:2px 7px;border-radius:20px;white-space:nowrap;">{{ $srcLabel }}</span>
                <span style="font-size:10px;color:#9a9a9a;white-space:nowrap;">{{ $n->created_at?->format('d/m H:i') ?? '—' }}</span>
                <span class="pill {{ $n->is_read ? 'pill-g' : 'pill-gr' }}" style="font-size:9px;">{{ $n->is_read ? __('Lexuar') : __('Palexuar') }}</span>
            </div>
            @empty
            <div style="padding:24px;text-align:center;font-size:12px;color:#9a9a9a;">{{ __('Nuk ka njoftime.') }}</div>
            @endforelse
        </div>
        @if($recentNotifs->count() >= 15)
        <div style="padding:10px 14px;border-top:1px solid #f5f5f5;text-align:center;">
            <a href="{{ route('admin.communication.index') }}" class="btn-o" style="font-size:11px;">{{ __('Shiko të gjitha') }}</a>
        </div>
        @endif
    </div>

</div>

@endsection
