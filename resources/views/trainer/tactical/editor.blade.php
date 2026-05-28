@extends('layouts.trainer')
@section('title', $scene ? 'Edito Skenën' : 'Skenë e Re')

@push('styles')
<style>
/* ── Layout ── */
.tac-wrap { display:flex;flex-direction:column;height:calc(100vh - 60px);background:#1a1a2e;border-radius:12px;overflow:hidden;user-select:none; }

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

/* ── Formation Picker ── */
.formation-wrap { position:relative; }
.formation-panel { display:none;position:absolute;top:calc(100% + 6px);left:0;background:#16213e;border:1px solid #0f3460;border-radius:8px;padding:6px;z-index:300;min-width:110px;box-shadow:0 4px 20px rgba(0,0,0,.6); }
.formation-panel.open { display:block; }
.f-btn { display:block;width:100%;text-align:left;padding:7px 10px;border-radius:5px;border:none;background:transparent;color:#a0aec0;font-size:12px;font-weight:700;cursor:pointer;letter-spacing:.05em;transition:all .15s; }
.f-btn:hover { background:#0f3460;color:#fff; }
.f-btn.f-active { background:#1a9e5c20;color:#1a9e5c; }
.f-team-btn { transition:all .15s; }
.f-team-btn.f-team-active[data-team="red"]  { background:#e24b4a40!important;color:#e24b4a!important;border-color:#e24b4a!important; }
.f-team-btn.f-team-active[data-team="blue"] { background:#185fa540!important;color:#185fa5!important;border-color:#185fa5!important; }

/* ── Lineup Loader ── */
.lineup-wrap { position:relative; }
.lineup-panel { display:none;position:absolute;top:calc(100% + 6px);left:0;background:#16213e;border:1px solid #0f3460;border-radius:8px;padding:8px;z-index:300;min-width:200px;box-shadow:0 4px 20px rgba(0,0,0,.6); }
.lineup-panel.open { display:block; }
.lp-title { font-size:10px;font-weight:700;text-transform:uppercase;color:#718096;margin-bottom:6px;letter-spacing:.05em; }
.lp-match { display:block;width:100%;text-align:left;padding:7px 10px;border-radius:5px;border:none;background:transparent;color:#a0aec0;font-size:12px;cursor:pointer;transition:all .15s; }
.lp-match:hover { background:#0f3460;color:#fff; }
.lp-empty { font-size:11px;color:#4a5568;padding:4px 6px; }

/* ── Template Panel ── */
.tpl-wrap { position:relative; }
.tpl-panel { display:none;position:absolute;top:calc(100% + 6px);left:0;background:#16213e;border:1px solid #0f3460;border-radius:8px;padding:8px;z-index:300;min-width:190px;box-shadow:0 4px 20px rgba(0,0,0,.6); }
.tpl-panel.open { display:block; }
.tpl-btn { display:block;width:100%;text-align:left;padding:7px 10px;border-radius:5px;border:none;background:transparent;color:#a0aec0;font-size:12px;cursor:pointer;transition:all .15s; }
.tpl-btn:hover { background:#0f3460;color:#fff; }
.tpl-btn span { display:block;font-size:10px;color:#4a5568;font-weight:400;margin-top:1px; }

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
.ai-status { font-size:10px;color:#718096;margin-top:6px;text-align:center;min-height:14px;user-select:text; }
.ai-result { margin-top:7px;padding:7px 9px;background:#0d1117;border-radius:6px;border:1px solid #0f3460;font-size:10px;color:#a0aec0;display:none;user-select:text; }

/* ── Export Modal ── */
.export-modal { display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);align-items:center;justify-content:center;z-index:999; }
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
        <a href="{{ route('trainer.tactical.index') }}" class="t-btn" id="btn-back" style="padding:5px 8px;">←</a>
        <div class="t-sep"></div>

        <input type="text" class="t-title" id="scene-title"
               value="{{ $scene?->title ?? 'Skenë e re' }}" placeholder="Titulli i skenës..." maxlength="100">
        <div class="t-sep"></div>

        {{-- Edit actions --}}
        <button class="t-btn" id="btn-undo" title="Mbrapa (Ctrl+Z)">↩ Mbrapa</button>
        <button class="t-btn" id="btn-redo" title="Para (Ctrl+Y)">↪ Para</button>
        <div class="formation-wrap">
            <button class="t-btn" id="btn-formation" title="Vendos formacion">⚽ Formacion ▾</button>
            <div class="formation-panel" id="formation-panel">
                <div style="display:flex;gap:4px;margin-bottom:6px;">
                    <button class="f-team-btn f-team-active" data-team="red"  style="flex:1;padding:4px;border-radius:5px;border:1px solid #e24b4a;background:#e24b4a20;color:#e24b4a;font-size:11px;font-weight:700;cursor:pointer;">🔴 Shtëpi</button>
                    <button class="f-team-btn"                data-team="blue" style="flex:1;padding:4px;border-radius:5px;border:1px solid #0f3460;background:transparent;color:#718096;font-size:11px;font-weight:700;cursor:pointer;">🔵 Mysafir</button>
                </div>
                <button class="f-btn" data-f="4-4-2">4-4-2</button>
                <button class="f-btn" data-f="4-3-3">4-3-3</button>
                <button class="f-btn" data-f="4-2-3-1">4-2-3-1</button>
                <button class="f-btn" data-f="3-5-2">3-5-2</button>
                <button class="f-btn" data-f="5-3-2">5-3-2</button>
                <button class="f-btn" data-f="4-1-4-1">4-1-4-1</button>
            </div>
        </div>
        <div class="lineup-wrap">
            <button class="t-btn" id="btn-lineup-load" title="Ngarko formacionin nga ndeshja">📋 Lineup ▾</button>
            <div class="lineup-panel" id="lineup-panel">
                <div class="lp-title">Ekipi shtëpi</div>
                <button class="lp-match" id="btn-standard-lineup" style="color:#1a9e5c;font-weight:700;">
                    ⚽ Standard (pa emra)
                    <span style="font-size:10px;color:#4a5568;display:block;font-weight:400;">11 lojtarë pa emra — reset</span>
                </button>
                @if($matchesWithLineup->isNotEmpty())
                <div style="height:1px;background:#0f3460;margin:4px 0;"></div>
                <div class="lp-title" style="margin-top:4px;">Nga ndeshja</div>
                @foreach($matchesWithLineup as $m)
                <button class="lp-match"
                        data-match-id="{{ $m->id }}"
                        data-url="{{ route('trainer.matches.lineup.json', $m) }}">
                    vs {{ $m->opponent }}
                    <span style="font-size:10px;color:#4a5568;display:block;">{{ $m->scheduled_at->format('d M Y') }}</span>
                </button>
                @endforeach
                @endif
            </div>
        </div>
        <div class="tpl-wrap">
            <button class="t-btn" id="btn-template" title="Skena të gatshme taktike">📁 Template ▾</button>
            <div class="tpl-panel" id="template-panel">
                <div class="lp-title">Skena të gatshme</div>
                <button class="tpl-btn" data-tpl="corner">
                    🚩 Goditje Këndi
                    <span>Sulm nga këndi — pozicionet e të dy ekipeve</span>
                </button>
                <button class="tpl-btn" data-tpl="freekick">
                    🥅 Goditje e Lirë
                    <span>Muri i mbrojtjes + goditësi + vrapuesit</span>
                </button>
                <button class="tpl-btn" data-tpl="counter">
                    ⚡ Kundërsulm
                    <span>Tranzicion i shpejtë — ekipi kundërshtare lart</span>
                </button>
                <button class="tpl-btn" data-tpl="highpress">
                    🔺 Presing i Lartë
                    <span>Presion i lartë — të dy ekipet në gjysmën e tyre</span>
                </button>
                @if($myTemplates->isNotEmpty())
                <div style="height:1px;background:#0f3460;margin:6px 0;"></div>
                <div class="lp-title">Templateet e mia</div>
                <div id="my-templates-list">
                @foreach($myTemplates as $tpl)
                <div style="display:flex;align-items:center;gap:2px;">
                    <button class="tpl-btn custom-tpl" data-tpl-id="{{ $tpl->id }}"
                            style="flex:1;" title="{{ $tpl->title }}">
                        📌 {{ Str::limit($tpl->title, 22) }}
                    </button>
                    <button class="tpl-del-btn" data-tpl-id="{{ $tpl->id }}"
                            title="Fshi templatein"
                            style="border:none;background:transparent;color:#4a5568;cursor:pointer;padding:4px 6px;border-radius:4px;font-size:11px;flex-shrink:0;">✕</button>
                </div>
                @endforeach
                </div>
                @else
                <div id="my-templates-list"></div>
                @endif
            </div>
        </div>
        <div class="ai-wrap">
            <button class="t-btn" id="btn-ai" title="Gjenero taktikë me AI" style="background:linear-gradient(135deg,#1a9e5c22,#185fa522);border-color:#1a9e5c;">🤖 AI ▾</button>
            <div class="ai-panel" id="ai-panel">
                <div style="font-size:10px;font-weight:700;color:#1a9e5c;letter-spacing:.06em;margin-bottom:7px;">TAKTIKË ME AI</div>
                <textarea id="ai-prompt" rows="3" placeholder="P.sh: Kundërsulm i shpejtë me krahët e hapur dhe presing të lartë..."></textarea>
                <div class="ai-team-row">
                    <button class="ai-team-btn active" data-team="red">🔴 Shtëpi</button>
                    <button class="ai-team-btn" data-team="blue">🔵 Mysafir</button>
                </div>
                <button class="ai-gen-btn" id="btn-ai-generate">✨ Gjenero Taktikën</button>
                <div class="ai-status" id="ai-status"></div>
                <div class="ai-result" id="ai-result"></div>
            </div>
        </div>
        <button class="t-btn" data-tool="text" title="Shto tekst">T Tekst</button>
        <button class="t-btn" id="btn-del" title="Fshi të zgjedhurën" style="color:#e24b4a">🗑 Fshi</button>
        <div class="t-sep"></div>

        {{-- Playback --}}
        <button class="t-btn" id="btn-step-back" title="Hapi i mëparshëm">⏮</button>
        <button class="t-btn active" id="btn-play" title="Ludo animacionin">▶ Ludo</button>
        <button class="t-btn" id="btn-step-fwd" title="Hapi tjetër">⏭</button>
        <button class="t-btn" id="btn-stop" title="Ndalo">⏹</button>
        <select class="speed-select" id="speed-select" title="Shpejtësia">
            <option value="0.5">0.5×</option>
            <option value="1" selected>1×</option>
            <option value="1.5">1.5×</option>
            <option value="2">2×</option>
        </select>
        <div class="t-sep"></div>

        {{-- Loop toggle --}}
        <button class="t-btn" id="btn-loop" title="Cikël">🔁 Cikël</button>
        <div class="t-sep"></div>

        {{-- Export --}}
        <button class="t-btn" id="btn-export" title="Eksporto">⬇ Eksporto</button>
        <div class="t-sep"></div>

        {{-- Save --}}
        <button class="t-btn primary" id="btn-save" title="Ruaj">💾 Ruaj</button>
        <button class="t-btn" id="btn-save-as-tpl" title="Ruaj si Template">📌 Si Template</button>
        <span id="save-status" style="font-size:10px;color:#1a9e5c;display:none">✓ Ruajtur</span>
        @if($scene)
        <a href="{{ route('trainer.tactical.show', $scene) }}" id="btn-view" class="t-btn" title="Shiko skenën">👁 Shiko</a>
        @else
        <a href="#" id="btn-view" class="t-btn" style="display:none" title="Shiko skenën">👁 Shiko</a>
        @endif
        <div class="t-sep"></div>
        <button class="t-btn" id="btn-fullscreen" title="Ekran i plotë">⛶</button>
    </div>

    {{-- ══ MAIN ══ --}}
    <div class="tac-main">

        {{-- ── Left Tools ── --}}
        <div class="tac-tools">
            <div class="tool-group">KURSORIN</div>
            <button class="tool-btn active" data-tool="select" title="Zgjidh / lëviz">
                <span class="icon">↖</span>Select
            </button>

            <div class="tool-group">LOJTARËT</div>
            <button class="tool-btn" data-tool="player-red" title="Lojtar (të kuqtë)">
                <svg width="22" height="30" viewBox="-14 -24 28 42" xmlns="http://www.w3.org/2000/svg">
                    <path d="M -8 13 L -9 23 L -2 23 L -2 17 L 2 17 L 2 23 L 9 23 L 8 13 Z" fill="#8b1a1a" stroke="#c0392b" stroke-width="1"/>
                    <path d="M -6 -5 L -12 -1 L -13 8 L -9 9 L -6 13 L 6 13 L 9 9 L 13 8 L 12 -1 L 6 -5 Q 4 -7 2.5 -9 A 3 3 0 0 0 -2.5 -9 Q -4 -7 -6 -5 Z" fill="#e24b4a" stroke="#c0392b" stroke-width="1.5"/>
                    <circle cx="0" cy="-17" r="6" fill="#f0c8a0" stroke="#c8a070" stroke-width="1"/>
                </svg>
                Shtëpi
            </button>
            <button class="tool-btn" data-tool="player-blue" title="Lojtar (kundërshtarët)">
                <svg width="22" height="30" viewBox="-14 -24 28 42" xmlns="http://www.w3.org/2000/svg">
                    <path d="M -8 13 L -9 23 L -2 23 L -2 17 L 2 17 L 2 23 L 9 23 L 8 13 Z" fill="#0d3d7a" stroke="#0d3d7a" stroke-width="1"/>
                    <path d="M -6 -5 L -12 -1 L -13 8 L -9 9 L -6 13 L 6 13 L 9 9 L 13 8 L 12 -1 L 6 -5 Q 4 -7 2.5 -9 A 3 3 0 0 0 -2.5 -9 Q -4 -7 -6 -5 Z" fill="#185fa5" stroke="#0d3d7a" stroke-width="1.5"/>
                    <circle cx="0" cy="-17" r="6" fill="#f0c8a0" stroke="#c8a070" stroke-width="1"/>
                </svg>
                Mysafir
            </button>
            <button class="tool-btn" data-tool="player-yellow" title="Portier">
                <svg width="22" height="30" viewBox="-14 -24 28 42" xmlns="http://www.w3.org/2000/svg">
                    <path d="M -8 13 L -9 23 L -2 23 L -2 17 L 2 17 L 2 23 L 9 23 L 8 13 Z" fill="#5a3e00" stroke="#b7860b" stroke-width="1"/>
                    <path d="M -6 -5 L -12 -1 L -13 8 L -9 9 L -6 13 L 6 13 L 9 9 L 13 8 L 12 -1 L 6 -5 Q 4 -7 2.5 -9 A 3 3 0 0 0 -2.5 -9 Q -4 -7 -6 -5 Z" fill="#f5a623" stroke="#b7860b" stroke-width="1.5"/>
                    <circle cx="0" cy="-17" r="6" fill="#f0c8a0" stroke="#c8a070" stroke-width="1"/>
                </svg>
                Portier
            </button>

            <div class="tool-group">OBJEKTET</div>
            <button class="tool-btn" data-tool="ball" title="Topi">
                <span class="icon">⚽</span>Top
            </button>
            <button class="tool-btn" data-tool="cone" title="Kon">
                <span class="icon">🔶</span>Kon
            </button>
            <button class="tool-btn" data-tool="goal" title="Portë">
                <span class="icon">🥅</span>Portë
            </button>

            <div class="tool-group">VIZATIMI</div>
            <button class="tool-btn" data-tool="arrow-solid" title="Shigjetë e plotë">
                <span class="icon">➡</span>Lëvizje
            </button>
            <button class="tool-btn" data-tool="arrow-dashed" title="Shigjetë e ndërprerë">
                <span class="icon">⤑</span>Pasim
            </button>
            <button class="tool-btn" data-tool="arrow-curved" title="Shigjetë e lakuar">
                <span class="icon">↪</span>Kthesë
            </button>
            <button class="tool-btn" data-tool="zone-rect" title="Zonë drejtkëndore">
                <span class="icon">▭</span>Zonë
            </button>
            <button class="tool-btn" data-tool="zone-circle" title="Zonë rrethore">
                <span class="icon">⭕</span>Rreth
            </button>
            <button class="tool-btn" data-tool="text" title="Tekst">
                <span class="icon">T</span>Tekst
            </button>

            <div class="tool-group">TAKTIKE</div>
            <button class="tool-btn" data-tool="defense-line" title="Linja e mbrojtjes — klik për të vendosur">
                <span class="icon">⚊</span>Mbrojtja
            </button>
        </div>

        {{-- ── Canvas ── --}}
        <div class="tac-canvas-wrap" id="canvas-wrap">
            <canvas id="tactical-canvas"></canvas>
        </div>

        {{-- ── Properties ── --}}
        <div class="tac-props" id="props-panel">
            <div class="prop-title">VETITË</div>

            <div id="prop-no-sel" style="font-size:11px;color:#4a5568;text-align:center;margin-top:20px">
                Zgjidh një objekt
            </div>

            <div id="prop-selected" style="display:none">
                <div class="prop-row" id="prop-number-row" style="display:none">
                    <div class="prop-label">Numri</div>
                    <input type="number" class="prop-input" id="prop-number" min="1" max="99" value="1">
                </div>
                <div class="prop-row" id="prop-jersey-color-row" style="display:none">
                    <div class="prop-label">Fanellja</div>
                    <div class="color-palette" id="prop-jersey-palette"></div>
                    <input type="color" id="prop-jersey-color" style="display:none">
                </div>
                <div class="prop-row" id="prop-shorts-color-row" style="display:none">
                    <div class="prop-label">Pantallona</div>
                    <div class="color-palette" id="prop-shorts-palette"></div>
                    <input type="color" id="prop-shorts-color" style="display:none">
                </div>
                <div class="prop-row" id="prop-color-row">
                    <div class="prop-label">Ngjyra</div>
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
                    <div class="prop-label">Transparenca</div>
                    <input type="range" class="prop-input" id="prop-opacity" min="10" max="100" value="100" style="padding:0">
                </div>
                <div class="prop-row" id="prop-size-row">
                    <div class="prop-label" style="display:flex;justify-content:space-between;align-items:center">
                        <span>Madhësia</span>
                        <span id="prop-size-val" style="font-size:10px;font-weight:600;color:#1a9e5c;background:#1a9e5c18;padding:1px 5px;border-radius:3px">100%</span>
                    </div>
                    <input type="range" class="prop-input" id="prop-size" min="50" max="200" value="100" style="padding:0">
                </div>
                <div class="prop-row" id="prop-stroke-row">
                    <div class="prop-label">Trashësia vijës</div>
                    <input type="range" class="prop-input" id="prop-stroke" min="1" max="8" value="2" style="padding:0">
                </div>
                <div class="prop-row" style="margin-top:16px">
                    <button id="btn-del-sel" style="width:100%;padding:6px;background:#e24b4a20;border:1px solid #e24b4a;color:#e24b4a;border-radius:6px;font-size:11px;cursor:pointer">
                        🗑 Fshi objektin
                    </button>
                </div>
                <div class="prop-row">
                    <button id="btn-duplicate" style="width:100%;padding:6px;background:#185fa520;border:1px solid #185fa5;color:#185fa5;border-radius:6px;font-size:11px;cursor:pointer;margin-top:4px">
                        ⧉ Dyfisho
                    </button>
                </div>
            </div>

            <div style="margin-top:auto;padding-top:16px;border-top:1px solid #0f3460;margin-top:20px">
                <div class="prop-label">Skena</div>
                <textarea id="scene-desc" rows="3" class="prop-input" placeholder="Përshkrim i skenës..."
                          style="resize:none;font-size:10px">{{ $scene?->description ?? '' }}</textarea>
            </div>
        </div>
    </div>

    {{-- ══ TIMELINE ══ --}}
    <div class="tac-timeline" id="timeline">
        <div id="kf-list" style="display:flex;align-items:center;gap:8px"></div>
        <button class="kf-add" id="btn-add-kf" title="Shto hap të ri">+</button>
        <div class="t-sep"></div>
        <div class="kf-duration">
            <div class="prop-label" style="color:#4a5568">ms/hap</div>
            <input type="number" class="kf-dur-input" id="kf-duration" value="800" min="200" max="5000" step="100">
        </div>
    </div>
</div>

{{-- Save As Template Modal --}}
<div class="export-modal" id="save-tpl-modal" onclick="if(event.target===this)this.style.display='none'">
    <div class="export-box">
        <h3>💾 Ruaj si Template</h3>
        <div style="margin-bottom:12px;">
            <label style="font-size:11px;color:#a0aec0;display:block;margin-bottom:4px;">Emri i templateit</label>
            <input id="tpl-name-input" type="text" maxlength="100" placeholder="p.sh. Goditje Këndi e Majtë"
                   style="width:100%;padding:8px 10px;border-radius:6px;border:1px solid #0f3460;background:#0d1b2e;color:#e2e8f0;font-size:13px;outline:none;">
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button onclick="document.getElementById('save-tpl-modal').style.display='none'"
                    style="padding:7px 14px;border-radius:6px;border:1px solid #0f3460;background:transparent;color:#a0aec0;font-size:12px;cursor:pointer;">
                Anulo
            </button>
            <button id="btn-tpl-confirm"
                    style="padding:7px 14px;border-radius:6px;border:none;background:#1a9e5c;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                Ruaj
            </button>
        </div>
    </div>
</div>

{{-- Export Modal --}}
<div class="export-modal" id="export-modal" onclick="if(event.target===this)this.style.display='none'">
    <div class="export-box">
        <h3>⬇ Eksporto skenën</h3>
        <div class="export-opt">
            <label><input type="radio" name="exp" value="gif" checked> 🎞 GIF Animacion</label>
            <label><input type="radio" name="exp" value="video"> 🎬 Video (WebM)</label>
            <label><input type="radio" name="exp" value="png"> 🖼 PNG (korniza aktuale)</label>
        </div>
        <div class="prog-wrap" id="exp-progress">
            <div class="prog-bar"><div class="prog-fill" id="prog-fill"></div></div>
            <div class="prog-label" id="prog-label">Duke eksportuar...</div>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px">
            <button onclick="document.getElementById('export-modal').style.display='none'"
                    class="t-btn">Anulo</button>
            <button id="btn-do-export" class="t-btn primary">Eksporto</button>
        </div>
    </div>
</div>

{{-- Modal: largim pa ruajtur --}}
<div id="modal-unsaved" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#1e2a3a;border:1px solid #0f3460;border-radius:12px;padding:28px 32px;max-width:400px;width:90%;text-align:center;box-shadow:0 8px 40px rgba(0,0,0,.5);">
        <div style="font-size:28px;margin-bottom:12px;">⚠️</div>
        <h3 style="color:#e2e8f0;font-size:16px;margin:0 0 8px">Ndryshime të paruajtura</h3>
        <p style="color:#718096;font-size:13px;margin:0 0 24px;line-height:1.5">Keni ndryshime që nuk janë ruajtur.<br>Dëshironi të largoheni pa i ruajtur?</p>
        <div style="display:flex;gap:10px;justify-content:center;">
            <button id="modal-stay" style="padding:8px 20px;border-radius:7px;border:1px solid #4a5568;background:transparent;color:#a0aec0;font-size:13px;cursor:pointer;">Mbetem këtu</button>
            <button id="modal-leave" style="padding:8px 20px;border-radius:7px;border:none;background:#e24b4a;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">Largohem pa ruajtur</button>
        </div>
    </div>
</div>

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
const SCENE_ID = @json($scene?->id);
const SAVE_URL = SCENE_ID
    ? '/trainer/tactical/' + SCENE_ID
    : '/trainer/tactical';
const CSRF     = document.querySelector('meta[name="csrf-token"]').content;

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

// Arrow drawing state
let isDrawing     = false;
let drawStart     = null;
let previewObj    = null;
let arrowColor    = '#ffffff';

// ── Init ─────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initCanvas();
    drawPitchHorizontal();
    initKeyframes();
    bindToolbar();
    bindTools();
    bindTimeline();
    bindProperties();
    bindExport();
    loadScene();
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    document.addEventListener('fullscreenchange', () => {
        setTimeout(resizeCanvas, 50);
        const btn = document.getElementById('btn-fullscreen');
        btn.textContent = document.fullscreenElement ? '✕' : '⛶';
        btn.title = document.fullscreenElement ? 'Dil nga ekrani i plotë (ESC)' : 'Ekran i plotë';
    });
    // Modal për largim pa ruajtur — kap të gjitha lidhjet e navigimit
    const modalUnsaved = document.getElementById('modal-unsaved');
    let pendingNavUrl  = null;

    document.addEventListener('click', e => {
        if (!hasUnsavedChanges) return;
        const link = e.target.closest('a[href]');
        if (!link) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript')) return;
        e.preventDefault();
        pendingNavUrl = link.href;
        modalUnsaved.style.display = 'flex';
    });
    document.getElementById('modal-stay').addEventListener('click', () => {
        modalUnsaved.style.display = 'none';
        pendingNavUrl = null;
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
    canvas.setActiveObject(group);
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
        _kfId: uid(), _type:'arrow', _style:style, _color:color,
    });
    pushToUndo();
    canvas.add(group);
    commitChange();
    captureKF();
    addToAllKeyframes(group);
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

function addCurvedArrow(x1, y1, x2, y2) {
    const color = arrowColor;
    const mx = (x1+x2)/2, my = (y1+y2)/2;
    const dx = x2-x1, dy = y2-y1;
    const cx = mx - dy*0.3, cy = my + dx*0.3;
    const pathStr = `M ${x1} ${y1} Q ${cx} ${cy} ${x2} ${y2}`;
    const angle   = Math.atan2(y2-cy, x2-cx) * 180/Math.PI;

    const path = new fabric.Path(pathStr, { stroke:color, strokeWidth:2.5, fill:'transparent', originX:'left', originY:'top' });
    const head = new fabric.Triangle({ width:14, height:16, fill:color, left:x2, top:y2, angle:angle+90, originX:'center', originY:'center' });
    const group = new fabric.Group([path, head], {
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'arrow', _style:'curved', _color:color,
    });
    pushToUndo();
    canvas.add(group);
    commitChange();
    captureKF();
    addToAllKeyframes(group);
    canvas.renderAll();
    return group;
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
    commitChange();
    captureKF();
    addToAllKeyframes(group);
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
    addToAllKeyframes(t);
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
    addToAllKeyframes(group);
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
        setTool('select');
        return;
    }
    if (tool === 'ball')          { addBall(ptr.x, ptr.y); setTool('select'); return; }
    if (tool === 'cone')          { addCone(ptr.x, ptr.y); setTool('select'); return; }
    if (tool === 'goal')          { addGoalPost(ptr.x, ptr.y); setTool('select'); return; }
    if (tool === 'text')          { addText(ptr.x, ptr.y); setTool('select'); return; }
    if (tool === 'defense-line')  { addDefenseLine(ptr.y); setTool('select'); return; }

    // Drawing tools (arrow / zone)
    if (['arrow-solid','arrow-dashed','arrow-curved','zone-rect','zone-circle'].includes(tool)) {
        isDrawing = true;
        drawStart = { x: ptr.x, y: ptr.y };
        canvas.selection = false;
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
    } else if (tool === 'arrow-curved') {
        const mx=(drawStart.x+ptr.x)/2, my=(drawStart.y+ptr.y)/2;
        const dx=ptr.x-drawStart.x, dy=ptr.y-drawStart.y;
        const cx2=mx-dy*0.3, cy2=my+dx*0.3;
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
    if (tool === 'arrow-solid')   addArrow(drawStart.x, drawStart.y, ptr.x, ptr.y, 'solid');
    else if (tool === 'arrow-dashed')  addArrow(drawStart.x, drawStart.y, ptr.x, ptr.y, 'dashed');
    else if (tool === 'arrow-curved')  addCurvedArrow(drawStart.x, drawStart.y, ptr.x, ptr.y);
    else if (tool === 'zone-rect')     addZone(drawStart.x, drawStart.y, dx, dy, 'rect');
    else if (tool === 'zone-circle')   addZone(drawStart.x, drawStart.y, dx, dy, 'circle');

    drawStart = null;
    setTool('select');
    canvas.renderAll();
}

function onObjectModified() {
    pushToUndo();
    commitChange();
    captureKF();
}

// ── Tool Selection ────────────────────────────────────────────
function setTool(name) {
    currentTool = name;
    document.querySelectorAll('[data-tool]').forEach(b => b.classList.toggle('active', b.dataset.tool === name));
    const isDrawingTool = ['arrow-solid','arrow-dashed','arrow-curved','zone-rect','zone-circle'].includes(name);
    canvas.isDrawingMode = false;
    canvas.selection     = !isDrawingTool;
    canvas.defaultCursor = isDrawingTool ? 'crosshair' : 'default';
    if (['player-red','player-blue','player-yellow','ball','cone','goal','text','defense-line'].includes(name)) {
        canvas.defaultCursor = 'crosshair';
        canvas.selection = false;
    }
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
    keyframes = [{ id: uid(), label:'Hapi 1', duration:800, state:{} }];
    currentKF = 0;
    renderTimeline();
}

function getMovableObjects() {
    return canvas.getObjects().filter(o => !o._isPitch && o._kfId);
}

function captureObjectState(obj) {
    return {
        left:   obj.left,
        top:    obj.top,
        angle:  obj.angle  || 0,
        scaleX: (obj.scaleX||1) / objCounterScale, // normalizon — heq kundër-shkallëzimin
        scaleY: (obj.scaleY||1) / objCounterScale,
    };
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
                visible: true,
                left:   s.left,
                top:    s.top,
                angle:  s.angle  || 0,
                scaleX: (s.scaleX||1) * objCounterScale,
                scaleY: (s.scaleY||1) * objCounterScale,
            });
            obj.setCoords();
        } else {
            obj.set({ visible: false });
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

function removeFromAllKeyframes(kfId) {
    keyframes.forEach(kf => { delete kf.state[kfId]; });
}

function addKeyframe() {
    captureKF();
    // Clone state of current keyframe into new one
    const newState = {};
    Object.entries(keyframes[currentKF].state).forEach(([k,v]) => { newState[k] = {...v}; });
    const kf = { id: uid(), label: 'Hapi ' + (keyframes.length+1), duration: parseInt(document.getElementById('kf-duration').value) || 800, state: newState };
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
        label: 'Hapi ' + (keyframes.length + 1),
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
        keyframes.push({ id: uid(), label: 'Hapi 2', duration: 800, state: newState });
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
            obj.set({ visible: true });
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
const _UNDO_PROPS = ['_kfId','_type','_team','_num','_style','_color','_jerseyColor','_shortsColor'];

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
function toggleFullscreen() {
    const el = document.getElementById('tac-editor');
    if (!document.fullscreenElement) {
        el.requestFullscreen().catch(() => {});
    } else {
        document.exitFullscreen();
    }
}

// ── Delete ────────────────────────────────────────────────────
function deleteSelected() {
    const obj = canvas.getActiveObject();
    if (!obj) return;
    pushToUndo();
    const objs = obj.type === 'activeSelection' ? obj.getObjects() : [obj];
    objs.forEach(o => { if (o._kfId) removeFromAllKeyframes(o._kfId); canvas.remove(o); });
    canvas.discardActiveObject();
    canvas.renderAll();
    commitChange();
    captureKF();
}

// ── Properties Panel ─────────────────────────────────────────
function onSelectionChange(e) {
    activeObj = canvas.getActiveObject();
    if (!activeObj || activeObj._isPitch) { onSelectionCleared(); return; }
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
}

function onSelectionCleared() {
    activeObj = null;
    document.getElementById('prop-no-sel').style.display   = 'block';
    document.getElementById('prop-selected').style.display = 'none';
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

    // Formation picker
    const fPanel = document.getElementById('formation-panel');
    document.getElementById('btn-formation').addEventListener('click', e => {
        e.stopPropagation();
        fPanel.classList.toggle('open');
    });
    document.addEventListener('click', () => {
        fPanel.classList.remove('open');
        document.getElementById('lineup-panel').classList.remove('open');
        document.getElementById('template-panel').classList.remove('open');
    });
    document.querySelectorAll('.f-team-btn').forEach(b => {
        b.addEventListener('click', e => {
            e.stopPropagation();
            activeFormationTeam = b.dataset.team;
            document.querySelectorAll('.f-team-btn').forEach(x => x.classList.remove('f-team-active'));
            b.classList.add('f-team-active');

            const current = activeFormationTeam === 'red' ? activeFormationRed : activeFormationBlue;
            document.querySelectorAll('.f-btn').forEach(x => x.classList.toggle('f-active', x.dataset.f === current));
        });
    });
    document.querySelectorAll('.f-btn').forEach(b => {
        b.addEventListener('click', e => { e.stopPropagation(); applyFormation(b.dataset.f); });
    });

    // Lineup loader
    const lpPanel = document.getElementById('lineup-panel');
    document.getElementById('btn-lineup-load').addEventListener('click', e => {
        e.stopPropagation();
        lpPanel.classList.toggle('open');
        fPanel.classList.remove('open');
    });
    document.getElementById('btn-standard-lineup').addEventListener('click', e => {
        e.stopPropagation();
        loadStandardLineup();
        lpPanel.classList.remove('open');
    });
    document.querySelectorAll('.lp-match').forEach(b => {
        if (!b.dataset.url) return;
        b.addEventListener('click', e => {
            e.stopPropagation();
            loadLineupFromMatch(b.dataset.url);
            lpPanel.classList.remove('open');
        });
    });

    // Template picker
    const tplPanel = document.getElementById('template-panel');
    document.getElementById('btn-template').addEventListener('click', e => {
        e.stopPropagation();
        tplPanel.classList.toggle('open');
        fPanel.classList.remove('open');
        lpPanel.classList.remove('open');
    });
    document.querySelectorAll('.tpl-btn:not(.custom-tpl)').forEach(b => {
        b.addEventListener('click', e => {
            e.stopPropagation();
            applyTemplate(b.dataset.tpl);
            tplPanel.classList.remove('open');
        });
    });
    bindCustomTemplates();

    // Save as template
    document.getElementById('btn-save-as-tpl').addEventListener('click', e => {
        e.stopPropagation();
        document.getElementById('tpl-name-input').value = '';
        document.getElementById('save-tpl-modal').style.display = 'flex';
        setTimeout(() => document.getElementById('tpl-name-input').focus(), 50);
    });
    document.getElementById('btn-tpl-confirm').addEventListener('click', () => doSaveAsTemplate());
    document.getElementById('tpl-name-input').addEventListener('keydown', e => {
        if (e.key === 'Enter') doSaveAsTemplate();
    });
}

// ── Lineup Loader ─────────────────────────────────────────────
const POS_SLOTS = {
    'PO':  [[4,   0]],
    'BDJ': [[23,  23]],
    'QBM': [[23,  8], [23, -8]],
    'BSI': [[23, -23]],
    'MMB': [[35,  8], [35, -8]],
    'MQ':  [[42,  0], [42, 14], [42,-14]],
    'MO':  [[50,  0], [50, 12], [50,-12]],
    'KDJ': [[47,  22]],
    'KSI': [[47, -22]],
    'SU':  [[65,  8], [65, -8]],
    'SS':  [[65, -8], [65,  8]],
};
const _posUsed = {};

function loadStandardLineup() {
    pushToUndo();
    canvas.getObjects()
        .filter(o => o._type === 'player' && o._team === 'red')
        .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });

    const f   = FORMATIONS['4-4-2'];
    const sxM = (CANVAS_W - 50) / 105;
    const syM = (CANVAS_H - 50) / 68;
    const L   = 25, cy = CANVAS_H / 2;
    f.forEach(([n, xm, dym]) => placePlayer('red', n, Math.round(L + xm * sxM), Math.round(cy + dym * syM)));

    commitChange();
    captureKF();
    canvas.renderAll();
    hasUnsavedChanges = true;
    activeFormationRed = null;
    document.querySelectorAll('.f-btn').forEach(b => b.classList.remove('f-active'));
}

async function loadLineupFromMatch(url) {
    try {
        const res  = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await res.json();
        if (!data.players || !data.players.length) { alert('Formacioni është bosh.'); return; }

        pushToUndo();

        // Hiq lojtarët e ekipit shtëpi
        canvas.getObjects()
            .filter(o => o._type === 'player' && o._team === 'red')
            .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });

        const sxM = (CANVAS_W - 50) / 105;
        const syM = (CANVAS_H - 50) / 68;
        const L   = 25, cy = CANVAS_H / 2;

        // Reset slot counters
        Object.keys(_posUsed).forEach(k => delete _posUsed[k]);

        data.players.forEach(p => {
            const pos   = (p.position || '').toUpperCase();
            const slots = POS_SLOTS[pos] || [[45, 0]];
            const idx   = _posUsed[pos] || 0;
            _posUsed[pos] = idx + 1;
            const [xm, dym] = slots[idx % slots.length];
            placePlayer('red', p.jersey, Math.round(L + xm * sxM), Math.round(cy + dym * syM), p.name);
        });

        commitChange();
        captureKF();
        canvas.renderAll();
        hasUnsavedChanges = true;
        activeFormationRed = null;
        document.querySelectorAll('.f-btn').forEach(b => b.classList.remove('f-active'));
    } catch(err) {
        alert('Gabim gjatë ngarkimit të lineup-it.');
        console.error(err);
    }
}

// ── Custom Templates (Save / Load / Delete) ───────────────────
const SAVE_TPL_URL   = '{{ route('trainer.tactical.save-template') }}';
const DEL_TPL_PREFIX = '{{ url('trainer/tactical') }}/';
const AI_SUGGEST_URL = '{{ url('/trainer/tactical/ai-suggest') }}';

function bindCustomTemplates() {
    document.querySelectorAll('.custom-tpl').forEach(b => {
        b.addEventListener('click', e => {
            e.stopPropagation();
            fetchAndApplyCustomTemplate(b.dataset.tplId);
            document.getElementById('template-panel').classList.remove('open');
        });
    });
    document.querySelectorAll('.tpl-del-btn').forEach(b => {
        b.addEventListener('click', e => {
            e.stopPropagation();
            if (!confirm('Fshi këtë template?')) return;
            deleteCustomTemplate(b.dataset.tplId, b.closest('div'));
        });
    });
}

async function fetchAndApplyCustomTemplate(id) {
    try {
        const res  = await fetch(DEL_TPL_PREFIX + id + '/data', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const json = await res.json();
        if (!json.data) { alert('Nuk u ngarkua të dhëna.'); return; }
        applyCustomTemplate(json.data);
    } catch(err) {
        alert('Gabim gjatë ngarkimit.');
        console.error(err);
    }
}

async function deleteCustomTemplate(id, rowEl) {
    try {
        await fetch(DEL_TPL_PREFIX + id + '/template', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
        });
        rowEl.remove();
    } catch(err) { console.error(err); }
}

async function doSaveAsTemplate() {
    const title = document.getElementById('tpl-name-input').value.trim();
    if (!title) { document.getElementById('tpl-name-input').focus(); return; }

    captureKF();
    const objsList  = getMovableObjects().map(o =>
        o.toJSON(['_kfId','_type','_team','_num','_style','_color','_jerseyColor','_shortsColor'])
    );
    const sceneData = JSON.stringify({ version:'1.2', isHorizontal:true, objects:objsList, keyframes });

    try {
        const res  = await fetch(SAVE_TPL_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ title, data: sceneData }),
        });
        const json = await res.json();
        if (!json.success) throw new Error();

        document.getElementById('save-tpl-modal').style.display = 'none';

        // Shto dinamikisht në dropdown
        const list = document.getElementById('my-templates-list');
        if (!list.previousElementSibling || !list.previousElementSibling.classList.contains('lp-title')) {
            const sep = document.createElement('div');
            sep.style.cssText = 'height:1px;background:#0f3460;margin:6px 0;';
            list.before(sep);
            const lbl = document.createElement('div');
            lbl.className = 'lp-title';
            lbl.style.marginTop = '4px';
            lbl.textContent = 'Templateet e mia';
            list.before(lbl);
        }
        const row = document.createElement('div');
        row.style.cssText = 'display:flex;align-items:center;gap:2px;';
        row.innerHTML = `
            <button class="tpl-btn custom-tpl" data-tpl-id="${json.id}" style="flex:1;" title="${json.title}">📌 ${json.title.substring(0,22)}</button>
            <button class="tpl-del-btn" data-tpl-id="${json.id}" title="Fshi templatein" style="border:none;background:transparent;color:#4a5568;cursor:pointer;padding:4px 6px;border-radius:4px;font-size:11px;flex-shrink:0;">✕</button>
        `;
        list.appendChild(row);
        row.querySelector('.custom-tpl').addEventListener('click', e => {
            e.stopPropagation();
            fetchAndApplyCustomTemplate(json.id);
            document.getElementById('template-panel').classList.remove('open');
        });
        row.querySelector('.tpl-del-btn').addEventListener('click', e => {
            e.stopPropagation();
            if (!confirm('Fshi këtë template?')) return;
            deleteCustomTemplate(json.id, row);
        });

        const st = document.getElementById('save-status');
        st.textContent = '✓ Template u ruajt';
        st.style.display = 'inline';
        setTimeout(() => { st.style.display = 'none'; st.textContent = '✓ Ruajtur'; }, 2500);
    } catch(err) {
        alert('Gabim gjatë ruajtjes.');
        console.error(err);
    }
}

function applyCustomTemplate(rawData) {
    try {
        const data = typeof rawData === 'string' ? JSON.parse(rawData) : rawData;
        if (!data.keyframes || !data.keyframes.length) { alert('Template bosh.'); return; }

        pushToUndo();
        getMovableObjects().forEach(o => canvas.remove(o));

        fabric.util.enlivenObjects(data.objects || [], function(objs) {
            objs.forEach(obj => {
                obj.set({ selectable:true, evented:true, hasControls:true, hasBorders:true,
                          cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c' });
                canvas.add(obj);
            });
            keyframes  = data.keyframes;
            currentKF  = 0;
            restoreKF(0);
            renderTimeline();
            resizeCanvas();
            undoStack  = [];
            redoStack  = [];
            _lastState = snapshotCanvas();
            updateUndoRedoBtns();
            hasUnsavedChanges = true;
        });
    } catch(err) {
        alert('Gabim gjatë ngarkimit të templateit.');
        console.error(err);
    }
}

// ── Tactical Templates ────────────────────────────────────────
// Koordinatat: [numër, xMetra_nga_e_majta, dyMetra_nga_qendra]
// Ekipi kuq sulmon majtas→djathtas (GK te x≈4, sulm te x≈100)
// Ekipi blu sulmon djathtas→majtas (GK te x≈101)
const TACTICAL_TEMPLATES = {
    corner: {
        label: 'Goditje Këndi',
        red:  [[1,4,0],[2,18,-22],[3,20,-8],[4,20,6],[5,25,20],[6,38,0],[7,55,10],[8,76,-8],[9,88,-6],[10,91,8],[11,103,-32]],
        blue: [[1,101,0],[2,90,-18],[3,89,-7],[4,89,5],[5,90,16],[6,83,-10],[7,83,7],[8,74,12],[9,64,-12],[10,60,4],[11,50,-8]],
    },
    freekick: {
        label: 'Goditje e Lirë',
        red:  [[1,4,0],[2,20,-22],[3,22,-8],[4,22,8],[5,22,22],[6,36,0],[7,72,-10],[8,72,-4],[9,84,-12],[10,87,9],[11,80,2]],
        blue: [[1,101,0],[2,90,-14],[3,90,0],[4,90,14],[5,80,-9],[6,80,-3],[7,80,3],[8,80,9],[9,80,16],[10,70,-10],[11,65,11]],
    },
    counter: {
        label: 'Kundërsulm',
        red:  [[1,4,0],[2,25,-22],[3,20,-8],[4,20,8],[5,25,22],[6,38,0],[7,52,-18],[8,48,0],[9,65,10],[10,60,-10],[11,52,18]],
        blue: [[1,101,0],[2,65,-24],[3,60,-10],[4,60,8],[5,65,22],[6,55,0],[7,45,-14],[8,42,12],[9,38,-6],[10,35,10],[11,30,0]],
    },
    highpress: {
        label: 'Presing i Lartë',
        red:  [[1,4,0],[2,50,-24],[3,48,-10],[4,48,10],[5,50,24],[6,60,0],[7,68,-18],[8,65,-5],[9,65,7],[10,68,20],[11,76,0]],
        blue: [[1,101,0],[2,92,-20],[3,90,-6],[4,90,6],[5,92,20],[6,82,0],[7,75,-14],[8,72,0],[9,75,14],[10,62,-8],[11,62,8]],
    },
};

function applyTemplate(name) {
    const tpl = TACTICAL_TEMPLATES[name];
    if (!tpl) return;

    pushToUndo();

    // Hiq të gjithë lojtarët (të dy ekipet)
    canvas.getObjects()
        .filter(o => o._type === 'player')
        .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });

    const sxM = (CANVAS_W - 50) / 105;
    const syM = (CANVAS_H - 50) / 68;
    const L   = 25, cy = CANVAS_H / 2;

    tpl.red.forEach(([n, xm, dym]) =>
        placePlayer('red',  n, Math.round(L + xm * sxM), Math.round(cy + dym * syM))
    );
    tpl.blue.forEach(([n, xm, dym]) =>
        placePlayer('blue', n, Math.round(L + xm * sxM), Math.round(cy + dym * syM))
    );

    commitChange();
    captureKF();
    canvas.renderAll();
    hasUnsavedChanges = true;
    activeFormationRed  = null;
    activeFormationBlue = null;
    document.querySelectorAll('.f-btn').forEach(b => b.classList.remove('f-active'));
}

// ── Save / Load ───────────────────────────────────────────────
async function saveScene() {
    captureKF();
    const title  = document.getElementById('scene-title').value || 'Skenë e re';
    const desc   = document.getElementById('scene-desc').value  || '';
    const thumb  = canvas.toDataURL({ format:'jpeg', quality:0.5, multiplier:0.25 });

    // Build objects list — full fabric.js JSON so arrows/zones/text survive reload
    const objsList = getMovableObjects().map(o =>
        o.toJSON(['_kfId', '_type', '_team', '_num', '_style', '_color', '_jerseyColor', '_shortsColor'])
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
const FORMATIONS = {
    '4-4-2':   [[1,4,0],[2,25,-23],[5,23,-9],[6,23,9],[3,25,23],[7,40,-23],[8,38,-8],[4,38,8],[11,40,23],[9,62,-9],[10,62,9]],
    '4-3-3':   [[1,4,0],[2,25,-23],[5,23,-9],[6,23,9],[3,25,23],[8,40,-16],[4,42,0],[7,40,16],[11,60,-22],[9,65,0],[10,60,22]],
    '4-2-3-1': [[1,4,0],[2,25,-23],[5,23,-9],[6,23,9],[3,25,23],[8,36,-9],[4,36,9],[7,50,-22],[10,52,0],[11,50,22],[9,66,0]],
    '3-5-2':   [[1,4,0],[5,25,-20],[6,24,0],[3,25,20],[2,38,-28],[8,37,-13],[4,39,0],[7,37,13],[11,38,28],[9,63,-9],[10,63,9]],
    '5-3-2':   [[1,4,0],[2,28,-28],[5,25,-18],[6,24,0],[3,25,18],[11,28,28],[8,40,-14],[4,42,0],[7,40,14],[9,63,-9],[10,63,9]],
    '4-1-4-1': [[1,4,0],[2,25,-23],[5,23,-9],[6,23,9],[3,25,23],[4,34,0],[7,46,-22],[8,44,-8],[10,44,8],[11,46,22],[9,66,0]],
};

let activeFormationTeam = 'red';
let activeFormationRed  = null;
let activeFormationBlue = null;

function applyFormation(name) {
    const f    = FORMATIONS[name];
    const team = activeFormationTeam;
    if (!f) return;

    pushToUndo();

    // Hiq lojtarët e ekipit të zgjedhur
    canvas.getObjects()
        .filter(o => o._type === 'player' && o._team === team)
        .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });

    const sxM = (CANVAS_W - 50) / 105;
    const syM = (CANVAS_H - 50) / 68;
    const L   = 25, R = CANVAS_W - 25, cy = CANVAS_H / 2;

    if (team === 'red') {
        f.forEach(([n, xm, dym]) => {
            placePlayer('red',  n, Math.round(L + xm * sxM), Math.round(cy + dym * syM));
        });
    } else {
        // Mysafiri — pasqyrë horizontale
        f.forEach(([n, xm, dym]) => {
            placePlayer('blue', n, Math.round(R - xm * sxM), Math.round(cy + dym * syM));
        });
    }

    commitChange();
    captureKF();
    canvas.renderAll();
    hasUnsavedChanges = true;

    if (team === 'red') activeFormationRed  = name;
    else               activeFormationBlue = name;

    document.querySelectorAll('.f-btn').forEach(b => b.classList.toggle('f-active', b.dataset.f === name));
    document.getElementById('formation-panel').classList.remove('open');
}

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
                        hasControls: true, hasBorders: true,
                        cornerSize: 7, cornerStyle: 'circle', cornerColor: '#1a9e5c',
                    });
                    canvas.add(obj);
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
        setProgress(10 + Math.round(80 * (i+1) / (keyframes.length-1)), `Hapi ${i+2} / ${keyframes.length}...`);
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

    genBtn.addEventListener('click', async () => {
        const prompt = document.getElementById('ai-prompt').value.trim();
        if (!prompt) { document.getElementById('ai-prompt').focus(); return; }

        genBtn.disabled      = true;
        status.textContent   = '⏳ Duke gjeneruar...';
        result.style.display = 'none';

        try {
            const res = await fetch(AI_SUGGEST_URL, {
                method:  'POST',
                headers: {
                    'Content-Type':  'application/json',
                    'Accept':        'application/json',
                    'X-CSRF-TOKEN':  CSRF,
                },
                body: JSON.stringify({ prompt, team: aiTeam }),
            });

            let json;
            try { json = await res.json(); }
            catch { throw new Error(`Serveri ktheu gabim HTTP ${res.status}.`); }

            if (!json.success) throw new Error(json.error || json.message || 'Gabim i panjohur');

            const phases = json.data.phases || [];
            if (phases.length === 0) throw new Error('AI nuk ktheu asnjë fazë.');

            loadAiPhasesAsKeyframes(phases, json.team);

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

function loadAiPhasesAsKeyframes(phases, team) {
    const sxM = (CANVAS_W - 50) / 105;
    const syM = (CANVAS_H - 50) / 68;
    const L   = 25, R = CANVAS_W - 25, cy = CANVAS_H / 2;
    const toX = xm  => team === 'red' ? Math.round(L + xm  * sxM) : Math.round(R - xm  * sxM);
    const toY = dym => Math.round(cy + dym * syM);
    const dur = parseInt(document.getElementById('kf-duration')?.value) || 1200;

    pushToUndo();

    // Hiq lojtarët ekzistues të ekipit, shigjetat dhe topin
    canvas.getObjects()
        .filter(o => o._type === 'player' && o._team === team)
        .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });
    canvas.getObjects()
        .filter(o => o._type === 'arrow' || o._type === 'ball')
        .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });

    // Fillo keyframe-et nga zero
    keyframes  = [];
    currentKF  = 0;

    // ── Faza 1: shto lojtarët, topin dhe shigjetat ──────────────
    const p0 = phases[0];
    (p0.players || []).forEach(({ num, xm, dym }) => placePlayer(team, num, toX(xm), toY(dym)));
    if (p0.ball) placeBallRaw(toX(p0.ball.xm), toY(p0.ball.dym));

    const phaseArrowKfIds = [];
    const phase0Ids = [];
    (p0.arrows || []).forEach(({ x1m, dy1m, x2m, dy2m, style }) => {
        const a = addArrowRaw(toX(x1m), toY(dy1m), toX(x2m), toY(dy2m), style);
        if (a) phase0Ids.push(a._kfId);
    });
    phaseArrowKfIds.push(phase0Ids);

    keyframes.push({ id: uid(), label: p0.label || 'Faza 1', duration: dur, state: {} });
    captureKF();

    // ── Fazat 2-N: lëviz lojtarët, shto shigjeta të reja ────────
    for (let i = 1; i < phases.length; i++) {
        const ph = phases[i];

        // Klono gjendjen e KF-it të mëparshëm
        const newState = {};
        Object.entries(keyframes[currentKF].state).forEach(([k, v]) => { newState[k] = { ...v }; });
        keyframes.push({ id: uid(), label: ph.label || `Faza ${i + 1}`, duration: dur, state: newState });
        currentKF = keyframes.length - 1;

        // Lëviz lojtarët te pozicionet e reja
        const teamPlayers = canvas.getObjects().filter(o => o._type === 'player' && o._team === team);
        (ph.players || []).forEach(({ num, xm, dym }) => {
            const p = teamPlayers.find(pl => pl._num === num);
            if (!p) return;
            p.set({ left: toX(xm), top: toY(dym) });
            p.setCoords();
        });

        // Lëviz topin
        if (ph.ball) {
            const ball = canvas.getObjects().find(o => o._type === 'ball');
            if (ball) { ball.set({ left: toX(ph.ball.xm), top: toY(ph.ball.dym) }); ball.setCoords(); }
        }

        // Hiq shigjetat e fazës së mëparshme, shto të reja
        canvas.getObjects()
            .filter(o => o._type === 'arrow')
            .forEach(o => { removeFromAllKeyframes(o._kfId); canvas.remove(o); });

        const phaseIIds = [];
        (ph.arrows || []).forEach(({ x1m, dy1m, x2m, dy2m, style }) => {
            const a = addArrowRaw(toX(x1m), toY(dy1m), toX(x2m), toY(dy2m), style);
            if (a) phaseIIds.push(a._kfId);
        });
        phaseArrowKfIds.push(phaseIIds);

        captureKF();
    }

    // Pastro: hiq shigjetat nga KF-të ku nuk i përkasin
    const allArrowIds = phaseArrowKfIds.flat();
    for (let i = 0; i < keyframes.length; i++) {
        const ownIds = new Set(phaseArrowKfIds[i] || []);
        allArrowIds.forEach(id => { if (!ownIds.has(id)) delete keyframes[i].state[id]; });
    }

    // Kthehu te Faza 1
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

document.addEventListener('DOMContentLoaded', () => { bindAiPanel(); });
</script>
@endpush
