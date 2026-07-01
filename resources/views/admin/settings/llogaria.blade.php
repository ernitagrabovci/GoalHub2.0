@extends('layouts.admin')
@section('title', __('Cilësimet e llogarisë'))
@section('module-label', __('Cilësimet'))

@section('sidebar-nav')
@include('admin.settings._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Cilësimet e llogarisë') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Profili dhe preferencat personale') }}</div>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #1a9e5c44;border-radius:8px;padding:10px 14px;margin-bottom:12px;font-size:12px;color:#0d5c36;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:start;">

    {{-- Profile --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Të dhënat personale') }}</span></div>
        <div style="padding:14px;">
            <div style="display:flex;flex-direction:column;align-items:center;gap:8px;padding:12px 0;margin-bottom:14px;border-bottom:1px solid #f5f5f5;">
                <div style="width:56px;height:56px;border-radius:50%;background:#1a9e5c22;color:#1a9e5c;font-size:18px;font-weight:500;display:flex;align-items:center;justify-content:center;border:2px solid #1a9e5c44;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div style="text-align:center;">
                    <div style="font-size:13px;font-weight:500;color:#1a1a1a;">{{ $user->name }}</div>
                    <div style="font-size:11px;color:#9a9a9a;">{{ $user->email }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.settings.profile.update') }}">
                @csrf @method('PUT')
                <div style="margin-bottom:12px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Emri i plotë') }} *</label>
                    <input name="name" type="text" class="input" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div style="font-size:10px;color:#e24b4a;margin-top:2px;">{{ $message }}</div>@enderror
                </div>
                <div style="margin-bottom:0;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Gjuha e platformës') }}</label>
                    <select name="language" class="select">
                        <option value="sq" {{ $user->language === 'sq' ? 'selected' : '' }}>{{ __('Shqip') }}</option>
                        <option value="en" {{ $user->language === 'en' ? 'selected' : '' }}>{{ __('English') }}</option>
                    </select>
                </div>
                <button type="submit" class="btn" style="margin-top:12px;width:100%;">{{ __('Ruaj profilin') }}</button>
            </form>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Change Email --}}
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">{{ __('Ndrysho email adresën') }}</span></div>
            <div style="padding:14px;">
                <form method="POST" action="{{ route('admin.settings.email.update') }}">
                    @csrf @method('PUT')
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Email aktual') }}</label>
                        <input type="email" class="input" value="{{ $user->email }}" disabled style="opacity:.6;">
                    </div>
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Email i ri') }} *</label>
                        <input name="email" type="email" class="input" placeholder="email@fcprishtina.com" value="{{ old('email') }}" required>
                        @error('email')<div style="font-size:10px;color:#e24b4a;margin-top:2px;">{{ $message }}</div>@enderror
                    </div>
                    <div style="margin-bottom:0;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Konfirmo fjalëkalimin') }} *</label>
                        <input name="password" type="password" class="input" placeholder="Fjalëkalimi aktual" required>
                        @error('password')<div style="font-size:10px;color:#e24b4a;margin-top:2px;">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn" style="margin-top:10px;width:100%;">{{ __('Ndrysho email adresën') }}</button>
                </form>
            </div>
        </div>

        {{-- Change Password --}}
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">{{ __('Ndrysho fjalëkalimin') }}</span></div>
            <div style="padding:14px;">
                <form method="POST" action="{{ route('admin.settings.password.update') }}">
                    @csrf @method('PUT')
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Fjalëkalimi aktual') }} *</label>
                        <input name="current_password" type="password" class="input" placeholder="••••••••" required>
                        @error('current_password')<div style="font-size:10px;color:#e24b4a;margin-top:2px;">{{ $message }}</div>@enderror
                    </div>
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Fjalëkalimi i ri') }} *</label>
                        <input name="password" type="password" class="input" placeholder="Min. 8 karaktere" required>
                        @error('password')<div style="font-size:10px;color:#e24b4a;margin-top:2px;">{{ $message }}</div>@enderror
                    </div>
                    <div style="margin-bottom:0;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Konfirmo fjalëkalimin e ri') }} *</label>
                        <input name="password_confirmation" type="password" class="input" placeholder="Përsërit fjalëkalimin" required>
                    </div>
                    <button type="submit" class="btn" style="margin-top:10px;width:100%;">{{ __('Ndrysho fjalëkalimin') }}</button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
