@extends('layouts.trainer')
@section('title', __('Shto Stërvitje'))
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.trainings.index') }}" class="btn-back" style="margin-bottom:12px;">{{ __('← Kthehu') }}</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Shto Stërvitje të Re') }}</h1>
</div>

@if($errors->any())
<div class="mb-4 p-4 rounded-lg" style="background:#fff0f0"><p class="text-sm" style="color:#e24b4a">{{ $errors->first() }}</p></div>
@endif

<form method="POST" action="{{ route('trainer.trainings.store') }}" class="bg-white rounded-xl p-6 shadow-sm max-w-xl" style="border:1.5px solid #1a9e5c">
    @csrf
    <div class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Lloji') }} *</label>
                <select name="type" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="regular" @selected(old('type')=='regular')>{{ __('Rregullt') }}</option>
                    <option value="tactical" @selected(old('type')=='tactical')>{{ __('Taktike') }}</option>
                    <option value="physical" @selected(old('type')=='physical')>{{ __('Fizike') }}</option>
                    <option value="recovery" @selected(old('type')=='recovery')>{{ __('Rikuperim') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Kohëzgjatja (min)') }} *</label>
                <input type="number" name="duration_minutes" value="{{ old('duration_minutes', 90) }}" required min="15" max="300"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Data') }} *</label>
                @php $schD = old('scheduled_date') ? \Carbon\Carbon::parse(old('scheduled_date')) : null; @endphp
                <input type="hidden" name="scheduled_date" id="sd-val" value="{{ old('scheduled_date') }}" required>
                <div style="display:flex;align-items:center;gap:4px;">
                    <input type="text" inputmode="numeric" id="sd_d" maxlength="2" placeholder="DD" value="{{ $schD?->format('d') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:36px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="sd_mo" maxlength="2" placeholder="MM" value="{{ $schD?->format('m') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:36px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="sd_y" maxlength="4" placeholder="YYYY" value="{{ $schD?->format('Y') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:52px;">
                    <button type="button" onclick="document.getElementById('sd-picker').showPicker()" title="Zgjedh nga kalendari"
                            style="padding:6px 7px;border:1px solid #e5e7eb;border-radius:7px;background:#fff;cursor:pointer;display:flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </button>
                    <input type="date" id="sd-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Ora') }} *</label>
                <div style="display:flex;align-items:center;gap:4px;">
                    <input type="text" inputmode="numeric" name="scheduled_hour" id="st_h" maxlength="2" placeholder="HH" value="{{ old('scheduled_hour') }}" required class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                    <span style="color:#9a9a9a;">:</span>
                    <input type="text" inputmode="numeric" name="scheduled_minute" id="st_m" maxlength="2" placeholder="MM" value="{{ old('scheduled_minute') }}" required class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                </div>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Fusha') }}</label>
            <input type="hidden" name="field" id="selected-field-name">
            <input type="hidden" name="training_field_id" id="selected-field-id">

            @if($fields->isEmpty())
                <p class="text-sm" style="color:#9a9a9a">{{ __('Nuk ka fusha aktive të regjistruara.') }}</p>
            @else
                <div id="field-hint" style="font-size:11.5px;color:#9a9a9a;padding:8px 0;">
                    {{ __('Zgjedh datën, orën dhe kohëzgjatjen për të parë disponibilitetin.') }}
                </div>
                <div id="field-list" style="display:none;display:flex;flex-direction:column;gap:6px;"></div>
            @endif
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Shënime') }}</label>
            <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none" placeholder="{{ __('Objektivat e stërvitjes...') }}">{{ old('notes') }}</textarea>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.trainings.index') }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">{{ __('Anulo') }}</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">{{ __('Shto Stërvitjen') }}</button>
    </div>
</form>
@push('scripts')
<script>
function _dateFields(prefix, hiddenId) {
    var fields = [
        {id:prefix+'_d',  len:2, max:31, next:prefix+'_mo'},
        {id:prefix+'_mo', len:2, max:12, next:prefix+'_y'},
        {id:prefix+'_y',  len:4, max:null, next:null},
    ];
    function build() {
        var d=document.getElementById(prefix+'_d').value,
            m=document.getElementById(prefix+'_mo').value,
            y=document.getElementById(prefix+'_y').value,
            p=function(n){return String(n).padStart(2,'0');};
        document.getElementById(hiddenId).value = (d&&m&&y) ? y+'-'+p(m)+'-'+p(d) : '';
        checkAndLoad();
    }
    fields.forEach(function(f, idx) {
        var el = document.getElementById(f.id);
        el.addEventListener('input', function() {
            var v = this.value.replace(/\D/g,'').slice(0, f.len);
            if (f.max !== null && v.length > 0 && parseInt(v) > f.max) v = String(f.max);
            this.value = v;
            if (f.len===2 && v.length===1 && f.max!==null && parseInt(v)*10 > f.max) {
                this.value = '0'+v;
                if (f.next) document.getElementById(f.next).focus();
                build(); return;
            }
            if (v.length === f.len && f.next) document.getElementById(f.next).focus();
            build();
        });
        el.addEventListener('keydown', function(e) {
            if (e.key==='Backspace' && this.value==='' && idx>0)
                document.getElementById(fields[idx-1].id).focus();
        });
    });
}
_dateFields('sd', 'sd-val');

document.getElementById('sd-picker').addEventListener('change', function() {
    if (!this.value) return;
    var p = this.value.split('-');
    document.getElementById('sd_d').value  = p[2];
    document.getElementById('sd_mo').value = p[1];
    document.getElementById('sd_y').value  = p[0];
    document.getElementById('sd-val').value = this.value;
    checkAndLoad();
});

(function(){
    var hEl = document.getElementById('st_h');
    var mEl = document.getElementById('st_m');
    if (!hEl || !mEl) return;
    hEl.addEventListener('input', function() {
        var v = this.value.replace(/\D/g,'').slice(0,2);
        if (v.length > 0 && parseInt(v) > 23) v = '23';
        this.value = v;
        if (v.length===1 && parseInt(v)*10 > 23) { this.value='0'+v; mEl.focus(); checkAndLoad(); return; }
        if (v.length===2) mEl.focus();
        checkAndLoad();
    });
    mEl.addEventListener('input', function() {
        var v = this.value.replace(/\D/g,'').slice(0,2);
        if (v.length > 0 && parseInt(v) > 59) v = '59';
        this.value = v;
        checkAndLoad();
    });
    mEl.addEventListener('keydown', function(e) {
        if (e.key==='Backspace' && this.value==='') hEl.focus();
    });
})();

(function(){
    const dateVal = document.getElementById('sd-val');
    const hourEl  = document.getElementById('st_h');
    const minEl   = document.getElementById('st_m');
    const durEl   = document.querySelector('[name="duration_minutes"]');
    const hint    = document.getElementById('field-hint');
    const list    = document.getElementById('field-list');
    if (!list) return;

    let timer = null;

    window.checkAndLoad = function() {
        const date = dateVal?.value;
        const hour = hourEl?.value;
        const min  = minEl?.value;
        const dur  = durEl?.value;
        if (!date || hour === '' || min === '' || !dur) return;
        clearTimeout(timer);
        timer = setTimeout(() => loadFields(date, hour, min, dur), 300);
    }

    function loadFields(date, hour, min, dur) {
        list.innerHTML = '<div style="font-size:11.5px;color:#9a9a9a;padding:6px 0;">Duke kontrolluar...</div>';
        if (hint) hint.style.display = 'none';
        list.style.display = 'flex';
        const url = '{{ route("trainer.trainings.field-availability") }}?date='+date+'&hour='+hour+'&minute='+min+'&duration='+dur;
        fetch(url, {headers:{'X-Requested-With':'XMLHttpRequest'}})
            .then(r => r.json())
            .then(fields => renderFields(fields))
            .catch(() => { list.innerHTML = '<div style="font-size:11.5px;color:#e24b4a;">Gabim gjatë ngarkimit.</div>'; });
    }

    function renderFields(fields) {
        if (!fields.length) {
            list.innerHTML = '<div style="font-size:11.5px;color:#9a9a9a;padding:6px 0;">Nuk ka fusha aktive.</div>';
            return;
        }
        list.innerHTML = '';
        const selectedId = document.getElementById('selected-field-id').value;
        fields.forEach(f => {
            const isAvail = f.status === 'available';
            const colors  = {available:'#1a9e5c', busy:'#e24b4a', closed:'#9a9a9a'};
            const labels  = {available:'E lirë', busy:'E zënë', closed:'Jashtë orarit'};
            const row = document.createElement('label');
            row.style.cssText = `display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;border:1px solid ${isAvail ? '#d1fae5' : '#f0f0f0'};background:${isAvail ? '#f0fdf4' : '#fafafa'};cursor:${isAvail ? 'pointer' : 'not-allowed'};transition:border-color .15s;`;
            row.innerHTML = `
                <input type="radio" name="_field_pick" value="${f.id}" ${!isAvail ? 'disabled' : ''} ${selectedId == f.id ? 'checked' : ''}
                       style="accent-color:#1a9e5c;flex-shrink:0;">
                <span style="flex:1;font-size:12.5px;font-weight:500;color:${isAvail ? '#111' : '#aaa'};">${f.name}</span>
                <span style="font-size:10px;font-weight:700;color:${colors[f.status]};background:${colors[f.status]}18;padding:2px 8px;border-radius:20px;">${labels[f.status]}</span>
                ${f.reason && f.status !== 'available' ? `<span style="font-size:10px;color:#aaa;">${f.reason}</span>` : ''}
            `;
            if (isAvail) {
                row.querySelector('input').addEventListener('change', function(){
                    document.getElementById('selected-field-id').value   = f.id;
                    document.getElementById('selected-field-name').value = f.name;
                    list.querySelectorAll('label').forEach(l => { l.style.borderColor='#f0f0f0'; l.style.background='#fafafa'; });
                    row.style.borderColor = '#1a9e5c';
                    row.style.background  = '#f0fdf4';
                });
            }
            list.appendChild(row);
        });
    }

    durEl?.addEventListener('input', checkAndLoad);
    durEl?.addEventListener('change', checkAndLoad);
})();
</script>
@endpush

@endsection
