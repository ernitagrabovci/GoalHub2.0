@extends('layouts.admin')
@section('title', 'Njoftimet')
@section('module-label', 'Komunikimet')

@section('sidebar-nav')
@include('admin.communication._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Njoftimet</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Dërgo njoftime tek lojtarët, prindërit dhe stafi</div>
    </div>
    <button class="btn" onclick="document.getElementById('modal-notif').style.display='flex'">+ Njoftim i ri</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card">
        <div class="stat-label">Dërguar sot</div>
        <div class="stat-val">{{ $stats['today'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Të palexuara</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['unread'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Gjithsej këtë muaj</div>
        <div class="stat-val">{{ $stats['month'] }}</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

    {{-- Njoftimet e fundit --}}
    <div class="card">
        <div class="card-head">
            <span class="card-title">Njoftimet e fundit</span>
            @if($stats['unread'] > 0)
            <form method="POST" action="{{ route('admin.communication.notify') }}" style="display:inline;">
                @csrf
                <button type="button" class="btn-o" style="font-size:11px;padding:3px 9px;">Shëno të gjitha si të lexuara</button>
            </form>
            @endif
        </div>
        <div style="padding:6px 14px;">
            @forelse($recentNotifs->take(6) as $n)
            <div style="display:flex;align-items:flex-start;gap:10px;padding:8px 0;border-bottom:1px solid #f5f5f5;">
                <div style="width:7px;height:7px;border-radius:50%;margin-top:5px;flex-shrink:0;background:{{ $n->is_read ? '#d0d0d0' : '#1a9e5c' }};"></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:12px;font-weight:{{ $n->is_read ? '400' : '500' }};color:{{ $n->is_read ? '#6b6b6b' : '#1a1a1a' }};white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $n->title }}</div>
                    @if($n->user)
                    <div style="font-size:10px;color:#9a9a9a;margin-top:1px;">{{ $n->user->name }}</div>
                    @endif
                </div>
                <div style="font-size:10px;color:#9a9a9a;white-space:nowrap;">{{ $n->created_at?->diffForHumans() ?? '—' }}</div>
            </div>
            @empty
            <div style="padding:24px;text-align:center;font-size:12px;color:#9a9a9a;">Nuk ka njoftime.</div>
            @endforelse
        </div>
    </div>

    {{-- Historia --}}
    <div class="card">
        <div class="card-head">
            <span class="card-title">Historia e njoftimeve</span>
            <span style="font-size:11px;color:#9a9a9a;">{{ $recentNotifs->count() }} rekorde</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead><tr>
                    <th style="padding-left:14px;">Titulli</th>
                    <th>Marrësi</th><th>Statusi</th><th>Data</th>
                </tr></thead>
                <tbody>
                    @forelse($recentNotifs as $n)
                    <tr>
                        <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ Str::limit($n->title, 40) }}
                        </td>
                        <td style="font-size:11px;">{{ $n->user?->name ?? '—' }}</td>
                        <td>
                            <span class="pill {{ $n->is_read ? 'pill-g' : 'pill-gr' }}">
                                {{ $n->is_read ? 'Lexuar' : 'Palexuar' }}
                            </span>
                        </td>
                        <td style="font-size:10px;color:#9a9a9a;">{{ $n->created_at?->format('d/m H:i') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:20px;color:#9a9a9a;font-size:12px;">Nuk ka njoftime.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal: Njoftim i ri --}}
<div id="modal-notif" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;">
    <div style="background:#fff;border-radius:12px;border:0.5px solid #e0e0e0;padding:20px;width:480px;max-height:90vh;overflow-y:auto;">
        <div style="font-size:14px;font-weight:500;color:#1a1a1a;margin-bottom:4px;">Njoftim i ri</div>
        <div style="font-size:11px;color:#9a9a9a;margin-bottom:14px;">Zgjidh destinatarët dhe shkruaj mesazhin</div>
        <form method="POST" action="{{ route('admin.communication.notify') }}">
        @csrf

        {{-- Hapi 1: Të gjithë ose filtro --}}
        <div style="margin-bottom:12px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">Hapi 1 — Destinatarët *</label>

            {{-- Të gjithë --}}
            <label style="display:flex;align-items:center;gap:8px;padding:8px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;margin-bottom:6px;">
                <input type="radio" name="target_type" value="all" onchange="notifSwitch('all')" style="accent-color:#1a9e5c;" checked>
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">Të gjithë</div>
                    <div style="font-size:10px;color:#9a9a9a;">I gjithë klubi — lojtarë, trajnerë, prindër</div>
                </div>
            </label>

            {{-- Filtro --}}
            <label style="display:flex;align-items:center;gap:8px;padding:8px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;margin-bottom:6px;">
                <input type="radio" name="target_type" value="filtered" onchange="notifSwitch('filtered')" style="accent-color:#1a9e5c;">
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">Filtro sipas ekipit dhe rolit</div>
                    <div style="font-size:10px;color:#9a9a9a;">Zgjedh ekip(et) + cilin rol dërgon</div>
                </div>
            </label>

            {{-- Paneli i filtrimit --}}
            <div id="panel-filtered" style="display:none;border:1px solid #e5e7eb;border-radius:8px;padding:12px;margin-top:4px;">

                {{-- Hapi 2: Ekipet --}}
                <div style="margin-bottom:10px;">
                    <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">Hapi 2 — Zgjedh ekip(et)</div>
                    <div style="display:flex;flex-direction:column;gap:5px;">
                        @foreach($teams as $t)
                        <label style="display:flex;align-items:center;gap:7px;font-size:12px;color:#1a1a1a;cursor:pointer;padding:4px 6px;border-radius:5px;" onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='none'">
                            <input type="checkbox" name="team_ids[]" value="{{ $t->id }}" style="accent-color:#1a9e5c;">
                            {{ $t->name }}
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Hapi 3: Roli --}}
                <div style="border-top:1px solid #f0f0f0;padding-top:10px;">
                    <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">Hapi 3 — Zgjedh rolin</div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <label style="display:flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;font-size:11px;color:#1a1a1a;">
                            <input type="checkbox" name="roles[]" value="player" style="accent-color:#f5a623;">
                            Lojtarët
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;font-size:11px;color:#1a1a1a;">
                            <input type="checkbox" name="roles[]" value="trainer" style="accent-color:#1a9e5c;">
                            Trajnerët
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid #e5e7eb;border-radius:7px;cursor:pointer;font-size:11px;color:#1a1a1a;">
                            <input type="checkbox" name="roles[]" value="parent" style="accent-color:#534ab7;">
                            Prindërit
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- Titulli --}}
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Titulli *</label>
            <input type="text" name="title" class="input" style="width:100%;" placeholder="p.sh. Ndeshja e shtunës — informacion" required>
        </div>

        {{-- Mesazhi --}}
        <div style="margin-bottom:14px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Mesazhi</label>
            <textarea name="body" class="input" rows="3" style="width:100%;resize:vertical;" placeholder="Shkruaj mesazhin e njoftimit..."></textarea>
        </div>

        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="document.getElementById('modal-notif').style.display='none'">Anulo</button>
            <button type="submit" class="btn">Dërgo njoftimin</button>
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
