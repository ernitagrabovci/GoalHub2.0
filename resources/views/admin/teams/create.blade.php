@extends('layouts.admin')
@section('title', __('Krijo ekip'))
@section('module-label', __('Ekipet'))

@section('sidebar-nav')
<div class="shead">{{ __('Nënmodulet') }}</div>
<a href="{{ route('admin.teams.index') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4 5.5h5M4 7.5h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Lista e ekipeve') }}
</a>
<a href="{{ route('admin.teams.create') }}" class="sitem act">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1" width="11" height="11" rx="2" stroke="currentColor" stroke-width="1.2"/><path d="M6.5 4v5M4 6.5h5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Krijo ekip të ri') }}
</a>
<a href="{{ route('admin.teams.index') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="4" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M1.5 11.5c0-2.5 2.2-4.5 5-4.5s5 2 5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Menaxhimi i ekipit') }}
</a>
<a href="{{ route('admin.teams.transfers') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 4.5h9M8 2l3 2.5-3 2.5M11 8.5H2M5 6l-3 2.5 3 2.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    {{ __('Transferimet') }}
</a>
<a href="{{ route('admin.teams.statistics') }}" class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 11V7M5 11V4M8 11V6M11 11V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Statistikat') }}
</a>
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Krijo ekip të ri') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Shto kategori të re') }}</div>
    </div>
</div>

@if($errors->any())
<div style="background:#fff0f0;border:1px solid #f5c0c0;border-radius:8px;padding:10px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('admin.teams.store') }}">
@csrf
<div style="display:grid;grid-template-columns:1fr 300px;gap:12px;align-items:start;">

    {{-- Left --}}
    <div class="card">
        <div class="card-head"><span class="card-title">{{ __('Informacioni bazë') }}</span></div>
        <div style="padding:14px;display:flex;flex-direction:column;gap:11px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri i ekipit *') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="input" placeholder="{{ __('p.sh. U-17') }}" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Sezoni *') }}</label>
                    <input type="text" name="season" value="{{ old('season', '2024/2025') }}" required
                           class="input" placeholder="2024/2025" style="width:100%;">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Trajneri kryesor') }}</label>
                    <select name="trainer_id" class="select" style="width:100%;">
                        <option value="">{{ __('— Pa trajner —') }}</option>
                        @foreach($trainers as $t)
                        <option value="{{ $t->id }}" {{ old('trainer_id')==$t->id ? 'selected':'' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Asistent trajneri') }}</label>
                    <select name="assistant_trainer_id" class="select" style="width:100%;">
                        <option value="">{{ __('— Pa asistent —') }}</option>
                        @foreach($assistantTrainers as $a)
                        <option value="{{ $a->id }}" {{ old('assistant_trainer_id')==$a->id ? 'selected':'' }}>{{ $a->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Ngjyra e ekipit') }}</label>
                <div style="display:flex;align-items:center;gap:12px;">
                    <input type="color" name="color_hex" value="{{ old('color_hex','#1a9e5c') }}"
                           style="width:44px;height:36px;border-radius:7px;border:0.5px solid #ddd;cursor:pointer;padding:2px;">
                    <div style="font-size:11px;color:#9a9a9a;">{{ __('Ngjyra kryesore e ekipit — shfaqet në kartat dhe grafikat') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right --}}
    <div style="display:flex;flex-direction:column;gap:12px;">
        <div class="card">
            <div class="card-head"><span class="card-title">{{ __('Pamja paraprake') }}</span></div>
            <div style="padding:14px;">
                <div id="preview-card" style="background:#f8f8f8;border-radius:9px;padding:12px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div id="prev-av" style="width:38px;height:38px;border-radius:9px;background:#1a9e5c22;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:500;color:#1a9e5c;border:1px solid #1a9e5c44;">
                            EKI
                        </div>
                        <div>
                            <div id="prev-name" style="font-size:13px;font-weight:500;color:#1a1a1a;">{{ __('Emri i ekipit') }}</div>
                            <div id="prev-season" style="font-size:10px;color:#9a9a9a;">2024/2025</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('admin.teams.index') }}" class="btn-o" style="flex:1;text-align:center;">{{ __('Anulo') }}</a>
            <button type="submit" class="btn" style="flex:2;">{{ __('Krijo ekipin') }}</button>
        </div>
    </div>

</div>
</form>

<script>
var nameInp  = document.querySelector('[name="name"]');
var colorInp = document.querySelector('[name="color_hex"]');
var seasonInp= document.querySelector('[name="season"]');

function updatePreview() {
    var name   = nameInp.value || 'Emri i ekipit';
    var color  = colorInp.value;
    var season = seasonInp.value || '2024/2025';
    var abbrev = name.substring(0,3).toUpperCase();
    document.getElementById('prev-name').textContent   = name;
    document.getElementById('prev-season').textContent = season;
    document.getElementById('prev-av').textContent     = abbrev;
    document.getElementById('prev-av').style.background = color + '22';
    document.getElementById('prev-av').style.color      = color;
    document.getElementById('prev-av').style.borderColor= color + '44';
}
nameInp.addEventListener('input', updatePreview);
colorInp.addEventListener('input', updatePreview);
seasonInp.addEventListener('input', updatePreview);
</script>

@endsection
