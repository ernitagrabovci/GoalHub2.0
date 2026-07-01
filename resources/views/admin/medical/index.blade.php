@extends('layouts.admin')
@section('title', __('Lëndimet'))
@section('module-label', __('Mjeku'))

@section('content')
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Lëndimet') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Të gjitha lëndimet e regjistruara në klub') }}</div>
    </div>
</div>

{{-- Filters --}}
<form method="GET" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
    <select name="team_id" class="select" style="min-width:160px;" onchange="this.form.submit()">
        <option value="">{{ __('Të gjitha ekipet') }}</option>
        @foreach($teams as $t)
        <option value="{{ $t->id }}" {{ request('team_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
        @endforeach
    </select>
    <select name="status" class="select" style="min-width:150px;" onchange="this.form.submit()">
        <option value="">{{ __('Të gjitha statuset') }}</option>
        <option value="injured"        {{ request('status') === 'injured'        ? 'selected' : '' }}>{{ __('I Lënduar') }}</option>
        <option value="rehabilitation" {{ request('status') === 'rehabilitation' ? 'selected' : '' }}>{{ __('Rehabilitim') }}</option>
        <option value="recovered"      {{ request('status') === 'recovered'      ? 'selected' : '' }}>{{ __('Shëruar') }}</option>
    </select>
</form>

<div class="card" style="padding:0;">
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Lojtari') }}</th>
                <th>{{ __('Ekipi') }}</th>
                <th>{{ __('Lloji Lëndimit') }}</th>
                <th>{{ __('Data') }}</th>
                <th>{{ __('Kthimi i Pritshëm') }}</th>
                <th>{{ __('Statusi') }}</th>
                <th>{{ __('Veprimet') }}</th>
            </tr></thead>
            <tbody>
                @forelse($injuries as $inj)
                @php
                    $sc = [
                        'injured'        => ['#fff0f0','#e24b4a', __('I Lënduar')],
                        'rehabilitation' => ['#fff8e6','#f5a623', __('Rehabilitim')],
                        'recovered'      => ['#e8f7f0','#1a9e5c', __('Shëruar')],
                    ];
                    $s = $sc[$inj->status] ?? ['#f0f0f0','#6b6b6b','?'];
                @endphp
                <tr>
                    <td style="padding-left:14px;font-weight:500;color:#1a1a1a;font-size:12px;">{{ $inj->player->user->name }}</td>
                    <td style="font-size:11px;color:#6b6b6b;">{{ $inj->player->team->name ?? '—' }}</td>
                    <td style="font-size:12px;color:#6b6b6b;">{{ $inj->injury_type }}</td>
                    <td style="font-size:11px;color:#6b6b6b;white-space:nowrap;">{{ $inj->injury_date->format('d M Y') }}</td>
                    <td style="font-size:11px;color:#6b6b6b;white-space:nowrap;">{{ $inj->expected_return?->format('d M Y') ?? '—' }}</td>
                    <td>
                        <span class="pill" style="background:{{ $s[0] }};color:{{ $s[1] }};">{{ $s[2] }}</span>
                    </td>
                    <td>
                        <a href="{{ route('admin.medical.show', $inj) }}"
                           class="pill" style="background:#e8f7f0;color:#1a9e5c;">{{ __('Shiko') }}</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:24px;font-size:12px;color:#9a9a9a;">{{ __('Nuk ka lëndime të regjistruara.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:10px 14px;">{{ $injuries->links() }}</div>
</div>

@endsection
