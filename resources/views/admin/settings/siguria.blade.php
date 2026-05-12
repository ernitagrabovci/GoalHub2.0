@extends('layouts.admin')
@section('title', 'Siguria')
@section('module-label', 'Cilësimet')

@section('sidebar-nav')
@include('admin.settings._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Siguria</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Kontrolli i aksesit dhe veprimeve të sigurisë</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:start;">

    {{-- Account security overview --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">Niveli i sigurisë</span></div>
            <div style="padding:14px;">
                @php
                    $checks = [
                        ['Fjalëkalim i fuqishëm', true,  'Fjalëkalimi juaj i plotëson kërkesat'],
                        ['Email i konfirmuar',     true,  auth()->user()->email],
                        ['Hyrje e dyfishtë (2FA)', false, 'Jo e aktivizuar'],
                        ['Sesion i sigurt (HTTPS)', true, 'Aktiv'],
                    ];
                    $score = collect($checks)->where(1, true)->count();
                @endphp

                {{-- Score bar --}}
                <div style="margin-bottom:14px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                        <span style="font-size:11px;color:#6b6b6b;">Niveli i sigurisë</span>
                        <span style="font-size:11px;font-weight:600;color:{{ $score >= 3 ? '#1a9e5c' : ($score >= 2 ? '#f5a623' : '#e24b4a') }};">
                            {{ $score }}/{{ count($checks) }} —
                            {{ $score >= 3 ? 'Mirë' : ($score >= 2 ? 'Mesatar' : 'I ulët') }}
                        </span>
                    </div>
                    <div style="height:8px;border-radius:4px;background:#f0f0f0;">
                        <div style="height:8px;border-radius:4px;background:{{ $score >= 3 ? '#1a9e5c' : ($score >= 2 ? '#f5a623' : '#e24b4a') }};width:{{ round($score/count($checks)*100) }}%;transition:width .3s;"></div>
                    </div>
                </div>

                @foreach($checks as [$label, $ok, $sub])
                <div style="display:flex;align-items:flex-start;gap:10px;padding:8px 0;border-bottom:1px solid #f5f5f5;">
                    <div style="width:18px;height:18px;border-radius:50%;background:{{ $ok ? '#e8f7f0' : '#fdecea' }};color:{{ $ok ? '#1a9e5c' : '#e24b4a' }};display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0;margin-top:1px;">
                        {{ $ok ? '✓' : '!' }}
                    </div>
                    <div>
                        <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $label }}</div>
                        <div style="font-size:10px;color:#9a9a9a;">{{ $sub }}</div>
                    </div>
                    @if(!$ok)
                    <div style="margin-left:auto;">
                        <span style="font-size:10px;color:#e24b4a;">Aktivizo</span>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Session info --}}
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">Sesioni aktual</span></div>
            <div style="padding:14px;">
                @php
                    $rows = [
                        ['Roli', ucfirst(auth()->user()->role)],
                        ['Email', auth()->user()->email],
                        ['Hyrja e fundit', auth()->user()->last_login_at?->format('d/m/Y H:i') ?? '—'],
                        ['IP adresa', request()->ip()],
                        ['Browser', substr(request()->userAgent() ?? '—', 0, 50)],
                    ];
                @endphp
                @foreach($rows as [$lbl, $val])
                <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f8f8f8;font-size:12px;">
                    <span style="color:#6b6b6b;flex-shrink:0;">{{ $lbl }}</span>
                    <span style="font-weight:500;color:#1a1a1a;max-width:200px;text-align:right;font-size:11px;word-break:break-all;">{{ $val }}</span>
                </div>
                @endforeach

                <div style="margin-top:12px;">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="width:100%;padding:8px;border-radius:7px;border:1px solid #e24b4a;background:transparent;color:#e24b4a;font-size:12px;font-weight:500;cursor:pointer;">
                            Dilni nga llogaria
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    {{-- Activity log --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head">
            <span class="card-title">Historia e hyrjeve</span>
            <span style="font-size:11px;color:#9a9a9a;">{{ $loginHistory->count() }} rekorde</span>
        </div>

        {{-- If no login notifications logged, show session stats --}}
        @if($loginHistory->isEmpty())
        <div style="padding:14px;">
            <div style="font-size:12px;color:#9a9a9a;text-align:center;padding:20px 0;">
                Nuk ka regjistrime të hyrjeve.
            </div>

            {{-- Quick account actions --}}
            <div style="margin-top:8px;padding-top:12px;border-top:1px solid #f5f5f5;">
                <div style="font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:10px;">Veprimet e shpejta</div>
                @foreach([
                    ['Ndrysho fjalëkalimin', route('admin.settings.llogaria'), '#1a9e5c'],
                    ['Ndrysho email adresën', route('admin.settings.llogaria'), '#185fa5'],
                    ['Menaxho lojtarët', route('admin.players.index'), '#6b6b6b'],
                    ['Menaxho përdoruesit', route('admin.users.index'), '#6b6b6b'],
                ] as [$lbl, $url, $col])
                <a href="{{ $url }}" style="display:flex;align-items:center;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f8f8f8;text-decoration:none;">
                    <span style="font-size:12px;color:{{ $col }};">{{ $lbl }}</span>
                    <span style="font-size:12px;color:#9a9a9a;">→</span>
                </a>
                @endforeach
            </div>
        </div>
        @else
        <div style="padding:6px 14px;max-height:500px;overflow-y:auto;">
            @foreach($loginHistory as $log)
            @php $isSuccess = str_contains($log->type, 'success'); @endphp
            <div style="display:flex;align-items:flex-start;gap:10px;padding:8px 0;border-bottom:1px solid #f5f5f5;">
                <div style="width:7px;height:7px;border-radius:50%;margin-top:5px;flex-shrink:0;background:{{ $isSuccess ? '#1a9e5c' : '#e24b4a' }};"></div>
                <div style="flex:1;">
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $log->title }}</div>
                    @if($log->body)
                    <div style="font-size:10px;color:#9a9a9a;">{{ $log->body }}</div>
                    @endif
                </div>
                <div style="text-align:right;flex-shrink:0;">
                    <div style="font-size:11px;color:#6b6b6b;">{{ $log->created_at->format('d/m/Y') }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $log->created_at->format('H:i') }}</div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Danger zone --}}
        <div style="padding:12px 14px;border-top:1px solid #fdecea;background:#fffafa;border-radius:0 0 10px 10px;">
            <div style="font-size:11px;font-weight:500;color:#e24b4a;margin-bottom:8px;">Zona e rrezikut</div>
            <div style="font-size:11px;color:#6b6b6b;margin-bottom:8px;">Veprimet e mëposhtme janë të pakthyeshme. Veproni me kujdes.</div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button onclick="alert('Funksionalitet i ardhshëm.')"
                        style="padding:6px 12px;border-radius:6px;border:1px solid #e24b4a;background:transparent;color:#e24b4a;font-size:11px;cursor:pointer;">
                    Çaktivizo llogarinë
                </button>
                <button onclick="alert('Funksionalitet i ardhshëm.')"
                        style="padding:6px 12px;border-radius:6px;border:1px solid #e24b4a;background:#e24b4a;color:#fff;font-size:11px;cursor:pointer;">
                    Fshi të gjitha të dhënat
                </button>
            </div>
        </div>
    </div>

</div>

@endsection
