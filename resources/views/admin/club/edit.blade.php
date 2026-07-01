@extends('layouts.admin')
@section('title', __('Klubi'))
@section('content')

<div x-data="{ tab: '{{ session('tab', 'profili') }}' }">

{{-- Header --}}
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:18px;font-weight:600;color:#1a1a1a;">{{ __('Klubi') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $club->name ?? 'FC Prishtina' }} · {{ __('Informacioni zyrtar') }}</div>
    </div>
</div>

{{-- Flash messages --}}
@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #1a9e5c44;border-radius:8px;padding:9px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">{{ session('success') }}</div>
@endif
@if(session('error'))
<div style="background:#fce8e8;border:1px solid #e24b4a44;border-radius:8px;padding:9px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">{{ session('error') }}</div>
@endif
@if($errors->any())
<div style="background:#fce8e8;border:1px solid #e24b4a44;border-radius:8px;padding:9px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">
    @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
</div>
@endif

{{-- Tab navigation --}}
<div style="display:flex;gap:4px;margin-bottom:16px;border-bottom:1px solid #e5e5e5;padding-bottom:0;">
    <button @click="tab='profili'" :style="tab==='profili' ? 'border-bottom:2px solid #1a9e5c;color:#1a9e5c;font-weight:600;' : 'color:#6b6b6b;'"
        style="padding:7px 14px;font-size:12px;background:none;border:none;border-bottom:2px solid transparent;cursor:pointer;transition:all .15s;">
        {{ __('Profili i klubit') }}
    </button>
    <button @click="tab='sezoni'" :style="tab==='sezoni' ? 'border-bottom:2px solid #1a9e5c;color:#1a9e5c;font-weight:600;' : 'color:#6b6b6b;'"
        style="padding:7px 14px;font-size:12px;background:none;border:none;border-bottom:2px solid transparent;cursor:pointer;transition:all .15s;">
        {{ __('Sezoni') }}
    </button>
    <button @click="tab='fushat'" :style="tab==='fushat' ? 'border-bottom:2px solid #1a9e5c;color:#1a9e5c;font-weight:600;' : 'color:#6b6b6b;'"
        style="padding:7px 14px;font-size:12px;background:none;border:none;border-bottom:2px solid transparent;cursor:pointer;transition:all .15s;">
        {{ __('Fushat e stërvitjes') }}
    </button>
</div>

