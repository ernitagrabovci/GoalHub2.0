@extends('layouts.finance')

@section('title', 'Shto Kuotë')

@section('content')
<div class="mb-6">
    <a href="{{ route('finance.fees.index') }}" class="text-sm text-gray-500 hover:text-gray-700">{{ __('← Kthehu') }}</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ __('Shto Kuotë të Re') }}</h1>
</div>

<div class="max-w-lg bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
    <form method="POST" action="{{ route('finance.fees.store') }}">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Lojtari') }} <span class="text-red-500">*</span></label>
                <select name="player_id" class="w-full border @error('player_id') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none" required>
                    <option value="">— {{ __('Zgjedh lojtarin') }} —</option>
                    @foreach($players as $p)
                        <option value="{{ $p->id }}" {{ old('player_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->user->name ?? '—' }} ({{ $p->team->name ?? '—' }})
                        </option>
                    @endforeach
                </select>
                @error('player_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Muaji') }} <span class="text-red-500">*</span></label>
                @php $monD = old('month') ? \Carbon\Carbon::parse(old('month')) : null; @endphp
                <input type="hidden" name="month" id="mon-val" value="{{ old('month') }}" required>
                <div style="display:flex;align-items:center;gap:4px;">
                    <input type="text" inputmode="numeric" id="mon_d" maxlength="2" placeholder="DD" value="{{ $monD?->format('d') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="mon_m" maxlength="2" placeholder="MM" value="{{ $monD?->format('m') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="mon_y" maxlength="4" placeholder="YYYY" value="{{ $monD?->format('Y') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:62px;">
                    <button type="button" onclick="document.getElementById('mon-picker').showPicker()" title="{{ __('Zgjedh nga kalendari') }}" style="padding:6px 7px;border:1px solid #e5e7eb;border-radius:7px;background:#fff;cursor:pointer;display:flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </button>
                    <input type="date" id="mon-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                </div>
                @error('month')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Shuma (€)') }} <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" name="amount" value="{{ old('amount', '30.00') }}"
                       class="w-full border @error('amount') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none" required>
                @error('amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Afati i pagesës') }} <span class="text-red-500">*</span></label>
                @php $dueD = old('due_date') ? \Carbon\Carbon::parse(old('due_date')) : null; @endphp
                <input type="hidden" name="due_date" id="due-val" value="{{ old('due_date') }}" required>
                <div style="display:flex;align-items:center;gap:4px;">
                    <input type="text" inputmode="numeric" id="due_d" maxlength="2" placeholder="DD" value="{{ $dueD?->format('d') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="due_m" maxlength="2" placeholder="MM" value="{{ $dueD?->format('m') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:42px;">
                    <span style="color:#9a9a9a;">/</span>
                    <input type="text" inputmode="numeric" id="due_y" maxlength="4" placeholder="YYYY" value="{{ $dueD?->format('Y') }}" class="px-2 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none text-center" style="width:62px;">
                    <button type="button" onclick="document.getElementById('due-picker').showPicker()" title="{{ __('Zgjedh nga kalendari') }}" style="padding:6px 7px;border:1px solid #e5e7eb;border-radius:7px;background:#fff;cursor:pointer;display:flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </button>
                    <input type="date" id="due-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                </div>
                @error('due_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="mt-5 flex gap-3">
            <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-semibold" style="background:#185fa5;">
                {{ __('Ruaj') }}
            </button>
            <a href="{{ route('finance.fees.index') }}" class="px-5 py-2 rounded-lg text-gray-600 text-sm border border-gray-300">
                {{ __('Anulo') }}
            </a>
        </div>
    </form>
</div>
@push('scripts')
<script>
(function(){
    function df(prefix,hiddenId){var f=[{id:prefix+'_d',len:2,max:31,next:prefix+'_m'},{id:prefix+'_m',len:2,max:12,next:prefix+'_y'},{id:prefix+'_y',len:4,max:null,next:null}];function build(){var d=document.getElementById(prefix+'_d').value,m=document.getElementById(prefix+'_m').value,y=document.getElementById(prefix+'_y').value,p=function(n){return String(n).padStart(2,'0');};document.getElementById(hiddenId).value=(d&&m&&y)?y+'-'+p(m)+'-'+p(d):'';}f.forEach(function(fi,idx){var el=document.getElementById(fi.id);if(!el)return;el.addEventListener('input',function(){var v=this.value.replace(/\D/g,'').slice(0,fi.len);if(fi.max!==null&&v.length>0&&parseInt(v)>fi.max)v=String(fi.max);this.value=v;if(fi.len===2&&v.length===1&&fi.max!==null&&parseInt(v)*10>fi.max){this.value='0'+v;if(fi.next)document.getElementById(fi.next).focus();build();return;}if(v.length===fi.len&&fi.next)document.getElementById(fi.next).focus();build();});el.addEventListener('keydown',function(e){if(e.key==='Backspace'&&this.value===''&&idx>0)document.getElementById(f[idx-1].id).focus();});});}
    df('mon','mon-val'); df('due','due-val');
    document.getElementById('mon-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('mon_d').value=p[2];document.getElementById('mon_m').value=p[1];document.getElementById('mon_y').value=p[0];document.getElementById('mon-val').value=this.value;});
    document.getElementById('due-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('due_d').value=p[2];document.getElementById('due_m').value=p[1];document.getElementById('due_y').value=p[0];document.getElementById('due-val').value=this.value;});
})();
</script>
@endpush
@endsection
