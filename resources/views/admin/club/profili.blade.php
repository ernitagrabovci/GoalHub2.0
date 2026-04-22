@extends('layouts.admin')
@section('title', 'Profili i klubit')
@section('module-label', 'Klubi')

@section('sidebar-nav')
@include('admin.club._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Profili i klubit</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $club?->name ?? 'FC Prishtina' }} · Informacioni zyrtar</div>
    </div>
</div>

<form method="POST" action="{{ route('admin.club.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

        {{-- E majta --}}
        <div style="display:flex;flex-direction:column;gap:12px;">

            <div class="card">
                <div class="card-head"><span class="card-title">Identiteti vizual</span></div>
                <div style="padding:14px;">
                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:6px;">Logo e klubit</label>
                        <div style="border:2px dashed #e0e0e0;border-radius:10px;padding:18px;text-align:center;background:#f9f9f9;cursor:pointer;transition:border-color .2s;"
                             onclick="document.getElementById('logo-input').click()"
                             onmouseenter="this.style.borderColor='#1a9e5c'" onmouseleave="this.style.borderColor='#e0e0e0'">
                            @if($club?->logo)
                                <img src="{{ Storage::url($club->logo) }}" style="height:52px;margin:0 auto 8px;border-radius:8px;display:block;">
                            @else
                                <div style="width:52px;height:52px;border-radius:10px;background:#e8f7f0;margin:0 auto 8px;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:700;color:#1a9e5c;">
                                    {{ strtoupper(substr($club?->abbreviation ?? $club?->name ?? 'FCP', 0, 3)) }}
                                </div>
                            @endif
                            <div style="font-size:12px;font-weight:500;color:#1a1a1a;">Ndrysho logon</div>
                            <div style="font-size:10px;color:#9a9a9a;margin-top:2px;">PNG, SVG · 512×512px</div>
                        </div>
                        <input type="file" id="logo-input" name="logo" accept="image/*" style="display:none;">
                    </div>

                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:6px;">Ngjyrat zyrtare</label>
                        <div style="display:flex;gap:14px;">
                            @foreach(['color_primary'=>'Kryesore','color_secondary'=>'Dytësore','color_accent'=>'Aksent'] as $field=>$label)
                            <div style="text-align:center;">
                                <input type="color" name="{{ $field }}" value="{{ $club?->$field ?? ($field==='color_primary'?'#1a9e5c':'#ffffff') }}"
                                       style="width:40px;height:36px;border-radius:8px;border:1px solid #e5e5e5;cursor:pointer;padding:2px;display:block;">
                                <div style="font-size:9px;color:#9a9a9a;margin-top:3px;">{{ $label }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-head"><span class="card-title">Rrjetet sociale</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
                    @foreach(['facebook'=>'Facebook','instagram'=>'Instagram','youtube'=>'YouTube','twitter'=>'Twitter / X'] as $field=>$label)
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

            <div class="card">
                <div class="card-head"><span class="card-title">Informacioni bazë</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
                    <div style="display:grid;grid-template-columns:1fr 90px;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Emri zyrtar *</label>
                            <input type="text" name="name" value="{{ old('name', $club?->name) }}" required class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Shkurtesa</label>
                            <input type="text" name="abbreviation" value="{{ old('abbreviation', $club?->abbreviation) }}" maxlength="10" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Viti i themelimit</label>
                            <input type="number" name="founded_year" value="{{ old('founded_year', $club?->founded_year) }}" min="1850" max="2100" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Nr. i licencës</label>
                            <input type="text" name="license_number" value="{{ old('license_number', $club?->license_number) }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Qyteti</label>
                            <input type="text" name="city" value="{{ old('city', $club?->city) }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Shteti</label>
                            <input type="text" name="country" value="{{ old('country', $club?->country ?? 'Kosovë') }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Adresa e selisë</label>
                        <input type="text" name="address" value="{{ old('address', $club?->address) }}" class="input" style="width:100%;box-sizing:border-box;">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Federata</label>
                            <select name="federation" class="select" style="width:100%;">
                                <option value="">— Zgjidh —</option>
                                @foreach(['FFK — Federata e Futbollit të Kosovës','FSHF — Federata Shqiptare','UEFA','Tjetër'] as $fed)
                                <option value="{{ $fed }}" {{ old('federation', $club?->federation)===$fed?'selected':'' }}>{{ $fed }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Kategoria</label>
                            <select name="category" class="select" style="width:100%;">
                                <option value="">— Zgjidh —</option>
                                @foreach(['Superliga','Liga e parë','Liga e dytë','Amatore'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', $club?->category)===$cat?'selected':'' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-head"><span class="card-title">Kontaktet zyrtare</span></div>
                <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Email zyrtar</label>
                            <input type="email" name="email" value="{{ old('email', $club?->email) }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Telefon</label>
                            <input type="tel" name="phone" value="{{ old('phone', $club?->phone) }}" class="input" style="width:100%;box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Faqja e internetit</label>
                        <input type="url" name="website" value="{{ old('website', $club?->website) }}" placeholder="https://" class="input" style="width:100%;box-sizing:border-box;">
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-head"><span class="card-title">Historia e klubit</span></div>
                <div style="padding:14px;">
                    <textarea name="description" rows="4" class="input" style="resize:vertical;width:100%;box-sizing:border-box;"
                              placeholder="Përshkrimi / Historia…">{{ old('description', $club?->description) }}</textarea>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">Shfaqet në profilin publik të klubit</div>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:8px;">
                <button type="reset" class="btn-o">Anullo ndryshimet</button>
                <button type="submit" class="btn">Ruaj ndryshimet</button>
            </div>

        </div>
    </div>
</form>

@endsection
