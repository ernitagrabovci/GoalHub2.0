@extends('layouts.admin')
@section('title', __('Vlerësimet'))
@section('module-label', __('Lojtarët'))

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="margin-bottom:14px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Vlerësimet e trajnerit') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Performanca individuale sipas kategorive') }}</div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Filter --}}
<form method="GET" action="{{ route('admin.players.ratings') }}" style="display:flex;gap:8px;margin-bottom:14px;">
    <select name="team_id" class="select" onchange="this.form.submit()">
        <option value="">{{ __('Të gjitha ekipet') }}</option>
        @foreach($teams as $t)
        <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
        @endforeach
    </select>
</form>

{{-- Ratings grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px;">
    @forelse($players as $p)
    @php $r = $p->ratings->first(); @endphp
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head">
            <div style="display:flex;align-items:center;gap:8px;">
                <div class="av-sm" style="background:#f0f0f0;color:#6b6b6b;font-size:10px;">
                    {{ strtoupper(substr($p->user->name,0,2)) }}
                </div>
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $p->user->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $p->team?->name }} · {{ __('Nr.') }}{{ $p->jersey_number }}</div>
                </div>
            </div>
            @if($r)
            <div style="text-align:right;">
                <div style="font-size:18px;font-weight:600;color:#1a9e5c;">{{ number_format($r->average ?? (($r->technique+$r->physical+$r->tactics+$r->consistency+$r->teamwork)/5), 1) }}</div>
                <div style="font-size:9px;color:#9a9a9a;">{{ $r->rated_at->format('d/m/Y') }}</div>
            </div>
            @else
            <span class="pill pill-gr" style="font-size:10px;">{{ __('Pa vlerësim') }}</span>
            @endif
        </div>
        @if($r)
        <div style="padding:12px 14px;">
            @foreach([
                [__('Teknika'),        $r->technique],
                [__('Fiziku'),         $r->physical],
                [__('Taktikat'),       $r->tactics],
                [__('Qëndrueshmëria'), $r->consistency],
                [__('Puna ekipore'),   $r->teamwork],
            ] as [$lbl, $val])
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="font-size:10px;color:#9a9a9a;min-width:96px;">{{ $lbl }}</span>
                <div style="flex:1;height:4px;border-radius:2px;background:#f0f0f0;">
                    <div style="height:4px;border-radius:2px;background:#1a9e5c;width:{{ $val * 10 }}%;"></div>
                </div>
                <span style="font-size:11px;font-weight:500;color:#1a1a1a;min-width:24px;text-align:right;">{{ number_format($val,1) }}</span>
            </div>
            @endforeach
            @if($r->comment)
            <div style="margin-top:8px;background:#f8f8f8;border-radius:6px;padding:7px 10px;font-size:10px;color:#6b6b6b;font-style:italic;">
                "{{ Str::limit($r->comment, 90) }}"
            </div>
            @endif
        </div>
        @else
        <div style="padding:16px 14px;text-align:center;font-size:11px;color:#9a9a9a;">
            {{ __('Asnjë vlerësim i shtuar ende.') }}
        </div>
        @endif
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:40px;color:#9a9a9a;font-size:13px;">
        {{ __('Nuk ka lojtarë.') }}
    </div>
    @endforelse
</div>

@endsection
