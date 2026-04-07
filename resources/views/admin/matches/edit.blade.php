@extends('layouts.admin')
@section('title', 'Edito Ndeshjen')
@section('module-label', 'Ndeshjet')

@section('content')
<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
    <a href="{{ route('admin.matches.show', $match) }}" style="font-size:12px;color:#1a9e5c;">← Kthehu</a>
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Edito Ndeshjen</div>
</div>

@if($errors->any())
<div style="background:#fff0f0;border:1px solid #fcc;border-radius:8px;padding:10px 14px;font-size:12px;color:#e24b4a;margin-bottom:14px;">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.matches.update', $match) }}" style="max-width:560px;">
    @csrf @method('PUT')
    <div class="card">
        <div style="padding:16px;display:flex;flex-direction:column;gap:14px;">

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Ekipi *</label>
                <select name="team_id" class="select" style="width:100%;" required>
                    @foreach($teams as $t)
                    <option value="{{ $t->id }}" {{ $match->team_id == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Vendndodhja *</label>
                    <select name="venue" class="select" style="width:100%;" required id="venue-select" onchange="updatePreview()">
                        <option value="home" {{ $match->venue === 'home' ? 'selected' : '' }}>Shtëpi</option>
                        <option value="away" {{ $match->venue === 'away' ? 'selected' : '' }}>Mysafir</option>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Kundërshtari *</label>
                    <input type="text" name="opponent" value="{{ $match->opponent }}" required
                           class="input" style="width:100%;" oninput="updatePreview()">
                </div>
            </div>

            <div id="match-preview" style="background:#f8f8f8;border-radius:8px;padding:10px 14px;font-size:13px;font-weight:600;color:#1a1a1a;text-align:center;"></div>

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Gara/Kompetizioni</label>
                <select name="competition" class="select" style="width:100%;">
                    <option value="">— Zgjidh garën —</option>
                    @foreach($competitions as $c)
                    <option value="{{ $c->name }}" {{ $match->competition === $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Data & Ora *</label>
                    <input type="datetime-local" name="scheduled_at"
                           value="{{ $match->scheduled_at->format('Y-m-d\TH:i') }}" required class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Transporti (nisja)</label>
                    <input type="datetime-local" name="transport_at"
                           value="{{ $match->transport_at?->format('Y-m-d\TH:i') }}" class="input" style="width:100%;">
                </div>
            </div>

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Statusi *</label>
                <select name="status" class="select" style="width:100%;" id="status-select" onchange="toggleResult()">
                    <option value="upcoming"  {{ $match->status === 'upcoming'  ? 'selected' : '' }}>E ardhshme</option>
                    <option value="played"    {{ $match->status === 'played'    ? 'selected' : '' }}>E luajtur</option>
                    <option value="cancelled" {{ $match->status === 'cancelled' ? 'selected' : '' }}>E anuluar</option>
                </select>
            </div>

            <div id="result-fields" style="display:{{ $match->status === 'played' ? 'grid' : 'none' }};grid-template-columns:1fr 1fr;gap:12px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Golat (ne) *</label>
                    <input type="number" name="goals_for" value="{{ $match->goals_for }}" min="0" max="30" class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Golat (kundërshtari) *</label>
                    <input type="number" name="goals_against" value="{{ $match->goals_against }}" min="0" max="30" class="input" style="width:100%;">
                </div>
            </div>

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Shënime</label>
                <textarea name="notes" rows="3" class="input" style="width:100%;resize:vertical;">{{ $match->notes }}</textarea>
            </div>
        </div>
        <div style="padding:12px 16px;border-top:1px solid #f0f0f0;display:flex;gap:8px;justify-content:flex-end;">
            <a href="{{ route('admin.matches.show', $match) }}" class="btn-o">Anulo</a>
            <button type="submit" class="btn">Ruaj Ndryshimet</button>
        </div>
    </div>
</form>

<script>
const clubName = "{{ $club?->name ?? 'Klubi' }}";
function updatePreview() {
    const venue    = document.getElementById('venue-select').value;
    const opponent = document.querySelector('[name="opponent"]').value || '?';
    const home = venue === 'home' ? clubName : opponent;
    const away = venue === 'home' ? opponent : clubName;
    document.getElementById('match-preview').textContent = home + ' — ' + away;
}
function toggleResult() {
    const status = document.getElementById('status-select').value;
    document.getElementById('result-fields').style.display = status === 'played' ? 'grid' : 'none';
}
updatePreview();
</script>
@endsection
