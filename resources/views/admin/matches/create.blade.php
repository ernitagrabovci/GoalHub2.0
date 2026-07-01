@extends('layouts.admin')
@section('title', __('Shto Ndeshje'))
@section('module-label', __('Ndeshjet'))

@section('content')
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="margin-bottom:16px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Shto Ndeshje të Re') }}</div>
</div>

@if($errors->any())
<div style="background:#fff0f0;border:1px solid #fcc;border-radius:8px;padding:10px 14px;font-size:12px;color:#e24b4a;margin-bottom:14px;">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.matches.store') }}" style="max-width:560px;" id="matchForm">
    @csrf
    <div class="card">
        <div style="padding:16px;display:flex;flex-direction:column;gap:14px;">

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Ekipi') }} *</label>
                <select name="team_id" class="select" style="width:100%;" required>
                    <option value="">{{ __('— Zgjidh ekipin —') }}</option>
                    @foreach($teams as $t)
                    <option value="{{ $t->id }}" {{ old('team_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Vendndodhja') }} *</label>
                    <select name="venue" class="select" style="width:100%;" required id="venue-select" onchange="updatePreview()">
                        <option value="home" {{ old('venue','home') === 'home' ? 'selected' : '' }}>{{ __('Shtëpi') }}</option>
                        <option value="away" {{ old('venue') === 'away' ? 'selected' : '' }}>{{ __('Mysafir') }}</option>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Kundërshtari') }} *</label>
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
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Gara/Kompetizioni') }}</label>
                <select name="competition" class="select" style="width:100%;">
                    <option value="">{{ __('— Zgjidh garën —') }}</option>
                    @foreach($competitions as $c)
                    <option value="{{ $c->name }}" {{ old('competition') === $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            @php
                $sa = old('scheduled_at') ? \Carbon\Carbon::parse(old('scheduled_at')) : null;
            @endphp
            <input type="hidden" name="scheduled_at" id="scheduled_at">

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Data & Ora') }} *</label>
                <div style="display:flex;align-items:center;gap:4px;">
                    <input type="text" inputmode="numeric" id="sa_d" maxlength="2" placeholder="DD" value="{{ $sa?->format('d') }}"
                           class="input" style="width:52px;text-align:center;padding:8px 4px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="sa_m" maxlength="2" placeholder="MM" value="{{ $sa?->format('m') }}"
                           class="input" style="width:52px;text-align:center;padding:8px 4px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="sa_y" maxlength="4" placeholder="YYYY" value="{{ $sa?->format('Y') }}"
                           class="input" style="width:72px;text-align:center;padding:8px 4px;">
                    <span style="color:#9a9a9a;margin-left:4px;">—</span>
                    <input type="text" inputmode="numeric" id="sa_h" maxlength="2" placeholder="HH" value="{{ $sa?->format('H') }}"
                           class="input" style="width:52px;text-align:center;padding:8px 4px;margin-left:4px;">
                    <span style="color:#9a9a9a;">:</span>
                    <input type="text" inputmode="numeric" id="sa_min" maxlength="2" placeholder="MM" value="{{ $sa?->format('i') }}"
                           class="input" style="width:52px;text-align:center;padding:8px 4px;">
                </div>
            </div>

            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Shënime') }}</label>
                <textarea name="notes" rows="3" class="input" style="width:100%;resize:vertical;">{{ old('notes') }}</textarea>
            </div>
        </div>
        <div style="padding:12px 16px;border-top:1px solid #f0f0f0;display:flex;gap:8px;justify-content:flex-end;">
            <a href="{{ route('admin.matches.index') }}" class="btn-o">{{ __('Anulo') }}</a>
            <button type="submit" class="btn">{{ __('Shto Ndeshjen') }}</button>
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

function pad(v){ return String(v).padStart(2,'0'); }

function buildDatetime(d,m,y,h,min){
    if(!d||!m||!y||h===''||min==='') return '';
    return y+'-'+pad(m)+'-'+pad(d)+' '+pad(h)+':'+pad(min)+':00';
}

document.getElementById('matchForm').addEventListener('submit', function(e){
    var saVal = buildDatetime(
        document.getElementById('sa_d').value,
        document.getElementById('sa_m').value,
        document.getElementById('sa_y').value,
        document.getElementById('sa_h').value,
        document.getElementById('sa_min').value
    );
    if(!saVal){
        e.preventDefault();
        alert('Plotëso datën dhe orën e ndeshjes.');
        return;
    }
    // Kontrollo që data të jetë në të ardhmen
    if (new Date(saVal.replace(' ', 'T')) <= new Date()) {
        e.preventDefault();
        alert('Data dhe ora e ndeshjes duhet të jenë në të ardhmen.');
        return;
    }
    document.getElementById('scheduled_at').value = saVal;
});

(function(){
    var fields = [
        {id:'sa_d',   len:2, max:31,  next:'sa_m'},
        {id:'sa_m',   len:2, max:12,  next:'sa_y'},
        {id:'sa_y',   len:4, max:null,next:'sa_h'},
        {id:'sa_h',   len:2, max:23,  next:'sa_min'},
        {id:'sa_min', len:2, max:59,  next:null},
    ];
    fields.forEach(function(f, idx){
        var el = document.getElementById(f.id);
        el.addEventListener('input', function(){
            var v = this.value.replace(/\D/g,'').slice(0, f.len);
            if(f.max !== null && v.length > 0 && parseInt(v) > f.max) v = String(f.max);
            this.value = v;
            if(f.len === 2 && v.length === 1 && f.max !== null && parseInt(v) * 10 > f.max){
                this.value = '0' + v;
                if(f.next) document.getElementById(f.next).focus();
                return;
            }
            if(v.length === f.len && f.next) document.getElementById(f.next).focus();
        });
        el.addEventListener('keydown', function(e){
            if(e.key === 'Backspace' && this.value === '' && idx > 0){
                document.getElementById(fields[idx - 1].id).focus();
            }
        });
    });
})();
</script>
@endsection
