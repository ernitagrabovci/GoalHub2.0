@extends('layouts.trainer')
@section('title', $scene ? __('Edito Skenën') : __('Skenë e Re'))

@push('styles')
<script>if(localStorage.getItem('tac_fullscreen')){document.documentElement.style.visibility='hidden';}</script>
<style>
/* ── Layout ── */
.content { padding: 0 !important; }
.tac-wrap { display:flex;flex-direction:column;height:calc(100vh - 54px);background:#1a1a2e;border-radius:0;overflow:hidden;user-select:none; }

/* ── Top Toolbar ── */
.tac-toolbar { display:flex;align-items:center;gap:6px;padding:8px 12px;background:#16213e;border-bottom:1px solid #0f3460;flex-shrink:0; }
.tac-toolbar .t-sep { width:1px;height:24px;background:#0f3460;margin:0 4px; }
.t-btn { display:flex;align-items:center;gap:5px;padding:5px 10px;border-radius:6px;border:1px solid #0f3460;background:#1a1a2e;color:#a0aec0;font-size:11px;cursor:pointer;transition:all .15s; }
.t-btn:hover { background:#0f3460;color:#fff; }
.t-btn.active { background:#1a9e5c;border-color:#1a9e5c;color:#fff; }
.t-btn.danger { background:#e24b4a;border-color:#e24b4a;color:#fff; }
.t-btn.primary { background:#185fa5;border-color:#185fa5;color:#fff; }
.t-title { flex:1;background:transparent;border:none;color:#e2e8f0;font-size:13px;font-weight:600;outline:none;padding:4px 8px;border-radius:4px; }
.t-title:hover { background:#0f3460; }
.speed-select { background:#1a1a2e;border:1px solid #0f3460;color:#a0aec0;font-size:11px;padding:4px 8px;border-radius:6px;outline:none; }

/* ── Main Area ── */
.tac-main { display:flex;flex:1;overflow:hidden; }

/* ── Left Tools Panel ── */
.tac-tools { width:70px;background:#16213e;border-right:1px solid #0f3460;display:flex;flex-direction:column;align-items:center;padding:10px 6px;gap:4px;overflow-y:auto;flex-shrink:0; }
.tool-group { width:100%;text-align:center;font-size:9px;color:#4a5568;font-weight:600;letter-spacing:.06em;margin:6px 0 3px; }
.tool-btn { width:52px;height:48px;border-radius:8px;border:1px solid transparent;background:transparent;cursor:pointer;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;color:#a0aec0;font-size:9px;transition:all .15s; }
.tool-btn:hover { background:#0f3460;color:#fff; }
.tool-btn.active { background:#1a9e5c20;border-color:#1a9e5c;color:#1a9e5c; }
.tool-btn .icon { font-size:18px;line-height:1; }

/* ── Canvas Area ── */
.tac-canvas-wrap { flex:1;display:flex;align-items:center;justify-content:center;background:#0d1117;overflow:hidden;position:relative; }
#tactical-canvas { border-radius:4px;box-shadow:0 4px 30px rgba(0,0,0,.5); }

/* ── Properties Panel ── */
.tac-props { width:160px;background:#16213e;border-left:1px solid #0f3460;padding:12px 10px;overflow-y:auto;flex-shrink:0; }
.prop-title { font-size:10px;font-weight:600;color:#4a5568;letter-spacing:.06em;margin-bottom:8px; }
.prop-row { margin-bottom:10px; }
.prop-label { font-size:10px;color:#718096;margin-bottom:3px; }
.prop-input { width:100%;background:#1a1a2e;border:1px solid #0f3460;color:#e2e8f0;font-size:11px;padding:4px 7px;border-radius:5px;outline:none; }
.prop-input:focus { border-color:#1a9e5c; }
.color-row { display:flex;flex-wrap:wrap;gap:5px; }
.color-swatch { width:20px;height:20px;border-radius:4px;cursor:pointer;border:2px solid transparent; }
.color-swatch.selected { border-color:#fff; }
.color-palette { display:flex;flex-wrap:wrap;gap:4px;margin-top:4px; }
.pal-swatch { width:24px;height:24px;border-radius:4px;cursor:pointer;border:2px solid transparent;transition:border-color .1s,box-shadow .1s;flex-shrink:0; }
.pal-swatch:hover { border-color:rgba(255,255,255,.7); }
.pal-swatch.pal-active { border-color:#fff;box-shadow:0 0 0 1px #1a9e5c; }
.pal-custom { background:#1a1a2e!important;border:1px dashed #4a5568!important;color:#718096;font-size:16px;display:flex;align-items:center;justify-content:center;line-height:1; }
.pal-custom:hover { border-color:#fff!important;color:#fff; }

/* ── Timeline ── */
.tac-timeline { height:90px;background:#16213e;border-top:1px solid #0f3460;display:flex;align-items:center;padding:0 12px;gap:8px;flex-shrink:0;overflow-x:auto; }
.kf-item { position:relative;display:flex;flex-direction:column;align-items:center;gap:3px;flex-shrink:0;cursor:pointer; }
.kf-thumb { width:80px;height:50px;border-radius:6px;border:2px solid #0f3460;background:#0d1117;overflow:hidden;transition:border-color .15s; }
.kf-thumb img { width:100%;height:100%;object-fit:cover; }
.kf-thumb.active-kf { border-color:#1a9e5c; }
.kf-label { font-size:9px;color:#718096; }
.kf-del { position:absolute;top:-4px;right:-4px;width:14px;height:14px;border-radius:50%;background:#e24b4a;color:#fff;font-size:8px;display:none;align-items:center;justify-content:center;cursor:pointer;border:none; }
.kf-dup { position:absolute;top:-4px;left:-4px;width:14px;height:14px;border-radius:50%;background:#185fa5;color:#fff;font-size:9px;display:none;align-items:center;justify-content:center;cursor:pointer;border:none;line-height:1; }
.kf-item:hover .kf-del { display:flex; }
.kf-item:hover .kf-dup { display:flex; }
.kf-add { width:80px;height:50px;border-radius:6px;border:2px dashed #0f3460;background:transparent;color:#4a5568;font-size:22px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .15s;flex-shrink:0; }
.kf-add:hover { border-color:#1a9e5c;color:#1a9e5c; }
.kf-duration { font-size:9px;color:#4a5568;margin-left:8px;flex-shrink:0; }
.kf-dur-input { background:#1a1a2e;border:1px solid #0f3460;color:#a0aec0;font-size:10px;padding:2px 5px;border-radius:4px;width:50px;outline:none; }

/* ── Playhead ── */
.playhead { height:4px;background:linear-gradient(90deg,#1a9e5c,#185fa5);position:absolute;bottom:0;left:0;transition:width .1s; }




/* ── AI Panel ── */
.ai-wrap { position:relative; }
.ai-panel { display:none;position:absolute;top:calc(100% + 6px);left:0;background:#16213e;border:1px solid #1a9e5c;border-radius:10px;padding:10px;z-index:300;width:260px;box-shadow:0 4px 24px rgba(0,0,0,.7); }
.ai-panel.open { display:block; }
.ai-panel textarea { width:100%;background:#0d1117;border:1px solid #0f3460;color:#e2e8f0;font-size:11px;padding:7px 9px;border-radius:6px;outline:none;resize:none;font-family:Arial;line-height:1.5; }
.ai-panel textarea:focus { border-color:#1a9e5c; }
.ai-team-row { display:flex;gap:4px;margin:7px 0 6px; }
.ai-team-btn { flex:1;padding:4px;border-radius:5px;border:1px solid #0f3460;background:transparent;color:#718096;font-size:11px;font-weight:700;cursor:pointer;transition:all .15s; }
.ai-team-btn.active[data-team="red"]  { background:#e24b4a30;border-color:#e24b4a;color:#e24b4a; }
.ai-team-btn.active[data-team="blue"] { background:#185fa530;border-color:#185fa5;color:#185fa5; }
.ai-gen-btn { width:100%;padding:8px;border-radius:6px;border:none;background:linear-gradient(135deg,#1a9e5c,#185fa5);color:#fff;font-size:12px;font-weight:700;cursor:pointer;transition:opacity .15s; }
.ai-gen-btn:disabled { opacity:.5;cursor:not-allowed; }
.ai-library-toggle { width:100%;margin-top:7px;padding:5px 8px;background:transparent;border:1px dashed #0f3460;border-radius:6px;color:#4a6fa5;font-size:10px;cursor:pointer;text-align:left;transition:border-color .15s; }
.ai-library-toggle:hover { border-color:#1a9e5c;color:#1a9e5c; }
.ai-library { display:none;margin-top:6px;max-height:180px;overflow-y:auto;border:1px solid #0f3460;border-radius:6px;background:#0d1117; }
.ai-library.open { display:block; }
.ai-tactic { padding:6px 9px;cursor:pointer;border-bottom:1px solid #0f3460;transition:background .1s; }
.ai-tactic:last-child { border-bottom:none; }
.ai-tactic:hover { background:#1a9e5c18; }
.ai-tactic-name { font-size:10px;font-weight:700;color:#e2e8f0; }
.ai-tactic-sub  { font-size:9px;color:#4a6fa5;margin-top:1px; }
.ai-status { font-size:10px;color:#718096;margin-top:6px;text-align:center;min-height:14px;user-select:text; }
.ai-result { margin-top:7px;padding:7px 9px;background:#0d1117;border-radius:6px;border:1px solid #0f3460;font-size:10px;color:#a0aec0;display:none;user-select:text; }

/* ── Vulnerability Scanner ── */
.vuln-panel { display:none;position:absolute;bottom:16px;left:16px;background:#1a1a2e;border:1px solid #e24b4a55;border-radius:10px;padding:12px 14px;max-width:270px;z-index:50;box-shadow:0 4px 24px rgba(226,75,74,.15); }
.vuln-panel.open { display:block; }
.vuln-zone-row { display:flex;align-items:flex-start;gap:8px;margin-bottom:6px;font-size:10px; }
.vuln-dot { width:9px;height:9px;border-radius:50%;flex-shrink:0;margin-top:2px; }

/* ── Export Modal ── */
.export-modal { display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);align-items:center;justify-content:center;z-index:99999; }
.export-box { background:#16213e;border:1px solid #0f3460;border-radius:12px;padding:20px;width:340px; }
.export-box h3 { color:#e2e8f0;font-size:14px;font-weight:600;margin-bottom:16px; }
.export-opt { display:flex;flex-direction:column;gap:8px;margin-bottom:16px; }
.export-opt label { display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;border:1px solid #0f3460;cursor:pointer;color:#a0aec0;font-size:12px;transition:all .15s; }
.export-opt label:hover { border-color:#1a9e5c;color:#fff; }
.export-opt input[type=radio] { accent-color:#1a9e5c; }
.prog-wrap { display:none;margin-top:12px; }
.prog-bar { height:6px;background:#0f3460;border-radius:3px;overflow:hidden; }
.prog-fill { height:100%;background:#1a9e5c;width:0;transition:width .3s; }
.prog-label { font-size:10px;color:#718096;margin-top:4px; }

</style>
@endpush

@section('content')
<div class="tac-wrap" id="tac-editor">

    {{-- ══ TOOLBAR ══ --}}
    <div class="tac-toolbar">
        {{-- Back --}}
        <a href="{{ route('trainer.tactical.index') }}" class="t-btn" id="btn-back" style="padding:5px 8px;flex-shrink:0;">←</a>
        <div class="t-sep"></div>

        {{-- Title — e shkurtër --}}
        <input type="text" class="t-title" id="scene-title"
               value="{{ $scene?->title ?? __('Skenë e re') }}" placeholder="{{ __('Titulli...') }}" maxlength="100"
               style="max-width:140px;min-width:80px;flex-shrink:1;">
        <div class="t-sep"></div>

        {{-- Edit --}}
        <button class="t-btn" id="btn-undo" title="{{ __('Mbrapa (Ctrl+Z)') }}" style="flex-shrink:0;">↩</button>
        <button class="t-btn" id="btn-redo" title="{{ __('Para (Ctrl+Y)') }}" style="flex-shrink:0;">↪</button>
        <button class="t-btn" id="btn-del" title="{{ __('Fshi të zgjedhurën') }}" style="color:#e24b4a;flex-shrink:0;">🗑</button>
        <div class="t-sep"></div>

        {{-- Playback --}}
        <button class="t-btn" id="btn-step-back" title="{{ __('Hapi i mëparshëm') }}" style="flex-shrink:0;">⏮</button>
        <button class="t-btn active" id="btn-play" title="{{ __('Ludo animacionin') }}" style="flex-shrink:0;">▶</button>
        <button class="t-btn" id="btn-step-fwd" title="{{ __('Hapi tjetër') }}" style="flex-shrink:0;">⏭</button>
        <button class="t-btn" id="btn-stop" title="{{ __('Ndalo') }}" style="flex-shrink:0;">⏹</button>
        <button class="t-btn" id="btn-loop" title="{{ __('Cikël') }}" style="flex-shrink:0;">🔁</button>
        <select class="speed-select" id="speed-select" title="{{ __('Shpejtësia') }}" style="flex-shrink:0;">
            <option value="0.5">0.5×</option>
            <option value="1" selected>1×</option>
            <option value="1.5">1.5×</option>
            <option value="2">2×</option>
        </select>
        <div class="t-sep"></div>

        {{-- Tools & AI --}}
        <div class="ai-wrap" style="flex-shrink:0;">
            <button class="t-btn" id="btn-ai" title="{{ __('Gjenero taktikë me AI') }}" style="background:linear-gradient(135deg,#1a9e5c22,#185fa522);border-color:#1a9e5c;flex-shrink:0;">🤖 AI ▾</button>
            <div class="ai-panel" id="ai-panel">
                @if(!$scene)
                {{-- Skenë e re: gjenero + analizo --}}
                <div style="font-size:10px;font-weight:700;color:#1a9e5c;letter-spacing:.06em;margin-bottom:7px;">TAKTIKË ME AI</div>
                <textarea id="ai-prompt" rows="3" placeholder="P.sh: Kundërsulm i shpejtë me krahët e hapur dhe presing të lartë..."></textarea>
                <div class="ai-team-row">
                    <button class="ai-team-btn active" data-team="red">🔴 Shtëpi</button>
                    <button class="ai-team-btn" data-team="blue">🔵 Mysafir</button>
                </div>
                <select id="ai-coach" style="width:100%;margin-top:6px;padding:5px 7px;background:#0d1117;border:1px solid #0f3460;border-radius:6px;color:#a0aec0;font-size:10px;cursor:pointer;">
                    <option value="">🎯 Stil i lirë (pa trajner)</option>
                    <option value="guardiola">🔵 Pep Guardiola — Pozicional, press i lartë</option>
                    <option value="klopp">⚡ Jürgen Klopp — Gegenpressing, intensitet</option>
                    <option value="mourinho">🛡 José Mourinho — Bllok i ulët, kundërsulm</option>
                    <option value="ancelotti">🎩 Carlo Ancelotti — Fleksibël, bazuar te lojtarët</option>
                    <option value="zidane">⭐ Zinedine Zidane — Ndërtim i qetë, krahë gjerë</option>
                    <option value="tuchel">🔷 Thomas Tuchel — Mbrojtje 3-4-3, presion zonal</option>
                    <option value="simeone">🔴 Diego Simeone — Bllok i mesëm, agresivitet</option>
                </select>
                <button class="ai-library-toggle" id="btn-ai-library">📚 Taktika të Gatshme ▾</button>
                <div class="ai-library" id="ai-library">
                    <div class="ai-tactic" data-prompt="Ndërtim i lojës nga portieri: portieri e nis nga e poshtme, ja jep mbrojtësit, pasime të shkurtra në trekëndësha nëpër mesfushë, overload në krahun e majtë pastaj kalim i shpejtë djathtas, mesfushori hyn në zonë dhe shënon. 5 faza. Stil: Guardiola pozicional.">
                        <div class="ai-tactic-name">🔵 Barcelona Tiki-Taka</div>
                        <div class="ai-tactic-sub">Guardiola — Ndërtim nga poshtë, trekëndësha, kalim krahësh</div>
                    </div>
                    <div class="ai-tactic" data-prompt="Gegenpressing: sapo humbet topi, 3 lojtarë i hidhen menjëherë kundërshtarit, e rimarrin topin në mesfushë, tranzicion i shpejtë vertikal me 2 pasime, sulmuesi hyn 1vs1 me portier dhe shënon. 4 faza.">
                        <div class="ai-tactic-name">⚡ Liverpool Gegenpressing</div>
                        <div class="ai-tactic-sub">Klopp — Rimarrje e topit, tranzicion shpejt vertikal</div>
                    </div>
                    <div class="ai-tactic" data-prompt="Overload dhe kalim krahësh: ndërtim i qetë djathtas me mbipopullim, 4 lojtarë mbledhen djathtas dhe e tërheqin mbrojtjen, pastaj kalim i gjatë i shpejtë majtas ku krahu i majtë është totalisht i lirë, krosim dhe gol me kokë. 4 faza. Stil: Manchester City.">
                        <div class="ai-tactic-name">🔷 Man City — Overload & Switch</div>
                        <div class="ai-tactic-sub">Guardiola — Mbipopullim njëanshëm, kalim i shpejtë krahëve</div>
                    </div>
                    <div class="ai-tactic" data-prompt="Bllok i ulët dhe kundërsulm i shpejtë: mbrojtja me 6 lojtarë poshtë linjës 40m, kundërshtari sulmon, topin e fiton mbrojtësi qendror, pasim i gjatë i shpejtë te sulmuesi i shpejtë që ka dalë pas mbrojtjes kundërshtare, 1v1 me portier, gol. 3 faza. Stil: Atletico Madrid.">
                        <div class="ai-tactic-name">🔴 Atletico — Bllok & Kundërsulm</div>
                        <div class="ai-tactic-sub">Simeone — Bllok i ulët, pasim i gjatë, 1v1 me portier</div>
                    </div>
                    <div class="ai-tactic" data-prompt="Kundërsulm i shpejtë me krahë: topin e fiton mesfushori, pasim menjëherë te krahu i djathtë i shpejtë që ka dalë para mbrojtjes, vrapim 40m drejt zonës, krosim me të majtën, sulmuesi qendror shënon me kokë brenda zonës. 3 faza. Stil: Real Madrid tranzicion.">
                        <div class="ai-tactic-name">⭐ Real Madrid — Tranzicion me Krah</div>
                        <div class="ai-tactic-sub">Zidane — Krah i shpejtë, krosim, kokë brenda zonës</div>
                    </div>
                    <div class="ai-tactic" data-prompt="Goditje e lirë taktike: goditja e lirë nga 25m, 3 lojtarë bëjnë lëvizje mashtruese në zonë, dy lojtarë vrapin tek topin si t'ia gjuajnë, njëri kalon sipër topit, tjetri godet fort në cep të portës. 3 faza.">
                        <div class="ai-tactic-name">🎯 Goditje e Lirë Taktike</div>
                        <div class="ai-tactic-sub">Lëvizje mashtruese, goditje e fshehtë në cep</div>
                    </div>
                    <div class="ai-tactic" data-prompt="Këndi taktik: goditja nga këndi, 2 lojtarë bëjnë krosing të shkurtër, mesfushori godet nga buza e zonës, mbrojtësi kundërshtar i tërhequr nga lëvizjet, gol me goditje të fortë. 3 faza.">
                        <div class="ai-tactic-name">📐 Këndi Taktik</div>
                        <div class="ai-tactic-sub">Krosing i shkurtër, tërheqje mbrojtjeje, goditje</div>
                    </div>
                </div>
                <button class="ai-gen-btn" id="btn-ai-generate">✨ Gjenero Taktikën</button>
                <div class="ai-status" id="ai-status"></div>
                <div class="ai-result" id="ai-result"></div>
                <div style="height:1px;background:#0f3460;margin:10px 0;"></div>
                <button id="btn-analyze" style="width:100%;padding:7px;border-radius:6px;border:1px solid #534ab7;background:linear-gradient(135deg,#534ab718,#185fa518);color:#a78bfa;font-size:11px;font-weight:700;cursor:pointer;transition:opacity .15s;">
                    🔍 Analizo Skenën Aktuale
                </button>
                <div id="ai-analyze-status" style="font-size:10px;color:#718096;margin-top:5px;text-align:center;min-height:12px;"></div>
                @else
                {{-- Skenë ekzistuese: vetëm analiza --}}
                <div style="font-size:10px;font-weight:700;color:#a78bfa;letter-spacing:.06em;margin-bottom:10px;">ANALIZË TAKTIKE AI</div>
                <button id="btn-analyze" style="width:100%;padding:7px;border-radius:6px;border:1px solid #534ab7;background:linear-gradient(135deg,#534ab718,#185fa518);color:#a78bfa;font-size:11px;font-weight:700;cursor:pointer;transition:opacity .15s;">
                    🔍 Analizo Skenën Aktuale
                </button>
                @if($scene->ai_analysis)
                <button id="btn-show-analysis" style="width:100%;margin-top:5px;padding:6px;border-radius:6px;border:1px solid #1a9e5c55;background:#1a9e5c18;color:#6ee7b7;font-size:10px;font-weight:600;cursor:pointer;transition:opacity .15s;">
                    📊 {{ __('Shiko Analizën e Ruajtur') }}
                </button>
                @endif
                <div id="ai-analyze-status" style="font-size:10px;color:#718096;margin-top:5px;text-align:center;min-height:12px;"></div>
                @endif
            </div>
        </div>
        @if($scene)
        <button class="t-btn" id="btn-vuln-scan" title="{{ __('Skano dobësitë taktike') }}" style="background:linear-gradient(135deg,#e24b4a18,#f5a62318);border-color:#e24b4a55;color:#f5a623;flex-shrink:0;">🛡</button>
        @endif
        <div class="t-sep"></div>

        {{-- Save / Export / View / Fullscreen --}}
        <button class="t-btn primary" id="btn-save" title="{{ __('Ruaj (Ctrl+S)') }}" style="flex-shrink:0;">💾 {{ __('Ruaj') }}</button>
        <span id="save-status" style="font-size:10px;color:#1a9e5c;display:none;flex-shrink:0;">✓</span>
        <button class="t-btn" id="btn-export" title="{{ __('Eksporto') }}" style="flex-shrink:0;">⬇</button>
        @if($scene)
        <a href="{{ route('trainer.tactical.show', $scene) }}" id="btn-view" class="t-btn" title="{{ __('Shiko skenën') }}" style="text-decoration:none;flex-shrink:0;">👁</a>
        @else
        <a href="#" id="btn-view" class="t-btn" style="display:none;text-decoration:none;flex-shrink:0;" title="{{ __('Shiko skenën') }}">👁</a>
        @endif
        <button class="t-btn" id="btn-fullscreen" title="{{ __('Ekran i plotë') }}" style="flex-shrink:0;">⛶</button>
    </div>

    {{-- ══ MAIN ══ --}}
    <div class="tac-main">

        {{-- ── Left Tools ── --}}
        <div class="tac-tools">
            <div class="tool-group">KURSORIN</div>
            <button class="tool-btn active" data-tool="select" title="{{ __('Zgjidh / lëviz') }}">
                <span class="icon">↖</span>{{ __('Select') }}
            </button>

            <div class="tool-group">{{ __('LOJTARËT') }}</div>
            <button class="tool-btn" data-tool="player-red" title="{{ __('Lojtar (të kuqtë)') }}">
                <svg width="22" height="30" viewBox="-14 -24 28 42" xmlns="http://www.w3.org/2000/svg">
                    <path d="M -8 13 L -9 23 L -2 23 L -2 17 L 2 17 L 2 23 L 9 23 L 8 13 Z" fill="#8b1a1a" stroke="#c0392b" stroke-width="1"/>
                    <path d="M -6 -5 L -12 -1 L -13 8 L -9 9 L -6 13 L 6 13 L 9 9 L 13 8 L 12 -1 L 6 -5 Q 4 -7 2.5 -9 A 3 3 0 0 0 -2.5 -9 Q -4 -7 -6 -5 Z" fill="#e24b4a" stroke="#c0392b" stroke-width="1.5"/>
                    <circle cx="0" cy="-17" r="6" fill="#f0c8a0" stroke="#c8a070" stroke-width="1"/>
                </svg>
                {{ __('Shtëpi') }}
            </button>
            <button class="tool-btn" data-tool="player-blue" title="{{ __('Lojtar (kundërshtarët)') }}">
                <svg width="22" height="30" viewBox="-14 -24 28 42" xmlns="http://www.w3.org/2000/svg">
                    <path d="M -8 13 L -9 23 L -2 23 L -2 17 L 2 17 L 2 23 L 9 23 L 8 13 Z" fill="#0d3d7a" stroke="#0d3d7a" stroke-width="1"/>
                    <path d="M -6 -5 L -12 -1 L -13 8 L -9 9 L -6 13 L 6 13 L 9 9 L 13 8 L 12 -1 L 6 -5 Q 4 -7 2.5 -9 A 3 3 0 0 0 -2.5 -9 Q -4 -7 -6 -5 Z" fill="#185fa5" stroke="#0d3d7a" stroke-width="1.5"/>
                    <circle cx="0" cy="-17" r="6" fill="#f0c8a0" stroke="#c8a070" stroke-width="1"/>
                </svg>
                {{ __('Mysafir') }}
            </button>
            <button class="tool-btn" data-tool="player-yellow" title="{{ __('Portier') }}">
                <svg width="22" height="30" viewBox="-14 -24 28 42" xmlns="http://www.w3.org/2000/svg">
                    <path d="M -8 13 L -9 23 L -2 23 L -2 17 L 2 17 L 2 23 L 9 23 L 8 13 Z" fill="#5a3e00" stroke="#b7860b" stroke-width="1"/>
                    <path d="M -6 -5 L -12 -1 L -13 8 L -9 9 L -6 13 L 6 13 L 9 9 L 13 8 L 12 -1 L 6 -5 Q 4 -7 2.5 -9 A 3 3 0 0 0 -2.5 -9 Q -4 -7 -6 -5 Z" fill="#f5a623" stroke="#b7860b" stroke-width="1.5"/>
                    <circle cx="0" cy="-17" r="6" fill="#f0c8a0" stroke="#c8a070" stroke-width="1"/>
                </svg>
                {{ __('Portier') }}
            </button>

            <div class="tool-group">{{ __('VIZATIMI') }}</div>
            <button class="tool-btn" data-tool="arrow-solid" title="{{ __('Shigjetë e plotë') }}">
                <span class="icon">➡</span>{{ __('Lëvizje') }}
            </button>
            <button class="tool-btn" data-tool="arrow-dashed" title="{{ __('Shigjetë e ndërprerë') }}">
                <span class="icon">⤑</span>{{ __('Pasim') }}
            </button>
            <button class="tool-btn" data-tool="arrow-curved" title="{{ __('Shigjetë e lakuar') }}">
                <span class="icon">
                    <svg width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M 2 6 Q 11 14 20 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" fill="none"/>
                        <polyline points="17,4 20,6 17,9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    </svg>
                </span>{{ __('Kthesë ↓') }}
            </button>
            <button class="tool-btn" data-tool="arrow-curved-up" title="{{ __('Shigjetë e lakuar lart') }}">
                <span class="icon">
                    <svg width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M 2 10 Q 11 2 20 10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" fill="none"/>
                        <polyline points="17,7 20,10 17,13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    </svg>
                </span>{{ __('Kthesë ↑') }}
            </button>
            <button class="tool-btn" data-tool="zone-rect" title="{{ __('Zonë drejtkëndore') }}">
                <span class="icon">▭</span>{{ __('Zonë') }}
            </button>
            <button class="tool-btn" data-tool="zone-circle" title="{{ __('Zonë rrethore') }}">
                <span class="icon">⭕</span>{{ __('Rreth') }}
            </button>
            <button class="tool-btn" data-tool="text" title="{{ __('Tekst') }}">
                <span class="icon">T</span>{{ __('Tekst') }}
            </button>

            <div class="tool-group">{{ __('TAKTIKE') }}</div>
            <button class="tool-btn" data-tool="defense-line" title="{{ __('Linja e mbrojtjes — klik për të vendosur') }}">
                <span class="icon">⚊</span>{{ __('Mbrojtja') }}
            </button>
        </div>

        {{-- ── Canvas ── --}}
        <div class="tac-canvas-wrap" id="canvas-wrap">
            <canvas id="tactical-canvas"></canvas>

            {{-- Vulnerability Panel --}}
            <div class="vuln-panel" id="vuln-panel">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <span style="color:#e2e8f0;font-size:10px;font-weight:700;letter-spacing:.06em;">🛡 {{ __('DOBËSITË TAKTIKE') }}</span>
                    <button id="btn-vuln-close" style="border:none;background:transparent;color:#4a5568;font-size:12px;cursor:pointer;padding:2px 5px;border-radius:4px;" title="{{ __('Mbyll') }}">✕</button>
                </div>

                {{-- Setup state --}}
                <div id="vuln-setup">
                    <div style="font-size:10px;color:#718096;margin-bottom:5px;">{{ __('Lloji i skanimit') }}</div>
                    <select id="vuln-scan-type" style="width:100%;background:#0d1117;border:1px solid #0f3460;color:#a0aec0;font-size:11px;padding:5px 7px;border-radius:6px;outline:none;margin-bottom:9px;">
                        <option value="all">🔍 {{ __('Të gjitha dobësitë') }}</option>
                        <option value="gap">🔵 {{ __('Boshllëqet mbrojtëse') }}</option>
                        <option value="space_behind">⬆ {{ __('Hapësirat pas vijës') }}</option>
                        <option value="exposed_flank">↔ {{ __('Krahët e ekspozuar') }}</option>
                        <option value="pressing">🎯 {{ __('Zonat e presimit') }}</option>
                    </select>
                    <button id="btn-vuln-run" style="width:100%;padding:7px;border-radius:6px;border:none;background:linear-gradient(135deg,#e24b4a,#f5a623);color:#fff;font-size:11px;font-weight:700;cursor:pointer;">🛡 {{ __('Skanon Tani') }}</button>
                    @if($scene)
                    <div id="vuln-saved-indicator" style="display:none;margin-top:8px;font-size:10px;color:#1a9e5c;text-align:center;">✓ Ka skanim të ruajtur</div>
                    @endif
                </div>

                {{-- Results state --}}
                <div id="vuln-results" style="display:none;">
                    <div id="vuln-summary" style="color:#a0aec0;font-size:10px;line-height:1.5;margin-bottom:8px;border-bottom:1px solid #0f3460;padding-bottom:8px;"></div>
                    <div id="vuln-zones-list" style="margin-bottom:8px;"></div>
                    <div id="vuln-fix-status" style="font-size:10px;min-height:14px;margin-bottom:6px;"></div>
                    <div style="display:flex;gap:5px;">
                        @if($scene)
                        <button id="btn-vuln-save" style="flex:1;padding:5px 8px;border-radius:5px;border:1px solid #1a9e5c55;background:#1a9e5c18;color:#6ee7b7;font-size:10px;font-weight:700;cursor:pointer;">💾 {{ __('Ruaj') }}</button>
                        @endif
                        <button id="btn-vuln-fix" style="flex:1;padding:5px 8px;border-radius:5px;border:1px solid #534ab755;background:#534ab718;color:#a78bfa;font-size:10px;font-weight:700;cursor:pointer;">🔧 Permisoje</button>
                        <button id="btn-vuln-rescan" style="padding:5px 8px;border-radius:5px;border:1px solid #0f3460;background:transparent;color:#718096;font-size:10px;cursor:pointer;" title="{{ __('Skanon sërish') }}">↺</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Properties ── --}}
        <div class="tac-props" id="props-panel">
            <div class="prop-title">{{ __('VETITË') }}</div>

            <div id="prop-no-sel" style="font-size:11px;color:#4a5568;text-align:center;margin-top:20px">
                {{ __('Zgjidh një objekt') }}
            </div>

            <div id="prop-selected" style="display:none">
                <div class="prop-row" id="prop-number-row" style="display:none">
                    <div class="prop-label">{{ __('Numri') }}</div>
                    <input type="number" class="prop-input" id="prop-number" min="1" max="99" value="1">
                </div>
                <div class="prop-row" id="prop-jersey-color-row" style="display:none">
                    <div class="prop-label">{{ __('Fanellja') }}</div>
                    <div class="color-palette" id="prop-jersey-palette"></div>
                    <input type="color" id="prop-jersey-color" style="display:none">
                </div>
                <div class="prop-row" id="prop-shorts-color-row" style="display:none">
                    <div class="prop-label">{{ __('Pantallona') }}</div>
                    <div class="color-palette" id="prop-shorts-palette"></div>
                    <input type="color" id="prop-shorts-color" style="display:none">
                </div>
                <div class="prop-row" id="prop-color-row">
                    <div class="prop-label">{{ __('Ngjyra') }}</div>
                    <div class="color-row" id="color-swatches">
                        <div class="color-swatch" data-color="#e24b4a" style="background:#e24b4a"></div>
                        <div class="color-swatch" data-color="#185fa5" style="background:#185fa5"></div>
                        <div class="color-swatch" data-color="#1a9e5c" style="background:#1a9e5c"></div>
                        <div class="color-swatch" data-color="#f5a623" style="background:#f5a623"></div>
                        <div class="color-swatch" data-color="#ffffff" style="background:#ffffff"></div>
                        <div class="color-swatch" data-color="#000000" style="background:#000000"></div>
                        <div class="color-swatch" data-color="#9b59b6" style="background:#9b59b6"></div>
                        <div class="color-swatch" data-color="#00bcd4" style="background:#00bcd4"></div>
                    </div>
                </div>
                <div class="prop-row" id="prop-opacity-row">
                    <div class="prop-label">{{ __('Transparenca') }}</div>
                    <input type="range" class="prop-input" id="prop-opacity" min="10" max="100" value="100" style="padding:0">
                </div>
                <div class="prop-row" id="prop-size-row">
                    <div class="prop-label" style="display:flex;justify-content:space-between;align-items:center">
                        <span>{{ __('Madhësia') }}</span>
                        <span id="prop-size-val" style="font-size:10px;font-weight:600;color:#1a9e5c;background:#1a9e5c18;padding:1px 5px;border-radius:3px">100%</span>
                    </div>
                    <input type="range" class="prop-input" id="prop-size" min="50" max="200" value="100" style="padding:0">
                </div>
                <div class="prop-row" id="prop-stroke-row">
                    <div class="prop-label">{{ __('Trashësia vijës') }}</div>
                    <input type="range" class="prop-input" id="prop-stroke" min="1" max="8" value="2" style="padding:0">
                </div>
                <div class="prop-row" style="margin-top:16px">
                    <button id="btn-del-sel" style="width:100%;padding:6px;background:#e24b4a20;border:1px solid #e24b4a;color:#e24b4a;border-radius:6px;font-size:11px;cursor:pointer">
                        🗑 {{ __('Fshi objektin') }}
                    </button>
                </div>
                <div class="prop-row">
                    <button id="btn-duplicate" style="width:100%;padding:6px;background:#185fa520;border:1px solid #185fa5;color:#185fa5;border-radius:6px;font-size:11px;cursor:pointer;margin-top:4px">
                        ⧉ {{ __('Dyfisho') }}
                    </button>
                </div>
            </div>

            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #0f3460;">
                <div class="prop-label">{{ __('Skena') }}</div>
                <textarea id="scene-desc" rows="3" class="prop-input" placeholder="{{ __('Përshkrim i skenës...') }}"
                          style="resize:none;font-size:10px">{{ $scene?->description ?? '' }}</textarea>
            </div>
        </div>
    </div>

    {{-- ══ TIMELINE ══ --}}
    <div class="tac-timeline" id="timeline">
        <div id="kf-list" style="display:flex;align-items:center;gap:8px"></div>
        <button class="kf-add" id="btn-add-kf" title="{{ __('Shto hap të ri') }}">+</button>
        <div class="t-sep"></div>
        <div class="kf-duration">
            <div class="prop-label" style="color:#4a5568">ms/hap</div>
            <input type="number" class="kf-dur-input" id="kf-duration" value="800" min="200" max="5000" step="100">
        </div>
    </div>

{{-- Name Scene Modal --}}
<div class="export-modal" id="name-scene-modal" onclick="if(event.target===this)this.style.display='none'">
    <div class="export-box">
        <h3>💾 {{ __('Emërto Skenën') }}</h3>
        <p style="font-size:11px;color:#718096;margin:-6px 0 14px;">{{ __('Jepi një emër skenës para se ta ruash.') }}</p>
        <div style="margin-bottom:14px;">
            <label style="font-size:11px;color:#a0aec0;display:block;margin-bottom:4px;">{{ __('Emri i skenës') }}</label>
            <input id="scene-name-input" type="text" maxlength="100" placeholder="{{ __('p.sh. Kundërsulm me krahë të djathtë') }}"
                   style="width:100%;padding:8px 10px;border-radius:6px;border:1px solid #0f3460;background:#0d1b2e;color:#e2e8f0;font-size:13px;outline:none;box-sizing:border-box;">
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button onclick="document.getElementById('name-scene-modal').style.display='none'"
                    style="padding:7px 14px;border-radius:6px;border:1px solid #0f3460;background:transparent;color:#a0aec0;font-size:12px;cursor:pointer;">
                {{ __('Anulo') }}
            </button>
            <button id="btn-name-scene-confirm"
                    style="padding:7px 14px;border-radius:6px;border:none;background:#1a9e5c;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                {{ __('Ruaj') }}
            </button>
        </div>
    </div>
</div>

{{-- Analyze Scene Modal --}}
<div class="export-modal" id="analyze-modal" onclick="if(event.target===this)this.style.display='none'">
    <div class="export-box" style="width:420px;max-height:80vh;overflow-y:auto;">
        <h3 style="color:#a78bfa;">🔍 {{ __('Analizë Taktike AI') }}</h3>
        <div id="analyze-loading" style="text-align:center;padding:20px;color:#718096;font-size:13px;">
            ⏳ {{ __('Duke analizuar skenën...') }}
        </div>
        <div id="analyze-result" style="display:none;">
            <div id="analyze-overall" style="background:#1a1a2e;border-radius:8px;padding:12px;margin-bottom:12px;font-size:12px;color:#e2e8f0;line-height:1.6;"></div>
            <div id="analyze-issues" style="margin-bottom:12px;"></div>
            <div id="analyze-positives" style="margin-bottom:12px;"></div>
            <div id="analyze-suggestions"></div>
        </div>
        <div id="analyze-error" style="display:none;color:#e24b4a;font-size:12px;padding:8px;"></div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;">
            <button id="btn-delete-analysis"
                    style="padding:7px 14px;border-radius:6px;border:1px solid #e24b4a55;background:#e24b4a18;color:#e24b4a;font-size:11px;cursor:pointer;display:none;">
                🗑 {{ __('Fshi Analizën') }}
            </button>
            <button onclick="document.getElementById('analyze-modal').style.display='none'"
                    style="padding:7px 16px;border-radius:6px;border:1px solid #0f3460;background:transparent;color:#a0aec0;font-size:12px;cursor:pointer;margin-left:auto;">
                {{ __('Mbyll') }}
            </button>
        </div>
    </div>
</div>

{{-- Export Modal --}}
<div class="export-modal" id="export-modal" onclick="if(event.target===this)this.style.display='none'">
    <div class="export-box">
        <h3>⬇ {{ __('Eksporto skenën') }}</h3>
        <div class="export-opt">
            <label><input type="radio" name="exp" value="gif" checked> 🎞 {{ __('GIF Animacion') }}</label>
            <label><input type="radio" name="exp" value="video"> 🎬 {{ __('Video (WebM)') }}</label>
            <label><input type="radio" name="exp" value="png"> 🖼 {{ __('PNG (korniza aktuale)') }}</label>
        </div>
        <div class="prog-wrap" id="exp-progress">
            <div class="prog-bar"><div class="prog-fill" id="prog-fill"></div></div>
            <div class="prog-label" id="prog-label">{{ __('Duke eksportuar...') }}</div>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px">
            <button onclick="document.getElementById('export-modal').style.display='none'"
                    class="t-btn">{{ __('Anulo') }}</button>
            <button id="btn-do-export" class="t-btn primary">{{ __('Eksporto') }}</button>
        </div>
    </div>
</div>

{{-- Modal: largim pa ruajtur --}}
<div id="modal-unsaved" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:99999;align-items:center;justify-content:center;">
    <div style="background:#1e2a3a;border:1px solid #0f3460;border-radius:12px;padding:28px 32px;max-width:400px;width:90%;text-align:center;box-shadow:0 8px 40px rgba(0,0,0,.5);">
        <div style="font-size:28px;margin-bottom:12px;">⚠️</div>
        <h3 style="color:#e2e8f0;font-size:16px;margin:0 0 8px">{{ __('Ndryshime të paruajtura') }}</h3>
        <p style="color:#718096;font-size:13px;margin:0 0 24px;line-height:1.5">{{ __('Keni ndryshime që nuk janë ruajtur.') }}<br>{{ __('Dëshironi të largoheni pa i ruajtur?') }}</p>
        <div style="display:flex;gap:10px;justify-content:center;">
            <button id="modal-stay" style="padding:8px 20px;border-radius:7px;border:1px solid #4a5568;background:transparent;color:#a0aec0;font-size:13px;cursor:pointer;">{{ __('Mbetem këtu') }}</button>
            <button id="modal-leave" style="padding:8px 20px;border-radius:7px;border:none;background:#e24b4a;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">{{ __('Largohem pa ruajtur') }}</button>
        </div>
    </div>
</div>
</div>{{-- /tac-editor --}}

@endsection

@push('scripts')
{{-- Libraries --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gif.js/0.2.0/gif.js"></script>

<script>
/* ════════════════════════════════════════════════════════════════
   TACTICAL BOARD EDITOR  —  GoalHub
   ════════════════════════════════════════════════════════════════ */

// ── Config ────────────────────────────────────────────────────
let CANVAS_W = 800;
let CANVAS_H = 560;
const SCENE_ID   = @json($scene?->id);
const SAVE_URL   = SCENE_ID ? '/trainer/tactical/' + SCENE_ID : '/trainer/tactical';
const CSRF       = document.querySelector('meta[name="csrf-token"]').content;
const SAVED_VULN = @json($scene?->vulnerability_scan ? json_decode($scene->vulnerability_scan, true) : null);

// ── State ─────────────────────────────────────────────────────
let canvas;
let currentTool   = 'select';
let currentKF     = 0;
let keyframes     = [];
let isPlaying     = false;
let isLooping     = false;
let playerCounter = { red: 1, blue: 1, yellow: 1 };
let undoStack  = [];
let redoStack  = [];
let _lastState = null;
let activeObj     = null;
let hasUnsavedChanges = false;

// Vulnerability scan state
let currentVulnZones   = [];
let currentVulnSummary = '';

// Free bezier path handles
let fpHandles = [];

// Arrow drawing state
let isDrawing     = false;
let drawStart     = null;
let previewObj    = null;
let arrowColor    = '#ffffff';


// ── Init ─────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // Move modal to body so it's always above fullscreen overlay (root stacking context)
        initCanvas();
    drawPitchHorizontal();
    initKeyframes();
    bindToolbar();
    bindTools();
    bindTimeline();
    bindProperties();
    bindExport();
    loadScene();

    // Rihap fullscreen nëse ishte aktiv para navigimit
    if (localStorage.getItem('tac_fullscreen')) {
        localStorage.removeItem('tac_fullscreen');
        _enterLayoutFullscreen();
        document.documentElement.style.visibility = '';
    }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    document.addEventListener('fullscreenchange', () => {
        setTimeout(resizeCanvas, 50);
        const btn = document.getElementById('btn-fullscreen');
        btn.textContent = document.fullscreenElement ? '✕' : '⛶';
        btn.title = document.fullscreenElement ? 'Dil nga ekrani i plotë (ESC)' : 'Ekran i plotë';
        if (document.fullscreenElement) {
            localStorage.setItem('tac_fullscreen', '1');
        } else {
            localStorage.removeItem('tac_fullscreen');
        }
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            const el = document.getElementById('tac-editor');
            if (el._cssFs) toggleFullscreen();
        }
    });
    // Modal për largim pa ruajtur — kap të gjitha lidhjet e navigimit
    const modalUnsaved = document.getElementById('modal-unsaved');
    let pendingNavUrl  = null;
    let _modalWasFs    = false;

    function _showUnsavedModal() {
        const el = document.getElementById('tac-editor');
        _modalWasFs = false;
        if (document.fullscreenElement) {
            _modalWasFs = true;
            document.exitFullscreen().then(() => { modalUnsaved.style.display = 'flex'; });
        } else if (el._cssFs) {
            _modalWasFs = true;
            _exitLayoutFullscreen();
            modalUnsaved.style.display = 'flex';
        } else {
            modalUnsaved.style.display = 'flex';
        }
    }

    document.addEventListener('click', e => {
        if (!hasUnsavedChanges) return;
        const link = e.target.closest('a[href]');
        if (!link) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript')) return;
        e.preventDefault();
        pendingNavUrl = link.href;
        _showUnsavedModal();
    });
    document.getElementById('modal-stay').addEventListener('click', () => {
        modalUnsaved.style.display = 'none';
        pendingNavUrl = null;
        if (_modalWasFs) { _modalWasFs = false; _enterLayoutFullscreen(); }
    });
    document.getElementById('modal-leave').addEventListener('click', () => {
        if (pendingNavUrl) window.location.href = pendingNavUrl;
    });

    // Fallback për mbyllje/reload të faqes (browser default — nuk mund të personalizohet)
    window.addEventListener('beforeunload', e => {
        if (hasUnsavedChanges) { e.preventDefault(); e.returnValue = ''; }
    });
});

// ── Canvas Init ───────────────────────────────────────────────
function initCanvas() {
    canvas = new fabric.Canvas('tactical-canvas', {
        width:  CANVAS_W,
        height: CANVAS_H,
        selection: true,
        preserveObjectStacking: true,
    });

    canvas.on('mouse:down',   onMouseDown);
    canvas.on('mouse:move',   onMouseMove);
    canvas.on('mouse:up',     onMouseUp);
    canvas.on('object:modified', onObjectModified);
    canvas.on('selection:created',  onSelectionChange);
    canvas.on('selection:updated',  onSelectionChange);
    canvas.on('selection:cleared',  onSelectionCleared);

    canvas.on('object:moving', e => {
        if (!e.target._isHandle) return;
        const path = canvas.getObjects().find(o => o._kfId === e.target._pathKfId && o._type === 'freepath');
        if (!path) return;
        if (e.target._handleNum === 1) {
            path._absCp1x = e.target.left; path._absCp1y = e.target.top;
        } else {
            path._absCp2x = e.target.left; path._absCp2y = e.target.top;
        }
        rebuildFreePath(path._kfId);
        updateHandleGuides();
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', e => {
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
        if (e.key === 'Delete' || e.key === 'Backspace') deleteSelected();
        if (e.key === 'z' && (e.ctrlKey || e.metaKey) && !e.shiftKey) undo();
        if ((e.key === 'y' && (e.ctrlKey || e.metaKey)) || (e.key === 'z' && (e.ctrlKey || e.metaKey) && e.shiftKey)) redo();
        if (e.key === 'Escape') setTool('select');
        if (e.key === ' ') { e.preventDefault(); togglePlay(); }
    });
}

// ── Resize + Viewport ────────────────────────────────────────
let baseScale       = 1; // shkalla kur NUK jemi fullscreen
let objCounterScale = 1; // = baseScale/s_fullscreen (kundër-shkallëzon objektet)

function resizeCanvas() {
    const wrap = document.getElementById('canvas-wrap');
    const maxW = wrap.clientWidth  - 20;
    const maxH = wrap.clientHeight - 20;
    const s    = Math.min(maxW / CANVAS_W, maxH / CANVAS_H);

    const prevObjCounterScale = objCounterScale;

    if (!document.fullscreenElement) {
        baseScale       = s;
        objCounterScale = 1;
    } else {
        objCounterScale = baseScale / s; // objektet zvogëlohen në canvas → madhësia pixel mbetet e njëjtë
    }

    canvas.setWidth(CANVAS_W * s);
    canvas.setHeight(CANVAS_H * s);
    canvas.setZoom(s);

    const f = objCounterScale / prevObjCounterScale;
    if (Math.abs(f - 1) > 0.001) {
        canvas.getObjects().forEach(obj => {
            if (!obj._isPitch) {
                obj.set({ scaleX: (obj.scaleX||1) * f, scaleY: (obj.scaleY||1) * f });
                obj.setCoords();
            }
        });
        canvas.renderAll();
    }
}

// ── Draw Pitch (portrait / vertical) ─────────────────────────
function drawPitch() {
    const W = CANVAS_W, H = CANVAS_H;
    const opts = { selectable:false, evented:false, _isPitch:true };
    const pad = 25;
    const cx = W / 2, cy = H / 2;

    // Background
    canvas.add(new fabric.Rect({ ...opts, left:0, top:0, width:W, height:H, fill:'#2d7a3a' }));

    // Horizontal grass stripes
    const stripes = 12;
    for (let i = 0; i < stripes; i++) {
        const y = pad + i * ((H - pad*2) / stripes);
        const sh = (H - pad*2) / stripes;
        if (i % 2 === 0) canvas.add(new fabric.Rect({ ...opts, left:pad, top:y, width:W-pad*2, height:sh, fill:'rgba(0,0,0,.06)' }));
    }

    // Helpers
    const R   = (l,t,w,h) => new fabric.Rect({ ...opts, left:l, top:t, width:w, height:h, fill:'transparent', stroke:'rgba(255,255,255,.9)', strokeWidth:2 });
    const C   = (l,t,r)   => new fabric.Circle({ ...opts, left:l, top:t, radius:r, fill:'transparent', stroke:'rgba(255,255,255,.9)', strokeWidth:2 });
    const Dot = (l,t)     => new fabric.Circle({ ...opts, left:l-3, top:t-3, radius:3, fill:'rgba(255,255,255,.9)' });
    const P   = (d,sw,op) => new fabric.Path(d, { ...opts, fill:'transparent', stroke:`rgba(255,255,255,${op||.9})`, strokeWidth:sw||2 });

    // Boundary
    canvas.add(R(pad, pad, W-pad*2, H-pad*2));
    // Center line
    canvas.add(new fabric.Line([pad, cy, W-pad, cy], { ...opts, stroke:'rgba(255,255,255,.9)', strokeWidth:2 }));
    // Center circle
    canvas.add(C(cx-55, cy-55, 55));
    canvas.add(Dot(cx, cy));

    // Penalty areas (top & bottom)
    const penW = 300, penH = 110;
    const penX = cx - penW/2;
    canvas.add(R(penX, pad, penW, penH));                   // top
    canvas.add(R(penX, H-pad-penH, penW, penH));            // bottom

    // Goal areas
    const gaW = 140, gaH = 38;
    const gaX = cx - gaW/2;
    canvas.add(R(gaX, pad, gaW, gaH));                      // top
    canvas.add(R(gaX, H-pad-gaH, gaW, gaH));                // bottom

    // Goals
    const goalW = 60, goalD = 18;
    const goalX = cx - goalW/2;
    canvas.add(new fabric.Rect({ ...opts, left:goalX, top:pad-goalD, width:goalW, height:goalD, fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.9)', strokeWidth:2 }));
    canvas.add(new fabric.Rect({ ...opts, left:goalX, top:H-pad, width:goalW, height:goalD, fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.9)', strokeWidth:2 }));

    // Penalty spots
    const spotD = 74;
    canvas.add(Dot(cx, pad+spotD));
    canvas.add(Dot(cx, H-pad-spotD));

    // Penalty arcs (only outside penalty area)
    const arcR = 55;
    const topSpotY = pad + spotD;
    const botSpotY = H - pad - spotD;
    const penBottomY = pad + penH;
    const penTopY    = H - pad - penH;
    // chord half-width at penalty area boundary
    const distT = penBottomY - topSpotY;
    const distB = botSpotY   - penTopY;
    const hwT = Math.round(Math.sqrt(Math.max(0, arcR*arcR - distT*distT)));
    const hwB = Math.round(Math.sqrt(Math.max(0, arcR*arcR - distB*distB)));
    if (hwT > 0) canvas.add(P(`M ${cx-hwT} ${penBottomY} A ${arcR} ${arcR} 0 0 0 ${cx+hwT} ${penBottomY}`, 2, .8));
    if (hwB > 0) canvas.add(P(`M ${cx-hwB} ${penTopY} A ${arcR} ${arcR} 0 0 1 ${cx+hwB} ${penTopY}`, 2, .8));

    // Corner arcs
    const corners = [[pad,pad,0,90],[W-pad,pad,90,180],[pad,H-pad,270,360],[W-pad,H-pad,180,270]];
    corners.forEach(([x,y,a1,a2]) => {
        canvas.add(new fabric.Circle({ ...opts, left:x-10, top:y-10, radius:10, fill:'transparent', stroke:'rgba(255,255,255,.7)', strokeWidth:2 }));
    });

    canvas.renderAll();
}

// ── Draw Pitch Horizontal (TV view — goals left & right) ──────
// Scale: inner area 750×510 px = 105×68 m (FIFA standard)
function drawPitchHorizontal() {
    const W = CANVAS_W, H = CANVAS_H;
    const opts = { selectable:false, evented:false, _isPitch:true };
    const pad = 25, cx = W/2, cy = H/2;

    const sx = (W - pad*2) / 105;  // 7.143 px/m — horizontal
    const sy = (H - pad*2) / 68;   // 7.500 px/m — vertical

    const line = (x1,y1,x2,y2) => new fabric.Line([x1,y1,x2,y2], {...opts, stroke:'rgba(255,255,255,.9)', strokeWidth:2});
    const rect = (l,t,w,h)      => new fabric.Rect({...opts, left:l, top:t, width:w, height:h, fill:'transparent', stroke:'rgba(255,255,255,.9)', strokeWidth:2});
    const dot  = (x,y,r=3)      => new fabric.Circle({...opts, left:x-r, top:y-r, radius:r, fill:'rgba(255,255,255,.9)'});
    const arc  = (d)             => new fabric.Path(d, {...opts, fill:'transparent', stroke:'rgba(255,255,255,.85)', strokeWidth:2});

    // Background
    canvas.add(new fabric.Rect({...opts, left:0, top:0, width:W, height:H, fill:'#2d7a3a'}));
    for (let i = 0; i < 12; i++) {
        const x = pad + i*((W-pad*2)/12), sw = (W-pad*2)/12;
        if (i%2===0) canvas.add(new fabric.Rect({...opts, left:x, top:pad, width:sw, height:H-pad*2, fill:'rgba(0,0,0,.06)'}));
    }

    // Boundary + center line
    canvas.add(rect(pad, pad, W-pad*2, H-pad*2));
    canvas.add(line(cx, pad, cx, H-pad));

    // Center circle — ellipse proporcionale + dot qendror
    const ccRx = 9.15*sx, ccRy = 9.15*sy;
    canvas.add(new fabric.Ellipse({...opts, left:cx-ccRx, top:cy-ccRy, rx:ccRx, ry:ccRy, fill:'transparent', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));
    canvas.add(dot(cx, cy));

    // Penalty areas — 16.5m deep × 40.32m wide
    const penD = 16.5*sx, penHH = 20.16*sy;
    canvas.add(rect(pad,           cy-penHH, penD,  penHH*2));
    canvas.add(rect(W-pad-penD,    cy-penHH, penD,  penHH*2));

    // Goal areas — 5.5m deep × 18.32m wide
    const gaD = 5.5*sx, gaHH = 9.16*sy;
    canvas.add(rect(pad,           cy-gaHH,  gaD,   gaHH*2));
    canvas.add(rect(W-pad-gaD,     cy-gaHH,  gaD,   gaHH*2));

    // Penalty spots — 11m from goal line
    const sX = 11*sx;
    canvas.add(dot(pad+sX, cy));
    canvas.add(dot(W-pad-sX, cy));

    // Penalty arcs — 9.15m radius, vetëm pjesa jashtë zonës 16m
    const aRx = 9.15*sx, aRy = 9.15*sy;
    const dh  = penD - sX;
    const aHY = aRy * Math.sqrt(Math.max(0, 1 - (dh/aRx)**2));
    if (aHY > 0) {
        const lE = pad+penD, rE = W-pad-penD;
        canvas.add(arc(`M ${lE} ${cy-aHY} A ${aRx} ${aRy} 0 0 1 ${lE} ${cy+aHY}`));
        canvas.add(arc(`M ${rE} ${cy-aHY} A ${aRx} ${aRy} 0 0 0 ${rE} ${cy+aHY}`));
    }

    // Goals — 7.32m wide (gjysmë: 3.66m), ~2.44m thellësi vizuale
    const gHH = 3.66*sy, gD = 2.44*sx;
    canvas.add(new fabric.Rect({...opts, left:pad-gD, top:cy-gHH, width:gD, height:gHH*2, fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));
    canvas.add(new fabric.Rect({...opts, left:W-pad,  top:cy-gHH, width:gD, height:gHH*2, fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));

    // Corner arcs — 1m radius
    const crx = 1*sx, cry = 1*sy;
    canvas.add(arc(`M ${pad+crx} ${pad} A ${crx} ${cry} 0 0 1 ${pad} ${pad+cry}`));           // majtas-lart  sweep=1
    canvas.add(arc(`M ${W-pad-crx} ${pad} A ${crx} ${cry} 0 0 0 ${W-pad} ${pad+cry}`));       // djathtas-lart sweep=0
    canvas.add(arc(`M ${pad} ${H-pad-cry} A ${crx} ${cry} 0 0 1 ${pad+crx} ${H-pad}`));       // majtas-poshtë sweep=1
    canvas.add(arc(`M ${W-pad} ${H-pad-cry} A ${crx} ${cry} 0 0 0 ${W-pad-crx} ${H-pad}`));  // djathtas-poshtë sweep=0

    canvas.renderAll();
}

// ── Player silhouette: head + jersey (arms low) + shorts + number ──
function playerShapeObjects(team, num, jerseyColor, shortsColor) {
    const defJersey  = { red:'#e24b4a', blue:'#185fa5', yellow:'#f5a623' };
    const defShorts  = { red:'#8b1a1a', blue:'#0d3d7a', yellow:'#5a3e00' };
    const jerseyStroke = { red:'#c0392b', blue:'#0d3d7a', yellow:'#b7860b' };
    const jerseyFill = jerseyColor || defJersey[team];
    const shortsFill = shortsColor || defShorts[team];

    // Jersey: slim fit — narrow at shoulder, tapers to waist, arms hang low
    const jerseyD = 'M -6 -5 L -12 -1 L -13 8 L -9 9 L -6 13 L 6 13 L 9 9 L 13 8 L 12 -1 L 6 -5 Q 4 -7 2.5 -9 A 3 3 0 0 0 -2.5 -9 Q -4 -7 -6 -5 Z';

    // Shorts: proportional to slim jersey, gap separating two legs
    const shortsD = 'M -8 13 L -9 23 L -2 23 L -2 17 L 2 17 L 2 23 L 9 23 L 8 13 Z';

    const shorts = new fabric.Path(shortsD, {
        fill: shortsFill, stroke: jerseyStroke[team], strokeWidth: 1,
        originX: 'center', originY: 'center', left: 0, top: 18,
    });
    const jersey = new fabric.Path(jerseyD, {
        fill: jerseyFill, stroke: jerseyStroke[team], strokeWidth: 1.5,
        originX: 'center', originY: 'center', left: 0, top: 0,
    });
    const head = new fabric.Circle({
        radius: 6, fill: '#f0c8a0', stroke: '#c8a070', strokeWidth: 1,
        originX: 'center', originY: 'center', left: 0, top: -17,
    });
    const numStr   = String(num);
    const fontSize = numStr.length === 1 ? 14 : 10;
    const text = new fabric.Text(numStr, {
        fontSize, fontWeight: 'bold', fill: '#fff', fontFamily: 'Arial',
        originX: 'center', originY: 'center', left: 0, top: 3,
    });
    return [shorts, jersey, head, text];
}

// ── Place player with specific jersey number (for init) ───────
function placePlayer(team, num, x, y, playerName) {
    const c      = loadPlayerColors(team, num);
    const shapes = playerShapeObjects(team, num, c.jersey, c.shorts);

    if (playerName) {
        const lastName = playerName.split(' ').pop();
        shapes.push(new fabric.Text(lastName, {
            fontSize: 8, fontWeight: '600', fill: '#fff',
            fontFamily: 'Arial', originX: 'center', originY: 'center',
            left: 0, top: 34,
            shadow: new fabric.Shadow({ color: 'rgba(0,0,0,.8)', blur: 3 }),
        }));
    }

    const group = new fabric.Group(shapes, {
        left: x, top: y, originX:'center', originY:'center',
        scaleX: objCounterScale, scaleY: objCounterScale,
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'player', _team:team, _num:num,
        _jerseyColor: c.jersey, _shortsColor: c.shorts,
        lockScalingX:true, lockScalingY:true,
    });
    canvas.add(group);
    addToAllKeyframes(group);
    return group;
}

// ── Unique ID ─────────────────────────────────────────────────
let _idCnt = 0;
function uid() { return 'o' + (++_idCnt) + '_' + Date.now(); }

// ── Object Creation ───────────────────────────────────────────
function addPlayer(team, cx, cy) {
    const num = playerCounter[team]++;
    if (num > 11) { playerCounter[team] = 2; }

    const c = loadPlayerColors(team, num);

    const group = new fabric.Group(playerShapeObjects(team, num, c.jersey, c.shorts), {
        left: cx, top: cy, originX:'center', originY:'center',
        scaleX: objCounterScale, scaleY: objCounterScale,
        hasControls: true, hasBorders: true,
        cornerSize: 7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'player', _team:team, _num:num,
        _jerseyColor: c.jersey, _shortsColor: c.shorts,
        lockScalingX:true, lockScalingY:true,
    });

    pushToUndo();
    canvas.add(group);
    applyToolInteractivity(group);
    commitChange();
    captureKF();
    addToAllKeyframes(group);
    canvas.renderAll();
    return group;
}

function addBall(cx, cy) {
    const outer = new fabric.Circle({
        radius: 9, fill: '#f5f5f5', stroke: '#2a2a2a', strokeWidth: 1.5,
        originX: 'center', originY: 'center',
    });
    // Center pentagon (pointing up) at radius 3.4
    const pentagon = new fabric.Path('M 0 -3.4 L 3.2 -1.1 L 2 2.7 L -2 2.7 L -3.2 -1.1 Z', {
        fill: '#2a2a2a', originX: 'center', originY: 'center',
    });
    // 5 side patches at radius 6 — angles 270°,342°,54°,126°,198°
    const mk = (l, t) => new fabric.Circle({ radius:1.6, fill:'#2a2a2a', originX:'center', originY:'center', left:l, top:t });
    const p1 = mk(  0,   -6);
    const p2 = mk(5.7, -1.9);
    const p3 = mk(3.5,  4.9);
    const p4 = mk(-3.5, 4.9);
    const p5 = mk(-5.7,-1.9);

    const group = new fabric.Group([outer, p1, p2, p3, p4, p5, pentagon], {
        left: cx, top: cy, originX:'center', originY:'center',
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'ball',
    });
    pushToUndo();
    canvas.add(group);
    canvas.setActiveObject(group);
    commitChange();
    captureKF();
    addToAllKeyframes(group);
    canvas.renderAll();
    return group;
}

function addCone(cx, cy) {
    const tri = new fabric.Triangle({ width:26, height:30, fill:'#f5a623', stroke:'#c75c00', strokeWidth:1.5, originX:'center', originY:'center' });
    const group = new fabric.Group([tri], {
        left: cx, top: cy, originX:'center', originY:'center',
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'cone',
    });
    pushToUndo();
    canvas.add(group);
    canvas.setActiveObject(group);
    commitChange();
    captureKF();
    addToAllKeyframes(group);
    canvas.renderAll();
    return group;
}

function addGoalPost(cx, cy) {
    const rect = new fabric.Rect({ width:70, height:14, fill:'rgba(255,255,255,.15)', stroke:'white', strokeWidth:2.5, originX:'center', originY:'center' });
    const group = new fabric.Group([rect], {
        left: cx, top: cy, originX:'center', originY:'center',
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'goal',
    });
    pushToUndo();
    canvas.add(group);
    canvas.setActiveObject(group);
    commitChange();
    captureKF();
    addToAllKeyframes(group);
    canvas.renderAll();
    return group;
}

function addArrow(x1, y1, x2, y2, style) {
    const color  = arrowColor;
    const dashed = style === 'dashed';
    const angle  = Math.atan2(y2-y1, x2-x1);
    const len    = Math.sqrt((x2-x1)**2 + (y2-y1)**2);
    if (len < 10) return;

    const sw = 2.5;
    const line = new fabric.Line([x1, y1, x2 - Math.cos(angle)*12, y2 - Math.sin(angle)*12], {
        stroke:color, strokeWidth:sw, strokeDashArray: dashed ? [10,7] : [],
        originX:'left', originY:'top',
    });
    const head = new fabric.Triangle({
        width:14, height:16, fill:color,
        left: x2, top: y2,
        angle: (angle * 180/Math.PI) + 90,
        originX:'center', originY:'center',
    });
    const group = new fabric.Group([line, head], {
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        perPixelTargetFind:true,
        _kfId: uid(), _type:'arrow', _style:style, _color:color,
    });
    pushToUndo();
    canvas.add(group);
    applyToolInteractivity(group);
    commitChange();
    captureKF();
    addToOtherKeyframesHidden(group);
    canvas.renderAll();
    return group;
}

function addArrowRaw(x1, y1, x2, y2, style) {
    const color  = arrowColor;
    const dashed = style === 'dashed';
    const angle  = Math.atan2(y2-y1, x2-x1);
    const len    = Math.sqrt((x2-x1)**2 + (y2-y1)**2);
    if (len < 10) return null;
    const sw = 2.5;
    const line = new fabric.Line([x1, y1, x2 - Math.cos(angle)*12, y2 - Math.sin(angle)*12], {
        stroke:color, strokeWidth:sw, strokeDashArray: dashed ? [10,7] : [],
        originX:'left', originY:'top',
    });
    const head = new fabric.Triangle({
        width:14, height:16, fill:color,
        left: x2, top: y2,
        angle: (angle * 180/Math.PI) + 90,
        originX:'center', originY:'center',
    });
    const group = new fabric.Group([line, head], {
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        perPixelTargetFind:true,
        _kfId: uid(), _type:'arrow', _style:style, _color:color,
    });
    canvas.add(group);
    addToAllKeyframes(group);
    return group;
}

function placeBallRaw(cx, cy) {
    const outer = new fabric.Circle({
        radius: 9, fill: '#f5f5f5', stroke: '#2a2a2a', strokeWidth: 1.5,
        originX: 'center', originY: 'center',
    });
    const pentagon = new fabric.Path('M 0 -3.4 L 3.2 -1.1 L 2 2.7 L -2 2.7 L -3.2 -1.1 Z', {
        fill: '#2a2a2a', originX: 'center', originY: 'center',
    });
    const mk = (l, t) => new fabric.Circle({ radius:1.6, fill:'#2a2a2a', originX:'center', originY:'center', left:l, top:t });
    const group = new fabric.Group([outer, mk(0,-6), mk(5.7,-1.9), mk(3.5,4.9), mk(-3.5,4.9), mk(-5.7,-1.9), pentagon], {
        left: cx, top: cy, originX:'center', originY:'center',
        scaleX: objCounterScale, scaleY: objCounterScale,
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'ball',
    });
    canvas.add(group);
    addToAllKeyframes(group);
    return group;
}

function addCurvedArrow(x1, y1, x2, y2, sign = -1) {
    const color = arrowColor;
    const mx = (x1+x2)/2, my = (y1+y2)/2;
    const dx = x2-x1, dy = y2-y1;
    const cx = mx + sign*dy*0.3, cy = my - sign*dx*0.3;
    const pathStr = `M ${x1} ${y1} Q ${cx} ${cy} ${x2} ${y2}`;
    const angle   = Math.atan2(y2-cy, x2-cx) * 180/Math.PI;

    const path = new fabric.Path(pathStr, { stroke:color, strokeWidth:2.5, fill:'transparent', originX:'left', originY:'top' });
    const head = new fabric.Triangle({ width:14, height:16, fill:color, left:x2, top:y2, angle:angle+90, originX:'center', originY:'center' });
    const group = new fabric.Group([path, head], {
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        perPixelTargetFind:true,
        _kfId: uid(), _type:'arrow', _style:'curved', _color:color,
    });
    pushToUndo();
    canvas.add(group);
    applyToolInteractivity(group);
    commitChange();
    captureKF();
    addToOtherKeyframesHidden(group);
    canvas.renderAll();
    return group;
}

// ── Free Bezier Path ──────────────────────────────────────────

function addFreePath(x1, y1, x2, y2) {
    const color = arrowColor;
    const dx = x2 - x1, dy = y2 - y1;
    const cp1x = x1 + dx * 0.33 - dy * 0.28;
    const cp1y = y1 + dy * 0.33 + dx * 0.28;
    const cp2x = x1 + dx * 0.67 + dy * 0.28;
    const cp2y = y1 + dy * 0.67 - dx * 0.28;
    const kfId = uid();

    const pathStr = `M ${x1} ${y1} C ${cp1x} ${cp1y} ${cp2x} ${cp2y} ${x2} ${y2}`;
    const path = new fabric.Path(pathStr, {
        fill: '', stroke: color, strokeWidth: 2.5,
        selectable: true, evented: true,
        hasControls: false, hasBorders: false,
        _kfId: kfId, _type: 'freepath', _color: color,
        _absX1: x1, _absY1: y1, _absX2: x2, _absY2: y2,
        _absCp1x: cp1x, _absCp1y: cp1y,
        _absCp2x: cp2x, _absCp2y: cp2y,
    });

    const headAngle = Math.atan2(y2 - cp2y, x2 - cp2x) * 180 / Math.PI;
    const head = new fabric.Triangle({
        width: 14, height: 16, fill: color,
        left: x2, top: y2, angle: headAngle + 90,
        originX: 'center', originY: 'center',
        selectable: false, evented: false,
        _isFreepathHead: true, _pathKfId: kfId,
    });

    pushToUndo();
    canvas.add(path);
    canvas.add(head);
    commitChange();
    captureKF();
    addToOtherKeyframesHidden(path);
    showFreePathHandles(path);
    canvas.setActiveObject(path);
    canvas.renderAll();
    return path;
}

function rebuildFreePath(kfId) {
    const path = canvas.getObjects().find(o => o._kfId === kfId && o._type === 'freepath');
    if (!path) return;
    const { _absX1: x1, _absY1: y1, _absX2: x2, _absY2: y2,
            _absCp1x: cp1x, _absCp1y: cp1y, _absCp2x: cp2x, _absCp2y: cp2y } = path;

    const tmp = new fabric.Path(`M ${x1} ${y1} C ${cp1x} ${cp1y} ${cp2x} ${cp2y} ${x2} ${y2}`);
    path.path   = tmp.path;
    path.left   = tmp.left;
    path.top    = tmp.top;
    path.width  = tmp.width;
    path.height = tmp.height;
    path.setCoords();

    const head = canvas.getObjects().find(o => o._isFreepathHead && o._pathKfId === kfId);
    if (head) {
        const ha = Math.atan2(y2 - cp2y, x2 - cp2x) * 180 / Math.PI;
        head.set({ left: x2, top: y2, angle: ha + 90 });
        head.setCoords();
    }

    canvas.renderAll();
}

function showFreePathHandles(path) {
    hideFreePathHandles();
    const kfId  = path._kfId;
    const color = path._color || '#e24b4a';

    const guide1 = new fabric.Line(
        [path._absX1, path._absY1, path._absCp1x, path._absCp1y],
        { stroke: color, strokeWidth: 1, strokeDashArray: [4, 4],
          selectable: false, evented: false, opacity: 0.5, _isFpGuide: true }
    );
    const guide2 = new fabric.Line(
        [path._absX2, path._absY2, path._absCp2x, path._absCp2y],
        { stroke: color, strokeWidth: 1, strokeDashArray: [4, 4],
          selectable: false, evented: false, opacity: 0.5, _isFpGuide: true }
    );
    const mkHandle = (cx, cy, num) => new fabric.Circle({
        left: cx, top: cy, radius: 7,
        fill: '#185fa5', stroke: '#fff', strokeWidth: 2,
        originX: 'center', originY: 'center',
        selectable: true, evented: true,
        hasControls: false, hasBorders: false,
        _isHandle: true, _pathKfId: kfId, _handleNum: num,
    });

    const h1 = mkHandle(path._absCp1x, path._absCp1y, 1);
    const h2 = mkHandle(path._absCp2x, path._absCp2y, 2);

    canvas.add(guide1);
    canvas.add(guide2);
    canvas.add(h1);
    canvas.add(h2);
    fpHandles = [guide1, guide2, h1, h2];
    canvas.renderAll();
}

function hideFreePathHandles() {
    fpHandles.forEach(o => canvas.remove(o));
    fpHandles = [];
}

function updateHandleGuides() {
    const [guide1, guide2, h1] = fpHandles;
    if (!guide1 || !h1) return;
    const path = canvas.getObjects().find(o => o._kfId === h1._pathKfId && o._type === 'freepath');
    if (!path) return;
    guide1.set({ x1: path._absX1, y1: path._absY1, x2: path._absCp1x, y2: path._absCp1y });
    guide2.set({ x1: path._absX2, y1: path._absY2, x2: path._absCp2x, y2: path._absCp2y });
    guide1.setCoords();
    guide2.setCoords();
}

function addZone(x, y, w, h, type) {
    const color = arrowColor;
    let shape;
    if (type === 'rect') {
        shape = new fabric.Rect({ left:0, top:0, width:Math.abs(w), height:Math.abs(h), fill:color+'33', stroke:color, strokeWidth:2, rx:3, ry:3 });
    } else {
        shape = new fabric.Ellipse({ rx:Math.abs(w)/2, ry:Math.abs(h)/2, cx:0, cy:0, fill:color+'33', stroke:color, strokeWidth:2 });
        shape.left = -Math.abs(w)/2; shape.top = -Math.abs(h)/2;
    }
    const group = new fabric.Group([shape], {
        left: Math.min(x, x+w), top: Math.min(y, y+h),
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'zone',
    });
    pushToUndo();
    canvas.add(group);
    applyToolInteractivity(group);
    commitChange();
    captureKF();
    addToOtherKeyframesHidden(group);
    canvas.renderAll();
    return group;
}

function addText(cx, cy) {
    const t = new fabric.IText('Tekst', {
        left:cx, top:cy,
        fontSize:16, fontFamily:'Arial', fontWeight:'bold',
        fill:'white', stroke:'rgba(0,0,0,.5)', strokeWidth:0.5,
        hasControls:true, hasBorders:true, cornerSize:7,
        _kfId: uid(), _type:'text',
    });
    pushToUndo();
    canvas.add(t);
    canvas.setActiveObject(t);
    t.enterEditing();
    commitChange();
    captureKF();
    addToOtherKeyframesHidden(t);
    canvas.renderAll();
    return t;
}

function addDefenseLine(cx) {
    const pad   = 25;
    const lineH = CANVAS_H - pad * 2;

    const line = new fabric.Line([0, 0, 0, lineH], {
        stroke: '#f5a623', strokeWidth: 2.5,
        strokeDashArray: [14, 6],
        originX: 'center', originY: 'top',
        left: 0, top: 0,
    });

    const label = new fabric.Text('DEF', {
        fontSize: 9, fontWeight: '700', fontFamily: 'Arial',
        fill: '#f5a623',
        originX: 'center', originY: 'top',
        left: 8, top: 4,
    });

    const group = new fabric.Group([line, label], {
        left: cx, top: pad,
        originX: 'center', originY: 'top',
        scaleX: objCounterScale, scaleY: objCounterScale,
        hasControls: true, hasBorders: true,
        cornerSize: 7, cornerStyle: 'circle', cornerColor: '#f5a623',
        lockMovementY: true,
        lockScalingX: true, lockScalingY: true,
        _kfId: uid(), _type: 'defense-line', _color: '#f5a623',
    });

    pushToUndo();
    canvas.add(group);
    canvas.setActiveObject(group);
    commitChange();
    captureKF();
    addToOtherKeyframesHidden(group);
    canvas.renderAll();
    return group;
}

// ── Mouse Events ─────────────────────────────────────────────
function onMouseDown(e) {
    const ptr = canvas.getPointer(e.e);
    const tool = currentTool;

    if (tool === 'select') return;

    if (['player-red','player-blue','player-yellow'].includes(tool)) {
        const team = tool.replace('player-','');
        addPlayer(team, ptr.x, ptr.y);
        return;
    }
    if (tool === 'text')          { addText(ptr.x, ptr.y); setTool('select'); return; }
    if (tool === 'defense-line')  { addDefenseLine(ptr.y); return; }

    // Drawing tools (arrow / zone)
    if (['arrow-solid','arrow-dashed','arrow-curved','arrow-curved-up','zone-rect','zone-circle'].includes(tool)) {
        isDrawing = true;
        drawStart = { x: ptr.x, y: ptr.y };
    }
}

function onMouseMove(e) {
    if (!isDrawing || !drawStart) return;
    const ptr = canvas.getPointer(e.e);

    if (previewObj) canvas.remove(previewObj);

    const tool = currentTool;
    if (tool === 'arrow-solid' || tool === 'arrow-dashed') {
        previewObj = new fabric.Line([drawStart.x, drawStart.y, ptr.x, ptr.y], {
            stroke: arrowColor, strokeWidth:2.5,
            strokeDashArray: tool === 'arrow-dashed' ? [10,7] : [],
            selectable:false, evented:false, opacity:0.6,
        });
    } else if (tool === 'arrow-curved' || tool === 'arrow-curved-up' || tool === 'freepath') {
        const mx=(drawStart.x+ptr.x)/2, my=(drawStart.y+ptr.y)/2;
        const dx=ptr.x-drawStart.x, dy=ptr.y-drawStart.y;
        const sign = tool === 'arrow-curved-up' ? 1 : -1;
        const cx2=mx+sign*dy*0.3, cy2=my-sign*dx*0.3;
        previewObj = new fabric.Path(`M ${drawStart.x} ${drawStart.y} Q ${cx2} ${cy2} ${ptr.x} ${ptr.y}`, {
            stroke:arrowColor, strokeWidth:2.5, fill:'transparent', selectable:false, evented:false, opacity:0.6,
        });
    } else if (tool === 'zone-rect') {
        previewObj = new fabric.Rect({
            left:Math.min(drawStart.x,ptr.x), top:Math.min(drawStart.y,ptr.y),
            width:Math.abs(ptr.x-drawStart.x), height:Math.abs(ptr.y-drawStart.y),
            fill:arrowColor+'22', stroke:arrowColor, strokeWidth:2,
            selectable:false, evented:false, opacity:0.7,
        });
    } else if (tool === 'zone-circle') {
        const rx=Math.abs(ptr.x-drawStart.x)/2, ry=Math.abs(ptr.y-drawStart.y)/2;
        previewObj = new fabric.Ellipse({
            left:Math.min(drawStart.x,ptr.x), top:Math.min(drawStart.y,ptr.y),
            rx, ry, fill:arrowColor+'22', stroke:arrowColor, strokeWidth:2,
            selectable:false, evented:false, opacity:0.7,
        });
    }
    if (previewObj) canvas.add(previewObj);
    canvas.renderAll();
}

function onMouseUp(e) {
    if (!isDrawing) return;
    const ptr = canvas.getPointer(e.e);
    isDrawing = false;
    canvas.selection = true;
    if (previewObj) { canvas.remove(previewObj); previewObj = null; }

    const dx = ptr.x - drawStart.x, dy = ptr.y - drawStart.y;
    const len = Math.sqrt(dx*dx + dy*dy);
    if (len < 10) { drawStart = null; return; }

    const tool = currentTool;
    if (tool === 'arrow-solid')           addArrow(drawStart.x, drawStart.y, ptr.x, ptr.y, 'solid');
    else if (tool === 'arrow-dashed')     addArrow(drawStart.x, drawStart.y, ptr.x, ptr.y, 'dashed');
    else if (tool === 'arrow-curved')     addCurvedArrow(drawStart.x, drawStart.y, ptr.x, ptr.y, -1);
    else if (tool === 'arrow-curved-up')  addCurvedArrow(drawStart.x, drawStart.y, ptr.x, ptr.y,  1);
    else if (tool === 'freepath')         addFreePath(drawStart.x, drawStart.y, ptr.x, ptr.y);
    else if (tool === 'zone-rect')        addZone(drawStart.x, drawStart.y, dx, dy, 'rect');
    else if (tool === 'zone-circle')      addZone(drawStart.x, drawStart.y, dx, dy, 'circle');

    drawStart = null;
    canvas.renderAll();
}

function onObjectModified() {
    pushToUndo();
    commitChange();
    captureKF();
    const sel = canvas.getActiveObject();
    if (sel && sel._type === 'player' && sel.type !== 'activeSelection') {
        showPlayerMovementOverlay(sel);
    }
}

// ── Tool Selection ────────────────────────────────────────────
function applyToolInteractivity(obj) {
    if (!obj || obj._isPitch) return;
    const isSelect = currentTool === 'select';
    obj.selectable = isSelect;
    obj.evented    = isSelect;
}

function setTool(name) {
    currentTool = name;
    document.querySelectorAll('[data-tool]').forEach(b => b.classList.toggle('active', b.dataset.tool === name));
    if (name !== 'select' && name !== 'freepath') hideFreePathHandles();

    const isSelect = name === 'select';
    canvas.isDrawingMode = false;
    canvas.selection     = isSelect;
    canvas.defaultCursor = isSelect ? 'default' : 'crosshair';

    // Kur mjeti nuk është select, objektet bëhen jo-interaktive
    // që kliku të shkojë gjithmonë te kanvasi, jo te objekti
    canvas.getObjects().forEach(o => {
        if (o._isPitch) return;
        o.selectable = isSelect;
        o.evented    = isSelect;
    });
    canvas.discardActiveObject();
    canvas.renderAll();
}

function bindTools() {
    document.querySelectorAll('[data-tool]').forEach(btn => {
        btn.addEventListener('click', () => setTool(btn.dataset.tool));
    });
    document.getElementById('btn-undo').addEventListener('click', undo);
    document.getElementById('btn-redo').addEventListener('click', redo);
    document.getElementById('btn-del').addEventListener('click', deleteSelected);
    updateUndoRedoBtns();
}

// ── Keyframe System ────────────────────────────────────────────
function initKeyframes() {
    keyframes = [{ id: uid(), label:'Faza 1', duration:800, state:{} }];
    currentKF = 0;
    renderTimeline();
}

function getMovableObjects() {
    return canvas.getObjects().filter(o => !o._isPitch && o._kfId);
}

function captureObjectState(obj) {
    const s = {
        left:    obj.left,
        top:     obj.top,
        angle:   obj.angle  || 0,
        scaleX:  (obj.scaleX||1) / objCounterScale,
        scaleY:  (obj.scaleY||1) / objCounterScale,
        visible: obj.visible !== false,
    };
    if (obj._type === 'freepath') {
        s._absX1 = obj._absX1; s._absY1 = obj._absY1;
        s._absX2 = obj._absX2; s._absY2 = obj._absY2;
        s._absCp1x = obj._absCp1x; s._absCp1y = obj._absCp1y;
        s._absCp2x = obj._absCp2x; s._absCp2y = obj._absCp2y;
    }
    return s;
}

function captureKF() {
    if (!keyframes[currentKF]) return;
    getMovableObjects().forEach(obj => {
        keyframes[currentKF].state[obj._kfId] = captureObjectState(obj);
    });
    updateKFThumb(currentKF);
}

function restoreKF(idx) {
    if (!keyframes[idx]) return;
    const kf = keyframes[idx];
    getMovableObjects().forEach(obj => {
        const s = kf.state[obj._kfId];
        if (s) {
            obj.set({
                visible: s.visible !== false,
                left:   s.left,
                top:    s.top,
                angle:  s.angle  || 0,
                scaleX: (s.scaleX||1) * objCounterScale,
                scaleY: (s.scaleY||1) * objCounterScale,
            });
            obj.setCoords();
            if (obj._type === 'freepath' && s._absX1 !== undefined) {
                obj._absX1 = s._absX1; obj._absY1 = s._absY1;
                obj._absX2 = s._absX2; obj._absY2 = s._absY2;
                obj._absCp1x = s._absCp1x; obj._absCp1y = s._absCp1y;
                obj._absCp2x = s._absCp2x; obj._absCp2y = s._absCp2y;
                rebuildFreePath(obj._kfId);
            }
            const head = canvas.getObjects().find(o => o._isFreepathHead && o._pathKfId === obj._kfId);
            if (head) head.set({ visible: s.visible !== false });
        } else {
            obj.set({ visible: false });
            const head = canvas.getObjects().find(o => o._isFreepathHead && o._pathKfId === obj._kfId);
            if (head) head.set({ visible: false });
        }
    });
    canvas.discardActiveObject();
    canvas.renderAll();
    currentKF = idx;
    renderTimeline();
}

function addToAllKeyframes(obj) {
    const state = captureObjectState(obj);
    keyframes.forEach(kf => { if (!kf.state[obj._kfId]) kf.state[obj._kfId] = { ...state }; });
}

function addToOtherKeyframesHidden(obj) {
    const state = captureObjectState(obj);
    keyframes.forEach((kf, i) => {
        if (i !== currentKF && !kf.state[obj._kfId]) {
            kf.state[obj._kfId] = { ...state, visible: false };
        }
    });
}

function removeFromAllKeyframes(kfId) {
    keyframes.forEach(kf => { delete kf.state[kfId]; });
}

function addKeyframe() {
    captureKF();
    // Clone state of current keyframe into new one
    const newState = {};
    Object.entries(keyframes[currentKF].state).forEach(([k,v]) => { newState[k] = {...v}; });
    const kf = { id: uid(), label: 'Faza ' + (keyframes.length+1), duration: parseInt(document.getElementById('kf-duration').value) || 800, state: newState };
    keyframes.push(kf);
    currentKF = keyframes.length - 1;
    renderTimeline();
    updateKFThumb(currentKF);
}

function deleteKeyframe(idx) {
    if (keyframes.length <= 1) { alert('Duhet të ketë të paktën 1 hap.'); return; }
    keyframes.splice(idx, 1);
    if (currentKF >= keyframes.length) currentKF = keyframes.length - 1;
    restoreKF(currentKF);
    renderTimeline();
}

function duplicateKeyframe(idx) {
    captureKF();
    const newState = {};
    Object.entries(keyframes[idx].state).forEach(([k,v]) => { newState[k] = {...v}; });
    const kf = {
        id: uid(),
        label: 'Faza ' + (keyframes.length + 1),
        duration: keyframes[idx].duration,
        state: newState,
    };
    keyframes.splice(idx + 1, 0, kf);
    currentKF = idx + 1;
    renderTimeline();
    updateKFThumb(currentKF);
}

function renderTimeline() {
    const list = document.getElementById('kf-list');
    list.innerHTML = '';
    keyframes.forEach((kf, idx) => {
        const item = document.createElement('div');
        item.className = 'kf-item';
        item.innerHTML = `
            <div class="kf-thumb ${idx === currentKF ? 'active-kf' : ''}" id="kft-${idx}">
                <img id="kfimg-${idx}" src="" alt="" style="display:none">
                <div id="kfno-${idx}" style="display:flex;align-items:center;justify-content:center;height:100%;color:#4a5568;font-size:11px">${idx+1}</div>
            </div>
            <div class="kf-label">${kf.label}</div>
            ${keyframes.length > 1 ? `<button class="kf-del" data-idx="${idx}" title="Fshi">×</button>` : ''}
            <button class="kf-dup" data-idx="${idx}" title="Kopjo frame">⧉</button>
        `;
        item.querySelector('.kf-thumb').addEventListener('click', () => { captureKF(); restoreKF(idx); });
        const delBtn = item.querySelector('.kf-del');
        if (delBtn) delBtn.addEventListener('click', e => { e.stopPropagation(); deleteKeyframe(parseInt(e.target.dataset.idx)); });
        const dupBtn = item.querySelector('.kf-dup');
        if (dupBtn) dupBtn.addEventListener('click', e => { e.stopPropagation(); duplicateKeyframe(parseInt(e.target.dataset.idx)); });
        list.appendChild(item);
        updateKFThumb(idx);
    });
    // Highlight active
    document.querySelectorAll('.kf-thumb').forEach((el, i) => el.classList.toggle('active-kf', i === currentKF));
}

function updateKFThumb(idx) {
    setTimeout(() => {
        const img = document.getElementById('kfimg-' + idx);
        const no  = document.getElementById('kfno-'  + idx);
        if (!img || !no) return;
        const dataUrl = canvas.toDataURL({ format:'jpeg', quality:0.4, multiplier: 80/CANVAS_W });
        img.src = dataUrl;
        img.style.display = 'block';
        no.style.display  = 'none';
    }, 50);
}

function bindTimeline() {
    document.getElementById('btn-add-kf').addEventListener('click', addKeyframe);
    document.getElementById('kf-duration').addEventListener('change', e => {
        if (keyframes[currentKF]) keyframes[currentKF].duration = parseInt(e.target.value) || 800;
    });
}

// ── Animation ─────────────────────────────────────────────────
async function playAnimation() {
    if (keyframes.length < 2) {
        // Auto-create second frame as copy of first
        captureKF();
        const newState = {};
        Object.entries(keyframes[0].state).forEach(([k,v]) => { newState[k] = {...v}; });
        keyframes.push({ id: uid(), label: 'Faza 2', duration: 800, state: newState });
        renderTimeline();
    }
    isPlaying = true;
    document.getElementById('btn-play').textContent = '⏸ Pauzë';
    document.getElementById('btn-play').classList.add('active');
    const speed = parseFloat(document.getElementById('speed-select').value) || 1;

    restoreKF(0);
    await delay(100);

    do {
        for (let i = 0; i < keyframes.length - 1; i++) {
            if (!isPlaying) break;
            await animateToKF(i, i + 1, speed);
            currentKF = i + 1;
            renderTimeline();
        }
        if (!isLooping) break;
        await delay(400);
        restoreKF(0);
        await delay(100);
    } while (isPlaying && isLooping);

    isPlaying = false;
    document.getElementById('btn-play').textContent = '▶ Ludo';
}

function animateToKF(fromIdx, toIdx, speed) {
    return new Promise(resolve => {
        const toKF    = keyframes[toIdx];
        const dur     = (toKF.duration / 1000) / speed;
        const objects = getMovableObjects();
        const tl      = gsap.timeline({ onComplete: resolve });

        objects.forEach(obj => {
            const toState = toKF.state[obj._kfId];
            if (!toState) {
                obj.set({ visible: false });
                canvas.renderAll();
                return;
            }
            obj.set({ visible: toState.visible !== false });
            tl.to(obj, {
                left: toState.left, top: toState.top,
                angle: toState.angle || 0,
                duration: dur, ease: 'power1.inOut',
                onUpdate: () => { obj.setCoords(); canvas.renderAll(); }
            }, 0);
        });

        if (objects.length === 0) setTimeout(resolve, toKF.duration / speed);
    });
}

function stopAnimation() {
    isPlaying = false;
    gsap.globalTimeline.clear();
    document.getElementById('btn-play').textContent = '▶ Ludo';
    restoreKF(currentKF);
}

function stepForward() {
    if (currentKF < keyframes.length - 1) restoreKF(currentKF + 1);
}

function stepBack() {
    if (currentKF > 0) restoreKF(currentKF - 1);
}

function togglePlay() {
    if (isPlaying) stopAnimation();
    else playAnimation();
}

function delay(ms) { return new Promise(r => setTimeout(r, ms)); }

// ── Rotate Pitch ──────────────────────────────────────────────

// ── Undo / Redo ───────────────────────────────────────────────
const _UNDO_PROPS = ['_kfId','_type','_team','_num','_style','_color','_jerseyColor','_shortsColor',
    '_absX1','_absY1','_absX2','_absY2','_absCp1x','_absCp1y','_absCp2x','_absCp2y'];

function snapshotCanvas() {
    return JSON.stringify(
        getMovableObjects().map(o => {
            const json = o.toJSON(_UNDO_PROPS);
            json.scaleX = (json.scaleX || 1) / objCounterScale;
            json.scaleY = (json.scaleY || 1) / objCounterScale;
            return json;
        })
    );
}

function pushToUndo() {
    if (_lastState === null) return;
    undoStack.push(_lastState);
    if (undoStack.length > 30) undoStack.shift();
    redoStack = [];
    hasUnsavedChanges = true;
    updateUndoRedoBtns();
}

function commitChange() {
    _lastState = snapshotCanvas();
}

function _applyState(stateJson, done) {
    const saved = JSON.parse(stateJson);

    const curMap = {};
    getMovableObjects().forEach(o => { if (o._kfId) curMap[o._kfId] = o; });

    const savMap = {};
    saved.forEach(s => { if (s._kfId) savMap[s._kfId] = s; });

    // Fshi objektet që nuk janë në gjendjen e ruajtur
    Object.values(curMap).forEach(o => {
        if (!savMap[o._kfId]) { removeFromAllKeyframes(o._kfId); canvas.remove(o); }
    });

    // Përditëso objektet ekzistuese; grumbullo ato që duhen shtuar
    const toAdd = [];
    saved.forEach(s => {
        const obj = curMap[s._kfId];
        if (obj) {
            obj.set({
                left:    s.left,
                top:     s.top,
                angle:   s.angle   || 0,
                scaleX:  (s.scaleX || 1) * objCounterScale,
                scaleY:  (s.scaleY || 1) * objCounterScale,
                opacity: s.opacity !== undefined ? s.opacity : 1,
            });
            if (s._type === 'player' && obj.getObjects) {
                const ch = obj.getObjects();
                if (s._shortsColor) { obj._shortsColor = s._shortsColor; ch[0]?.set('fill', s._shortsColor); }
                if (s._jerseyColor) { obj._jerseyColor = s._jerseyColor; ch[1]?.set('fill', s._jerseyColor); }
                if (s._num !== undefined && obj._num !== s._num) {
                    obj._num = s._num;
                    const ns = String(s._num);
                    ch[3]?.set({ text: ns, fontSize: ns.length === 1 ? 14 : 10 });
                }
            } else if (s._color) {
                obj._color = s._color;
                obj.getObjects?.().forEach(c => {
                    if (c.stroke) c.set('stroke', s._color);
                    if (c.fill && c.fill !== 'transparent') c.set('fill', s._color);
                });
            }
            if (s._type === 'freepath' && s._absX1 !== undefined) {
                obj._absX1 = s._absX1; obj._absY1 = s._absY1;
                obj._absX2 = s._absX2; obj._absY2 = s._absY2;
                obj._absCp1x = s._absCp1x; obj._absCp1y = s._absCp1y;
                obj._absCp2x = s._absCp2x; obj._absCp2y = s._absCp2y;
                rebuildFreePath(obj._kfId);
            }
            obj.setCoords();
        } else {
            toAdd.push(s);
        }
    });

    const finish = () => {
        canvas.discardActiveObject();
        canvas.renderAll();
        captureKF();
        if (done) done();
    };

    if (toAdd.length) {
        fabric.util.enlivenObjects(toAdd, enlivedObjs => {
            enlivedObjs.forEach(o => {
                o.set({ selectable:true, evented:true, hasControls:true, hasBorders:true,
                        cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
                        scaleX: (o.scaleX || 1) * objCounterScale,
                        scaleY: (o.scaleY || 1) * objCounterScale });
                canvas.add(o);
                addToAllKeyframes(o);
            });
            finish();
        });
    } else {
        finish();
    }
}

function undo() {
    if (!undoStack.length) return;
    redoStack.push(_lastState);
    const prev = undoStack.pop();
    _applyState(prev, () => { _lastState = prev; updateUndoRedoBtns(); });
}

function redo() {
    if (!redoStack.length) return;
    undoStack.push(_lastState);
    const next = redoStack.pop();
    _applyState(next, () => { _lastState = next; updateUndoRedoBtns(); });
}

function updateUndoRedoBtns() {
    const u = document.getElementById('btn-undo');
    const r = document.getElementById('btn-redo');
    if (u) u.style.opacity = undoStack.length ? '1' : '0.35';
    if (r) r.style.opacity = redoStack.length ? '1' : '0.35';
}

// ── Fullscreen ────────────────────────────────────────────────
function _enterLayoutFullscreen() {
    const el     = document.getElementById('tac-editor');
    const btn    = document.getElementById('btn-fullscreen');
    const topnav = document.querySelector('.topnav');
    const aside  = document.querySelector('aside');
    if (topnav) topnav.style.display = 'none';
    if (aside)  aside.style.display  = 'none';
    el.style.cssText = 'position:fixed;inset:0;z-index:9998;height:100vh;width:100vw;border-radius:0;';
    el._cssFs = true;
    btn.textContent = '✕';
    btn.title = 'Dil nga ekrani i plotë (ESC)';
    localStorage.setItem('tac_fullscreen', '1');
    requestAnimationFrame(() => {
        resizeCanvas();
        setTimeout(resizeCanvas, 150);
    });
}

function _exitLayoutFullscreen() {
    const el     = document.getElementById('tac-editor');
    const btn    = document.getElementById('btn-fullscreen');
    const topnav = document.querySelector('.topnav');
    const aside  = document.querySelector('aside');
    el.style.cssText = '';
    el._cssFs = false;
    if (topnav) topnav.style.display = '';
    if (aside)  aside.style.display  = '';
    btn.textContent = '⛶';
    btn.title = 'Ekran i plotë';
    localStorage.removeItem('tac_fullscreen');
    requestAnimationFrame(() => {
        resizeCanvas();
        setTimeout(resizeCanvas, 150);
    });
}

function toggleFullscreen() {
    const el = document.getElementById('tac-editor');
    if (document.fullscreenElement) {
        document.exitFullscreen();
    } else if (el._cssFs) {
        _exitLayoutFullscreen();
    } else {
        // Provon native fullscreen (funksionon kur klikohet direkt nga user)
        el.requestFullscreen().catch(() => _enterLayoutFullscreen());
    }
}

// ── Delete ────────────────────────────────────────────────────
function deleteSelected() {
    const obj = canvas.getActiveObject();
    if (!obj) return;
    pushToUndo();
    const objs = obj.type === 'activeSelection' ? obj.getObjects() : [obj];
    const globalTypes = ['player', 'ball'];
    objs.forEach(o => {
        if (!o._kfId) return;
        if (globalTypes.includes(o._type)) {
            removeFromAllKeyframes(o._kfId);
            canvas.remove(o);
        } else {
            // Per-KF: hide only in current keyframe, keep visible in others
            o.set({ visible: false });
            if (o._type === 'freepath') {
                const head = canvas.getObjects().find(h => h._isFreepathHead && h._pathKfId === o._kfId);
                if (head) head.set({ visible: false });
                hideFreePathHandles();
            }
        }
    });
    canvas.discardActiveObject();
    canvas.renderAll();
    commitChange();
    captureKF();
}

// ── Properties Panel ─────────────────────────────────────────
function onSelectionChange(e) {
    activeObj = canvas.getActiveObject();
    if (!activeObj || activeObj._isPitch) { onSelectionCleared(); return; }
    if (activeObj._isHandle) return; // handle drag — keep handles visible, skip panel update
    if (activeObj._type === 'freepath') {
        showFreePathHandles(activeObj);
    } else {
        hideFreePathHandles();
    }
    document.getElementById('prop-no-sel').style.display   = 'none';
    document.getElementById('prop-selected').style.display = 'block';

    const defJersey = { red:'#e24b4a', blue:'#185fa5', yellow:'#f5a623' };
    const defShorts = { red:'#8b1a1a', blue:'#0d3d7a', yellow:'#5a3e00' };

    const isMulti   = activeObj.type === 'activeSelection';
    const allObjs   = isMulti ? activeObj.getObjects() : [activeObj];
    const players   = allObjs.filter(o => o._type === 'player');
    const hasPlayer = players.length > 0;
    const isPlayer  = !isMulti && activeObj._type === 'player';

    // Numri vetëm për selektim të vetëm
    document.getElementById('prop-number-row').style.display       = isPlayer ? 'block' : 'none';
    document.getElementById('prop-jersey-color-row').style.display = hasPlayer ? 'block' : 'none';
    document.getElementById('prop-shorts-color-row').style.display = hasPlayer ? 'block' : 'none';
    document.getElementById('prop-color-row').style.display        = hasPlayer ? 'none'  : 'block';

    if (hasPlayer) {
        const first = players[0];
        const jc = (first._jerseyColor || defJersey[first._team] || '#e24b4a').toLowerCase();
        const sc = (first._shortsColor || defShorts[first._team] || '#8b1a1a').toLowerCase();
        document.getElementById('prop-jersey-color').value = jc;
        document.getElementById('prop-shorts-color').value = sc;
        document.querySelectorAll('#prop-jersey-palette .pal-swatch').forEach(s =>
            s.classList.toggle('pal-active', s.dataset.color === jc));
        document.querySelectorAll('#prop-shorts-palette .pal-swatch').forEach(s =>
            s.classList.toggle('pal-active', s.dataset.color === sc));
    }
    if (isPlayer) {
        document.getElementById('prop-number').value = activeObj._num || 1;
    }
    document.getElementById('prop-opacity').value = Math.round((activeObj.opacity || 1) * 100);
    const sizeVal = Math.round(((activeObj.scaleX || 1) / objCounterScale) * 100);
    document.getElementById('prop-size').value = sizeVal;
    document.getElementById('prop-size-val').textContent = sizeVal + '%';

    if (isPlayer) showPlayerMovementOverlay(activeObj);
    else clearMovementOverlay();
}

function onSelectionCleared() {
    activeObj = null;
    clearMovementOverlay();
    hideFreePathHandles();
    document.getElementById('prop-no-sel').style.display   = 'block';
    document.getElementById('prop-selected').style.display = 'none';
}

// ── Player Movement Overlay ───────────────────────────────────
let _movementOverlay = [];

function clearMovementOverlay() {
    _movementOverlay.forEach(o => canvas.remove(o));
    _movementOverlay = [];
}

function showPlayerMovementOverlay(player) {
    clearMovementOverlay();
    if (!player || player._type !== 'player' || keyframes.length < 2) return;

    const kfId = player._kfId;
    const color = player._team === 'blue' ? '#185fa5' : '#e24b4a';

    const positions = keyframes.map((kf, i) => {
        if (kf.state[kfId]) return { left: kf.state[kfId].left, top: kf.state[kfId].top };
        if (i === currentKF) return { left: player.left, top: player.top };
        return null;
    });

    for (let i = 0; i < positions.length - 1; i++) {
        const p1 = positions[i];
        const p2 = positions[i + 1];
        if (!p1 || !p2) continue;

        const dist = Math.sqrt((p2.left - p1.left) ** 2 + (p2.top - p1.top) ** 2);
        if (dist < 8) continue;

        const angle = Math.atan2(p2.top - p1.top, p2.left - p1.left);

        const line = new fabric.Line(
            [p1.left, p1.top, p2.left - Math.cos(angle) * 11, p2.top - Math.sin(angle) * 11],
            { stroke: color, strokeWidth: 2, opacity: 0.7, selectable: false, evented: false }
        );
        const head = new fabric.Triangle({
            width: 12, height: 14, fill: color, opacity: 0.7,
            left: p2.left, top: p2.top,
            angle: (angle * 180 / Math.PI) + 90,
            originX: 'center', originY: 'center',
            selectable: false, evented: false,
        });

        canvas.add(line);
        canvas.add(head);
        _movementOverlay.push(line, head);
    }

    canvas.renderAll();
}

function bindProperties() {
    document.getElementById('btn-del-sel').addEventListener('click', deleteSelected);
    document.getElementById('btn-duplicate').addEventListener('click', () => {
        const obj = canvas.getActiveObject();
        if (!obj) return;
        obj.clone(clone => {
            clone.set({ left: obj.left+30, top: obj.top+30, _kfId: uid() });
            pushToUndo();
            canvas.add(clone);
            canvas.setActiveObject(clone);
            commitChange();
            captureKF();
            addToAllKeyframes(clone);
            canvas.renderAll();
        }, ['_kfId','_type','_team','_num','_style','_color']);
    });
    document.getElementById('prop-number').addEventListener('change', e => {
        if (!activeObj || activeObj._type !== 'player') return;
        pushToUndo();
        const num    = parseInt(e.target.value);
        const numStr = String(num);
        activeObj._num = num;
        const textObj = activeObj.getObjects().find(o => o.type === 'text');
        if (textObj) {
            textObj.set({ text: numStr, fontSize: numStr.length === 1 ? 14 : 10 });
            canvas.renderAll();
            commitChange();
            captureKF();
        }
    });
    const JERSEY_PALETTE = [
        '#e24b4a','#c0392b','#8b0000','#ff6b6b',
        '#ff8c00','#f5a623','#ffd700','#e67e22',
        '#185fa5','#003087','#001f5b','#1e90ff',
        '#87ceeb','#1a9e5c','#006400','#2ecc71',
        '#534ab7','#800080','#1a1a1a','#4a4a4a',
        '#c0c0c0','#ffffff',
    ];

    function applyJerseyColor(color) {
        if (!activeObj) return;
        const targets = activeObj.type === 'activeSelection'
            ? activeObj.getObjects().filter(o => o._type === 'player')
            : (activeObj._type === 'player' ? [activeObj] : []);
        if (!targets.length) return;
        pushToUndo();
        targets.forEach(obj => {
            obj._jerseyColor = color;
            const jerseyObj = obj.getObjects()[1];
            if (jerseyObj) jerseyObj.set('fill', color);
            saveTeamColor(obj._team, obj._num, 'jersey', color);
        });
        canvas.renderAll(); commitChange(); captureKF();
    }

    function applyShortsColor(color) {
        if (!activeObj) return;
        const targets = activeObj.type === 'activeSelection'
            ? activeObj.getObjects().filter(o => o._type === 'player')
            : (activeObj._type === 'player' ? [activeObj] : []);
        if (!targets.length) return;
        pushToUndo();
        targets.forEach(obj => {
            obj._shortsColor = color;
            const shortsObj = obj.getObjects()[0];
            if (shortsObj) shortsObj.set('fill', color);
            saveTeamColor(obj._team, obj._num, 'shorts', color);
        });
        canvas.renderAll(); commitChange(); captureKF();
    }

    function buildPalette(paletteId, inputId, onColorChange) {
        const palette = document.getElementById(paletteId);
        const input   = document.getElementById(inputId);
        JERSEY_PALETTE.forEach(color => {
            const sw = document.createElement('div');
            sw.className = 'pal-swatch';
            sw.style.background = color;
            sw.dataset.color = color;
            sw.title = color;
            if (color === '#ffffff') sw.style.border = '2px solid #4a5568';
            sw.addEventListener('click', () => {
                palette.querySelectorAll('.pal-swatch').forEach(s => s.classList.remove('pal-active'));
                sw.classList.add('pal-active');
                input.value = color;
                onColorChange(color);
            });
            palette.appendChild(sw);
        });
        const custom = document.createElement('div');
        custom.className = 'pal-swatch pal-custom';
        custom.title = 'Ngjyrë tjetër';
        custom.textContent = '+';
        custom.addEventListener('click', () => input.click());
        palette.appendChild(custom);
        input.addEventListener('input', e => {
            palette.querySelectorAll('.pal-swatch:not(.pal-custom)').forEach(s => s.classList.remove('pal-active'));
            onColorChange(e.target.value);
        });
    }

    buildPalette('prop-jersey-palette', 'prop-jersey-color', applyJerseyColor);
    buildPalette('prop-shorts-palette', 'prop-shorts-color', applyShortsColor);
    document.getElementById('prop-opacity').addEventListener('input', e => {
        if (activeObj) { activeObj.set('opacity', parseInt(e.target.value)/100); canvas.renderAll(); captureKF(); }
    });
    document.getElementById('prop-size').addEventListener('mousedown', () => {
        if (activeObj) pushToUndo();
    });
    document.getElementById('prop-size').addEventListener('change', () => {
        if (activeObj) commitChange();
    });
    document.getElementById('prop-size').addEventListener('input', e => {
        document.getElementById('prop-size-val').textContent = e.target.value + '%';
        if (activeObj) {
            const s = parseInt(e.target.value)/100;
            activeObj.set({ scaleX:s * objCounterScale, scaleY:s * objCounterScale });
            activeObj.setCoords();
            canvas.renderAll();
            captureKF();
        }
    });
    document.getElementById('prop-stroke').addEventListener('input', e => {
        if (activeObj) {
            activeObj.getObjects?.()?.forEach(o => { if (o.strokeWidth !== undefined) o.set('strokeWidth', parseInt(e.target.value)); });
            canvas.renderAll(); captureKF();
        }
    });
    document.querySelectorAll('.color-swatch').forEach(sw => {
        sw.addEventListener('click', () => {
            arrowColor = sw.dataset.color;
            document.querySelectorAll('.color-swatch').forEach(s => s.classList.toggle('selected', s.dataset.color === arrowColor));
            if (activeObj && activeObj._type !== 'player') {
                activeObj.getObjects?.()?.forEach(o => {
                    if (o.fill && o.fill !== 'transparent') o.set('fill', arrowColor);
                    if (o.stroke) o.set('stroke', arrowColor);
                });
                canvas.renderAll(); captureKF();
            }
        });
    });
}

// ── Toolbar ───────────────────────────────────────────────────
function bindToolbar() {
    document.getElementById('btn-play').addEventListener('click', togglePlay);
    document.getElementById('btn-stop').addEventListener('click', stopAnimation);
    document.getElementById('btn-step-fwd').addEventListener('click', stepForward);
    document.getElementById('btn-step-back').addEventListener('click', stepBack);
    document.getElementById('btn-loop').addEventListener('click', function() {
        isLooping = !isLooping;
        this.classList.toggle('active', isLooping);
    });
    document.getElementById('btn-export').addEventListener('click', () => {
        document.getElementById('export-modal').style.display = 'flex';
    });
    document.getElementById('btn-save').addEventListener('click', saveScene);
    document.getElementById('btn-del').addEventListener('click', deleteSelected);
    document.getElementById('btn-fullscreen').addEventListener('click', toggleFullscreen);


    // Name scene modal
    document.getElementById('btn-name-scene-confirm').addEventListener('click', confirmSceneName);
    document.getElementById('scene-name-input').addEventListener('keydown', e => {
        if (e.key === 'Enter') confirmSceneName();
    });
}

const AI_SUGGEST_URL = '{{ url('/trainer/tactical/ai-suggest') }}';

function confirmSceneName() {
    const name = document.getElementById('scene-name-input').value.trim();
    if (!name) { document.getElementById('scene-name-input').focus(); return; }
    document.getElementById('scene-title').value = name;
    document.getElementById('name-scene-modal').style.display = 'none';
    saveScene();
}


// ── Save / Load ───────────────────────────────────────────────
async function saveScene() {
    captureKF();
    const rawTitle = document.getElementById('scene-title').value.trim();
    const isDefault = !rawTitle || rawTitle === 'Skenë e re' || rawTitle === 'Skenë e Re';

    if (isDefault) {
        const input = document.getElementById('scene-name-input');
        input.value = '';
        document.getElementById('name-scene-modal').style.display = 'flex';
        setTimeout(() => input.focus(), 50);
        return;
    }

    const title  = rawTitle;
    const desc   = document.getElementById('scene-desc').value  || '';
    const thumb  = canvas.toDataURL({ format:'jpeg', quality:0.5, multiplier:0.25 });

    // Build objects list — full fabric.js JSON so arrows/zones/text survive reload
    const objsList = getMovableObjects().map(o =>
        o.toJSON(['_kfId','_type','_team','_num','_style','_color','_jerseyColor','_shortsColor',
            '_absX1','_absY1','_absX2','_absY2','_absCp1x','_absCp1y','_absCp2x','_absCp2y'])
    );

    const sceneData = JSON.stringify({ version:'1.2', isHorizontal: true, objects: objsList, keyframes });

    const method = SCENE_ID ? 'PUT' : 'POST';
    const url    = SCENE_ID ? `/trainer/tactical/${SCENE_ID}` : '/trainer/tactical';

    const res = await fetch(url, {
        method,
        headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ title, description:desc, data:sceneData, thumbnail:thumb }),
    });

    if (res.ok) {
        const data = await res.json();
        if (data.success) {
            hasUnsavedChanges = false;
            const status = document.getElementById('save-status');
            status.style.display = 'inline';
            setTimeout(() => status.style.display = 'none', 2000);
            if (data.id) {
                const viewBtn = document.getElementById('btn-view');
                if (viewBtn) {
                    viewBtn.href = `/trainer/tactical/${data.id}`;
                    viewBtn.style.display = 'inline-flex';
                }
            }
            if (!SCENE_ID && data.id) {
                history.replaceState({}, '', `/trainer/tactical/${data.id}/edit`);
            }
        }
    } else {
        alert('Gabim gjatë ruajtjes. Provo përsëri.');
    }
}

const _colorDefaults = {
    red:    { jersey:'#e24b4a', shorts:'#8b1a1a' },
    blue:   { jersey:'#185fa5', shorts:'#0d3d7a' },
    yellow: { jersey:'#f5a623', shorts:'#5a3e00' },
};

function saveTeamColor(team, num, part, value) {
    try {
        const key = 'goalhub_colors_' + team + '_' + num;
        const stored = JSON.parse(localStorage.getItem(key) || '{}');
        stored[part] = value;
        localStorage.setItem(key, JSON.stringify(stored));
    } catch(e) {}
}

function loadPlayerColors(team, num) {
    try {
        const stored = JSON.parse(localStorage.getItem('goalhub_colors_' + team + '_' + num) || '{}');
        return {
            jersey: stored.jersey || _colorDefaults[team].jersey,
            shorts: stored.shorts || _colorDefaults[team].shorts,
        };
    } catch(e) {
        return { ..._colorDefaults[team] };
    }
}

function initDemo() {
    const sx = (CANVAS_W - 50) / 105;  // 7.143 px/m
    const sy = (CANVAS_H - 50) / 68;   // 7.500 px/m
    const L  = 25, R = CANVAS_W - 25, cy = CANVAS_H / 2;
    const p  = (v) => Math.round(v);
    // ── Formacioni 1-4-3-3 ─────────────────────────────────────
    // Home (kuq) — sulmon djathtas
    placePlayer('red',  1,  p(L + 4*sx),  p(cy));             // Portier
    placePlayer('red',  2,  p(L + 25*sx), p(cy - 23*sy));     // Mbrojtës djathtas
    placePlayer('red',  5,  p(L + 23*sx), p(cy -  9*sy));     // Qendërmbrojtës djathtas
    placePlayer('red',  6,  p(L + 23*sx), p(cy +  9*sy));     // Qendërmbrojtës majtas
    placePlayer('red',  3,  p(L + 25*sx), p(cy + 23*sy));     // Mbrojtës majtas
    placePlayer('red',  8,  p(L + 35*sx), p(cy - 18*sy));     // Mesfushor djathtas
    placePlayer('red',  4,  p(L + 36*sx), p(cy));             // Mesfushor qendror
    placePlayer('red',  10, p(L + 35*sx), p(cy + 18*sy));     // Mesfushor majtas
    placePlayer('red',  7,  p(L + 43*sx), p(cy - 22*sy));     // Krahësor djathtas
    placePlayer('red',  9,  p(L + 46*sx), p(cy));             // Sulmues qendror
    placePlayer('red',  11, p(L + 43*sx), p(cy + 22*sy));     // Krahësor majtas

    // Away (blu) — sulmon majtas (pasqyrë e saktë)
    placePlayer('blue', 1,  p(R - 4*sx),  p(cy));             // Portier
    placePlayer('blue', 2,  p(R - 25*sx), p(cy - 23*sy));     // Mbrojtës djathtas
    placePlayer('blue', 5,  p(R - 23*sx), p(cy -  9*sy));     // Qendërmbrojtës djathtas
    placePlayer('blue', 6,  p(R - 23*sx), p(cy +  9*sy));     // Qendërmbrojtës majtas
    placePlayer('blue', 3,  p(R - 25*sx), p(cy + 23*sy));     // Mbrojtës majtas
    placePlayer('blue', 8,  p(R - 35*sx), p(cy - 18*sy));     // Mesfushor djathtas
    placePlayer('blue', 4,  p(R - 36*sx), p(cy));             // Mesfushor qendror
    placePlayer('blue', 10, p(R - 35*sx), p(cy + 18*sy));     // Mesfushor majtas
    placePlayer('blue', 7,  p(R - 43*sx), p(cy - 22*sy));     // Krahësor djathtas
    placePlayer('blue', 9,  p(R - 46*sx), p(cy));             // Sulmues qendror
    placePlayer('blue', 11, p(R - 43*sx), p(cy + 22*sy));     // Krahësor majtas

    addBall(CANVAS_W / 2, cy);

    document.getElementById('scene-title').value = 'Skenë e re';
    canvas.renderAll();
    captureKF();

    undoStack  = [];
    redoStack  = [];
    _lastState = snapshotCanvas();
    updateUndoRedoBtns();
}

// ── Formacionet ───────────────────────────────────────────────
// Formati: [numri_fanellës, x_metra_nga_porta_e_majtë, dy_metra_nga_qendra]

function loadScene() {
    const raw = @json($scene?->data);
    if (!raw) { initDemo(); return; }
    try {
        const data    = typeof raw === 'string' ? JSON.parse(raw) : raw;
        if (!data.keyframes || !data.keyframes.length) return;

        getMovableObjects().forEach(o => canvas.remove(o));

        const version = data.version || '1.0';
        const objects = data.objects || [];

        if (version >= '1.2') {
            // v1.2+ — full fabric.js JSON, restore with enlivenObjects
            fabric.util.enlivenObjects(objects, function(enlivedObjs) {
                enlivedObjs.forEach(obj => {
                    obj.set({
                        selectable: true, evented: true,
                        hasControls: obj._type === 'freepath' ? false : true,
                        hasBorders:  obj._type === 'freepath' ? false : true,
                        cornerSize: 7, cornerStyle: 'circle', cornerColor: '#1a9e5c',
                    });
                    canvas.add(obj);
                    // Recreate arrow head for freepath objects
                    if (obj._type === 'freepath' && obj._absX2 !== undefined) {
                        const ha = Math.atan2(obj._absY2 - obj._absCp2y, obj._absX2 - obj._absCp2x) * 180 / Math.PI;
                        const head = new fabric.Triangle({
                            width: 14, height: 16, fill: obj._color || obj.stroke || '#e24b4a',
                            left: obj._absX2, top: obj._absY2, angle: ha + 90,
                            originX: 'center', originY: 'center',
                            selectable: false, evented: false,
                            _isFreepathHead: true, _pathKfId: obj._kfId,
                        });
                        canvas.add(head);
                    }
                });
                keyframes = data.keyframes;
                currentKF = 0;
                restoreKF(0);
                renderTimeline();
                resizeCanvas();
                undoStack  = [];
                redoStack  = [];
                _lastState = snapshotCanvas();
                updateUndoRedoBtns();
            });
        } else {
            // v1.1 legacy — rebuild player/ball/cone/goal only (arrows were not saved)
            objects.forEach(od => {
                let obj = null;
                if (od.type === 'player') {
                    const colors  = { red:'#e24b4a', blue:'#185fa5', yellow:'#f5a623' };
                    const borders = { red:'#8b1a1a', blue:'#0d3d7a', yellow:'#8b5e00' };
                    const col = colors[od.team]  || '#e24b4a';
                    const brd = borders[od.team] || '#8b1a1a';
                    const circle = new fabric.Circle({ radius:18, fill:col, stroke:brd, strokeWidth:2.5, originX:'center', originY:'center' });
                    const text   = new fabric.Text(String(od.num || ''), { fontSize:12, fontWeight:'bold', fill:'#fff', fontFamily:'Arial', originX:'center', originY:'center' });
                    obj = new fabric.Group([circle, text], {
                        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
                        _kfId: od.kfId, _type:'player', _team: od.team, _num: od.num,
                    });
                } else if (od.type === 'ball') {
                    const outer = new fabric.Circle({ radius:13, fill:'white', stroke:'#333', strokeWidth:1.5, originX:'center', originY:'center' });
                    const inner = new fabric.Circle({ radius:5, fill:'#333', originX:'center', originY:'center' });
                    obj = new fabric.Group([outer, inner], {
                        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
                        _kfId: od.kfId, _type:'ball',
                    });
                } else if (od.type === 'cone') {
                    const tri = new fabric.Triangle({ width:26, height:30, fill:'#f5a623', stroke:'#c75c00', strokeWidth:1.5, originX:'center', originY:'center' });
                    obj = new fabric.Group([tri], {
                        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
                        _kfId: od.kfId, _type:'cone',
                    });
                } else if (od.type === 'goal') {
                    const rect = new fabric.Rect({ width:70, height:14, fill:'rgba(255,255,255,.15)', stroke:'white', strokeWidth:2.5, originX:'center', originY:'center' });
                    obj = new fabric.Group([rect], {
                        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
                        _kfId: od.kfId, _type:'goal',
                    });
                }
                if (obj) canvas.add(obj);
            });
            keyframes = data.keyframes;
            currentKF = 0;
            restoreKF(0);
            renderTimeline();
            canvas.renderAll();
            undoStack  = [];
            redoStack  = [];
            _lastState = snapshotCanvas();
            updateUndoRedoBtns();
        }
    } catch(e) { console.error('Load error:', e); }
}

// ── Export ────────────────────────────────────────────────────
function bindExport() {
    document.getElementById('btn-do-export').addEventListener('click', async () => {
        const type = document.querySelector('input[name="exp"]:checked').value;
        if (type === 'png') exportPNG();
        else if (type === 'video') await exportVideo();
        else if (type === 'gif')   await exportGIF();
    });
}

function exportPNG() {
    const url = canvas.toDataURL({ format:'png', multiplier:1 });
    downloadURL(url, 'taktike.png');
    document.getElementById('export-modal').style.display = 'none';
}

async function exportVideo() {
    if (keyframes.length < 2) { alert('Vendos lojtarët dhe shto të paktën 2 hapa në timeline.'); return; }
    showProgress('Duke regjistruar video...');

    const el     = document.getElementById('tactical-canvas');
    const stream = el.captureStream(30);
    const chunks = [];
    const mime   = MediaRecorder.isTypeSupported('video/webm;codecs=vp9') ? 'video/webm;codecs=vp9' : 'video/webm';
    const rec    = new MediaRecorder(stream, { mimeType: mime });

    rec.ondataavailable = e => { if (e.data.size > 0) chunks.push(e.data); };
    rec.onstop = () => {
        const blob = new Blob(chunks, { type:'video/webm' });
        downloadBlob(blob, 'taktike.webm');
        hideProgress();
        document.getElementById('export-modal').style.display = 'none';
    };

    rec.start();
    setProgress(10, 'Duke luajtur animacionin...');

    const speed = parseFloat(document.getElementById('speed-select').value) || 1;
    restoreKF(0);
    await delay(200);
    for (let i = 0; i < keyframes.length - 1; i++) {
        await animateToKF(i, i+1, speed);
        setProgress(10 + Math.round(80 * (i+1) / (keyframes.length-1)), `Faza ${i+2} / ${keyframes.length}...`);
    }
    await delay(500);
    rec.stop();
}

async function exportGIF() {
    if (keyframes.length < 2) { alert('Vendos lojtarët dhe shto të paktën 2 hapa në timeline.'); return; }
    showProgress('Duke gjeneruar GIF...');

    const el    = document.getElementById('tactical-canvas');
    const gif   = new GIF({
        workers: 2, quality: 8,
        width: CANVAS_W, height: CANVAS_H,
        workerScript: 'https://cdnjs.cloudflare.com/ajax/libs/gif.js/0.2.0/gif.worker.js',
    });

    const fps = 12;
    const frames = [];

    const speed = parseFloat(document.getElementById('speed-select').value) || 1;
    restoreKF(0);
    await delay(50);

    for (let i = 0; i < keyframes.length - 1; i++) {
        const fromKF  = keyframes[i];
        const toKF    = keyframes[i+1];
        const dur     = toKF.duration / speed;
        const nFrames = Math.max(2, Math.round(dur * fps / 1000));
        const objects = getMovableObjects();

        for (let f = 0; f <= nFrames; f++) {
            const t = f / nFrames;
            objects.forEach(obj => {
                const from = fromKF.state[obj._kfId];
                const to   = toKF.state[obj._kfId];
                if (from && to) {
                    obj.set({ left: from.left + (to.left - from.left) * t, top: from.top + (to.top - from.top) * t });
                    obj.setCoords();
                }
            });
            canvas.renderAll();
            await delay(1);
            frames.push({ data: el.toDataURL('image/png'), delay: Math.round(1000 / fps) });
        }
        setProgress(10 + Math.round(60 * (i+1) / (keyframes.length-1)), `Kornizë ${i+1}...`);
    }

    // Hold last frame
    frames.push({ data: frames[frames.length-1].data, delay: 1000 });

    setProgress(70, 'Duke koduar GIF...');

    frames.forEach(f => {
        const img = new Image();
        img.src = f.data;
        gif.addFrame(img, { delay: f.delay, copy: true });
    });

    gif.on('progress', p => setProgress(70 + Math.round(p*25), 'Duke koduar...'));
    gif.on('finished', blob => {
        downloadBlob(blob, 'taktike.gif');
        hideProgress();
        document.getElementById('export-modal').style.display = 'none';
        restoreKF(0);
    });
    gif.render();
}

function showProgress(label) {
    const pw = document.getElementById('exp-progress');
    pw.style.display = 'block';
    document.getElementById('prog-fill').style.width = '0%';
    document.getElementById('prog-label').textContent = label;
    document.getElementById('btn-do-export').disabled = true;
}
function setProgress(pct, label) {
    document.getElementById('prog-fill').style.width = pct + '%';
    document.getElementById('prog-label').textContent = label;
}
function hideProgress() {
    document.getElementById('exp-progress').style.display = 'none';
    document.getElementById('btn-do-export').disabled = false;
}

function downloadURL(url, name) {
    const a = document.createElement('a'); a.href = url; a.download = name; a.click();
}
function downloadBlob(blob, name) {
    downloadURL(URL.createObjectURL(blob), name);
}

// ── AI Tactical Suggestions ───────────────────────────────────
let aiTeam = 'red';

function getCanvasStartingPositions() {
    const sxM  = (CANVAS_W - 50) / 105;
    const syM  = (CANVAS_H - 50) / 68;
    const L    = 25, cy = CANVAS_H / 2;
    const toXm  = x => Math.round(((x - L)  / sxM) * 10) / 10;
    const toDym = y => Math.round(((y - cy) / syM) * 10) / 10;

    const red = [], blue = [];
    canvas.getObjects().filter(o => o._type === 'player').forEach(o => {
        const entry = { num: o._num, xm: toXm(o.left), dym: toDym(o.top) };
        if (o._team === 'red')       red.push(entry);
        else if (o._team === 'blue') blue.push(entry);
    });

    const ballObj = canvas.getObjects().find(o => o._type === 'ball');
    const ball    = ballObj ? { xm: toXm(ballObj.left), dym: toDym(ballObj.top) } : null;

    return { red, blue, ball };
}

// ── Option 1: Extract all keyframes as phases (xm/dym) ────────
function getCanvasAllPhases() {
    if (!keyframes || keyframes.length === 0) return [];
    const sxM = (CANVAS_W - 50) / 105;
    const syM = (CANVAS_H - 50) / 68;
    const L = 25, cy = CANVAS_H / 2;
    const toXm  = x => Math.round(((x - L)  / sxM) * 10) / 10;
    const toDym = y => Math.round(((y - cy) / syM) * 10) / 10;
    const objects = canvas.getObjects().filter(o => o._type === 'player' || o._type === 'ball');

    return keyframes.map((kf, i) => {
        const phase = { label: kf.label || `Faza ${i+1}`, red: [], blue: [], ball: null };
        objects.forEach(obj => {
            const st = kf.state[obj._kfId];
            if (!st) return;
            const left = st.left ?? obj.left;
            const top  = st.top  ?? obj.top;
            if (obj._type === 'player' && obj._team) {
                phase[obj._team].push({ num: obj._num, xm: toXm(left), dym: toDym(top) });
            } else if (obj._type === 'ball') {
                phase.ball = { xm: toXm(left), dym: toDym(top) };
            }
        });
        phase.red.sort( (a,b) => a.num - b.num);
        phase.blue.sort((a,b) => a.num - b.num);
        return phase;
    });
}

// ── Option 3: Analyze scene ────────────────────────────────────
@if($scene)
const ANALYZE_URL       = '{{ route('trainer.tactical.analyze', $scene) }}';
const CLEAR_ANALYSIS_URL = '{{ route('trainer.tactical.clear-analysis', $scene) }}';

// Analiza e ruajtur në DB (null nëse nuk ka)
const SAVED_ANALYSIS = @json($scene->ai_analysis ? json_decode($scene->ai_analysis, true) : null);

function renderAnalysis(a) {
    document.getElementById('analyze-overall').textContent = a.overall || '';

    const issuesEl = document.getElementById('analyze-issues');
    if (a.issues && a.issues.length) {
        issuesEl.innerHTML = '<div style="font-size:10px;font-weight:700;color:#e24b4a;margin-bottom:6px;">⚠ Problemet e gjetura</div>' +
            a.issues.map(is => `<div style="background:#e24b4a18;border-left:3px solid #e24b4a;padding:6px 10px;border-radius:4px;margin-bottom:5px;font-size:11px;color:#e2e8f0;">
                <span style="color:#e24b4a;font-weight:700;">Faza ${is.phase}</span> — ${is.description}
            </div>`).join('');
    } else {
        issuesEl.innerHTML = '<div style="font-size:11px;color:#1a9e5c;">✓ Asnjë problem i dukshëm</div>';
    }

    const posEl = document.getElementById('analyze-positives');
    if (a.positives && a.positives.length) {
        posEl.innerHTML = '<div style="font-size:10px;font-weight:700;color:#1a9e5c;margin-bottom:6px;">✓ Pikat pozitive</div>' +
            a.positives.map(p => `<div style="font-size:11px;color:#a0aec0;padding:3px 0;">• ${p}</div>`).join('');
    } else {
        posEl.innerHTML = '';
    }

    const sugEl = document.getElementById('analyze-suggestions');
    if (a.suggestions && a.suggestions.length) {
        sugEl.innerHTML = '<div style="font-size:10px;font-weight:700;color:#185fa5;margin-bottom:6px;margin-top:8px;">💡 Sugjerime</div>' +
            a.suggestions.map(s => `<div style="background:#185fa518;border-left:3px solid #185fa5;padding:6px 10px;border-radius:4px;margin-bottom:5px;font-size:11px;color:#e2e8f0;">→ ${s}</div>`).join('');
    } else {
        sugEl.innerHTML = '';
    }

    document.getElementById('analyze-loading').style.display = 'none';
    document.getElementById('analyze-result').style.display  = 'block';
    document.getElementById('analyze-error').style.display   = 'none';
    document.getElementById('btn-delete-analysis').style.display = 'inline-block';
}

function openAnalyzeModal() {
    const modal = document.getElementById('analyze-modal');
    modal.style.display = 'flex';
    document.getElementById('analyze-loading').style.display = 'none';
    document.getElementById('analyze-result').style.display  = 'none';
    document.getElementById('analyze-error').style.display   = 'none';
    document.getElementById('btn-delete-analysis').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', () => {
    // Butoni kryesor — kryen analizën e re
    document.getElementById('btn-analyze').addEventListener('click', async () => {
        openAnalyzeModal();
        document.getElementById('analyze-loading').style.display = 'block';
        document.getElementById('analyze-loading').textContent   = '⏳ Duke analizuar skenën...';
        const btnStatus = document.getElementById('ai-analyze-status');
        if (btnStatus) btnStatus.textContent = '⏳ Duke analizuar...';

        try {
            const res  = await fetch(ANALYZE_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({}),
            });
            const json = await res.json();
            if (!json.success) throw new Error(json.error || 'Gabim gjatë analizës');

            renderAnalysis(json.analysis);

            // Shfaq butoni "Shiko analizën" nëse nuk ishte
            const showBtn = document.getElementById('btn-show-analysis');
            if (!showBtn) {
                const analyzeBtn = document.getElementById('btn-analyze');
                const div = document.createElement('button');
                div.id = 'btn-show-analysis';
                div.style.cssText = 'width:100%;margin-top:5px;padding:6px;border-radius:6px;border:1px solid #1a9e5c55;background:#1a9e5c18;color:#6ee7b7;font-size:10px;font-weight:600;cursor:pointer;';
                div.textContent = '📊 {{ __('Shiko Analizën e Ruajtur') }}';
                analyzeBtn.insertAdjacentElement('afterend', div);
                div.addEventListener('click', showSavedAnalysis);
            }
            if (btnStatus) btnStatus.textContent = '✓ Analiza u ruajt';
        } catch(err) {
            document.getElementById('analyze-loading').style.display = 'none';
            const errEl = document.getElementById('analyze-error');
            errEl.style.display = 'block';
            errEl.textContent   = '❌ ' + err.message;
            if (btnStatus) btnStatus.textContent = '';
        }
    });

    // Butoni "Shiko Analizën e {{ __('Ruaj') }}tur" — hap modalin me analizën e ruajtur
    const showBtn = document.getElementById('btn-show-analysis');
    if (showBtn) showBtn.addEventListener('click', showSavedAnalysis);

    // Butoni "Fshi Analizën"
    document.getElementById('btn-delete-analysis').addEventListener('click', async () => {
        if (!confirm('Jeni i sigurt që doni ta fshini analizën?')) return;
        try {
            const res = await fetch(CLEAR_ANALYSIS_URL, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            });
            const json = await res.json();
            if (!json.success) throw new Error('Fshirja dështoi');

            document.getElementById('analyze-modal').style.display = 'none';
            const showBtn = document.getElementById('btn-show-analysis');
            if (showBtn) showBtn.remove();
            const btnStatus = document.getElementById('ai-analyze-status');
            if (btnStatus) btnStatus.textContent = '';
        } catch(err) {
            alert('❌ ' + err.message);
        }
    });
});

function showSavedAnalysis() {
    if (!SAVED_ANALYSIS) return;
    openAnalyzeModal();
    renderAnalysis(SAVED_ANALYSIS);
}
@endif

function bindAiPanel() {
    const btn    = document.getElementById('btn-ai');
    const panel  = document.getElementById('ai-panel');
    const genBtn = document.getElementById('btn-ai-generate');
    const status = document.getElementById('ai-status');
    const result = document.getElementById('ai-result');

    btn.addEventListener('click', e => {
        e.stopPropagation();
        panel.classList.toggle('open');
    });

    document.addEventListener('click', e => {
        if (!panel.contains(e.target) && e.target !== btn) panel.classList.remove('open');
    });

    document.querySelectorAll('.ai-team-btn').forEach(b => {
        b.addEventListener('click', () => {
            aiTeam = b.dataset.team;
            document.querySelectorAll('.ai-team-btn').forEach(x => x.classList.remove('active'));
            b.classList.add('active');
        });
    });

    // Libraria e taktikave të gatshme
    const libraryBtn = document.getElementById('btn-ai-library');
    const library    = document.getElementById('ai-library');
    libraryBtn.addEventListener('click', () => {
        library.classList.toggle('open');
        libraryBtn.textContent = library.classList.contains('open')
            ? '📚 Taktika të Gatshme ▴'
            : '📚 Taktika të Gatshme ▾';
    });
    document.querySelectorAll('.ai-tactic').forEach(t => {
        t.addEventListener('click', () => {
            document.getElementById('ai-prompt').value = t.dataset.prompt;
            library.classList.remove('open');
            libraryBtn.textContent = '📚 Taktika të Gatshme ▾';
        });
    });

    genBtn.addEventListener('click', async () => {
        const prompt = document.getElementById('ai-prompt').value.trim();
        if (!prompt) { document.getElementById('ai-prompt').focus(); return; }

        genBtn.disabled      = true;
        result.style.display = 'none';

        // Lexo pozicionet aktuale nga canvas
        const startingPositions = getCanvasStartingPositions();
        const hasPositions = startingPositions.red.length > 0 || startingPositions.blue.length > 0;
        status.textContent = hasPositions ? '⏳ Duke gjeneruar nga pozicionet aktuale...' : '⏳ Duke gjeneruar...';

        try {
            const res = await fetch(AI_SUGGEST_URL, {
                method:  'POST',
                headers: {
                    'Content-Type':  'application/json',
                    'Accept':        'application/json',
                    'X-CSRF-TOKEN':  CSRF,
                },
                body: JSON.stringify({
                    prompt,
                    team:                aiTeam,
                    coach:               document.getElementById('ai-coach').value || null,
                    formation:           null,
                    starting_positions:  hasPositions ? startingPositions : null,
                    players_context:     null,
                    manual_phases:       keyframes.length > 1 ? getCanvasAllPhases() : null,
                }),
            });

            let json;
            try { json = await res.json(); }
            catch { throw new Error(`Serveri ktheu gabim HTTP ${res.status}.`); }

            if (!json.success) throw new Error(json.error || json.message || 'Gabim i panjohur');

            const phases = json.data.phases || [];
            if (phases.length === 0) throw new Error('AI nuk ktheu asnjë fazë.');

            loadAiPhasesAsKeyframes(phases, json.team);

            // Auto-emërto skenën nga përshkrimi i AI-it (vetëm nëse ende ka emrin default)
            const titleEl = document.getElementById('scene-title');
            const isDefault = ['Skenë e re', 'Skenë e Re', 'scene e re', ''].includes(titleEl.value.trim());
            if (isDefault && json.data.description) {
                titleEl.value = json.data.description;
            }

            status.textContent   = '';
            result.style.display = 'block';
            result.textContent   = `✅ ${json.data.description} — ${phases.length} faza · Shtyp ▶ Ludo`;

        } catch (err) {
            status.textContent = '❌ ' + err.message;
        } finally {
            genBtn.disabled = false;
        }
    });
}

function addArrowToKF(x1, y1, x2, y2, style, kfIdx, color = arrowColor) {
    const dashed = style === 'dashed';
    const angle  = Math.atan2(y2 - y1, x2 - x1);
    const len    = Math.sqrt((x2 - x1) ** 2 + (y2 - y1) ** 2);
    if (len < 10) return null;
    const sw   = 2.5;
    const line = new fabric.Line([x1, y1, x2 - Math.cos(angle) * 12, y2 - Math.sin(angle) * 12], {
        stroke: color, strokeWidth: sw, strokeDashArray: dashed ? [10, 7] : [],
        originX: 'left', originY: 'top',
    });
    const head = new fabric.Triangle({
        width: 14, height: 16, fill: color,
        left: x2, top: y2,
        angle: (angle * 180 / Math.PI) + 90,
        originX: 'center', originY: 'center',
    });
    const group = new fabric.Group([line, head], {
        hasControls: true, hasBorders: true, cornerSize: 7, cornerStyle: 'circle', cornerColor: '#1a9e5c',
        perPixelTargetFind: true,
        _kfId: uid(), _type: 'arrow', _style: style, _color: color,
        visible: false,
    });
    canvas.add(group);
    if (keyframes[kfIdx]) keyframes[kfIdx].state[group._kfId] = captureObjectState(group);
    return group;
}

function loadAiPhasesAsKeyframes(phases, attackingTeam) {
    const sxM = (CANVAS_W - 50) / 105;
    const syM = (CANVAS_H - 50) / 68;
    const L   = 25, cy = CANVAS_H / 2;
    const toX = xm  => Math.round(L + xm  * sxM);
    const toY = dym => Math.round(cy + dym * syM);
    const dur = parseInt(document.getElementById('kf-duration')?.value) || 1200;

    pushToUndo();

    // Hiq të gjithë lojtarët (të dy ekipet), shigjetat dhe topin
    canvas.getObjects().filter(o => o._type === 'player')
        .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });
    canvas.getObjects().filter(o => o._type === 'arrow' || o._type === 'ball')
        .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });

    keyframes = [];
    currentKF = 0;

    // ── Kalon 1: ndërto keyframe-et me të dy ekipet dhe top ──────────
    const p0 = phases[0];
    (p0.red  || []).forEach(({ num, xm, dym }) => placePlayer('red',  num, toX(xm), toY(dym)));
    (p0.blue || []).forEach(({ num, xm, dym }) => placePlayer('blue', num, toX(xm), toY(dym)));
    if (p0.ball) placeBallRaw(toX(p0.ball.xm), toY(p0.ball.dym));

    keyframes.push({ id: uid(), label: p0.label || 'Faza 1', duration: dur, state: {} });
    captureKF();

    for (let i = 1; i < phases.length; i++) {
        const ph = phases[i];
        const newState = {};
        Object.entries(keyframes[currentKF].state).forEach(([k, v]) => { newState[k] = { ...v }; });
        keyframes.push({ id: uid(), label: ph.label || `Faza ${i + 1}`, duration: dur, state: newState });
        currentKF = keyframes.length - 1;

        const redPlayers  = canvas.getObjects().filter(o => o._type === 'player' && o._team === 'red');
        const bluePlayers = canvas.getObjects().filter(o => o._type === 'player' && o._team === 'blue');

        (ph.red  || []).forEach(({ num, xm, dym }) => {
            const p = redPlayers.find(pl => pl._num === num);
            if (!p) return;
            p.set({ left: toX(xm), top: toY(dym) }); p.setCoords();
        });
        (ph.blue || []).forEach(({ num, xm, dym }) => {
            const p = bluePlayers.find(pl => pl._num === num);
            if (!p) return;
            p.set({ left: toX(xm), top: toY(dym) }); p.setCoords();
        });

        if (ph.ball) {
            const ball = canvas.getObjects().find(o => o._type === 'ball');
            if (ball) { ball.set({ left: toX(ph.ball.xm), top: toY(ph.ball.dym) }); ball.setCoords(); }
        }

        captureKF();
    }

    // ── Kalon 2: shigjeta lëvizjeje automatike për të dy ekipet ──────
    const MIN_MOVE  = 8;
    const teamColor = { red: '#e24b4a', blue: '#185fa5' };
    const ballColor = '#f5a623';

    for (let i = 0; i < phases.length - 1; i++) {
        const curr = phases[i];
        const next = phases[i + 1];

        ['red', 'blue'].forEach(t => {
            (curr[t] || []).forEach(({ num, xm: x1m, dym: dy1m }) => {
                const nxt = (next[t] || []).find(p => p.num === num);
                if (!nxt) return;
                const x1 = toX(x1m), y1 = toY(dy1m);
                const x2 = toX(nxt.xm), y2 = toY(nxt.dym);
                if (Math.sqrt((x2 - x1) ** 2 + (y2 - y1) ** 2) < MIN_MOVE) return;
                addArrowToKF(x1, y1, x2, y2, 'solid', i, teamColor[t]);
            });
        });

        if (curr.ball && next.ball) {
            const x1 = toX(curr.ball.xm), y1 = toY(curr.ball.dym);
            const x2 = toX(next.ball.xm), y2 = toY(next.ball.dym);
            if (Math.sqrt((x2 - x1) ** 2 + (y2 - y1) ** 2) >= MIN_MOVE) {
                addArrowToKF(x1, y1, x2, y2, 'dashed', i, ballColor);
            }
        }
    }

    restoreKF(0);
    renderTimeline();
    commitChange();
    canvas.renderAll();
    hasUnsavedChanges = true;
}

function applyAiSuggestion(data, team) {
    const sxM = (CANVAS_W - 50) / 105;
    const syM = (CANVAS_H - 50) / 68;
    const L   = 25, R = CANVAS_W - 25, cy = CANVAS_H / 2;

    pushToUndo();

    // Hiq lojtarët ekzistues të ekipit
    canvas.getObjects()
        .filter(o => o._type === 'player' && o._team === team)
        .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });

    // Vendos lojtarët e rinj
    (data.players || []).forEach(({ num, xm, dym }) => {
        const x = team === 'red'
            ? Math.round(L + xm * sxM)
            : Math.round(R - xm * sxM);
        const y = Math.round(cy + dym * syM);
        placePlayer(team, num, x, y);
    });

    // Vendos shigjetat
    (data.arrows || []).forEach(({ x1m, dy1m, x2m, dy2m, style }) => {
        const toX = team === 'red' ? (x) => Math.round(L + x * sxM) : (x) => Math.round(R - x * sxM);
        const x1 = toX(x1m), y1 = Math.round(cy + dy1m * syM);
        const x2 = toX(x2m), y2 = Math.round(cy + dy2m * syM);
        addArrow(x1, y1, x2, y2, style === 'dashed' ? 'dashed' : 'solid');
    });

    commitChange();
    captureKF();
    canvas.renderAll();
    hasUnsavedChanges = true;
}

// ── Vulnerability Scanner ─────────────────────────────────────

function vulnShowSetup() {
    document.getElementById('vuln-setup').style.display   = 'block';
    document.getElementById('vuln-results').style.display = 'none';
    document.getElementById('vuln-panel').classList.add('open');
    const btn = document.getElementById('btn-vuln-scan');
    btn.style.background  = 'rgba(245,166,35,.15)';
    btn.style.borderColor = '#f5a62388';
    btn.style.color       = '#f5a623';
    btn.textContent       = '🛡 Skanon';
    btn.disabled          = false;
}

function vulnShowResults() {
    document.getElementById('vuln-setup').style.display   = 'none';
    document.getElementById('vuln-results').style.display = 'block';
}

function clearVulnerabilityZones() {
    canvas.getObjects().filter(o => o._isVulnZone).forEach(o => canvas.remove(o));
    canvas.renderAll();
    currentVulnZones   = [];
    currentVulnSummary = '';
    document.getElementById('vuln-panel').classList.remove('open');
    const btn = document.getElementById('btn-vuln-scan');
    btn.style.background  = '';
    btn.style.borderColor = '';
    btn.style.color       = '#f5a623';
    btn.textContent       = '🛡 Skanon';
    btn.disabled          = false;
}

function drawVulnerabilityZones(zones, summary) {
    canvas.getObjects().filter(o => o._isVulnZone).forEach(o => canvas.remove(o));

    const sxM = (CANVAS_W - 50) / 105;
    const syM = (CANVAS_H - 50) / 68;
    const toX  = xm  => 25 + xm  * sxM;
    const toY  = dym => CANVAS_H / 2 + dym * syM;

    const palette = {
        critical: { fill:'rgba(226,75,74,.22)', stroke:'#e24b4a' },
        warning:  { fill:'rgba(245,166,35,.18)', stroke:'#f5a623' },
    };

    zones.forEach(zone => {
        const c  = palette[zone.severity] || palette.warning;
        const cx = toX(zone.xm);
        const cy = toY(zone.dym);
        const rx = (zone.rx || 10) * sxM;
        const ry = (zone.ry ||  8) * syM;

        canvas.add(new fabric.Ellipse({
            left: cx, top: cy, rx, ry,
            originX:'center', originY:'center',
            fill: c.fill, stroke: c.stroke, strokeWidth:2,
            strokeDashArray:[8,5],
            selectable:false, evented:false, _isVulnZone:true,
        }));

        canvas.add(new fabric.Text(zone.label || '', {
            left: cx, top: cy,
            originX:'center', originY:'center',
            fontSize:10, fontFamily:'Arial', fontWeight:'700',
            fill: c.stroke,
            selectable:false, evented:false, _isVulnZone:true,
            shadow: new fabric.Shadow({ color:'rgba(0,0,0,.9)', blur:4 }),
        }));
    });

    canvas.renderAll();

    currentVulnZones   = zones;
    currentVulnSummary = summary || '';

    document.getElementById('vuln-summary').textContent = summary || '';
    document.getElementById('vuln-fix-status').textContent = '';

    const list = document.getElementById('vuln-zones-list');
    list.innerHTML = zones.map(z => {
        const dot     = z.severity === 'critical' ? '#e24b4a' : '#f5a623';
        const stepStr = z.step ? `<span style="background:#185fa520;color:#185fa5;border-radius:3px;padding:0 4px;font-size:8px;font-weight:700;margin-left:4px;">Faza ${z.step}</span>` : '';
        return `<div class="vuln-zone-row">
            <div class="vuln-dot" style="background:${dot};"></div>
            <div>
                <div style="color:#e2e8f0;font-weight:700;">${z.label}${stepStr} <span style="font-size:9px;color:#4a5568;">${z.type||''}</span></div>
                <div style="color:#718096;margin-top:1px;">${z.description||''}</div>
            </div>
        </div>`;
    }).join('');

    vulnShowResults();

    const btn = document.getElementById('btn-vuln-scan');
    btn.style.background  = 'rgba(226,75,74,.2)';
    btn.style.borderColor = '#e24b4a';
    btn.style.color       = '#e24b4a';
    btn.textContent       = '🛡 Aktiv';
    btn.disabled          = false;
}

function runVulnerabilityScan() {
    let allPhases = getCanvasAllPhases();
    if (!allPhases.length) {
        alert('Vendos lojtarët në fushë para skanimit.');
        return;
    }

    // Filter out goal keyframes: ball.xm >= 103 (right goal) or ball.xm <= 2 (left goal)
    allPhases = allPhases.filter(phase => {
        if (!phase.ball) return true;
        return !(phase.ball.xm >= 103 || phase.ball.xm <= 2);
    });

    if (!allPhases.length) {
        alert('Nuk ka faza të analizueshme (vetëm goli u gjet).');
        return;
    }

    const runBtn = document.getElementById('btn-vuln-run');
    runBtn.disabled    = true;
    runBtn.textContent = `⏳ Skanon ${allPhases.length} hap${allPhases.length !== 1 ? 'a' : ''}...`;

    const attackingTeam = document.querySelector('.ai-team-btn.active')?.dataset.team || 'red';
    const scanType      = document.getElementById('vuln-scan-type')?.value || 'all';

    fetch('/trainer/tactical/vulnerability-scan', {
        method: 'POST',
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ keyframes: allPhases, team: attackingTeam, scan_type: scanType }),
    })
    .then(r => r.json())
    .then(resp => {
        runBtn.disabled    = false;
        runBtn.textContent = '🛡 Skanon Tani';
        if (!resp.success) { alert('Gabim: ' + (resp.error||'gabim i panjohur')); return; }
        drawVulnerabilityZones(resp.data.zones || [], resp.data.summary || '');
    })
    .catch(err => {
        runBtn.disabled    = false;
        runBtn.textContent = '🛡 Skanon Tani';
        alert('Gabim: ' + err.message);
    });
}

function saveVulnerabilityScan() {
    if (!SCENE_ID) { alert('{{ __('Ruaj') }} skenën fillimisht.'); return; }
    const saveBtn = document.getElementById('btn-vuln-save');
    if (!saveBtn) return;
    saveBtn.disabled    = true;
    saveBtn.textContent = '⏳...';

    fetch(`/trainer/tactical/${SCENE_ID}/vulnerability-save`, {
        method: 'POST',
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ zones: currentVulnZones, summary: currentVulnSummary }),
    })
    .then(r => r.json())
    .then(resp => {
        saveBtn.disabled = false;
        if (resp.success) {
            saveBtn.textContent = '✓ {{ __('Ruaj') }}tur';
            saveBtn.style.color = '#1a9e5c';
            const ind = document.getElementById('vuln-saved-indicator');
            if (ind) ind.style.display = 'block';
            setTimeout(() => { saveBtn.textContent = '💾 {{ __('Ruaj') }}'; saveBtn.style.color = ''; }, 2500);
        } else {
            saveBtn.textContent = '💾 {{ __('Ruaj') }}';
            alert('Gabim gjatë ruajtjes: ' + resp.error);
        }
    })
    .catch(() => { saveBtn.disabled = false; saveBtn.textContent = '💾 {{ __('Ruaj') }}'; });
}

function applyVulnerabilityFix(adjustments) {
    captureKF();

    const sxM = (CANVAS_W - 50) / 105;
    const syM = (CANVAS_H - 50) / 68;
    const toX  = xm  => 25 + xm  * sxM;
    const toY  = dym => CANVAS_H / 2 + dym * syM;

    const newState = {};
    Object.entries(keyframes[currentKF].state).forEach(([k, v]) => { newState[k] = { ...v }; });

    adjustments.forEach(adj => {
        const player = canvas.getObjects().find(
            o => o._type === 'player' && o._team === adj.team && o._num === adj.num
        );
        if (!player) return;
        newState[player._kfId] = {
            ...(newState[player._kfId] || {}),
            left: toX(adj.xm), top: toY(adj.dym),
            angle: 0, scaleX: 1, scaleY: 1, visible: true,
        };
    });

    const newKF = {
        id: uid(),
        label: 'Permisuar',
        duration: keyframes[currentKF]?.duration || 800,
        state: newState,
    };

    keyframes.splice(currentKF + 1, 0, newKF);
    currentKF = currentKF + 1;
    renderTimeline();
    restoreKF(currentKF);
    updateKFThumb(currentKF);
    hasUnsavedChanges = true;
}

function fixFromVulnerability() {
    if (!currentVulnZones.length) return;

    const fixBtn = document.getElementById('btn-vuln-fix');
    fixBtn.disabled    = true;
    fixBtn.textContent = '⏳...';

    const pos           = getCanvasStartingPositions();
    const attackingTeam = document.querySelector('.ai-team-btn.active')?.dataset.team || 'red';

    fetch('/trainer/tactical/vulnerability-fix', {
        method: 'POST',
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ positions: pos, zones: currentVulnZones, team: attackingTeam }),
    })
    .then(r => r.json())
    .then(resp => {
        fixBtn.disabled    = false;
        fixBtn.textContent = '🔧 Permisoje';
        if (!resp.success) { alert('Gabim: ' + resp.error); return; }

        applyVulnerabilityFix(resp.data.adjustments || []);

        const st = document.getElementById('vuln-fix-status');
        st.textContent = '✓ ' + (resp.data.summary || 'Hap i ri u krijua');
        st.style.color = '#1a9e5c';
    })
    .catch(err => {
        fixBtn.disabled    = false;
        fixBtn.textContent = '🔧 Permisoje';
        alert('Gabim: ' + err.message);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    // Toolbar button — toggle panel
    document.getElementById('btn-vuln-scan').addEventListener('click', () => {
        const panel = document.getElementById('vuln-panel');
        if (panel.classList.contains('open')) {
            clearVulnerabilityZones();
        } else {
            vulnShowSetup();
        }
    });

    document.getElementById('btn-vuln-close').addEventListener('click', clearVulnerabilityZones);
    document.getElementById('btn-vuln-run').addEventListener('click', runVulnerabilityScan);
    document.getElementById('btn-vuln-rescan').addEventListener('click', vulnShowSetup);

    const saveBtn = document.getElementById('btn-vuln-save');
    if (saveBtn) saveBtn.addEventListener('click', saveVulnerabilityScan);

    document.getElementById('btn-vuln-fix').addEventListener('click', fixFromVulnerability);

    // Restore saved scan on load
    if (SAVED_VULN && SAVED_VULN.zones && SAVED_VULN.zones.length) {
        const ind = document.getElementById('vuln-saved-indicator');
        if (ind) ind.style.display = 'block';
        // Defer until canvas is ready
        setTimeout(() => drawVulnerabilityZones(SAVED_VULN.zones, SAVED_VULN.summary || ''), 800);
    }
});

document.addEventListener('DOMContentLoaded', () => { bindAiPanel(); });
</script>
@endpush
