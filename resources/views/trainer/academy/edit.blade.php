@extends('layouts.trainer')
@section('title', __('Edito Materialin'))
@section('module-label', __('Akademia'))

@section('sidebar-nav')
@include('trainer.academy._sidebar')
@endsection

@section('content')


{{-- Header --}}
<a href="{{ route('trainer.academy.index') }}" class="btn-back" style="margin-bottom:12px;">← {{ __('Kthehu') }}</a>
<div style="margin-bottom:16px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Edito Materialin') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $academy->title }}</div>
</div>

@if($errors->any())
<div class="flash-err" style="margin-bottom:14px;">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('trainer.academy.update', $academy) }}">
    @csrf @method('PUT')
    <div style="display:grid;grid-template-columns:1fr 300px;gap:12px;align-items:start;">

        {{-- Main fields --}}
        <div style="display:flex;flex-direction:column;gap:12px;">
            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">{{ __('Informacioni bazë') }}</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:12px;">

                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Titulli *') }}</label>
                        <input type="text" name="title" value="{{ old('title', $academy->title) }}" required
                               class="input" style="width:100%;box-sizing:border-box;" placeholder="{{ __('Titulli i materialit') }}">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Niveli *') }}</label>
                            <select name="level" required class="select" style="width:100%;">
                                <option value="beginner"     {{ old('level',$academy->level)==='beginner'?'selected':'' }}>{{ __('Fillestar') }}</option>
                                <option value="intermediate" {{ old('level',$academy->level)==='intermediate'?'selected':'' }}>{{ __('Mesëm') }}</option>
                                <option value="advanced"     {{ old('level',$academy->level)==='advanced'?'selected':'' }}>{{ __('Avancuar') }}</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Kategoria') }}</label>
                            @php
                                $oldCat   = old('category', $academy->category);
                                $isNewCat = $oldCat && !$categories->contains($oldCat);
                            @endphp
                            <select id="cat-select" class="select" style="width:100%;" onchange="onCatChange(this)">
                                <option value="">{{ __('— Zgjidh kategorinë —') }}</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ (!$isNewCat && $oldCat===$cat) ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                                <option value="__new__" {{ $isNewCat ? 'selected' : '' }}>{{ __('+ Kategori e re...') }}</option>
                            </select>
                            <input type="text" id="cat-new-input"
                                   placeholder="{{ __('Shkruaj kategorinë e re...') }}"
                                   class="input"
                                   style="{{ $isNewCat ? '' : 'display:none;' }}width:100%;box-sizing:border-box;margin-top:6px;"
                                   value="{{ $isNewCat ? $oldCat : '' }}"
                                   oninput="document.getElementById('cat-hidden').value=this.value"
                                   onkeydown="if(event.key==='Enter'){event.preventDefault();confirmNewCategory();}"
                                   onblur="setTimeout(confirmNewCategory,120)">
                            <input type="hidden" id="cat-hidden" name="category" value="{{ $oldCat ?? '' }}">
                        </div>
                    </div>

                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Përshkrimi') }}</label>
                        <textarea name="description" rows="5" class="input" style="resize:none;width:100%;box-sizing:border-box;"
                                  placeholder="{{ __('Udhëzime, variacionet, qëllimi i ushtrimit…') }}">{{ old('description', $academy->description) }}</textarea>
                    </div>

                </div>
            </div>

            @if($academy->file_path)
            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">{{ __('Skedari aktual') }}</span></div>
                <div style="padding:14px;display:flex;align-items:center;gap:12px;">
                    <div style="width:40px;height:40px;border-radius:8px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:18px;">
                        {{ $academy->file_type === 'mp4' ? '▶' : ($academy->file_type === 'pdf' ? '📄' : '🎞') }}
                    </div>
                    <div>
                        <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ basename($academy->file_path) }}</div>
                        <div style="font-size:10px;color:#9a9a9a;text-transform:uppercase;">{{ $academy->file_type }}</div>
                    </div>
                    <a href="{{ asset('storage/'.$academy->file_path) }}" target="_blank"
                       style="margin-left:auto;font-size:11px;color:#185fa5;text-decoration:none;font-weight:500;">{{ __('Hap') }}</a>
                </div>
                <div style="padding:0 14px 14px;font-size:11px;color:#9a9a9a;">
                    {{ __('Për të zëvendësuar skedarin, fshi materialin dhe krijo një të ri.') }}
                </div>
            </div>
            @endif
        </div>

        {{-- Right panel --}}
        <div style="display:flex;flex-direction:column;gap:12px;">

            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">{{ __('Publikimi') }}</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">

                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:6px;">{{ __('Shpërnda te ekipi') }}</label>
                        @if($teams->isEmpty())
                        <div style="font-size:11px;color:#9a9a9a;padding:8px;background:#f8f8f8;border-radius:7px;">
                            {{ __('Nuk keni ekipe të menaxhuara.') }}
                        </div>
                        @else
                        <select name="shared_team_id" class="select" style="width:100%;">
                            <option value="">{{ __('— Mos shpërnda —') }}</option>
                            @foreach($teams as $team)
                            <option value="{{ $team->id }}" {{ old('shared_team_id', $academy->shared_team_id) == $team->id ? 'selected' : '' }}>
                                {{ $team->name }}
                            </option>
                            @endforeach
                        </select>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">{{ __('Lojtarët e ekipit zgjedhur marrin njoftim.') }}</div>
                        @endif
                    </div>

                    <div style="padding:10px;background:#f8f8f8;border-radius:8px;">
                        <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Shtuar nga') }}</div>
                        <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $academy->trainer->name }}</div>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:2px;">{{ $academy->created_at->format('d/m/Y') }}</div>
                    </div>

                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;">
                <button type="submit" class="btn" style="width:100%;justify-content:center;">{{ __('Ruaj ndryshimet') }}</button>
                <a href="{{ route('trainer.academy.index') }}" class="btn-o"
                   style="width:100%;text-align:center;box-sizing:border-box;">{{ __('Anulo') }}</a>
            </div>

        </div>
    </div>
</form>

<script>
function onCatChange(sel) {
    var newInput = document.getElementById('cat-new-input');
    var hidden   = document.getElementById('cat-hidden');
    if (sel.value === '__new__') {
        newInput.style.display = '';
        newInput.focus();
        hidden.value = '';
    } else {
        newInput.style.display = 'none';
        hidden.value = sel.value;
    }
}
function confirmNewCategory() {
    var newInput = document.getElementById('cat-new-input');
    var sel      = document.getElementById('cat-select');
    var hidden   = document.getElementById('cat-hidden');
    var val      = newInput.value.trim();
    if (!val) return;
    var existing = Array.from(sel.options).find(function(o){ return o.value === val; });
    if (!existing) {
        var opt = document.createElement('option');
        opt.value = val;
        opt.textContent = val;
        sel.insertBefore(opt, sel.querySelector('option[value="__new__"]'));
    }
    sel.value = val;
    hidden.value = val;
    newInput.style.display = 'none';
}
</script>

@endsection
