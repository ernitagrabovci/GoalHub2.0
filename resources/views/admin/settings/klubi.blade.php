@extends('layouts.admin')
@section('title', __('Cilësimet e klubit'))
@section('module-label', __('Cilësimet'))

@section('sidebar-nav')
@include('admin.settings._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Cilësimet e klubit') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Identiteti dhe informacioni i klubit') }}</div>
    </div>
    <a href="{{ route('admin.club.edit') }}" class="btn-o">{{ __('Edito të gjitha të dhënat') }}</a>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #1a9e5c44;border-radius:8px;padding:10px 14px;margin-bottom:12px;font-size:12px;color:#0d5c36;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:start;">

    {{-- Club identity --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Identiteti i klubit') }}</span></div>
        <div style="padding:14px;">

            {{-- Logo preview --}}
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid #f5f5f5;">
                <div style="width:52px;height:52px;border-radius:10px;background:#e8f7f0;border:1px solid #1a9e5c33;display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;">
                    @if($club?->logo)
                        <img src="{{ Storage::url($club->logo) }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <span style="font-size:18px;font-weight:700;color:#1a9e5c;">{{ strtoupper(substr($club?->name ?? 'K', 0, 2)) }}</span>
                    @endif
                </div>
                <div>
                    <div style="font-size:13px;font-weight:600;color:#1a1a1a;">{{ $club?->name ?? '—' }}</div>
                    <div style="font-size:11px;color:#9a9a9a;">{{ $club?->abbreviation ?? '' }}</div>
                    <a href="{{ route('admin.club.edit') }}" style="font-size:10px;color:#1a9e5c;text-decoration:none;">{{ __('Ndrysho logon →') }}</a>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.settings.klubi.update') }}">
                @csrf @method('PUT')
                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Emri i klubit') }} *</label>
                    <input name="name" type="text" class="input" value="{{ old('name', $club?->name) }}" required>
                    @error('name')<div style="font-size:10px;color:#e24b4a;margin-top:2px;">{{ $message }}</div>@enderror
                </div>
                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Email kontakti') }}</label>
                    <input name="email" type="email" class="input" value="{{ old('email', $club?->email) }}" placeholder="info@fcprishtina.com">
                </div>
                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Telefoni') }}</label>
                    <input name="phone" type="text" class="input" value="{{ old('phone', $club?->phone) }}" placeholder="+383 44 000 000">
                </div>
                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Adresa') }}</label>
                    <input name="address" type="text" class="input" value="{{ old('address', $club?->address) }}" placeholder="Rruga, Qyteti">
                </div>
                <div style="margin-bottom:0;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Viti i themelimit') }}</label>
                    <input name="founded_year" type="number" class="input" value="{{ old('founded_year', $club?->founded_year) }}" placeholder="p.sh. 1946" min="1800" max="{{ date('Y') }}">
                </div>
                <button type="submit" class="btn" style="margin-top:12px;width:100%;">{{ __('Ruaj cilësimet e klubit') }}</button>
            </form>
        </div>
    </div>

    {{-- Club info summary --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Quick info --}}
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head">
                <span class="card-title">{{ __('Informacioni i platformës') }}</span>
            </div>
            <div style="padding:14px;">
                @php
                    $infoRows = [
                        [__('Federata'), $club?->federation ?? '—'],
                        [__('Kategoria'), $club?->category ?? '—'],
                        [__('Nr. licencës'), $club?->license_number ?? '—'],
                        [__('Website'), $club?->website ?? '—'],
                        [__('Qyteti'), $club?->city ?? '—'],
                        [__('Shteti'), $club?->country ?? '—'],
                    ];
                @endphp
                @foreach($infoRows as [$lbl, $val])
                <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f5f5f5;font-size:12px;">
                    <span style="color:#6b6b6b;">{{ $lbl }}</span>
                    <span style="font-weight:500;color:#1a1a1a;max-width:160px;text-align:right;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $val }}</span>
                </div>
                @endforeach
                <div style="margin-top:10px;">
                    <a href="{{ route('admin.club.edit') }}" class="btn-o" style="width:100%;text-align:center;display:block;">{{ __('Edito profilin e plotë') }}</a>
                </div>
            </div>
        </div>

        {{-- Club colors --}}
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">{{ __('Ngjyrat e klubit') }}</span></div>
            <div style="padding:14px;display:flex;gap:16px;align-items:center;">
                @foreach([
                    [__('Kryesore'), $club?->color_primary ?? '#1a9e5c'],
                    [__('Dytësore'), $club?->color_secondary ?? '#ffffff'],
                    [__('Akcente'), $club?->color_accent ?? '#185fa5'],
                ] as [$lbl, $col])
                <div style="display:flex;flex-direction:column;align-items:center;gap:5px;">
                    <div style="width:32px;height:32px;border-radius:50%;background:{{ $col }};border:2px solid #f0f0f0;"></div>
                    <span style="font-size:9px;color:#9a9a9a;">{{ $lbl }}</span>
                    <span style="font-size:9px;color:#6b6b6b;font-family:monospace;">{{ $col }}</span>
                </div>
                @endforeach
                <div style="flex:1;text-align:right;">
                    <a href="{{ route('admin.club.edit') }}" style="font-size:10px;color:#1a9e5c;text-decoration:none;">{{ __('Ndrysho →') }}</a>
                </div>
            </div>
        </div>

        {{-- Social media --}}
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">{{ __('Rrjetet sociale') }}</span></div>
            <div style="padding:12px 14px;">
                @foreach([
                    ['Facebook', $club?->facebook],
                    ['Instagram', $club?->instagram],
                    ['YouTube', $club?->youtube],
                    ['Twitter/X', $club?->twitter],
                ] as [$net, $url])
                <div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0;border-bottom:1px solid #f8f8f8;font-size:12px;">
                    <span style="color:#6b6b6b;">{{ $net }}</span>
                    @if($url)
                        <span style="font-size:11px;color:#1a9e5c;max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $url }}</span>
                    @else
                        <span style="font-size:11px;color:#9a9a9a;">—</span>
                    @endif
                </div>
                @endforeach
                <div style="margin-top:8px;">
                    <a href="{{ route('admin.club.edit') }}" class="btn-o" style="font-size:10px;padding:3px 9px;">{{ __('Ndrysho rrjetet sociale') }}</a>
                </div>
            </div>
        </div>

        {{-- Cilësimet e pagesave --}}
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">{{ __('Cilësimet e pagesave') }}</span></div>
            <div style="padding:14px;">
                <form method="POST" action="{{ route('admin.settings.klubi.update') }}">
                    @csrf @method('PUT')
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">
                            {{ __('Dita e afatit të pagesës') }}
                        </label>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <input type="number" name="fee_due_day"
                                   value="{{ old('fee_due_day', $club?->fee_due_day ?? 5) }}"
                                   min="1" max="28" class="input" style="width:80px;">
                            <span style="font-size:11px;color:#6b6b6b;">{{ __('e çdo muaji (p.sh. :day = deri më :day të muajit)', ['day' => '<strong>5</strong>']) }}</span>
                        </div>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">
                            {{ __('Muaji i parë proporcional → afati = kjo ditë e muajit pasues') }}
                        </div>
                    </div>
                    <div style="margin-bottom:4px;">
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">
                            {{ __('Periudha e tolerancës (ditë)') }}
                        </label>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <input type="number" name="fee_grace_days"
                                   value="{{ old('fee_grace_days', $club?->fee_grace_days ?? 10) }}"
                                   min="0" max="90" class="input" style="width:80px;">
                            <span style="font-size:11px;color:#6b6b6b;">{{ __('ditë pas afatit → statusi kalon në') }} <strong>{{ __('Skaduar') }}</strong></span>
                        </div>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">
                            {{ __('0 = skadon menjëherë pas afatit · 30 = një muaj tolerancë') }}
                        </div>
                    </div>
                    <button type="submit" class="btn" style="margin-top:12px;width:100%;">{{ __('Ruaj cilësimet') }}</button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
