@extends('layouts.admin')
@section('title', 'Njoftimet')
@section('module-label', 'Cilësimet')

@section('sidebar-nav')
@include('admin.settings._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Cilësimet e njoftimeve</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Menaxho njoftimet dhe emailet automatike</div>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #1a9e5c44;border-radius:8px;padding:10px 14px;margin-bottom:12px;font-size:12px;color:#0d5c36;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:start;">

    {{-- Platform notifications --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">Njoftimet e platformës</span></div>
        <div style="padding:14px;">
            <div style="font-size:11px;color:#6b6b6b;margin-bottom:12px;">Njoftimet automatike që dërgohen brenda platformës.</div>

            @php
            $platformNotifs = [
                ['injury_registered',  'Lëndim i regjistruar',       'Njofton administratorin kur trajneri regjistron lëndim',            true],
                ['fee_overdue',        'Kuotë e vonuar',              'Njofton kur kuota e anëtarësisë kalon afatin',                      true],
                ['fee_critical',       'Kuotë kritike (>30 ditë)',    'Njofton kur kuota ka kaluar >30 ditë pa pagesë',                    true],
                ['attendance_confirm', 'Konfirmim prezence',          'Njofton trajnerin kur lojtari konfirmon prezencën',                  false],
                ['new_message',        'Mesazh i ri',                 'Njofton kur merr mesazh të ri',                                     true],
                ['match_upcoming',     'Ndeshje e afërt (24h)',       'Njofton skuadrën 24 orë para ndeshjes',                             true],
            ];
            @endphp

            @foreach($platformNotifs as [$key, $title, $desc, $default])
            <div style="display:flex;justify-content:space-between;align-items:flex-start;padding:10px 0;border-bottom:1px solid #f5f5f5;">
                <div style="flex:1;padding-right:12px;">
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $title }}</div>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:1px;">{{ $desc }}</div>
                </div>
                <label style="position:relative;display:inline-block;width:34px;height:18px;flex-shrink:0;">
                    <input type="checkbox" {{ $default ? 'checked' : '' }}
                           style="opacity:0;width:0;height:0;"
                           onchange="this.parentElement.querySelector('span').style.background=this.checked?'#1a9e5c':'#d0d0d0'">
                    <span style="position:absolute;inset:0;border-radius:18px;background:{{ $default ? '#1a9e5c' : '#d0d0d0' }};transition:.2s;cursor:pointer;">
                        <span style="position:absolute;width:14px;height:14px;border-radius:50%;background:#fff;top:2px;left:{{ $default ? '18px' : '2px' }};transition:.2s;"></span>
                    </span>
                </label>
            </div>
            @endforeach

            <div style="margin-top:12px;">
                <button class="btn" style="width:100%;">Ruaj preferencat</button>
            </div>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Email notifications --}}
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">Njoftimet me email</span></div>
            <div style="padding:14px;">
                <div style="font-size:11px;color:#6b6b6b;margin-bottom:12px;">Emailet automatike dërgohen nga sistemi.</div>

                @php
                $emailNotifs = [
                    ['Email mirëseardhjeje',    'Pas regjistrimit të llogarisë',    true],
                    ['Email kuotë të vonuar',   'Kur kuota kalon afatin e pagesës', true],
                    ['Email faturë e krijuar',  'Kur krijohet faturë e re',         false],
                    ['Email rivendosje fjalëkalimi', 'Automatikisht nga sistemi',   true],
                ];
                @endphp

                @foreach($emailNotifs as [$title, $desc, $on])
                <div style="display:flex;justify-content:space-between;align-items:flex-start;padding:8px 0;border-bottom:1px solid #f5f5f5;">
                    <div>
                        <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $title }}</div>
                        <div style="font-size:10px;color:#9a9a9a;">{{ $desc }}</div>
                    </div>
                    <span class="pill {{ $on ? 'pill-g' : 'pill-gr' }}" style="font-size:9px;">{{ $on ? 'Aktiv' : 'Joaktiv' }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Schedule --}}
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">Orari i automatizimeve</span></div>
            <div style="padding:14px;">
                <div style="font-size:11px;color:#6b6b6b;margin-bottom:10px;">Detyrat automatike që ekzekutohen nga sistemi.</div>
                @php
                $tasks = [
                    ['Përditëso statusin e kuotave', 'Çdo ditë — 00:01',       '#1a9e5c'],
                    ['Njoftime kuota kritike',        'Çdo e hënë — 09:00',     '#f5a623'],
                    ['Pastro njoftimet e vjetra',     'Çdo javë — e diel',      '#6b6b6b'],
                    ['Backup i të dhënave',           'Çdo natë — 02:00',       '#185fa5'],
                ];
                @endphp
                @foreach($tasks as [$name, $schedule, $col])
                <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid #f8f8f8;">
                    <div style="display:flex;align-items:center;gap:7px;">
                        <span style="width:7px;height:7px;border-radius:50%;background:{{ $col }};flex-shrink:0;"></span>
                        <span style="font-size:11px;color:#1a1a1a;">{{ $name }}</span>
                    </div>
                    <span style="font-size:10px;color:#9a9a9a;">{{ $schedule }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

@endsection
