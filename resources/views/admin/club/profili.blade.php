@extends('layouts.admin')
@section('title', __('Profili i klubit'))
@section('module-label', __('Klubi'))

@section('sidebar-nav')
@include('admin.club._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Profili i klubit') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $club?->name ?? 'FC Prishtina' }} · {{ __('Informacioni zyrtar') }}</div>
    </div>
</div>

<form method="POST" action="{{ route('admin.club.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

        {{-- E majta --}}
        <div style="display:flex;flex-direction:column;gap:12px;">

            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">{{ __('Identiteti vizual') }}</span></div>
                <div style="padding:14px;">
                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:8px;">{{ __('Logo e klubit') }}</label>

                        {{-- Preview i madh --}}
                        <div id="logo-big-wrap" style="display:flex;align-items:center;justify-content:center;background:#f0f0f0;border-radius:10px;padding:18px;margin-bottom:10px;min-height:120px;">
                            @if($club?->logo)
                                <img id="logo-big" src="{{ Storage::url($club->logo) }}"
                                     style="max-height:100px;max-width:100%;object-fit:contain;border-radius:6px;display:block;">
                            @else
                                <div id="logo-big-placeholder" style="display:flex;flex-direction:column;align-items:center;gap:6px;color:#aaa;">
                                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none"><rect x="2" y="2" width="28" height="28" rx="5" stroke="#ccc" stroke-width="1.5"/><circle cx="11" cy="12" r="3" stroke="#ccc" stroke-width="1.5"/><path d="M2 22l8-6 5 4 4-3 11 7" stroke="#ccc" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span style="font-size:11px;">{{ __('Asnjë logo e zgjedhur') }}</span>
                                </div>
                                <img id="logo-big" src="" style="max-height:100px;max-width:100%;object-fit:contain;border-radius:6px;display:none;">
                            @endif
                        </div>

                        {{-- Zona e upload-it --}}
                        <div id="logo-drop-zone" style="border:2px dashed #e0e0e0;border-radius:8px;padding:10px 14px;display:flex;align-items:center;gap:10px;background:#f9f9f9;cursor:pointer;transition:border-color .2s;"
                             onclick="document.getElementById('logo-input').click()"
                             onmouseenter="this.style.borderColor='#1a9e5c'" onmouseleave="this.style.borderColor='#e0e0e0'">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" style="flex-shrink:0;opacity:.5"><path d="M8 2v8M5 4.5L8 2l3 2.5" stroke="#1a9e5c" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 11v1.5A1.5 1.5 0 003.5 14h9a1.5 1.5 0 001.5-1.5V11" stroke="#6b7280" stroke-width="1.3" stroke-linecap="round"/></svg>
                            <div style="flex:1;min-width:0;">
                                <div id="logo-label" style="font-size:12px;font-weight:500;color:#1a1a1a;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $club?->logo ? __('Ndrysho logon') : __('Zgjidh logon') }}</div>
                                <div style="font-size:10px;color:#9a9a9a;margin-top:1px;">{{ __('PNG, JPG · max 2MB') }}</div>
                            </div>
                            <span style="font-size:10px;font-weight:600;color:#1a9e5c;background:#e8f7f0;padding:3px 9px;border-radius:20px;flex-shrink:0;">{{ __('Shfleto') }}</span>
                        </div>

                        <input type="file" id="logo-input" name="logo" accept="image/*" style="display:none;"
                               onchange="
                                   const file = this.files[0];
                                   if (!file) return;
                                   const bigImg = document.getElementById('logo-big');
                                   const placeholder = document.getElementById('logo-big-placeholder');
                                   const label = document.getElementById('logo-label');
                                   const reader = new FileReader();
                                   reader.onload = e => {
                                       bigImg.src = e.target.result;
                                       bigImg.style.display = 'block';
                                       if (placeholder) placeholder.style.display = 'none';
                                       label.textContent = file.name;
                                       label.style.color = '#1a9e5c';
                                       document.getElementById('logo-drop-zone').style.borderColor = '#1a9e5c';
                                   };
                                   reader.readAsDataURL(file);
                               ">
                    </div>

                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:6px;">{{ __('Ngjyrat zyrtare') }}</label>
                        <div style="display:flex;gap:10px;">
                            @foreach(['color_primary'=>__('Kryesore'),'color_secondary'=>__('Dytësore'),'color_accent'=>__('Aksent')] as $field=>$lbl)
                            @php $colorVal = $club?->$field ?? ($field==='color_primary'?'#1a9e5c':'#ffffff'); @endphp
                            <div style="flex:1;position:relative;" class="cpick-wrap">
                                <div style="font-size:9px;color:#9a9a9a;margin-bottom:4px;text-align:center;">{{ $lbl }}</div>
                                <div style="display:flex;align-items:center;gap:6px;border:1px solid #e5e5e5;border-radius:8px;padding:4px 6px;background:#fff;cursor:pointer;"
                                     onclick="togglePalette('{{ $field }}')">
                                    <div id="cswatch-{{ $field }}"
                                         style="width:26px;height:26px;border-radius:5px;border:1px solid rgba(0,0,0,.08);background:{{ $colorVal }};flex-shrink:0;"></div>
                                    <input type="text" id="chex-{{ $field }}" name="{{ $field }}" value="{{ $colorVal }}"
                                           maxlength="7" placeholder="#ffffff"
                                           style="flex:1;border:none;outline:none;font-size:11px;font-family:monospace;color:#1a1a1a;width:0;min-width:0;cursor:text;"
                                           onclick="event.stopPropagation()"
                                           oninput="syncHex('{{ $field }}',this.value)">
                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" style="flex-shrink:0;opacity:.4"><path d="M1 2.5l3 3 3-3" stroke="#374151" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </div>
                                {{-- Palette --}}
                                <div id="cpalette-{{ $field }}"
                                     style="display:none;position:absolute;bottom:calc(100% + 4px);left:0;z-index:999;background:#fff;border:1px solid #e5e5e5;border-radius:10px;padding:8px;box-shadow:0 6px 24px rgba(0,0,0,.13);width:176px;">
                                    <div style="display:grid;grid-template-columns:repeat(8,1fr);gap:3px;">
                                        @foreach([
                                            '#ffffff','#f5f5f5','#e0e0e0','#9e9e9e','#757575','#424242','#212121','#000000',
                                            '#ffcdd2','#ef5350','#e53935','#b71c1c','#f8bbd0','#ec407a','#d81b60','#880e4f',
                                            '#bbdefb','#42a5f5','#1e88e5','#185fa5','#b2dfdb','#26a69a','#00838f','#055E68',
                                            '#c8e6c9','#66bb6a','#43a047','#1a9e5c','#fff9c4','#ffa726','#f5a623','#534ab7',
                                        ] as $c)
                                        <div onclick="pickColor('{{ $field }}','{{ $c }}')"
                                             title="{{ $c }}"
                                             style="width:18px;height:18px;border-radius:3px;background:{{ $c }};border:1px solid rgba(0,0,0,.08);cursor:pointer;transition:transform .1s;"
                                             onmouseenter="this.style.transform='scale(1.25)'"
                                             onmouseleave="this.style.transform='scale(1)'"></div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <script>
                    function togglePalette(f){
                        document.querySelectorAll('[id^="cpalette-"]').forEach(p=>{
                            if(p.id!=='cpalette-'+f) p.style.display='none';
                        });
                        const p=document.getElementById('cpalette-'+f);
                        p.style.display=p.style.display==='none'?'block':'none';
                    }
                    function pickColor(f,hex){
                        document.getElementById('chex-'+f).value=hex;
                        document.getElementById('cswatch-'+f).style.background=hex;
                        document.getElementById('cpalette-'+f).style.display='none';
                    }
                    function syncHex(f,val){
                        if(/^#[0-9a-fA-F]{6}$/.test(val))
                            document.getElementById('cswatch-'+f).style.background=val;
                    }
                    document.addEventListener('click',function(e){
                        if(!e.target.closest('.cpick-wrap'))
                            document.querySelectorAll('[id^="cpalette-"]').forEach(p=>p.style.display='none');
                    });
                    </script>
                </div>
            </div>

            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">{{ __('Rrjetet sociale') }}</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
                    @foreach(['facebook'=>__('Facebook'),'instagram'=>__('Instagram'),'youtube'=>__('YouTube'),'twitter'=>__('Twitter / X')] as $field=>$label)
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ $label }}</label>
                        <input type="url" name="{{ $field }}" value="{{ old($field, $club?->$field) }}"
                               placeholder="https://{{ strtolower(explode(' ',$label)[0]) }}.com/..."
                               class="input" style="width:100%;box-sizing:border-box;">
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- E djathta --}}
        <div style="display:flex;flex-direction:column;gap:12px;">

            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">{{ __('Informacioni bazë') }}</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
                    <div style="display:grid;grid-template-columns:1fr 90px;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri zyrtar *') }}</label>
                            <input type="text" name="name" value="{{ old('name', $club?->name) }}" required class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Shkurtesa') }}</label>
                            <input type="text" name="abbreviation" value="{{ old('abbreviation', $club?->abbreviation) }}" maxlength="10" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Viti i themelimit') }}</label>
                            <input type="number" name="founded_year" value="{{ old('founded_year', $club?->founded_year) }}" min="1850" max="2100" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Nr. i licencës') }}</label>
                            <input type="text" name="license_number" value="{{ old('license_number', $club?->license_number) }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Qyteti') }}</label>
                            <input type="text" name="city" value="{{ old('city', $club?->city) }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Shteti') }}</label>
                            <input type="text" name="country" value="{{ old('country', $club?->country ?? 'Kosovë') }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Adresa e selisë') }}</label>
                        <input type="text" name="address" value="{{ old('address', $club?->address) }}" class="input" style="width:100%;box-sizing:border-box;">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Federata') }}</label>
                            <select name="federation" class="select" style="width:100%;">
                                <option value="">{{ __('— Zgjidh —') }}</option>
                                @foreach(['FFK — Federata e Futbollit të Kosovës','FSHF — Federata Shqiptare','UEFA','Tjetër'] as $fed)
                                <option value="{{ $fed }}" {{ old('federation', $club?->federation)===$fed?'selected':'' }}>{{ $fed }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Kategoria') }}</label>
                            <select name="category" class="select" style="width:100%;">
                                <option value="">{{ __('— Zgjidh —') }}</option>
                                @foreach(['Superliga','Liga e parë','Liga e dytë','Amatore'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', $club?->category)===$cat?'selected':'' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">{{ __('Kontaktet zyrtare') }}</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Email zyrtar') }}</label>
                            <input type="email" name="email" value="{{ old('email', $club?->email) }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Telefon') }}</label>
                            <input type="tel" name="phone" value="{{ old('phone', $club?->phone) }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Faqja e internetit') }}</label>
                        <input type="url" name="website" value="{{ old('website', $club?->website) }}" placeholder="https://" class="input" style="width:100%;box-sizing:border-box;">
                    </div>
                </div>
            </div>

            <div class="card" style="border:1.5px solid #1a9e5c;">
                <div class="card-head"><span class="card-title">{{ __('Historia e klubit') }}</span></div>
                <div style="padding:14px;">
                    <textarea name="description" rows="4" class="input" style="resize:vertical;width:100%;box-sizing:border-box;"
                              placeholder="{{ __('Përshkrimi / Historia…') }}">{{ old('description', $club?->description) }}</textarea>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">{{ __('Shfaqet në profilin publik të klubit') }}</div>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:8px;">
                <button type="reset" class="btn-o">{{ __('Anullo ndryshimet') }}</button>
                <button type="submit" class="btn">{{ __('Ruaj ndryshimet') }}</button>
            </div>

        </div>
    </div>
</form>

@endsection
