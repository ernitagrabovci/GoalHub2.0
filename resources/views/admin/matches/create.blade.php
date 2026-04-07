@extends('layouts.admin')
@section('title', 'Shto Ndeshje')
@section('module-label', 'Ndeshjet')

@section('content')
<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
    <a href="{{ route('admin.matches.index') }}" style="font-size:12px;color:#1a9e5c;">← Kthehu</a>
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Shto Ndeshje të Re</div>
</div>

@if($errors->any())
<div style="background:#fff0f0;border:1px solid #fcc;border-radius:8px;padding:10px 14px;font-size:12px;color:#e24b4a;margin-bottom:14px;">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.matches.store') }}" style="max-width:560px;">
    @csrf
    <div class="card">
        <div style="padding:16px;display:flex;flex-direction:column;gap:14px;">

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Ekipi *</label>
                <select name="team_id" class="select" style="width:100%;" required>
                    <option value="">— Zgjidh ekipin —</option>
                    @foreach($teams as $t)
                    <option value="{{ $t->id }}" {{ old('team_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Vendndodhja *</label>
                    <select name="venue" class="select" style="width:100%;" required id="venue-select" onchange="updatePreview()">
                        <option value="home" {{ old('venue','home') === 'home' ? 'selected' : '' }}>Shtëpi</option>
                        <option value="away" {{ old('venue') === 'away' ? 'selected' : '' }}>Mysafir</option>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Kundërshtari *</label>
                    <input type="text" name="opponent" value="{{ old('opponent') }}" required
                           class="input" style="width:100%;" placeholder="p.sh. FC Drita"
                           oninput="updatePreview()">
                </div>
            </div>

            {{-- Live preview --}}
            <div id="match-preview" style="background:#f8f8f8;border-radius:8px;padding:10px 14px;font-size:13px;font-weight:600;color:#1a1a1a;text-align:center;">
                {{ $club?->name }} — ?
            </div>

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Gara/Kompetizioni</label>
                <select name="competition" class="select" style="width:100%;">
                    <option value="">— Zgjidh garën —</option>
                    @foreach($competitions as $c)
                    <option value="{{ $c->name }}" {{ old('competition') === $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Data & Ora *</label>
                    <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" required class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Transporti (nisja)</label>
                    <input type="datetime-local" name="transport_at" value="{{ old('transport_at') }}" class="input" style="width:100%;">
                </div>
            </div>

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Shënime</label>
                <textarea name="notes" rows="3" class="input" style="width:100%;resize:vertical;">{{ old('notes') }}</textarea>
            </div>
        </div>
        <div style="padding:12px 16px;border-top:1px solid #f0f0f0;display:flex;gap:8px;justify-content:flex-end;">
            <a href="{{ route('admin.matches.index') }}" class="btn-o">Anulo</a>
            <button type="submit" class="btn">Shto Ndeshjen</button>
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
</script>
@endsection