{{-- ═══════════════════════════════════════════════════════════
     TAB 1: PROFILI I KLUBIT
═══════════════════════════════════════════════════════════ --}}
<div x-show="tab==='profili'" x-cloak>
<form method="POST" action="{{ route('admin.club.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div style="display:flex;justify-content:flex-end;gap:8px;margin-bottom:14px;">
        <button type="reset" style="padding:6px 12px;border-radius:8px;font-size:12px;font-weight:500;background:none;color:#6b6b6b;border:1px solid #d0d0d0;cursor:pointer;">{{ __('Anullo ndryshimet') }}</button>
        <button type="submit" style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;background:#1a9e5c;color:#fff;border:none;cursor:pointer;">{{ __('Ruaj ndryshimet') }}</button>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

        {{-- E majta --}}
        <div style="display:flex;flex-direction:column;gap:12px;">

            {{-- Identiteti vizual --}}
            <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;">
                <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;"><span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Identiteti vizual') }}</span></div>
                <div style="padding:14px;">
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Logo e klubit') }}</label>
                        <div style="border:1px dashed #d0d0d0;border-radius:8px;padding:14px;text-align:center;background:#f9f9f9;cursor:pointer;" onclick="document.getElementById('logo-input').click()">
                            @if($club?->logo)
                                <img src="{{ Storage::url($club->logo) }}" style="height:52px;margin:0 auto 6px;border-radius:8px;display:block;">
                            @else
                                <div style="width:52px;height:52px;border-radius:10px;background:#e8f7f0;margin:0 auto 8px;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:600;color:#1a9e5c;">{{ strtoupper(substr($club?->abbreviation ?? $club?->name ?? 'FCP', 0, 3)) }}</div>
                            @endif
                            <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ __('Ndrysho logon') }}</div>
                            <div style="font-size:10px;color:#9a9a9a;margin-top:2px;">{{ __('PNG, SVG · 512×512px') }}</div>
                        </div>
                        <input type="file" id="logo-input" name="logo" accept="image/*" style="display:none;">
                    </div>
                    <div style="margin-bottom:0;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Ngjyrat zyrtare') }}</label>
                        <div style="display:flex;gap:10px;">
                            <div style="text-align:center;">
                                <input type="color" name="color_primary" value="{{ $club?->color_primary ?? '#1a9e5c' }}" style="width:36px;height:32px;border-radius:6px;border:1px solid #e5e5e5;cursor:pointer;padding:2px;">
                                <div style="font-size:9px;color:#9a9a9a;margin-top:2px;">{{ __('Kryesore') }}</div>
                            </div>
                            <div style="text-align:center;">
                                <input type="color" name="color_secondary" value="{{ $club?->color_secondary ?? '#ffffff' }}" style="width:36px;height:32px;border-radius:6px;border:1px solid #e5e5e5;cursor:pointer;padding:2px;">
                                <div style="font-size:9px;color:#9a9a9a;margin-top:2px;">{{ __('Dytësore') }}</div>
                            </div>
                            <div style="text-align:center;">
                                <input type="color" name="color_accent" value="{{ $club?->color_accent ?? '#1a1a1a' }}" style="width:36px;height:32px;border-radius:6px;border:1px solid #e5e5e5;cursor:pointer;padding:2px;">
                                <div style="font-size:9px;color:#9a9a9a;margin-top:2px;">{{ __('Aksent') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rrjetet sociale --}}
            <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;">
                <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;"><span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Rrjetet sociale') }}</span></div>
                <div style="padding:14px;">
                    @foreach(['facebook'=>__('Facebook'),'instagram'=>__('Instagram'),'youtube'=>__('YouTube'),'twitter'=>__('Twitter / X')] as $field=>$label)
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ $label }}</label>
                        <input type="url" name="{{ $field }}" value="{{ old($field, $club?->$field) }}" placeholder="https://{{ strtolower($label) }}.com/..." style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- E djathta --}}
        <div style="display:flex;flex-direction:column;gap:12px;">

            {{-- Informacioni bazë --}}
            <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;">
                <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;"><span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Informacioni bazë') }}</span></div>
                <div style="padding:14px;">
                    <div style="display:flex;gap:10px;margin-bottom:10px;">
                        <div style="flex:1;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri zyrtar *') }}</label>
                            <input type="text" name="name" value="{{ old('name', $club?->name) }}" required style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                        </div>
                        <div style="max-width:80px;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Shkurtesa') }}</label>
                            <input type="text" name="abbreviation" value="{{ old('abbreviation', $club?->abbreviation) }}" maxlength="10" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                        </div>
                    </div>
                    <div style="display:flex;gap:10px;margin-bottom:10px;">
                        <div style="flex:1;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Viti i themelimit') }}</label>
                            <input type="number" name="founded_year" value="{{ old('founded_year', $club?->founded_year) }}" min="1850" max="2100" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                        </div>
                        <div style="flex:1;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Nr. i licencës') }}</label>
                            <input type="text" name="license_number" value="{{ old('license_number', $club?->license_number) }}" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                        </div>
                    </div>
                    <div style="display:flex;gap:10px;margin-bottom:10px;">
                        <div style="flex:1;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Qyteti') }}</label>
                            <input type="text" name="city" value="{{ old('city', $club?->city) }}" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                        </div>
                        <div style="flex:1;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Shteti') }}</label>
                            <input type="text" name="country" value="{{ old('country', $club?->country ?? 'Kosovë') }}" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                        </div>
                    </div>
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Adresa e selisë') }}</label>
                        <input type="text" name="address" value="{{ old('address', $club?->address) }}" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                    </div>
                    <div style="display:flex;gap:10px;margin-bottom:0;">
                        <div style="flex:1;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Federata') }}</label>
                            <select name="federation" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                                <option value="">{{ __('— Zgjidh —') }}</option>
                                @foreach(['FFK — Federata e Futbollit të Kosovës','FSHF — Federata Shqiptare','UEFA','Tjetër'] as $fed)
                                <option value="{{ $fed }}" {{ old('federation', $club?->federation) === $fed ? 'selected' : '' }}>{{ $fed }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="flex:1;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Kategoria') }}</label>
                            <select name="category" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                                <option value="">{{ __('— Zgjidh —') }}</option>
                                @foreach(['Superliga','Liga e parë','Liga e dytë','Amatore'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', $club?->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kontaktet --}}
            <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;">
                <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;"><span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Kontaktet zyrtare') }}</span></div>
                <div style="padding:14px;">
                    <div style="display:flex;gap:10px;margin-bottom:10px;">
                        <div style="flex:1;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Email zyrtar') }}</label>
                            <input type="email" name="email" value="{{ old('email', $club?->email) }}" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                        </div>
                        <div style="flex:1;">
                            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Telefon') }}</label>
                            <input type="tel" name="phone" value="{{ old('phone', $club?->phone) }}" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                        </div>
                    </div>
                    <div style="margin-bottom:0;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Faqja e internetit') }}</label>
                        <input type="url" name="website" value="{{ old('website', $club?->website) }}" placeholder="https://fcprishtina.com" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;">
                    </div>
                </div>
            </div>

            {{-- Historia --}}
            <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;">
                <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;"><span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Historia e klubit') }}</span></div>
                <div style="padding:14px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Përshkrimi / Historia') }}</label>
                    <textarea name="description" rows="4" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;color:#1a1a1a;font-size:12px;resize:vertical;">{{ old('description', $club?->description) }}</textarea>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">{{ __('Ky tekst do të shfaqet në profilin publik të klubit') }}</div>
                </div>
            </div>

        </div>
    </div>
</form>
</div>

{{-- ═══════════════════════════════════════════════════════════
     TAB 2: SEZONI
═══════════════════════════════════════════════════════════ --}}
<div x-show="tab==='sezoni'" x-cloak>

    <div style="display:flex;justify-content:flex-end;margin-bottom:14px;">
        <button onclick="document.getElementById('modal-sezon').style.display='flex'"
            style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;background:#1a9e5c;color:#fff;border:none;cursor:pointer;">{{ __('+ Hap sezon të ri') }}</button>
    </div>

    {{-- Sezoni aktiv --}}
    @if($season)
    <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;margin-bottom:12px;">
        <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Sezoni aktual') }}</span>
            <span style="background:#e8f7f0;color:#0d5c36;font-size:10px;font-weight:600;border-radius:20px;padding:2px 9px;">{{ __('Aktiv') }}</span>
        </div>
        <div style="padding:14px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:14px;">
                <div>
                    <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Informacioni') }}</div>
                    <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f0f0f0;"><span style="font-size:11px;color:#6b6b6b;">{{ __('Emri') }}</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $season->name }}</span></div>
                    <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f0f0f0;"><span style="font-size:11px;color:#6b6b6b;">{{ __('Filloi') }}</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $season->start_date->format('d M Y') }}</span></div>
                    <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f0f0f0;"><span style="font-size:11px;color:#6b6b6b;">{{ __('Mbaron') }}</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $season->end_date->format('d M Y') }}</span></div>
                    @if($season->competitions)
                    <div style="padding:6px 0;">
                        <span style="font-size:11px;color:#6b6b6b;">{{ __('Kompeticionet:') }}</span>
                        <div style="display:flex;flex-wrap:wrap;gap:4px;margin-top:4px;">
                            @foreach($season->competitions as $comp)
                            <span style="background:#e8f7f0;color:#0d5c36;font-size:10px;font-weight:500;border-radius:20px;padding:2px 8px;">{{ $comp }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                <div>
                    <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Statistikat e sezonit') }}</div>
                    @php
                        $club_obj = $club;
                        $matchesCount = \App\Models\GameMatch::whereHas('team', fn($q) => $q->where('club_id', $club_obj?->id))->count();
                        $wins = \App\Models\GameMatch::whereHas('team', fn($q) => $q->where('club_id', $club_obj?->id))->where('status','played')->whereRaw('goals_for > goals_against')->count();
                        $draws = \App\Models\GameMatch::whereHas('team', fn($q) => $q->where('club_id', $club_obj?->id))->where('status','played')->whereRaw('goals_for = goals_against')->count();
                        $losses = \App\Models\GameMatch::whereHas('team', fn($q) => $q->where('club_id', $club_obj?->id))->where('status','played')->whereRaw('goals_for < goals_against')->count();
                        $goals = \App\Models\GameMatch::whereHas('team', fn($q) => $q->where('club_id', $club_obj?->id))->where('status','played')->sum('goals_for');
                        $playerCount = \App\Models\Player::whereHas('team', fn($q) => $q->where('club_id', $club_obj?->id))->count();
                    @endphp
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:6px;">
                        <div style="background:#f5f5f4;border-radius:6px;padding:7px;text-align:center;"><div style="font-size:16px;font-weight:600;color:#1a1a1a;">{{ $matchesCount }}</div><div style="font-size:9px;color:#9a9a9a;">{{ __('Ndeshje') }}</div></div>
                        <div style="background:#f5f5f4;border-radius:6px;padding:7px;text-align:center;"><div style="font-size:16px;font-weight:600;color:#1a1a1a;">{{ $goals }}</div><div style="font-size:9px;color:#9a9a9a;">{{ __('Gola') }}</div></div>
                        <div style="background:#f5f5f4;border-radius:6px;padding:7px;text-align:center;"><div style="font-size:16px;font-weight:600;color:#1a1a1a;">{{ $playerCount }}</div><div style="font-size:9px;color:#9a9a9a;">{{ __('Lojtarë') }}</div></div>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;">
                        <div style="background:#e8f7f0;border-radius:6px;padding:7px;text-align:center;"><div style="font-size:16px;font-weight:600;color:#1a9e5c;">{{ $wins }}</div><div style="font-size:9px;color:#1a9e5c;">{{ __('Fitore') }}</div></div>
                        <div style="background:#fff8e6;border-radius:6px;padding:7px;text-align:center;"><div style="font-size:16px;font-weight:600;color:#f5a623;">{{ $draws }}</div><div style="font-size:9px;color:#f5a623;">{{ __('Barazime') }}</div></div>
                        <div style="background:#fce8e8;border-radius:6px;padding:7px;text-align:center;"><div style="font-size:16px;font-weight:600;color:#e24b4a;">{{ $losses }}</div><div style="font-size:9px;color:#e24b4a;">{{ __('Humbje') }}</div></div>
                    </div>
                </div>
            </div>
            <div style="padding-top:12px;border-top:1px solid #f0f0f0;">
                <form method="POST" action="{{ route('admin.club.seasons.destroy', $season) }}" onsubmit="return confirm('{{ __('A jeni i sigurt? Sezoni aktiv nuk mund të fshihet.') }}')">
                    @csrf @method('DELETE')
                    <button type="button" onclick="document.getElementById('modal-mbyll').style.display='flex'"
                        style="padding:6px 12px;border-radius:8px;font-size:12px;font-weight:500;background:none;color:#6b6b6b;border:1px solid #d0d0d0;cursor:pointer;">{{ __('Mbyll sezonin') }}</button>
                </form>
            </div>
        </div>
    </div>
    @else
    <div style="background:#fff8e6;border:1px solid #f5a62344;border-radius:8px;padding:12px 14px;font-size:12px;color:#633806;margin-bottom:12px;">
        {{ __('Nuk ka sezon aktiv. Krijo një sezon të ri duke klikuar butonin lartë.') }}
    </div>
    @endif

    {{-- Historia e sezoneve --}}
    <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;">
        <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;"><span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Historia e sezoneve') }}</span></div>
        <div style="padding:14px;">
            @forelse($club->seasons->where('is_active', false) as $s)
            <div x-data="{open:false}" style="background:#f5f5f4;border-radius:8px;padding:10px 12px;margin-bottom:8px;border:1px solid transparent;cursor:pointer;" @click="open=!open">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <div>
                        <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $s->name }}</div>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:1px;">{{ $s->start_date->format('d M Y') }} — {{ $s->end_date->format('d M Y') }}</div>
                    </div>
                    <div style="display:flex;gap:6px;align-items:center;">
                        <span style="background:#eeede8;color:#6b6b6b;font-size:10px;font-weight:500;border-radius:20px;padding:2px 8px;">{{ __('I mbyllur') }}</span>
                        <span style="font-size:10px;color:#9a9a9a;" x-text="open ? '▲' : '▼'"></span>
                    </div>
                </div>
                <div x-show="open" style="margin-top:10px;padding-top:10px;border-top:1px solid #e5e5e5;" @click.stop>
                    @if($s->competitions)
                    <div style="display:flex;flex-wrap:wrap;gap:4px;margin-bottom:8px;">
                        @foreach($s->competitions as $comp)
                        <span style="background:#e6f1fb;color:#0c447c;font-size:10px;font-weight:500;border-radius:20px;padding:2px 8px;">{{ $comp }}</span>
                        @endforeach
                    </div>
                    @endif
                    <div style="display:flex;gap:8px;">
                        <form method="POST" action="{{ route('admin.club.seasons.activate', $s) }}">
                            @csrf @method('PATCH')
                            <button type="submit" style="padding:4px 10px;border-radius:6px;font-size:11px;font-weight:600;background:#1a9e5c;color:#fff;border:none;cursor:pointer;">{{ __('Aktivizo') }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.club.seasons.destroy', $s) }}" onsubmit="return confirm('{{ __('A jeni i sigurt?') }}')">
                            @csrf @method('DELETE')
                            <button type="submit" style="padding:4px 10px;border-radius:6px;font-size:11px;font-weight:500;background:none;color:#a32d2d;border:1px solid #e24b4a44;cursor:pointer;">{{ __('Fshij') }}</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div style="font-size:12px;color:#9a9a9a;">{{ __('Nuk ka sezone të mëparshme.') }}</div>
            @endforelse
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     TAB 3: FUSHAT E STËRVITJES
═══════════════════════════════════════════════════════════ --}}
<div x-show="tab==='fushat'" x-cloak>

    <div style="display:flex;justify-content:flex-end;margin-bottom:14px;">
        <button onclick="document.getElementById('modal-fusha').style.display='flex'"
            style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;background:#1a9e5c;color:#fff;border:none;cursor:pointer;">{{ __('+ Shto fushë') }}</button>
    </div>

    @forelse($club->trainingFields as $field)
    <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;margin-bottom:12px;">
        <div style="padding:10px 14px;border-bottom:1px solid #e5e5e5;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ $field->name }}</span>
                @php
                    $stColors = ['active'=>['#e8f7f0','#0d5c36',__('Aktive')],'inactive'=>['#eeede8','#6b6b6b',__('Joaktive')],'maintenance'=>['#fff3e0','#633806',__('Mirëmbajtje')]];
                    $typeLabels = ['artificial'=>__('Artificiale'),'natural'=>__('Natyrale'),'indoor'=>__('Sallë')];
                    [$stBg,$stTxt,$stLabel] = $stColors[$field->status] ?? $stColors['active'];
                @endphp
                <span style="background:{{ $stBg }};color:{{ $stTxt }};font-size:10px;font-weight:500;border-radius:20px;padding:2px 8px;">{{ $stLabel }}</span>
                <span style="background:#f5f5f4;color:#6b6b6b;font-size:10px;font-weight:500;border-radius:20px;padding:2px 8px;">{{ $typeLabels[$field->type] ?? $field->type }}</span>
            </div>
            <div style="display:flex;gap:6px;">
                <button onclick="openEditField({{ $field->id }}, '{{ addslashes($field->name) }}', '{{ $field->type }}', '{{ $field->status }}', '{{ addslashes($field->address ?? '') }}', '{{ $field->capacity }}', '{{ addslashes($field->dimensions ?? '') }}', {{ $field->has_lighting ? 1 : 0 }}, '{{ $field->locker_rooms }}', '{{ addslashes($field->availability ?? '') }}', '{{ addslashes($field->notes ?? '') }}')"
                    style="padding:4px 10px;border-radius:6px;font-size:11px;font-weight:500;background:none;color:#6b6b6b;border:1px solid #d0d0d0;cursor:pointer;">{{ __('Edito') }}</button>
                <form method="POST" action="{{ route('admin.club.fields.destroy', $field) }}" onsubmit="return confirm('{{ __('A jeni i sigurt?') }}')" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" style="padding:4px 10px;border-radius:6px;font-size:11px;font-weight:500;background:none;color:#a32d2d;border:1px solid #e24b4a44;cursor:pointer;">{{ __('Fshij') }}</button>
                </form>
            </div>
        </div>
        @if($field->status === 'maintenance')
        <div style="background:#fff8e6;border-bottom:1px solid #f5a62322;padding:8px 14px;display:flex;align-items:center;gap:6px;font-size:11px;color:#633806;">
            {{ __('⚠ Fusha është në mirëmbajtje dhe nuk mund të rezervohet.') }}
        </div>
        @endif
        <div style="padding:14px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div>
                    @if($field->address)<div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f0f0f0;"><span style="font-size:11px;color:#6b6b6b;">{{ __('Adresa') }}</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $field->address }}</span></div>@endif
                    @if($field->capacity)<div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f0f0f0;"><span style="font-size:11px;color:#6b6b6b;">{{ __('Kapaciteti') }}</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ number_format($field->capacity) }} {{ __('spekt.') }}</span></div>@endif
                    @if($field->dimensions)<div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f0f0f0;"><span style="font-size:11px;color:#6b6b6b;">{{ __('Dimensionet') }}</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $field->dimensions }}</span></div>@endif
                    <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f0f0f0;"><span style="font-size:11px;color:#6b6b6b;">{{ __('Ndriçimi') }}</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $field->has_lighting ? __('Po') : __('Jo') }}</span></div>
                    @if($field->locker_rooms)<div style="display:flex;justify-content:space-between;padding:5px 0;"><span style="font-size:11px;color:#6b6b6b;">{{ __('Zhveshtorja') }}</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $field->locker_rooms }} {{ __('dhoma') }}</span></div>@endif
                </div>
                <div>
                    @if($field->availability)
                    <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Disponueshmëria') }}</div>
                    <div style="font-size:12px;color:#1a1a1a;">{{ $field->availability }}</div>
                    @endif
                    @if($field->notes)
                    <div style="font-size:11px;color:#6b6b6b;margin-top:8px;">{{ $field->notes }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;padding:20px;text-align:center;font-size:12px;color:#9a9a9a;">
        {{ __('Nuk ka fusha të regjistruara. Shto fushën e parë duke klikuar butonin lartë.') }}
    </div>
    @endforelse
</div>

</div>{{-- /x-data --}}

{{-- ─── MODAL: Sezon i ri ─────────────────────────────────────── --}}
<div id="modal-sezon" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:500;">
    <div style="background:#fff;border-radius:12px;border:1px solid #e5e5e5;padding:20px;width:380px;max-height:90vh;overflow-y:auto;">
        <h3 style="font-size:14px;font-weight:600;margin-bottom:14px;color:#1a1a1a;">{{ __('Hap sezon të ri') }}</h3>
        <div style="background:#fff8e6;border:1px solid #f5a62344;border-radius:6px;padding:8px 10px;font-size:11px;color:#633806;margin-bottom:12px;">
            {{ __('Sezoni aktual do të mbetet aktiv derisa ta mbyllni manualisht.') }}
        </div>
        <form method="POST" action="{{ route('admin.club.seasons.store') }}">
            @csrf
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri i sezonit *') }}</label>
                <input type="text" name="name" placeholder="p.sh. Sezoni 2025/26" required style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;">
            </div>
            <div style="display:flex;gap:10px;margin-bottom:10px;">
                <div style="flex:1;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Data e fillimit') }}</label>
                    <input type="hidden" name="start_date" id="s-val">
                    <div style="display:flex;align-items:center;gap:3px;">
                        <input type="text" inputmode="numeric" id="s_d" maxlength="2" placeholder="DD" style="width:34px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <span style="color:#9a9a9a;font-size:12px;">/</span>
                        <input type="text" inputmode="numeric" id="s_m" maxlength="2" placeholder="MM" style="width:34px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <span style="color:#9a9a9a;font-size:12px;">/</span>
                        <input type="text" inputmode="numeric" id="s_y" maxlength="4" placeholder="YYYY" style="width:50px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <button type="button" onclick="document.getElementById('s-picker').showPicker()" title="Kalendar" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </button>
                        <input type="date" id="s-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                    </div>
                </div>
                <div style="flex:1;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Data e mbarimit') }}</label>
                    <input type="hidden" name="end_date" id="e-val">
                    <div style="display:flex;align-items:center;gap:3px;">
                        <input type="text" inputmode="numeric" id="e_d" maxlength="2" placeholder="DD" style="width:34px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <span style="color:#9a9a9a;font-size:12px;">/</span>
                        <input type="text" inputmode="numeric" id="e_m" maxlength="2" placeholder="MM" style="width:34px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <span style="color:#9a9a9a;font-size:12px;">/</span>
                        <input type="text" inputmode="numeric" id="e_y" maxlength="4" placeholder="YYYY" style="width:50px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <button type="button" onclick="document.getElementById('e-picker').showPicker()" title="Kalendar" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </button>
                        <input type="date" id="e-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                    </div>
                </div>
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Kompeticionet') }}</label>
                @foreach(['Superliga','Kupa e Kosovës','Turne miqësor'] as $comp)
                <label style="display:flex;align-items:center;gap:6px;font-size:11px;cursor:pointer;margin-bottom:4px;">
                    <input type="checkbox" name="competitions[]" value="{{ $comp }}"> {{ $comp }}
                </label>
                @endforeach
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modal-sezon').style.display='none'" style="padding:6px 12px;border-radius:8px;font-size:12px;background:none;color:#6b6b6b;border:1px solid #d0d0d0;cursor:pointer;">{{ __('Anulo') }}</button>
                <button type="submit" style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;background:#1a9e5c;color:#fff;border:none;cursor:pointer;">{{ __('Krijo sezonin') }}</button>
            </div>
        </form>
    </div>
</div>

{{-- ─── MODAL: Shto / Edito Fushë ──────────────────────────────── --}}
<div id="modal-fusha" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:500;">
    <div style="background:#fff;border-radius:12px;border:1px solid #e5e5e5;padding:20px;width:420px;max-height:90vh;overflow-y:auto;">
        <h3 id="modal-fusha-title" style="font-size:14px;font-weight:600;margin-bottom:14px;color:#1a1a1a;">{{ __('Shto fushë të re') }}</h3>
        <form id="modal-fusha-form" method="POST" action="{{ route('admin.club.fields.store') }}">
            @csrf
            <span id="modal-fusha-method"></span>
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri i fushës *') }}</label>
                <input type="text" id="f-name" name="name" required placeholder="p.sh. Fusha C" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;">
            </div>
            <div style="display:flex;gap:10px;margin-bottom:10px;">
                <div style="flex:1;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Lloji') }}</label>
                    <select id="f-type" name="type" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;">
                        <option value="artificial">{{ __('Artificiale') }}</option>
                        <option value="natural">{{ __('Natyrale') }}</option>
                        <option value="indoor">{{ __('Sallë') }}</option>
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Statusi') }}</label>
                    <select id="f-status" name="status" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;">
                        <option value="active">{{ __('Aktive') }}</option>
                        <option value="inactive">{{ __('Joaktive') }}</option>
                        <option value="maintenance">{{ __('Mirëmbajtje') }}</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Adresa') }}</label>
                <input type="text" id="f-addr" name="address" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;">
            </div>
            <div style="display:flex;gap:10px;margin-bottom:10px;">
                <div style="flex:1;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Kapaciteti (spekt.)') }}</label>
                    <input type="number" id="f-cap" name="capacity" min="0" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;">
                </div>
                <div style="flex:1;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Dimensionet') }}</label>
                    <input type="text" id="f-dim" name="dimensions" placeholder="p.sh. 105×68 m" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;">
                </div>
            </div>
            <div style="display:flex;gap:10px;margin-bottom:10px;">
                <div style="flex:1;">
                    <label style="display:flex;align-items:center;gap:6px;font-size:11px;font-weight:500;color:#6b6b6b;cursor:pointer;">
                        <input type="checkbox" id="f-light" name="has_lighting" value="1"> {{ __('Ndriçim i instaluar') }}
                    </label>
                </div>
                <div style="flex:1;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Dhoma zhveshtorjeje') }}</label>
                    <input type="number" id="f-lock" name="locker_rooms" min="0" max="10" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;">
                </div>
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Orari i disponueshmërisë') }}</label>
                <input type="text" id="f-avail" name="availability" placeholder="p.sh. E Hënë–E Premte 07:00–22:00" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Shënime') }}</label>
                <textarea id="f-notes" name="notes" rows="2" style="width:100%;padding:7px 10px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;resize:vertical;"></textarea>
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;">
                <button type="button" onclick="closeFieldModal()" style="padding:6px 12px;border-radius:8px;font-size:12px;background:none;color:#6b6b6b;border:1px solid #d0d0d0;cursor:pointer;">{{ __('Anulo') }}</button>
                <button type="submit" style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;background:#1a9e5c;color:#fff;border:none;cursor:pointer;">{{ __('Ruaj fushën') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditField(id, name, type, status, address, capacity, dimensions, lighting, lockers, availability, notes) {
    document.getElementById('modal-fusha-title').textContent = '{{ __('Edito fushën') }}';
    var form = document.getElementById('modal-fusha-form');
    form.action = '/admin/club/fields/' + id;
    document.getElementById('modal-fusha-method').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('f-name').value = name;
    document.getElementById('f-type').value = type;
    document.getElementById('f-status').value = status;
    document.getElementById('f-addr').value = address;
    document.getElementById('f-cap').value = capacity;
    document.getElementById('f-dim').value = dimensions;
    document.getElementById('f-light').checked = lighting == 1;
    document.getElementById('f-lock').value = lockers;
    document.getElementById('f-avail').value = availability;
    document.getElementById('f-notes').value = notes;
    document.getElementById('modal-fusha').style.display = 'flex';
}
function closeFieldModal() {
    document.getElementById('modal-fusha').style.display = 'none';
    document.getElementById('modal-fusha-title').textContent = '{{ __('Shto fushë të re') }}';
    document.getElementById('modal-fusha-form').action = '{{ route('admin.club.fields.store') }}';
    document.getElementById('modal-fusha-method').innerHTML = '';
    document.getElementById('modal-fusha-form').reset();
}

