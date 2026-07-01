@extends('layouts.trainer')
@section('title', __('Regjistro Shërim'))
@section('content')

<div class="mb-5">
    <a href="{{ route('trainer.medical.show', $injury) }}" class="btn-back" style="margin-bottom:12px;">← {{ __('Kthehu') }}</a>
    <h1 class="text-xl font-bold mt-1" style="color:#1a1a1a">{{ __('Regjistro Shërim') }}</h1>
    <p class="text-xs mt-0.5" style="color:#9b9b9b">
        {{ $injury->player->user->name }} · {{ $injury->injury_type }} · {{ __('Lënduar') }} {{ $injury->injury_date->format('d M Y') }}
    </p>
</div>

@if($errors->any())
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#fff0f0;color:#e24b4a">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('trainer.medical.recover', $injury) }}"
      class="bg-white rounded-xl p-6 shadow-sm max-w-xl space-y-5" style="border:1.5px solid #1a9e5c">
    @csrf @method('PATCH')

    {{-- Info lëndimit --}}
    <div class="p-4 rounded-lg" style="background:#f8f8f8">
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <span style="color:#9b9b9b">{{ __('Lojtari') }}</span>
                <div class="font-medium mt-0.5" style="color:#1a1a1a">{{ $injury->player->user->name }}</div>
            </div>
            <div>
                <span style="color:#9b9b9b">{{ __('Lloji i lëndimit') }}</span>
                <div class="font-medium mt-0.5" style="color:#1a1a1a">{{ $injury->injury_type }}</div>
            </div>
            <div>
                <span style="color:#9b9b9b">{{ __('Data e lëndimit') }}</span>
                <div class="font-medium mt-0.5" style="color:#1a1a1a">{{ $injury->injury_date->format('d M Y') }}</div>
            </div>
            <div>
                <span style="color:#9b9b9b">{{ __('Kthimi i pritshëm') }}</span>
                <div class="font-medium mt-0.5" style="color:#1a1a1a">{{ $injury->expected_return?->format('d M Y') ?? '—' }}</div>
            </div>
        </div>
    </div>

    {{-- Data e shërimit --}}
    <div>
        <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Data e shërimit') }} *</label>
        @php $recD = old('recovered_at') ? \Carbon\Carbon::parse(old('recovered_at')) : now(); @endphp
        <input type="hidden" name="recovered_at" id="rec-val" value="{{ old('recovered_at', now()->toDateString()) }}" required>
        <div style="display:flex;align-items:center;gap:4px;">
            <input type="text" inputmode="numeric" id="rec_d" maxlength="2" placeholder="DD" value="{{ $recD->format('d') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
            <span style="color:#9a9a9a;">/</span>
            <input type="text" inputmode="numeric" id="rec_m" maxlength="2" placeholder="MM" value="{{ $recD->format('m') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
            <span style="color:#9a9a9a;">/</span>
            <input type="text" inputmode="numeric" id="rec_y" maxlength="4" placeholder="YYYY" value="{{ $recD->format('Y') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:62px;">
            <button type="button" onclick="document.getElementById('rec-picker').showPicker()" title="{{ __('Zgjedh nga kalendari') }}" style="padding:6px 7px;border:1px solid #e5e7eb;border-radius:7px;background:#fff;cursor:pointer;display:flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </button>
            <input type="date" id="rec-picker" min="{{ $injury->injury_date->toDateString() }}" max="{{ now()->toDateString() }}" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
        </div>
        <p class="text-xs mt-1" style="color:#9b9b9b">{{ __('Nuk mund të jetë para datës së lëndimit.') }}</p>
    </div>

    {{-- Shënimet nga raporti i mjekut --}}
    <div>
        <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">
            {{ __('Shënime nga raporti i mjekut') }}
            <span class="font-normal" style="color:#9b9b9b">({{ __('opsionale') }})</span>
        </label>
        <textarea name="medical_notes" rows="5"
                  placeholder="{{ __('p.sh. Mjeku Dr. Krasniqi rekomandoi 2 javë stërvitje graduale. Rekomandohet ngrohje e zgjatur para çdo stërvitjeje...') }}"
                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none">{{ old('medical_notes') }}</textarea>
    </div>

    <div class="flex gap-3 justify-end pt-2">
        <a href="{{ route('trainer.medical.show', $injury) }}"
           class="px-5 py-2 rounded-lg border text-sm" style="border-color:#e5e5e5;color:#6b6b6b">
            {{ __('Anulo') }}
        </a>
        <button type="submit" class="px-6 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
            ✓ {{ __('Konfirmo Shërimin') }}
        </button>
    </div>
</form>

@push('scripts')
<script>
(function(){
    function df(prefix,hiddenId){var f=[{id:prefix+'_d',len:2,max:31,next:prefix+'_m'},{id:prefix+'_m',len:2,max:12,next:prefix+'_y'},{id:prefix+'_y',len:4,max:null,next:null}];function build(){var d=document.getElementById(prefix+'_d').value,m=document.getElementById(prefix+'_m').value,y=document.getElementById(prefix+'_y').value,p=function(n){return String(n).padStart(2,'0');};document.getElementById(hiddenId).value=(d&&m&&y)?y+'-'+p(m)+'-'+p(d):'';}f.forEach(function(fi,idx){var el=document.getElementById(fi.id);if(!el)return;el.addEventListener('input',function(){var v=this.value.replace(/\D/g,'').slice(0,fi.len);if(fi.max!==null&&v.length>0&&parseInt(v)>fi.max)v=String(fi.max);this.value=v;if(fi.len===2&&v.length===1&&fi.max!==null&&parseInt(v)*10>fi.max){this.value='0'+v;if(fi.next)document.getElementById(fi.next).focus();build();return;}if(v.length===fi.len&&fi.next)document.getElementById(fi.next).focus();build();});el.addEventListener('keydown',function(e){if(e.key==='Backspace'&&this.value===''&&idx>0)document.getElementById(f[idx-1].id).focus();});});}
    df('rec','rec-val');
    document.getElementById('rec-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('rec_d').value=p[2];document.getElementById('rec_m').value=p[1];document.getElementById('rec_y').value=p[0];document.getElementById('rec-val').value=this.value;});
})();
</script>
@endpush
@endsection
