@extends('layouts.trainer')
@section('title', 'Edito Materialin')
@section('module-label', 'Akademia')

@section('sidebar-nav')
@include('trainer.academy._sidebar')
@endsection

@section('content')

@php
$categories = ['Goditjet','Dribllimi','Pasa','Portieri','Ngrohja','Kontrolli','Kokëgoditjet','Truket','Ndërhyrjet','Salloni'];
@endphp

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Edito Materialin</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $academy->title }}</div>
    </div>
    <a href="{{ route('trainer.academy.show', $academy) }}" class="btn-o">← Kthehu</a>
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
                <div class="card-head"><span class="card-title">Informacioni bazë</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:12px;">

                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Titulli *</label>
                        <input type="text" name="title" value="{{ old('title', $academy->title) }}" required
                               class="input" style="width:100%;box-sizing:border-box;" placeholder="Titulli i materialit">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Niveli *</label>
                            <select name="level" required class="select" style="width:100%;">
                                <option value="beginner"     {{ old('level',$academy->level)==='beginner'?'selected':'' }}>Fillestar</option>
                                <option value="intermediate" {{ old('level',$academy->level)==='intermediate'?'selected':'' }}>Mesëm</option>
                                <option value="advanced"     {{ old('level',$academy->level)==='advanced'?'selected':'' }}>Avancuar</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Kategoria</label>
                            <select name="category" class="select" style="width:100%;">
                                <option value="">— Zgjidh kategorinë —</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category',$academy->category)===$cat?'selected':'' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Përshkrimi</label>
                        <textarea name="description" rows="5" class="input" style="resize:none;width:100%;box-sizing:border-box;"
                                  placeholder="Udhëzime, variacionet, qëllimi i ushtrimit…">{{ old('description', $academy->description) }}</textarea>
                    </div>

                </div>
            </div>

            @if($academy->file_path)
            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">Skedari aktual</span></div>
                <div style="padding:14px;display:flex;align-items:center;gap:12px;">
                    <div style="width:40px;height:40px;border-radius:8px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:18px;">
                        {{ $academy->file_type === 'mp4' ? '▶' : ($academy->file_type === 'pdf' ? '📄' : '🎞') }}
                    </div>
                    <div>
                        <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ basename($academy->file_path) }}</div>
                        <div style="font-size:10px;color:#9a9a9a;text-transform:uppercase;">{{ $academy->file_type }}</div>
                    </div>
                    <a href="{{ asset('storage/'.$academy->file_path) }}" target="_blank"
                       style="margin-left:auto;font-size:11px;color:#185fa5;text-decoration:none;font-weight:500;">Hap</a>
                </div>
                <div style="padding:0 14px 14px;font-size:11px;color:#9a9a9a;">
                    Për të zëvendësuar skedarin, fshi materialin dhe krijo një të ri.
                </div>
            </div>
            @endif
        </div>

        {{-- Right panel --}}
        <div style="display:flex;flex-direction:column;gap:12px;">

            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">Publikimi</span></div>
                <div style="padding:14px;">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px;border:1px solid #e8e8e8;border-radius:8px;">
                        <input type="checkbox" name="is_shared" value="1"
                               {{ old('is_shared', $academy->is_shared) ? 'checked' : '' }}
                               style="width:16px;height:16px;accent-color:#1a9e5c;">
                        <div>
                            <div style="font-size:12px;font-weight:500;color:#1a1a1a;">Shpërnda me të gjithë</div>
                            <div style="font-size:10px;color:#9a9a9a;margin-top:1px;">Trajnerët e tjerë e shohin</div>
                        </div>
                    </label>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;">
                <button type="submit" class="btn" style="width:100%;justify-content:center;">Ruaj ndryshimet</button>
                <a href="{{ route('trainer.academy.show', $academy) }}" class="btn-o"
                   style="width:100%;text-align:center;box-sizing:border-box;">Anulo</a>
            </div>

        </div>
    </div>
</form>

@endsection
