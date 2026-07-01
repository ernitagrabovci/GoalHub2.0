@extends('layouts.trainer')
@section('title', __('Edito Stërvitjen'))
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.trainings.show', $training) }}" class="btn-back" style="margin-bottom:12px;">{{ __('← Kthehu') }}</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Edito Stërvitjen') }}</h1>
</div>

<form method="POST" action="{{ route('trainer.trainings.update', $training) }}" class="bg-white rounded-xl p-6 shadow-sm max-w-xl" style="border:1.5px solid #1a9e5c">
    @csrf @method('PUT')
    <div class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Lloji') }} *</label>
                <select name="type" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="regular" @selected(old('type',$training->type)=='regular')>{{ __('Rregullt') }}</option>
                    <option value="tactical" @selected(old('type',$training->type)=='tactical')>{{ __('Taktike') }}</option>
                    <option value="physical" @selected(old('type',$training->type)=='physical')>{{ __('Fizike') }}</option>
                    <option value="recovery" @selected(old('type',$training->type)=='recovery')>{{ __('Rikuperim') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Kohëzgjatja (min)') }} *</label>
                <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $training->duration_minutes) }}" required min="15" max="300"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Data') }} *</label>
                @if($training->attendance_finalized)
                    <div class="w-full px-3 py-2 border rounded-lg text-sm" style="background:#f8f8f8;border-color:#e5e5e5;color:#9b9b9b">
                        {{ $training->scheduled_at->format('d M Y') }}
                    </div>
                @else
                    @php $schD = old('scheduled_date') ? \Carbon\Carbon::parse(old('scheduled_date')) : $training->scheduled_at; @endphp
                    <input type="hidden" name="scheduled_date" id="sd-val" value="{{ old('scheduled_date', $training->scheduled_at->format('Y-m-d')) }}" required>
                    <div style="display:flex;align-items:center;gap:4px;">
                        <input type="text" inputmode="numeric" id="sd_d" maxlength="2" placeholder="DD" value="{{ $schD->format('d') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:36px;">
                        <span style="color:#9a9a9a;">/</span>
                        <input type="text" inputmode="numeric" id="sd_mo" maxlength="2" placeholder="MM" value="{{ $schD->format('m') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:36px;">
                        <span style="color:#9a9a9a;">/</span>
                        <input type="text" inputmode="numeric" id="sd_y" maxlength="4" placeholder="YYYY" value="{{ $schD->format('Y') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:52px;">
                        <button type="button" onclick="document.getElementById('sd-picker').showPicker()" title="Zgjedh nga kalendari"
                                style="padding:6px 7px;border:1px solid #e5e7eb;border-radius:7px;background:#fff;cursor:pointer;display:flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </button>
                        <input type="date" id="sd-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                    </div>
                @endif
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Ora') }} *</label>
                @if($training->attendance_finalized)
                    <div class="w-full px-3 py-2 border rounded-lg text-sm" style="background:#f8f8f8;border-color:#e5e5e5;color:#9b9b9b">
                        {{ $training->scheduled_at->format('H:i') }}
                    </div>
                @else
                    @php
                        $selHour   = old('scheduled_hour', $training->scheduled_at->format('H'));
                        $selMinute = old('scheduled_minute', $training->scheduled_at->format('i'));
                    @endphp
                    <div style="display:flex;align-items:center;gap:4px;">
                        <input type="text" inputmode="numeric" name="scheduled_hour" id="st_h" maxlength="2" placeholder="HH" value="{{ $selHour }}" required class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                        <span style="color:#9a9a9a;">:</span>
                        <input type="text" inputmode="numeric" name="scheduled_minute" id="st_m" maxlength="2" placeholder="MM" value="{{ $selMinute }}" required class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                    </div>
                @endif
            </div>
        </div>
        @if($training->attendance_finalized)
        <div class="px-3 py-2 rounded-lg text-xs" style="background:#fff8e6;color:#f5a623">
            ⚠ {{ __('Data dhe ora nuk mund të ndryshohen pasi prezenca është regjistruar.') }}
        </div>
        @endif
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Fusha') }}</label>
            <input type="text" name="field" value="{{ old('field', $training->field) }}"
                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Shënime') }}</label>
            <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none">{{ old('notes', $training->notes) }}</textarea>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.trainings.show', $training) }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">{{ __('Anulo') }}</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">{{ __('Ruaj') }}</button>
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
    }
    fields.forEach(function(f, idx) {
        var el = document.getElementById(f.id);
        if (!el) return;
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

var _sdPicker = document.getElementById('sd-picker');
if (_sdPicker) _sdPicker.addEventListener('change', function() {
    if (!this.value) return;
    var p = this.value.split('-');
    document.getElementById('sd_d').value  = p[2];
    document.getElementById('sd_mo').value = p[1];
    document.getElementById('sd_y').value  = p[0];
    document.getElementById('sd-val').value = this.value;
});

(function(){
    var hEl = document.getElementById('st_h');
    var mEl = document.getElementById('st_m');
    if (!hEl || !mEl) return;
    hEl.addEventListener('input', function() {
        var v = this.value.replace(/\D/g,'').slice(0,2);
        if (v.length > 0 && parseInt(v) > 23) v = '23';
        this.value = v;
        if (v.length===1 && parseInt(v)*10 > 23) { this.value='0'+v; mEl.focus(); return; }
        if (v.length===2) mEl.focus();
    });
    mEl.addEventListener('input', function() {
        var v = this.value.replace(/\D/g,'').slice(0,2);
        if (v.length > 0 && parseInt(v) > 59) v = '59';
        this.value = v;
    });
    mEl.addEventListener('keydown', function(e) {
        if (e.key==='Backspace' && this.value==='') hEl.focus();
    });
})();
</script>
@endpush
@endsection
