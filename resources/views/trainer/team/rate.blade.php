@extends('layouts.trainer')
@section('title', __('Vlerëso Lojtarin'))
@section('content')
@php
    $contextType  = $contextType  ?? 'general';
    $contextId    = $contextId    ?? null;
    $contextLabel = $contextLabel ?? null;

    $backRoute = match($contextType) {
        'training' => $contextId ? route('trainer.trainings.show', $contextId) : route('trainer.team.ratings'),
        'match'    => $contextId ? route('trainer.matches.show',   $contextId) : route('trainer.team.ratings'),
        default    => route('trainer.team.ratings'),
    };

    $backLabel = match($contextType) {
        'training' => __('← Kthehu te Stërvitja'),
        'match'    => __('← Kthehu te Ndeshja'),
        default    => __('← Kthehu te Vlerësimet'),
    };
@endphp
<div class="mb-6 flex items-center gap-3">
    <a href="{{ $backRoute }}" class="text-sm" style="color:#1a9e5c">{{ $backLabel }}</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Vlerëso: :name', ['name' => $player->user->name]) }}</h1>
</div>

@if($contextLabel)
<div class="mb-4 px-4 py-2 rounded-lg inline-flex items-center gap-2 text-sm font-medium" style="background:#e8f7f0;color:#0d5c36">
    {{ $contextType === 'training' ? '🏃' : '⚽' }} {{ $contextLabel }}
</div>
@endif

@if($errors->any())
<div class="mb-4 p-4 rounded-lg" style="background:#fff0f0"><p class="text-sm" style="color:#e24b4a">{{ $errors->first() }}</p></div>
@endif

<form method="POST" action="{{ route('trainer.team.rate.store', $player) }}" class="bg-white rounded-xl p-6 shadow-sm max-w-lg" style="border:1.5px solid #1a9e5c"
      x-data="{
          technique:   {{ old('technique',   5) }},
          physical:    {{ old('physical',    5) }},
          tactics:     {{ old('tactics',     5) }},
          consistency: {{ old('consistency', 5) }},
          teamwork:    {{ old('teamwork',    5) }}
      }">
    @csrf
    <input type="hidden" name="context_type" value="{{ $contextType }}">
    @if($contextId)
    <input type="hidden" name="context_id" value="{{ $contextId }}">
    @endif
    <div class="space-y-5">
        @foreach(['technique'=>__('Teknikë'),'physical'=>__('Fizik'),'tactics'=>__('Taktikë'),'consistency'=>__('Vazhdimësi'),'teamwork'=>__('Punë Ekipi')] as $field => $label)
        <div>
            <div class="flex justify-between items-center mb-2">
                <label class="text-sm font-medium" style="color:#1a1a1a">{{ $label }}</label>
                <span class="text-sm font-bold" style="color:#1a9e5c" x-text="parseFloat({{ $field }}).toFixed(1)"></span>
            </div>
            <input type="range" name="{{ $field }}" x-model="{{ $field }}"
                   min="1" max="10" step="0.1"
                   class="w-full accent-green-600">
            <div class="flex justify-between text-xs mt-1" style="color:#6b6b6b"><span>1.0</span><span>5.0</span><span>10.0</span></div>
        </div>
        @endforeach

        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Data e Vlerësimit') }} *</label>
            @php $ratD = old('rated_at') ? \Carbon\Carbon::parse(old('rated_at')) : today(); @endphp
            <input type="hidden" name="rated_at" id="rat-val" value="{{ old('rated_at', today()->format('Y-m-d')) }}" required>
            <div style="display:flex;align-items:center;gap:4px;">
                <input type="text" inputmode="numeric" id="rat_d" maxlength="2" placeholder="DD" value="{{ $ratD->format('d') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                <span style="color:#9a9a9a;">/</span>
                <input type="text" inputmode="numeric" id="rat_m" maxlength="2" placeholder="MM" value="{{ $ratD->format('m') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                <span style="color:#9a9a9a;">/</span>
                <input type="text" inputmode="numeric" id="rat_y" maxlength="4" placeholder="YYYY" value="{{ $ratD->format('Y') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:62px;">
                <button type="button" onclick="document.getElementById('rat-picker').showPicker()" title="Zgjedh nga kalendari" style="padding:6px 7px;border:1px solid #e5e7eb;border-radius:7px;background:#fff;cursor:pointer;display:flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </button>
                <input type="date" id="rat-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Koment') }}</label>
            <textarea name="comment" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none" placeholder="{{ __('Vërejtje, rekomandime...') }}">{{ old('comment') }}</textarea>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ $backRoute }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">{{ __('Anulo') }}</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">⭐ {{ __('Ruaj Vlerësimin') }}</button>
    </div>
</form>
@push('scripts')
<script>
(function(){
    function df(prefix,hiddenId){var f=[{id:prefix+'_d',len:2,max:31,next:prefix+'_m'},{id:prefix+'_m',len:2,max:12,next:prefix+'_y'},{id:prefix+'_y',len:4,max:null,next:null}];function build(){var d=document.getElementById(prefix+'_d').value,m=document.getElementById(prefix+'_m').value,y=document.getElementById(prefix+'_y').value,p=function(n){return String(n).padStart(2,'0');};document.getElementById(hiddenId).value=(d&&m&&y)?y+'-'+p(m)+'-'+p(d):'';}f.forEach(function(fi,idx){var el=document.getElementById(fi.id);if(!el)return;el.addEventListener('input',function(){var v=this.value.replace(/\D/g,'').slice(0,fi.len);if(fi.max!==null&&v.length>0&&parseInt(v)>fi.max)v=String(fi.max);this.value=v;if(fi.len===2&&v.length===1&&fi.max!==null&&parseInt(v)*10>fi.max){this.value='0'+v;if(fi.next)document.getElementById(fi.next).focus();build();return;}if(v.length===fi.len&&fi.next)document.getElementById(fi.next).focus();build();});el.addEventListener('keydown',function(e){if(e.key==='Backspace'&&this.value===''&&idx>0)document.getElementById(f[idx-1].id).focus();});});}
    df('rat','rat-val');
    document.getElementById('rat-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('rat_d').value=p[2];document.getElementById('rat_m').value=p[1];document.getElementById('rat_y').value=p[0];document.getElementById('rat-val').value=this.value;});
})();
</script>
@endpush
@endsection
