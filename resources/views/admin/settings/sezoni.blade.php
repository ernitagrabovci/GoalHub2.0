@extends('layouts.admin')
@section('title', 'Cilësimet e sezonit')
@section('module-label', 'Cilësimet')

@section('sidebar-nav')
@include('admin.settings._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Cilësimet e sezonit</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Menaxhimi i sezoneve dhe viteve sportive</div>
    </div>
    <button onclick="document.getElementById('modalSeason').style.display='flex'" class="btn">+ Sezon i ri</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #1a9e5c44;border-radius:8px;padding:10px 14px;margin-bottom:12px;font-size:12px;color:#0d5c36;">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="background:#fdecea;border:1px solid #e24b4a44;border-radius:8px;padding:10px 14px;margin-bottom:12px;font-size:12px;color:#c0392b;">
    {{ session('error') }}
</div>
@endif

{{-- Active season banner --}}
@if($active)
<div style="background:#e8f7f0;border:1px solid #1a9e5c33;border-radius:10px;padding:14px 16px;margin-bottom:14px;display:flex;align-items:center;gap:12px;">
    <div style="width:8px;height:8px;border-radius:50%;background:#1a9e5c;flex-shrink:0;"></div>
    <div style="flex:1;">
        <div style="font-size:13px;font-weight:600;color:#0d5c36;">Sezoni aktiv: {{ $active->name }}</div>
        <div style="font-size:11px;color:#1a9e5c;margin-top:1px;">
            {{ \Carbon\Carbon::parse($active->start_date)->format('d/m/Y') }} —
            {{ \Carbon\Carbon::parse($active->end_date)->format('d/m/Y') }}
        </div>
    </div>
    <span class="pill pill-g">Aktiv</span>
</div>
@else
<div style="background:#fff8ec;border:1px solid #f5a62333;border-radius:10px;padding:12px 16px;margin-bottom:14px;font-size:12px;color:#ba7517;">
    Nuk ka sezon aktiv. Krijoni një sezon të ri dhe aktivizojeni.
</div>
@endif

{{-- Seasons table --}}
<div class="card">
    <div class="card-head">
        <span class="card-title">Të gjitha sezontë</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $seasons->count() }} gjithsej</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">Emri</th>
                <th>Data e fillimit</th>
                <th>Data e mbarimit</th>
                <th>Kohëzgjatja</th>
                <th>Statusi</th>
                <th>Veprimet</th>
            </tr></thead>
            <tbody>
                @forelse($seasons as $s)
                @php
                    $start = \Carbon\Carbon::parse($s->start_date);
                    $end   = \Carbon\Carbon::parse($s->end_date);
                    $days  = $start->diffInDays($end);
                @endphp
                <tr>
                    <td style="padding-left:14px;" class="name">{{ $s->name }}</td>
                    <td style="font-size:12px;">{{ $start->format('d/m/Y') }}</td>
                    <td style="font-size:12px;">{{ $end->format('d/m/Y') }}</td>
                    <td style="font-size:11px;color:#6b6b6b;">{{ $days }} ditë</td>
                    <td>
                        @if($s->is_active)
                            <span class="pill pill-g">Aktiv</span>
                        @elseif($end->isPast())
                            <span class="pill pill-gr">Mbyllur</span>
                        @else
                            <span class="pill pill-y">Planifikuar</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;align-items:center;">
                            @if(!$s->is_active)
                            <form method="POST" action="{{ route('admin.club.seasons.activate', $s) }}" style="display:inline;">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-o" style="font-size:10px;padding:3px 8px;">Aktivizo</button>
                            </form>
                            @endif
                            @if(!$s->is_active)
                            <form method="POST" action="{{ route('admin.club.seasons.destroy', $s) }}"
                                  style="display:inline;"
                                  onsubmit="return confirm('Fshi sezonin \'{{ $s->name }}\'?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:none;border:none;cursor:pointer;font-size:10px;color:#e24b4a;padding:3px 6px;">Fshi</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                    Nuk ka sezone të krijuara.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal: New Season --}}
<div id="modalSeason" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;"
     onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#fff;border-radius:12px;padding:20px;width:420px;max-width:95vw;" onclick="event.stopPropagation()">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <div style="font-size:14px;font-weight:600;color:#1a1a1a;">Sezon i ri</div>
            <button onclick="document.getElementById('modalSeason').style.display='none'"
                    style="background:none;border:none;cursor:pointer;font-size:18px;color:#9a9a9a;line-height:1;">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.club.seasons.store') }}">
            @csrf
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">Emri i sezonit *</label>
                <input name="name" type="text" class="input" placeholder="p.sh. Sezoni 2025/26" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:0;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">Data e fillimit *</label>
                    <input name="start_date" type="date" class="input" required>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">Data e mbarimit *</label>
                    <input name="end_date" type="date" class="input" required>
                </div>
            </div>
            <div style="display:flex;gap:8px;margin-top:14px;justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalSeason').style.display='none'" class="btn-o">Anulo</button>
                <button type="submit" class="btn">Krijo sezonin</button>
            </div>
        </form>
    </div>
</div>

@endsection
