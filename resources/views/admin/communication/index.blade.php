@extends('layouts.admin')
@section('title', 'Njoftimet')
@section('module-label', 'Komunikimet')

@section('sidebar-nav')
@include('admin.communication._sidebar')
@endsection

@section('content')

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
                <div style="font-size:10px;color:#9a9a9a;white-space:nowrap;">{{ $n->created_at->diffForHumans() }}</div>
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
                        <td style="font-size:10px;color:#9a9a9a;">{{ $n->created_at->format('d/m H:i') }}</td>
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
    <div style="background:#fff;border-radius:12px;border:0.5px solid #e0e0e0;padding:20px;width:440px;max-height:90vh;overflow-y:auto;">
        <div style="font-size:14px;font-weight:500;color:#1a1a1a;margin-bottom:14px;">Krijo njoftim të ri</div>
        <form method="POST" action="{{ route('admin.communication.notify') }}">
        @csrf
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Dërgo tek *</label>
            <select name="target_type" class="select" style="width:100%;" id="notif-target" onchange="toggleTeamField(this.value)" required>
                <option value="all">Gjithë klubi (të gjitha rolet)</option>
                <option value="team">Ekip specifik</option>
                <option value="players">Të gjithë lojtarët</option>
                <option value="trainers">Trajnerët</option>
                <option value="parents">Prindërit</option>
            </select>
        </div>
        <div id="notif-team-field" style="display:none;margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Zgjidh ekipin</label>
            <select name="team_id" class="select" style="width:100%;">
                @foreach($teams as $t)
                <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Titulli *</label>
            <input type="text" name="title" class="input" style="width:100%;" placeholder="p.sh. Ndeshja e shtunës — informacion" required>
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Mesazhi *</label>
            <textarea name="body" class="input" rows="4" style="width:100%;resize:vertical;" placeholder="Shkruaj mesazhin e njoftimit..."></textarea>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="document.getElementById('modal-notif').style.display='none'">Anulo</button>
            <button type="submit" class="btn">Dërgo njoftimin</button>
        </div>
        </form>
    </div>
</div>

<script>
function toggleTeamField(val) {
    document.getElementById('notif-team-field').style.display = val === 'team' ? 'block' : 'none';
}
document.getElementById('modal-notif').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

@endsection
