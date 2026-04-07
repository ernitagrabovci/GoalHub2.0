@extends('layouts.admin')
@section('title', 'Vlerësimet')
@section('module-label', 'Lojtarët')

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Vlerësimet e trajnerit</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Performanca individuale sipas kategorive</div>
    </div>
    <button class="btn" onclick="document.getElementById('modal-rating').style.display='flex'">+ Vlerësim i ri</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Filter --}}
<form method="GET" action="{{ route('admin.players.ratings') }}" style="display:flex;gap:8px;margin-bottom:14px;">
    <select name="team_id" class="select" onchange="this.form.submit()">
        <option value="">Të gjitha ekipet</option>
        @foreach($teams as $t)
        <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
        @endforeach
    </select>
    @if(request('team_id'))
    <a href="{{ route('admin.players.ratings') }}" class="btn-o">Pastro</a>
    @endif
</form>

{{-- Ratings grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px;">
    @forelse($players as $p)
    @php $r = $p->ratings->first(); @endphp
    <div class="card">
        <div class="card-head">
            <div style="display:flex;align-items:center;gap:8px;">
                <div class="av-sm" style="background:#f0f0f0;color:#6b6b6b;font-size:10px;">
                    {{ strtoupper(substr($p->user->name,0,2)) }}
                </div>
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $p->user->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $p->team?->name }} · Nr.{{ $p->jersey_number }}</div>
                </div>
            </div>
            @if($r)
            <div style="text-align:right;">
                <div style="font-size:18px;font-weight:600;color:#1a9e5c;">{{ number_format($r->average ?? (($r->technique+$r->physical+$r->tactics+$r->consistency+$r->teamwork)/5), 1) }}</div>
                <div style="font-size:9px;color:#9a9a9a;">{{ $r->rated_at->format('d/m/Y') }}</div>
            </div>
            @else
            <span class="pill pill-gr" style="font-size:10px;">Pa vlerësim</span>
            @endif
        </div>
        @if($r)
        <div style="padding:12px 14px;">
            @foreach([
                ['Teknika',        $r->technique],
                ['Fiziku',         $r->physical],
                ['Taktikat',       $r->tactics],
                ['Qëndrueshmëria', $r->consistency],
                ['Puna ekipore',   $r->teamwork],
            ] as [$lbl, $val])
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span style="font-size:10px;color:#9a9a9a;min-width:96px;">{{ $lbl }}</span>
                <div style="flex:1;height:4px;border-radius:2px;background:#f0f0f0;">
                    <div style="height:4px;border-radius:2px;background:#1a9e5c;width:{{ $val * 10 }}%;"></div>
                </div>
                <span style="font-size:11px;font-weight:500;color:#1a1a1a;min-width:24px;text-align:right;">{{ number_format($val,1) }}</span>
            </div>
            @endforeach
            @if($r->comment)
            <div style="margin-top:8px;background:#f8f8f8;border-radius:6px;padding:7px 10px;font-size:10px;color:#6b6b6b;font-style:italic;">
                "{{ Str::limit($r->comment, 90) }}"
            </div>
            @endif
        </div>
        @else
        <div style="padding:16px 14px;text-align:center;font-size:11px;color:#9a9a9a;">
            Asnjë vlerësim i shtuar ende.
        </div>
        @endif
        <div style="padding:8px 14px;border-top:1px solid #f5f5f5;">
            <button class="btn-o" style="width:100%;font-size:11px;"
                    onclick="openRatingModal({{ $p->id }}, '{{ addslashes($p->user->name) }}')">
                + Shto vlerësim
            </button>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:40px;color:#9a9a9a;font-size:13px;">
        Nuk ka lojtarë.
    </div>
    @endforelse
</div>

{{-- Modal --}}
<div id="modal-rating" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;">
    <div style="background:#fff;border-radius:12px;border:0.5px solid #e0e0e0;padding:20px;width:420px;max-height:90vh;overflow-y:auto;">
        <div style="font-size:14px;font-weight:500;color:#1a1a1a;margin-bottom:4px;">Vlerësim i ri</div>
        <div id="rating-player-name" style="font-size:11px;color:#9a9a9a;margin-bottom:14px;"></div>

        <form method="POST" id="ratingForm" action="">
        @csrf
        <div style="margin-bottom:12px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Lojtari *</label>
            <select id="rating-player-sel" class="select" style="width:100%;" onchange="updateRatingAction(this.value)">
                <option value="">— Zgjidh lojtarin —</option>
                @foreach($allPlayers as $p)
                <option value="{{ $p->id }}">{{ $p->user->name }}</option>
                @endforeach
            </select>
        </div>

        @foreach([
            ['technique',   'Teknika'],
            ['physical',    'Fiziku'],
            ['tactics',     'Taktikat'],
            ['consistency', 'Qëndrueshmëria'],
            ['teamwork',    'Puna ekipore'],
        ] as [$field, $label])
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
            <span style="font-size:11px;color:#6b6b6b;min-width:100px;">{{ $label }}</span>
            <input type="range" name="{{ $field }}" min="1" max="10" step="0.1" value="7.0"
                   id="rng-{{ $field }}"
                   oninput="document.getElementById('val-{{ $field }}').textContent=parseFloat(this.value).toFixed(1)"
                   style="flex:1;">
            <span id="val-{{ $field }}" style="font-size:12px;font-weight:500;color:#1a1a1a;min-width:28px;text-align:right;">7.0</span>
        </div>
        @endforeach

        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Data e vlerësimit *</label>
            <input type="date" name="rated_at" class="input" style="width:100%;" value="{{ date('Y-m-d') }}" required>
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Komenti i trajnerit</label>
            <textarea name="comment" class="input" rows="3" placeholder="Vërejtje dhe rekomandime..." style="width:100%;resize:vertical;"></textarea>
        </div>

        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="document.getElementById('modal-rating').style.display='none'">Anulo</button>
            <button type="submit" class="btn">Ruaj vlerësimin</button>
        </div>
        </form>
    </div>
</div>

<script>
function openRatingModal(playerId, playerName) {
    document.getElementById('modal-rating').style.display = 'flex';
    document.getElementById('rating-player-name').textContent = playerName;
    var sel = document.getElementById('rating-player-sel');
    for (var i = 0; i < sel.options.length; i++) {
        if (sel.options[i].value == playerId) { sel.selectedIndex = i; break; }
    }
    updateRatingAction(playerId);
}
function updateRatingAction(playerId) {
    if (playerId) {
        document.getElementById('ratingForm').action = '/admin/players/' + playerId + '/rating';
    }
}
document.getElementById('modal-rating').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

@endsection
