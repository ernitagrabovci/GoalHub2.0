@extends('layouts.admin')
@section('title', __('Ndeshja'))
@section('module-label', __('Ndeshjet'))

@section('content')
@php
    $homeTeam  = $match->venue === 'home' ? $club?->name : $match->opponent;
    $awayTeam  = $match->venue === 'home' ? $match->opponent : $club?->name;
    $allPos    = \App\Models\Position::orderBy('id')->get();
    $posLabels = $allPos->pluck('name', 'code')->all();
    $posColors = array_merge(config('positions.colors'), $allPos->whereNotNull('color')->pluck('color', 'code')->all());
    $starters  = $match->lineup->where('type','starter');
    $subs      = $match->lineup->where('type','substitute');
@endphp

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ $homeTeam }} — {{ $awayTeam }}</div>
    </div>
    <div style="display:flex;gap:8px;">
        @if($match->status !== 'played')
        <a href="{{ route('admin.matches.edit', $match) }}" class="btn">{{ __('Edito') }}</a>
        <form method="POST" action="{{ route('admin.matches.destroy', $match) }}"
              onsubmit="return confirm('{{ __('A je i sigurt?') }}')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-o" style="color:#e24b4a;border-color:#fcc;">{{ __('Fshi') }}</button>
        </form>
        @else
        <span style="font-size:11px;color:#9a9a9a;padding:6px 0;">{{ __('Rezultati i vendosur nga trajneri') }}</span>
        @endif
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">{{ session('success') }}</div>
@endif

<div style="display:grid;grid-template-columns:1fr 2fr;gap:14px;">
    {{-- Info --}}
    <div class="card">
        <div class="card-head"><span class="card-title">{{ __('Informacioni') }}</span>
            @php
                $sc = ['upcoming'=>['#e6f0ff','#185fa5',__('E ardhshme')],'played'=>['#e8f7f0','#1a9e5c',__('E luajtur')],'cancelled'=>['#fff0f0','#e24b4a',__('E anuluar')]];
                $s  = $sc[$match->status] ?? ['#f0f0f0','#6b6b6b','?'];
            @endphp
            <span class="pill" style="background:{{ $s[0] }};color:{{ $s[1] }};">{{ $s[2] }}</span>
        </div>
        <div style="padding:6px 14px 14px;">
            @php $rows = [
                [__('Ekipi'),         $match->team->name],
                [__('Vendndodhja'),   $match->venue === 'home' ? __('Shtëpi') : __('Mysafir')],
                [__('Gara'),          $match->competition ?? '—'],
                [__('Data'),          $match->scheduled_at->format('d M Y, H:i')],
            ]; @endphp
            @if($match->transport_at)
                @php $rows[] = [__('Transporti'), $match->transport_at->format('d M Y, H:i')]; @endphp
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
                    {{ $match->goals_for > $match->goals_against ? __('Fitoi') : ($match->goals_for < $match->goals_against ? __('Humbi') : __('Barazim')) }}
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Stats --}}
    <div class="card">
        <div class="card-head"><span class="card-title">{{ __('Statistikat e Lojtarëve') }}</span></div>
        @if($match->playerStats->isEmpty())
        <div style="padding:24px;text-align:center;font-size:12px;color:#9a9a9a;">
            {{ $match->status === 'upcoming' ? __('Statistikat regjistrohen pas ndeshjës nga trajneri.') : __('Trajneri nuk ka shtuar statistika ende.') }}
        </div>
        @else
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead><tr>
                    <th style="padding-left:14px;">{{ __('Lojtari') }}</th>
                    <th style="text-align:center;">⚽</th>
                    <th style="text-align:center;">🅰️</th>
                    <th style="text-align:center;">{{ __('Min') }}</th>
                    <th style="text-align:center;">🟨</th>
                    <th style="text-align:center;">🟥</th>
                    <th style="text-align:center;">{{ __('Nota') }}</th>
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

{{-- Formacioni --}}
<div class="card" style="margin-top:14px;">
    <div class="card-head"><span class="card-title">{{ __('Formacioni') }}</span></div>
    @if($match->lineup->isEmpty())
    <div style="padding:20px;text-align:center;font-size:12px;color:#9a9a9a;">{{ __('Formacioni nuk është caktuar nga trajneri.') }}</div>
    @else
    <div style="padding:10px 14px 14px;">
        @if($starters->isNotEmpty())
        <div style="font-size:11px;font-weight:600;text-transform:uppercase;color:#6b7280;margin-bottom:8px;">{{ __('Startuesit') }} ({{ $starters->count() }})</div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:8px;margin-bottom:12px;">
            @foreach($starters as $entry)
            <div style="display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:8px;background:#f0fdf4;border:1px solid #bbf7d0;">
                <div style="width:26px;height:26px;border-radius:50%;background:#1a9e5c;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;flex-shrink:0;">{{ $entry->player->jersey_number }}</div>
                <div style="min-width:0;">
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $entry->player->user->name }}</div>
                    @if($entry->position)<div style="font-size:11px;color:{{ $posColors[$entry->position] ?? '#6b7280' }};">{{ $posLabels[$entry->position] ?? $entry->position }}</div>@endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
        @if($subs->isNotEmpty())
        <div style="font-size:11px;font-weight:600;text-transform:uppercase;color:#6b7280;margin-bottom:8px;">{{ __('Rezervat') }} ({{ $subs->count() }})</div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
            @foreach($subs as $entry)
            <div style="display:flex;align-items:center;gap:6px;padding:6px 10px;border-radius:8px;background:#eff6ff;border:1px solid #bfdbfe;">
                <div style="width:22px;height:22px;border-radius:50%;background:#185fa5;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;flex-shrink:0;">{{ $entry->player->jersey_number }}</div>
                <span style="font-size:12px;color:#1a1a1a;">{{ $entry->player->user->name }}</span>
                @if($entry->position)<span style="font-size:11px;color:{{ $posColors[$entry->position] ?? '#6b7280' }};">{{ $posLabels[$entry->position] ?? $entry->position }}</span>@endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
