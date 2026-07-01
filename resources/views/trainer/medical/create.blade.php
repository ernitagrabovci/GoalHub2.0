@extends('layouts.trainer')
@section('title', __('Regjistro Lëndim'))
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.medical.index') }}" class="btn-back" style="margin-bottom:12px;">← {{ __('Kthehu') }}</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Regjistro Lëndim') }}</h1>
</div>

@if($errors->any())
<div class="mb-4 p-4 rounded-lg" style="background:#fff0f0"><p class="text-sm" style="color:#e24b4a">{{ $errors->first() }}</p></div>
@endif

<form method="POST" action="{{ route('trainer.medical.store') }}" class="bg-white rounded-xl p-6 shadow-sm max-w-xl" style="border:1.5px solid #1a9e5c">
    @csrf
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Lojtari') }} *</label>
            <select name="player_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                <option value="">{{ __('Zgjedh lojtarin...') }}</option>
                @foreach($team->players as $p)
                    <option value="{{ $p->id }}" @selected(old('player_id')==$p->id)>{{ $p->user->name }} ({{ __('Nr.') }}{{ $p->jersey_number }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Lloji i Lëndimit') }} *</label>
            <input type="text" name="injury_type" value="{{ old('injury_type') }}" required placeholder="{{ __('p.sh. Kyçi i këmbës') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Ndodhi gjatë') }} *</label>
                <select name="occurred_during" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="training" @selected(old('occurred_during')=='training')>{{ __('Stërvitje') }}</option>
                    <option value="match" @selected(old('occurred_during')=='match')>{{ __('Ndeshje') }}</option>
                    <option value="other" @selected(old('occurred_during')=='other')>{{ __('Tjetër') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Statusi Fillestar') }} *</label>
                <select name="status" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="injured" @selected(old('status')=='injured')>{{ __('I Lënduar') }}</option>
                    <option value="rehabilitation" @selected(old('status')=='rehabilitation')>{{ __('Rehabilitim') }}</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Data e Lëndimit') }} *</label>
                @php $injD = old('injury_date') ? \Carbon\Carbon::parse(old('injury_date')) : today(); @endphp
                <input type="hidden" name="injury_date" id="inj-val" value="{{ old('injury_date', today()->format('Y-m-d')) }}" required>
                <div style="display:flex;align-items:center;gap:4px;">
                    <input type="text" inputmode="numeric" id="inj_d" maxlength="2" placeholder="DD" value="{{ $injD->format('d') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:36px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="inj_m" maxlength="2" placeholder="MM" value="{{ $injD->format('m') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:36px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="inj_y" maxlength="4" placeholder="YYYY" value="{{ $injD->format('Y') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:52px;">
                    <button type="button" onclick="document.getElementById('inj-picker').showPicker()" title="{{ __('Zgjedh nga kalendari') }}"
                            style="padding:6px 7px;border:1px solid #e5e7eb;border-radius:7px;background:#fff;cursor:pointer;display:flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </button>
                    <input type="date" id="inj-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Kthimi i Pritshëm') }}</label>
                @php $expD = old('expected_return') ? \Carbon\Carbon::parse(old('expected_return')) : null; @endphp
                <input type="hidden" name="expected_return" id="exp-val" value="{{ old('expected_return') }}">
                <div style="display:flex;align-items:center;gap:4px;">
                    <input type="text" inputmode="numeric" id="exp_d" maxlength="2" placeholder="DD" value="{{ $expD?->format('d') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:36px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="exp_m" maxlength="2" placeholder="MM" value="{{ $expD?->format('m') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:36px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="exp_y" maxlength="4" placeholder="YYYY" value="{{ $expD?->format('Y') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:52px;">
                    <button type="button" onclick="document.getElementById('exp-picker').showPicker()" title="{{ __('Zgjedh nga kalendari') }}"
                            style="padding:6px 7px;border:1px solid #e5e7eb;border-radius:7px;background:#fff;cursor:pointer;display:flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </button>
                    <input type="date" id="exp-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                </div>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Përshkrimi') }}</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none" placeholder="{{ __('Detajet e lëndimit...') }}">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Trajnimi i Rekomanduar') }}</label>
            <textarea name="treatment" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none" placeholder="{{ __('Ushtrime, mjekime...') }}">{{ old('treatment') }}</textarea>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="notify_admin" id="notify_admin" value="1" @checked(old('notify_admin', '1') == '1') class="w-4 h-4 rounded">
            <label for="notify_admin" class="text-sm" style="color:#1a1a1a">{{ __('Njoftoni administratorin') }}</label>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.medical.index') }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">{{ __('Anulo') }}</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#e24b4a">{{ __('Regjistro Lëndimin') }}</button>
    </div>
</form>
@push('scripts')
<script>
function _dateFields(prefix, hiddenId) {
    var fields = [
        {id:prefix+'_d', len:2, max:31, next:prefix+'_m'},
        {id:prefix+'_m', len:2, max:12, next:prefix+'_y'},
        {id:prefix+'_y', len:4, max:null, next:null},
    ];
    function build() {
        var d=document.getElementById(prefix+'_d').value,
            m=document.getElementById(prefix+'_m').value,
            y=document.getElementById(prefix+'_y').value,
            p=function(n){return String(n).padStart(2,'0');};
        document.getElementById(hiddenId).value = (d&&m&&y) ? y+'-'+p(m)+'-'+p(d) : '';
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
_dateFields('inj', 'inj-val');
_dateFields('exp', 'exp-val');

document.getElementById('inj-picker').addEventListener('change', function() {
    if (!this.value) return;
    var p = this.value.split('-');
    document.getElementById('inj_d').value = p[2];
    document.getElementById('inj_m').value = p[1];
    document.getElementById('inj_y').value = p[0];
    document.getElementById('inj-val').value = this.value;
});
document.getElementById('exp-picker').addEventListener('change', function() {
    if (!this.value) return;
    var p = this.value.split('-');
    document.getElementById('exp_d').value = p[2];
    document.getElementById('exp_m').value = p[1];
    document.getElementById('exp_y').value = p[0];
    document.getElementById('exp-val').value = this.value;
});
</script>
@endpush
@endsection