(function(){
    function df(prefix, hiddenId) {
        var f=[{id:prefix+'_d',len:2,max:31,next:prefix+'_m'},{id:prefix+'_m',len:2,max:12,next:prefix+'_y'},{id:prefix+'_y',len:4,max:null,next:null}];
        function build(){var d=document.getElementById(prefix+'_d').value,m=document.getElementById(prefix+'_m').value,y=document.getElementById(prefix+'_y').value,p=function(n){return String(n).padStart(2,'0');};document.getElementById(hiddenId).value=(d&&m&&y)?y+'-'+p(m)+'-'+p(d):'';}
        f.forEach(function(fi,idx){var el=document.getElementById(fi.id);if(!el)return;el.addEventListener('input',function(){var v=this.value.replace(/\D/g,'').slice(0,fi.len);if(fi.max!==null&&v.length>0&&parseInt(v)>fi.max)v=String(fi.max);this.value=v;if(fi.len===2&&v.length===1&&fi.max!==null&&parseInt(v)*10>fi.max){this.value='0'+v;if(fi.next)document.getElementById(fi.next).focus();build();return;}if(v.length===fi.len&&fi.next)document.getElementById(fi.next).focus();build();});el.addEventListener('keydown',function(e){if(e.key==='Backspace'&&this.value===''&&idx>0)document.getElementById(f[idx-1].id).focus();});});
    }
    df('s','s-val'); df('e','e-val');
    document.getElementById('s-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('s_d').value=p[2];document.getElementById('s_m').value=p[1];document.getElementById('s_y').value=p[0];document.getElementById('s-val').value=this.value;});
    document.getElementById('e-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('e_d').value=p[2];document.getElementById('e_m').value=p[1];document.getElementById('e_y').value=p[0];document.getElementById('e-val').value=this.value;});
})();
</script>
@endsection
