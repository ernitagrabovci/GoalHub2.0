@extends('layouts.trainer')
@section('title', 'Shto Material')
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
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Shto Material të Ri</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Ngarko ushtrim, video ose dokument pedagogjik</div>
    </div>
    <a href="{{ route('trainer.academy.index') }}" class="btn-o">← Kthehu</a>
</div>

@if($errors->any())
<div class="flash-err" style="margin-bottom:14px;">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('trainer.academy.store') }}" enctype="multipart/form-data">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 300px;gap:12px;align-items:start;">

        {{-- Main --}}
        <div style="display:flex;flex-direction:column;gap:12px;">

            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">Informacioni bazë</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:12px;">

                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Titulli *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                               class="input" style="width:100%;box-sizing:border-box;" placeholder="p.sh. Driblim 1v1 në hapësirë të ngushtë">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Niveli *</label>
                            <select name="level" required class="select" style="width:100%;">
                                <option value="beginner"     {{ old('level')=='beginner'?'selected':'' }}>Fillestar</option>
                                <option value="intermediate" {{ old('level')=='intermediate'?'selected':'' }}>Mesëm</option>
                                <option value="advanced"     {{ old('level')=='advanced'?'selected':'' }}>Avancuar</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Kategoria</label>
                            <select name="category" class="select" style="width:100%;">
                                <option value="">— Zgjidh kategorinë —</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category')===$cat?'selected':'' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Përshkrimi</label>
                        <textarea name="description" rows="4" class="input" style="resize:none;width:100%;box-sizing:border-box;"
                                  placeholder="Përshkruaj qëllimin e ushtrimit, udhëzimet dhe variacionet…">{{ old('description') }}</textarea>
                    </div>

                </div>
            </div>

            {{-- File upload --}}
            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">Skedari i materialit</span></div>
                <div style="padding:14px;">
                    <div id="drop-zone"
                         style="border:2px dashed #e0e0e0;border-radius:10px;padding:32px 24px;text-align:center;cursor:pointer;transition:border-color .2s,background .2s;"
                         onclick="document.getElementById('file-input').click()"
                         ondragover="event.preventDefault();this.style.borderColor='#1a9e5c';this.style.background='#f0faf5';"
                         ondragleave="this.style.borderColor='#e0e0e0';this.style.background='';"
                         ondrop="handleDrop(event)">
                        <div style="font-size:28px;margin-bottom:8px;">📂</div>
                        <div style="font-size:13px;font-weight:500;color:#1a1a1a;margin-bottom:4px;">Tërhiq ose kliko për të ngarkuar</div>
                        <div style="font-size:11px;color:#9a9a9a;">MP4, GIF, PDF — maksimum 50 MB</div>
                        <div id="file-name" style="margin-top:10px;font-size:11px;color:#1a9e5c;font-weight:500;display:none;"></div>
                    </div>
                    <input type="file" id="file-input" name="file" accept=".mp4,.gif,.pdf" style="display:none;"
                           onchange="showFileName(this)">
                </div>
            </div>

        </div>

        {{-- Right panel --}}
        <div style="display:flex;flex-direction:column;gap:12px;">

            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">Publikimi</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">

                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px;border:1px solid #e8e8e8;border-radius:8px;">
                        <input type="checkbox" name="is_shared" value="1"
                               {{ old('is_shared') ? 'checked' : '' }}
                               style="width:16px;height:16px;accent-color:#1a9e5c;">
                        <div>
                            <div style="font-size:12px;font-weight:500;color:#1a1a1a;">Shpërnda me të gjithë</div>
                            <div style="font-size:10px;color:#9a9a9a;margin-top:1px;">Trajnerët e tjerë e shohin këtë material</div>
                        </div>
                    </label>

                    <div style="padding:10px;background:#f8f8f8;border-radius:8px;">
                        <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">Shtuar nga</div>
                        <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ auth()->user()->name }}</div>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:2px;">{{ now()->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;">
                <button type="submit" class="btn" style="width:100%;justify-content:center;">Shto Materialin</button>
                <a href="{{ route('trainer.academy.index') }}" class="btn-o"
                   style="width:100%;text-align:center;box-sizing:border-box;">Anulo</a>
            </div>

        </div>
    </div>
</form>

<script>
function showFileName(input) {
    const el = document.getElementById('file-name');
    if (input.files.length) {
        el.textContent = '✓ ' + input.files[0].name;
        el.style.display = 'block';
        document.getElementById('drop-zone').style.borderColor = '#1a9e5c';
    }
}
function handleDrop(e) {
    e.preventDefault();
    const zone = document.getElementById('drop-zone');
    zone.style.borderColor = '#e0e0e0';
    zone.style.background = '';
    const dt = e.dataTransfer;
    if (dt.files.length) {
        const input = document.getElementById('file-input');
        input.files = dt.files;
        showFileName(input);
    }
}
</script>

@endsection
