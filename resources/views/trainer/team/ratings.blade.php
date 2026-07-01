@extends('layouts.trainer')
@section('title', __('Vlerësimet e Lojtarëve'))
@section('content')
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>

@php
    $posColors = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'];
    $criteria  = ['technique'=>__('Teknika'),'physical'=>__('Fiziku'),'tactics'=>__('Taktikat'),'consistency'=>__('Qëndrueshmëria'),'teamwork'=>__('Puna ekipore')];
    $rated     = $players->filter(fn($p) => $p->ratings->isNotEmpty())->count();
    $unrated   = $players->count() - $rated;
    $teamAvg   = $players->filter(fn($p) => $p->ratings->isNotEmpty())
                         ->avg(fn($p) => $p->ratings->first()->average);
@endphp

{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Vlerësimet e Lojtarëve') }}</h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ $team->name }} · {{ __(':count lojtarë', ['count' => $players->count()]) }}</p>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

{{-- Stat cards ekipit --}}
<div class="grid grid-cols-3 gap-3 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #1a9e5c">
        <div class="text-2xl font-bold" style="color:#1a9e5c">{{ $teamAvg ? number_format($teamAvg, 1) : '—' }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('MESATARJA E EKIPIT') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #185fa5">
        <div class="text-2xl font-bold" style="color:#1a1a1a">{{ $rated }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('TË VLERËSUAR') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm text-center" style="border-left:2px solid #f5a623">
        <div class="text-2xl font-bold" style="color:#9b9b9b">{{ $unrated }}</div>
        <div class="text-xs mt-1 tracking-wide" style="color:#9b9b9b">{{ __('PA VLERËSIM') }}</div>
    </div>
</div>

{{-- Grid lojtarësh --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
@forelse($players as $player)
@php
    $r        = $player->ratings->first();
    $posColor = $posColors[$player->position] ?? '#6b6b6b';
    $avg      = $r ? $r->average : null;
    $avgColor = $avg >= 7 ? '#1a9e5c' : ($avg >= 5 ? '#f5a623' : '#e24b4a');
    $needsRating = !$r || $r->rated_at->diffInDays(now()) > 30;
@endphp
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">

    {{-- Koka e kartës --}}
    <div class="flex items-center justify-between px-4 py-3 border-b" style="border-color:#f5f5f5">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                 style="background:{{ $posColor }}">
                {{ strtoupper(substr($player->user->name, 0, 2)) }}
            </div>
            <div>
                <div class="text-sm font-semibold" style="color:#1a1a1a">{{ $player->user->name }}</div>
                <div class="text-xs" style="color:#9b9b9b">
                    {{ $player->position }} · Nr.{{ $player->jersey_number }}
                </div>
            </div>
        </div>
        @if($avg)
        <div class="text-right">
            <div class="text-xl font-bold" style="color:{{ $avgColor }}">{{ number_format($avg, 1) }}</div>
            <div class="text-xs" style="color:#9b9b9b">{{ $r->rated_at->format('d M Y') }}</div>
        </div>
        @else
        <span class="text-xs px-2 py-1 rounded-full" style="background:#f5f5f5;color:#9b9b9b">Pa vlerësim</span>
        @endif
    </div>

    {{-- Kriteret --}}
    @if($r)
    <div class="px-4 py-3 space-y-2">
        @foreach($criteria as $key => $label)
        @php $val = $r->$key; @endphp
        <div class="flex items-center gap-2">
            <span class="text-xs w-24 flex-shrink-0" style="color:#9b9b9b">{{ $label }}</span>
            <div class="flex-1" style="height:5px;background:#f0f0f0;border-radius:3px;overflow:hidden">
                <div style="height:100%;width:{{ ($val / 10) * 100 }}%;background:#1a9e5c;border-radius:3px"></div>
            </div>
            <span class="text-xs font-semibold w-6 text-right" style="color:#1a1a1a">{{ number_format($val, 1) }}</span>
        </div>
        @endforeach
        @if($r->comment)
        <div class="mt-2 pt-2 border-t text-xs italic" style="border-color:#f5f5f5;color:#9b9b9b">
            "{{ Str::limit($r->comment, 80) }}"
        </div>
        @endif
        <div class="text-xs pt-1" style="color:#c0c0c0">
            {{ $player->ratings->count() }} vlerësime gjithsej
        </div>
    </div>
    @else
    <div class="px-4 py-6 text-center text-sm" style="color:#9b9b9b">
        Nuk ka vlerësime akoma.
    </div>
    @endif

    {{-- Footer: butoni Vlerëso + badge --}}
    <div class="px-4 py-3 border-t flex items-center justify-between" style="border-color:#f5f5f5">
        @if($needsRating)
        <span class="text-xs px-2 py-1 rounded-full font-medium" style="background:#fff7ed;color:#ea580c;">
            {{ $r ? 'Kërkon vlerësim' : 'Ende pa vlerësim' }}
        </span>
        @else
        <span class="text-xs" style="color:#c0c0c0;">I përditësuar</span>
        @endif
        <a href="{{ route('trainer.team.rate', $player) }}"
           class="text-xs px-4 py-1.5 rounded-lg font-medium text-white"
           style="background:#1a9e5c;">⭐ Vlerësim i Përgjithshëm</a>
    </div>

</div>
@empty
<div class="col-span-3 text-center py-16" style="color:#9b9b9b">
    <div class="text-3xl mb-2">⭐</div>
    <p class="text-sm">Nuk ka lojtarë në ekip.</p>
</div>
@endforelse
</div>

@endsection
