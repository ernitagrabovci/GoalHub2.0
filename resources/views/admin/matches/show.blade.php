@extends('layouts.admin')
@section('title', 'Ndeshja')
@section('module-label', 'Ndeshjet')

@section('content')
@php
    $homeTeam = $match->venue === 'home' ? $club?->name : $match->opponent;
    $awayTeam = $match->venue === 'home' ? $match->opponent : $club?->name;
@endphp

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div style="display:flex;align-items:center;gap:10px;">
        <a href="{{ route('admin.matches.index') }}" style="font-size:12px;color:#1a9e5c;">← Kthehu</a>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ $homeTeam }} — {{ $awayTeam }}</div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.matches.edit', $match) }}" class="btn">Edito</a>
        <form method="POST" action="{{ route('admin.matches.destroy', $match) }}"
              onsubmit="return confirm('A je i sigurt?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-o" style="color:#e24b4a;border-color:#fcc;">Fshi</button>
        </form>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">{{ session('success') }}</div>
@endif

<div style="display:grid;grid-template-columns:1fr 2fr;gap:14px;">
    {{-- Info --}}
    <div class="card">
        <div class="card-head"><span class="card-title">Informacioni</span>
            @php
                $sc = ['upcoming'=>['#e6f0ff','#185fa5','E ardhshme'],'played'=>['#e8f7f0','#1a9e5c','E luajtur'],'cancelled'=>['#fff0f0','#e24b4a','E anuluar']];
                $s  = $sc[$match->status] ?? ['#f0f0f0','#6b6b6b','?'];
            @endphp
            <span class="pill" style="background:{{ $s[0] }};color:{{ $s[1] }};">{{ $s[2] }}</span>
        </div>
        <div style="padding:6px 14px 14px;">
            @php $rows = [
                ['Ekipi',         $match->team->name],
                ['Vendndodhja',   $match->venue === 'home' ? 'Shtëpi' : 'Mysafir'],
                ['Gara',          $match->competition ?? '—'],
                ['Data',          $match->scheduled_at->format('d M Y, H:i')],
            ]; @endphp
            @if($match->transport_at)
                @php $rows[] = ['Transporti', $match->transport_at->format('d M Y, H:i')]; @endphp
            @endif
            @foreach($rows as [$label,$val])
            <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f5f5f5;font-size:12px;">
                <span style="color:#6b6b6b;">{{ $label }}</span>
                <span style="font-weight:500;color:#1a1a1a;">{{ $val }}</span>
            </div>
            @endforeach

            @if($match->status === 'played')
            <div style="text-align:center;padding:14px 0 4px;">
                <div style="font-size:28px;font-weight:700;color:#1a1a1a;">{{ $match->goals_for }} — {{ $match->goals_against }}</div>
                <div style="font-size:12px;margin-top:4px;color:{{ $match->goals_for > $match->goals_against ? '#1a9e5c' : ($match->goals_for < $match->goals_against ? '#e24b4a' : '#f5a623') }}">
                    {{ $match->goals_for > $match->goals_against ? 'Fitoi' : ($match->goals_for < $match->goals_against ? 'Humbi' : 'Barazim') }}
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Stats --}}
    <div class="card">
        <div class="card-head"><span class="card-title">Statistikat e Lojtarëve</span></div>
        @if($match->playerStats->isEmpty())
        <div style="padding:24px;text-align:center;font-size:12px;color:#9a9a9a;">
            {{ $match->status === 'upcoming' ? 'Statistikat regjistrohen pas ndeshjës nga trajneri.' : 'Trajneri nuk ka shtuar statistika ende.' }}
        </div>
        @else
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead><tr>
                    <th style="padding-left:14px;">Lojtari</th>
                    <th style="text-align:center;">⚽</th>
                    <th style="text-align:center;">🅰️</th>
                    <th style="text-align:center;">Min</th>
                    <th style="text-align:center;">🟨</th>
                    <th style="text-align:center;">🟥</th>
                    <th style="text-align:center;">Nota</th>
                </tr></thead>
                <tbody>
                @foreach($match->playerStats as $s)
                <tr>
                    <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;">{{ $s->player->user->name }}</td>
                    <td style="text-align:center;font-size:12px;">{{ $s->goals }}</td>
                    <td style="text-align:center;font-size:12px;">{{ $s->assists }}</td>
                    <td style="text-align:center;font-size:12px;color:#6b6b6b;">{{ $s->minutes_played ?? '—' }}</td>
                    <td style="text-align:center;font-size:12px;">{{ $s->yellow_cards ?: '—' }}</td>
                    <td style="text-align:center;font-size:12px;">{{ $s->red_cards ?: '—' }}</td>
                    <td style="text-align:center;font-size:12px;font-weight:600;color:#1a9e5c;">{{ $s->rating ?? '—' }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
