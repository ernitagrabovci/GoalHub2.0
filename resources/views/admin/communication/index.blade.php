@extends('layouts.admin')
@section('title', __('Njoftimet'))
@section('module-label', __('Komunikimet'))

@section('sidebar-nav')
@include('admin.communication._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Njoftimet') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Dërgo njoftime tek lojtarët, prindërit dhe stafi') }}</div>
    </div>
    <button class="btn" onclick="document.getElementById('modal-notif').style.display='flex'">{{ __('+ Njoftim i ri') }}</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #e24b4a;">
        <div class="stat-label">{{ __('Të palexuara') }}</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['unread'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('nga sistemi') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ __('Dërguar sot') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['sent_today'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('njoftime') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #185fa5;">
        <div class="stat-label">{{ __('Këtë muaj') }}</div>
        <div class="stat-val">{{ $stats['sent_month'] }}</div>
        <div class="stat-sub" style="color:#9a9a9a;">{{ __('dërgime') }}</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

    {{-- System notifications --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head">
            <span class="card-title">{{ __('Njoftime nga sistemi') }}</span>
            @if($stats['unread'] > 0)
            <span style="font-size:10px;background:#fef2f2;color:#e24b4a;padding:2px 8px;border-radius:20px;font-weight:600;">{{ $stats['unread'] }} {{ __('të reja') }}</span>
            @endif
        </div>
        <div style="padding:6px 14px;">
            @forelse($received as $n)
            @php
                $srcColor = $n->source === 'trainer' ? '#185fa5' : '#f5a623';
                $srcLabel = $n->source === 'trainer' ? __('Trajner') : __('Platforma');
            @endphp
            <div style="display:flex;align-items:flex-start;gap:10px;padding:9px 0;border-bottom:1px solid #f5f5f5;">
                <div style="width:7px;height:7px;border-radius:50%;margin-top:5px;flex-shrink:0;background:{{ $n->is_read ? '#d0d0d0' : '#1a9e5c' }};"></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:12px;font-weight:{{ $n->is_read ? '400' : '600' }};color:{{ $n->is_read ? '#6b6b6b' : '#1a1a1a' }};">{{ $n->title }}</div>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:2px;">
                        <span style="color:{{ $srcColor }};font-weight:500;">{{ $srcLabel }}</span>
                        @if($n->user) · {{ $n->user->name }} @endif
                    </div>
                </div>
                <div style="font-size:10px;color:#9a9a9a;white-space:nowrap;">{{ $n->created_at?->diffForHumans() ?? '—' }}</div>
            </div>
            @empty
            <div style="padding:24px;text-align:center;font-size:12px;color:#9a9a9a;">{{ __('Nuk ka njoftime nga sistemi.') }}</div>
            @endforelse
        </div>
    </div>

    {{-- Send log --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head">
            <span class="card-title">{{ __('Log i dërgimeve') }}</span>
            <span style="font-size:11px;color:#9a9a9a;">{{ $sent->count() }} {{ __('rekorde') }}</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead><tr>
                    <th style="padding-left:14px;">{{ __('Titulli') }}</th>
                    <th>{{ __('Marrësi') }}</th>
                    <th>{{ __('Data') }}</th>
                </tr></thead>
                <tbody>
                    @forelse($sent as $n)
                    <tr>
                        <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ Str::limit($n->title, 38) }}
                        </td>
                        <td style="font-size:11px;color:#6b6b6b;">{{ $n->user?->name ?? '—' }}</td>
                        <td style="font-size:10px;color:#9a9a9a;white-space:nowrap;">{{ $n->created_at?->format('d/m H:i') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;padding:20px;color:#9a9a9a;font-size:12px;">{{ __('Nuk ka dërgime ende.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal: New notification --}}
<div id="modal-notif" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;">
    <div style="background:#fff;border-radius:12px;border:0.5px solid #e0e0e0;padding:20px;width:480px;max-height:90vh;overflow-y:auto;">
        <div style="font-size:14px;font-weight:500;color:#1a1a1a;margin-bottom:4px;">{{ __('Njoftim i ri') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-bottom:14px;">{{ __('Zgjidh destinatarët dhe shkruaj mesazhin') }}</div>
        <form method="POST" action="{{ route('admin.communication.notify') }}">
        @csrf

        {{-- Step 1: All or filter --}}
        <div style="margin-bottom:12px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Hapi 1 — Destinatarët *') }}</label>

            {{-- All --}}
            <label style="display:flex;align-items:center;gap:8px;padding:8px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;margin-bottom:6px;">
                <input type="radio" name="target_type" value="all" onchange="notifSwitch('all')" style="accent-color:#1a9e5c;" checked>
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ __('Të gjithë') }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ __('I gjithë klubi — lojtarë, trajnerë, prindër') }}</div>
                </div>
            </label>

            {{-- Filter --}}
            <label style="display:flex;align-items:center;gap:8px;padding:8px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;margin-bottom:6px;">
                <input type="radio" name="target_type" value="filtered" onchange="notifSwitch('filtered')" style="accent-color:#1a9e5c;">
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ __('Filtro sipas ekipit dhe rolit') }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ __('Zgjedh ekip(et) + cilin rol dërgon') }}</div>
                </div>
            </label>

            {{-- Filter panel --}}
            <div id="panel-filtered" style="display:none;border:1px solid #e5e7eb;border-radius:8px;padding:12px;margin-top:4px;">

                {{-- Step 2: Teams --}}
                <div style="margin-bottom:10px;">
                    <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Hapi 2 — Zgjedh ekip(et)') }}</div>
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        @foreach($teams as $t)
                        <label style="display:flex;align-items:center;gap:7px;font-size:12px;color:#1a1a1a;cursor:pointer;padding:4px 6px;border-radius:5px;" onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='none'">
                            <input type="checkbox" name="team_ids[]" value="{{ $t->id }}" style="accent-color:#1a9e5c;">
                            {{ $t->name }}
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Step 3: Role --}}
                <div style="border-top:1px solid #f0f0f0;padding-top:10px;">
                    <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Hapi 3 — Zgjedh rolin') }}</div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <label style="display:flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;font-size:11px;color:#1a1a1a;">
                            <input type="checkbox" name="roles[]" value="player" style="accent-color:#f5a623;">
                            {{ __('Lojtarët') }}
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;font-size:11px;color:#1a1a1a;">
                            <input type="checkbox" name="roles[]" value="trainer" style="accent-color:#1a9e5c;">
                            {{ __('Trajnerët') }}
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;font-size:11px;color:#1a1a1a;">
                            <input type="checkbox" name="roles[]" value="parent" style="accent-color:#534ab7;">
                            {{ __('Prindërit') }}
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- Title --}}
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Titulli *') }}</label>
            <input type="text" name="title" class="input" style="width:100%;" placeholder="{{ __('p.sh. Ndeshja e shtunës — informacion') }}" required>
        </div>

        {{-- Message --}}
        <div style="margin-bottom:14px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Mesazhi') }}</label>
            <textarea name="body" class="input" rows="3" style="width:100%;resize:vertical;" placeholder="{{ __('Shkruaj mesazhin e njoftimit...') }}"></textarea>
        </div>

        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="document.getElementById('modal-notif').style.display='none'">{{ __('Anulo') }}</button>
            <button type="submit" class="btn">{{ __('Dërgo njoftimin') }}</button>
        </div>
        </form>
    </div>
</div>

<script>
function notifSwitch(val) {
    document.getElementById('panel-filtered').style.display = val === 'filtered' ? 'block' : 'none';
}
document.getElementById('modal-notif').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

@endsection
