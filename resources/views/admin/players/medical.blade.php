@extends('layouts.admin')
@section('title', 'Kartela mjekësore')
@section('module-label', 'Lojtarët')

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Kartela mjekësore</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Statusi shëndetësor i lojtarëve</div>
    </div>
    <button class="btn" onclick="document.getElementById('modal-injury').style.display='flex'">+ Regjistro lëndim</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card">
        <div class="stat-label">Aktivë</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $stats['active'] }}</div>
        <div class="stat-sub" style="color:#1a9e5c;">gati për lojë</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Lënduar</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['injured'] }}</div>
        <div class="stat-sub" style="color:#e24b4a;">pa lojë</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Rehabilitim</div>
        <div class="stat-val" style="color:#f5a623;">{{ $stats['rehabilitation'] }}</div>
        <div class="stat-sub" style="color:#f5a623;">kthim në progres</div>
    </div>
</div>

{{-- Players with issues --}}
<div class="card" style="margin-bottom:12px;">
    <div class="card-head"><span class="card-title">Lojtarët me probleme mjekësore</span></div>
    @if($injured->isEmpty())
    <div style="padding:24px;text-align:center;color:#9a9a9a;font-size:12px;">
        Të gjithë lojtarët janë aktivë. Asnjë lëndim i regjistruar.
    </div>
    @else
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;"></th>
                <th>Emri</th><th>Ekipi</th><th>Statusi</th>
                <th>Lëndimi i fundit</th><th>Kthimi i pritshëm</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @foreach($injured as $p)
                @php
                    $latestInj = $p->injuries->first();
                    $pill = $p->health_status==='injured' ? 'pill-r' : 'pill-y';
                    $label= $p->health_status==='injured' ? 'Lënduar' : ($p->health_status==='rehabilitation' ? 'Rehabilitim' : 'Pezulluar');
                @endphp
                <tr>
                    <td style="padding-left:14px;">
                        <div class="av-sm" style="background:#f0f0f0;color:#6b6b6b;font-size:10px;">
                            {{ strtoupper(substr($p->user->name,0,2)) }}
                        </div>
                    </td>
                    <td class="name">{{ $p->user->name }}</td>
                    <td style="font-size:11px;">{{ $p->team?->name ?? '—' }}</td>
                    <td><span class="pill {{ $pill }}">{{ $label }}</span></td>
                    <td style="font-size:11px;">{{ $latestInj?->injury_type ?? '—' }}</td>
                    <td style="font-size:11px;color:{{ $latestInj?->expected_return?->isPast() ? '#e24b4a' : '#6b6b6b' }};">
                        {{ $latestInj?->expected_return?->format('d/m/Y') ?? '—' }}
                    </td>
                    <td style="padding-right:14px;">
                        <a href="{{ route('admin.players.show', $p) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Profili</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Injury history --}}
<div class="card">
    <div class="card-head">
        <span class="card-title">Historia e lëndimeve</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $recentInjuries->count() }} raste</span>
    </div>
    @if($recentInjuries->isEmpty())
    <div style="padding:24px;text-align:center;color:#9a9a9a;font-size:12px;">Asnjë lëndim i regjistruar.</div>
    @else
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">Lojtari</th>
                <th>Lloji</th><th>Ndodhi gjatë</th><th>Data</th>
                <th>Statusi</th><th>Kthimi</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @foreach($recentInjuries as $inj)
                @php
                    $sp = ['pill-r'=>'injured','pill-y'=>'rehabilitation','pill-g'=>'recovered'];
                    $sl = ['injured'=>'pill-r','rehabilitation'=>'pill-y','recovered'=>'pill-g'];
                    $ll = ['injured'=>'Lënduar','rehabilitation'=>'Rehabilitim','recovered'=>'Shëruar'];
                    $dl = ['training'=>'Stërvitje','match'=>'Ndeshje','other'=>'Tjetër'];
                @endphp
                <tr>
                    <td style="padding-left:14px;font-size:12px;font-weight:500;color:#1a1a1a;">
                        {{ $inj->player?->user?->name ?? '—' }}
                    </td>
                    <td style="font-size:11px;">{{ $inj->injury_type }}</td>
                    <td style="font-size:11px;">{{ $dl[$inj->occurred_during] ?? $inj->occurred_during }}</td>
                    <td style="font-size:11px;color:#9a9a9a;">{{ $inj->injury_date->format('d/m/Y') }}</td>
                    <td><span class="pill {{ $sl[$inj->status] ?? 'pill-gr' }}">{{ $ll[$inj->status] ?? '—' }}</span></td>
                    <td style="font-size:11px;color:#9a9a9a;">{{ $inj->expected_return?->format('d/m/Y') ?? '—' }}</td>
                    <td style="padding-right:14px;">
                        @if($inj->player)
                        <a href="{{ route('admin.players.show', $inj->player) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">Shiko</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Modal: Register injury --}}
<div id="modal-injury" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;">
    <div style="background:#fff;border-radius:12px;border:0.5px solid #e0e0e0;padding:20px;width:420px;max-height:90vh;overflow-y:auto;">
        <div style="font-size:14px;font-weight:500;color:#1a1a1a;margin-bottom:14px;">Regjistro lëndim të ri</div>

        <form method="POST" id="injuryForm" action="">
        @csrf
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Lojtari *</label>
            <select id="inj-player-sel" class="select" style="width:100%;" onchange="updateInjuryAction(this.value)">
                <option value="">— Zgjidh lojtarin —</option>
                @foreach($injured->merge(\App\Models\Player::with('user')->whereNotIn('id',$injured->pluck('id'))->get()) as $p)
                <option value="{{ $p->id }}">{{ $p->user->name }} ({{ $p->team?->name }})</option>
                @endforeach
            </select>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Lloji i lëndimit *</label>
                <input type="text" name="injury_type" class="input" placeholder="p.sh. Lëndim muskuli" style="width:100%;" required>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Ndodhi gjatë *</label>
                <select name="occurred_during" class="select" style="width:100%;">
                    <option value="training">Stërvitje</option>
                    <option value="match">Ndeshje</option>
                    <option value="other">Tjetër</option>
                </select>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Data e lëndimit *</label>
                <input type="date" name="injury_date" class="input" style="width:100%;" required value="{{ date('Y-m-d') }}">
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Kthimi i pritshëm</label>
                <input type="date" name="expected_return" class="input" style="width:100%;">
            </div>
        </div>
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Statusi *</label>
            <select name="status" class="select" style="width:100%;">
                <option value="injured">Lënduar</option>
                <option value="rehabilitation">Rehabilitim</option>
                <option value="recovered">Shëruar</option>
            </select>
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Shënime</label>
            <textarea name="description" class="input" rows="3" placeholder="Rekomandime mjekësore..." style="width:100%;resize:vertical;"></textarea>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="document.getElementById('modal-injury').style.display='none'">Anulo</button>
            <button type="submit" class="btn">Regjistro</button>
        </div>
        </form>
    </div>
</div>

<script>
function updateInjuryAction(playerId) {
    if (playerId) {
        document.getElementById('injuryForm').action = '/admin/players/' + playerId + '/injury';
    }
}
document.getElementById('modal-injury').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

@endsection
