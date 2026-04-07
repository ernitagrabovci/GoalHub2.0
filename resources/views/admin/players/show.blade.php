@extends('layouts.admin')
@section('title', $player->user->name)
@section('module-label', 'Lojtarët')

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

@php
$posPills    = ['PO'=>'pill-gr','MB'=>'pill-g','ML'=>'pill-b','SU'=>'pill-y'];
$posLabels   = ['PO'=>'Portier','MB'=>'Mbrojtës','ML'=>'Mesfushor','SU'=>'Sulmues'];
$healthLabels= ['active'=>'Aktiv','injured'=>'Lënduar','rehabilitation'=>'Rehabilitim','suspended'=>'Pezulluar'];
$healthPills = ['active'=>'pill-g','injured'=>'pill-r','rehabilitation'=>'pill-y','suspended'=>'pill-r'];
@endphp

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:44px;height:44px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:500;color:#6b6b6b;flex-shrink:0;">
            {{ strtoupper(substr($player->user->name,0,2)) }}
        </div>
        <div>
            <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ $player->user->name }}</div>
            <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">
                Nr. {{ $player->jersey_number ?? '—' }} ·
                {{ $posLabels[$player->position] ?? $player->position }} ·
                {{ $player->team?->name ?? '—' }}
            </div>
        </div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.players.edit', $player) }}" class="btn-o">Edito</a>
        <a href="{{ route('admin.players.index') }}" class="btn-o">← Lista</a>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:260px 1fr;gap:12px;align-items:start;">

    {{-- Left col --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Profile info --}}
        <div class="card">
            <div class="card-head">
                <span class="card-title">Profili</span>
                <span class="pill {{ $healthPills[$player->health_status] ?? 'pill-gr' }}">
                    {{ $healthLabels[$player->health_status] ?? '—' }}
                </span>
            </div>
            <div style="padding:12px 14px;display:flex;flex-direction:column;gap:5px;">
                @php
                    $infoRow = fn($label, $val) =>
                        '<div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0;border-bottom:1px solid #f5f5f5;">'
                        .'<span style="font-size:11px;color:#9a9a9a;">'.$label.'</span>'
                        .'<span style="font-size:11px;font-weight:500;color:#1a1a1a;">'.$val.'</span></div>';
                @endphp
                {!! $infoRow('Pozicioni', $posLabels[$player->position] ?? $player->position) !!}
                {!! $infoRow('Nr. fanellës', $player->jersey_number ?? '—') !!}
                {!! $infoRow('Ekipi', $player->team?->name ?? '—') !!}
                {!! $infoRow('Data e lindjes', $player->date_of_birth?->format('d/m/Y') ?? '—') !!}
                {!! $infoRow('Nacionaliteti', $player->nationality ?? '—') !!}
                {!! $infoRow('Email', $player->user->email) !!}
                {!! $infoRow('Licenca FFK', $player->ffk_license ?? '—') !!}
                {!! $infoRow('Kontr. fillon', $player->contract_start?->format('d/m/Y') ?? '—') !!}
                <div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0;">
                    <span style="font-size:11px;color:#9a9a9a;">Kontr. skadon</span>
                    <span style="font-size:11px;font-weight:500;color:{{ $player->contract_end?->isPast() ? '#e24b4a' : '#1a1a1a' }};">
                        {{ $player->contract_end?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Health status change --}}
        <div class="card">
            <div class="card-head"><span class="card-title">Ndrysho statusin</span></div>
            <div style="padding:12px 14px;">
                <form method="POST" action="{{ route('admin.players.health', $player) }}">
                    @csrf @method('PATCH')
                    <select name="health_status" class="select" style="width:100%;margin-bottom:8px;"
                            onchange="this.form.submit()">
                        @foreach($healthLabels as $val => $lbl)
                        <option value="{{ $val }}" {{ $player->health_status===$val?'selected':'' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

    </div>

    {{-- Right col --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Season stats --}}
        <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;">
            @php
                $ms = $matchStats;
            @endphp
            @foreach([
                ['Ndeshje', $ms->matches ?? 0, '#1a1a1a'],
                ['Minuta', $ms->minutes ?? 0, '#185fa5'],
                ['Gola', $ms->goals ?? 0, '#1a9e5c'],
                ['Asiste', $ms->assists ?? 0, '#f5a623'],
                ['Prani %', $attendancePct.'%', '#1a9e5c'],
            ] as [$lbl, $val, $col])
            <div class="stat-card">
                <div class="stat-label">{{ $lbl }}</div>
                <div class="stat-val" style="color:{{ $col }};font-size:18px;">{{ $val }}</div>
            </div>
            @endforeach
        </div>

        {{-- Latest rating --}}
        @if($player->ratings->isNotEmpty())
        @php $r = $player->ratings->first(); @endphp
        <div class="card">
            <div class="card-head">
                <span class="card-title">Vlerësimi i fundit</span>
                <span style="font-size:11px;color:#9a9a9a;">{{ $r->rated_at->format('d/m/Y') }}</span>
            </div>
            <div style="padding:12px 14px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px;">
                    @foreach([
                        ['Teknika', $r->technique],
                        ['Fiziku', $r->physical],
                        ['Taktikat', $r->tactics],
                        ['Qëndrueshmëria', $r->consistency],
                        ['Puna ekipore', $r->teamwork],
                    ] as [$lbl, $val])
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span style="font-size:11px;color:#9a9a9a;min-width:100px;">{{ $lbl }}</span>
                        <div style="flex:1;height:5px;border-radius:3px;background:#f0f0f0;">
                            <div style="height:5px;border-radius:3px;background:#1a9e5c;width:{{ $val * 10 }}%;"></div>
                        </div>
                        <span style="font-size:11px;font-weight:500;color:#1a1a1a;min-width:24px;text-align:right;">{{ number_format($val,1) }}</span>
                    </div>
                    @endforeach
                </div>
                @if($r->comment)
                <div style="background:#f8f8f8;border-radius:7px;padding:8px 10px;font-size:11px;color:#6b6b6b;font-style:italic;">
                    "{{ $r->comment }}"
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Active injuries --}}
        @if($player->injuries->where('status','!=','recovered')->isNotEmpty())
        <div class="card" style="border-color:#fde8e8;">
            <div class="card-head" style="border-color:#fde8e8;">
                <span class="card-title" style="color:#a32d2d;">Lëndime aktive</span>
            </div>
            <div style="padding:12px 14px;display:flex;flex-direction:column;gap:8px;">
                @foreach($player->injuries->where('status','!=','recovered') as $inj)
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="pill {{ $inj->status==='injured' ? 'pill-r' : 'pill-y' }}">
                        {{ $inj->status==='injured' ? 'Lënduar' : 'Rehab' }}
                    </span>
                    <div style="flex:1;">
                        <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $inj->injury_type }}</div>
                        <div style="font-size:10px;color:#9a9a9a;">
                            {{ $inj->injury_date->format('d/m/Y') }}
                            @if($inj->expected_return)
                            · Kthimi: {{ $inj->expected_return->format('d/m/Y') }}
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Fee status --}}
        @if($player->fees->isNotEmpty())
        <div class="card">
            <div class="card-head">
                <span class="card-title">Kuotat e anëtarësisë</span>
                <a href="{{ route('admin.finance.index') }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Shiko të gjitha</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="tbl">
                    <thead><tr>
                        <th style="padding-left:14px;">Muaji</th>
                        <th>Shuma</th><th>Statusi</th>
                        <th style="padding-right:14px;"></th>
                    </tr></thead>
                    <tbody>
                        @foreach($player->fees->take(4) as $fee)
                        @php
                            $fp = ['paid'=>'pill-g','unpaid'=>'pill-r','delayed'=>'pill-y','critical'=>'pill-r'];
                            $fl = ['paid'=>'Paguar','unpaid'=>'Papaguar','delayed'=>'Vonuar','critical'=>'Kritik'];
                        @endphp
                        <tr>
                            <td style="padding-left:14px;font-size:11px;">{{ \Carbon\Carbon::parse($fee->month)->format('M Y') }}</td>
                            <td style="font-size:12px;font-weight:500;">€{{ number_format($fee->amount,2) }}</td>
                            <td><span class="pill {{ $fp[$fee->status] ?? 'pill-gr' }}">{{ $fl[$fee->status] ?? '—' }}</span></td>
                            <td style="padding-right:14px;font-size:10px;color:#9a9a9a;">{{ $fee->due_date?->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Danger zone --}}
        <div class="card" style="border-color:#fde8e8;">
            <div class="card-head" style="border-color:#fde8e8;"><span class="card-title" style="color:#a32d2d;">Veprime të rrezikshme</span></div>
            <div style="padding:12px 14px;">
                <form method="POST" action="{{ route('admin.players.destroy', $player) }}"
                      onsubmit="return confirm('Fshi lojtarin {{ $player->user->name }}? Kjo fshin edhe llogarinë e tij.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-o" style="font-size:11px;color:#a32d2d;border-color:#e24b4a44;">
                        Fshi llogarinë e lojtarit
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
