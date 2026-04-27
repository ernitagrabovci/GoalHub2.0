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
        <a href="{{ route('trainer.tactical.index') }}" class="t-btn" style="padding:5px 8px;">←</a>
        <div class="t-sep"></div>

        <input type="text" class="t-title" id="scene-title"
               value="{{ $scene?->title ?? 'Skenë e re' }}" placeholder="Titulli i skenës..." maxlength="100">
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
        <span id="save-status" style="font-size:10px;color:#1a9e5c;display:none">✓ Ruajtur</span>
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
                <span class="icon">🔴</span>Shtëpi
            </button>
            <button class="tool-btn" data-tool="player-blue" title="Lojtar (kundërshtarët)">
                <span class="icon">🔵</span>Mysafir
            </button>
            <button class="tool-btn" data-tool="player-yellow" title="Portier">
                <span class="icon">🟡</span>Portier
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

            <div class="tool-group">VEPRIME</div>
            <button class="tool-btn" id="btn-undo" title="Zhbëj">
                <span class="icon">↩</span>Zhbëj
            </button>
            <button class="tool-btn" id="btn-del" title="Fshi të zgjedhurën" style="color:#e24b4a">
                <span class="icon">🗑</span>Fshi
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
                    <div class="prop-label">Madhësia</div>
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
let undoStack     = [];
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
    canvas.on('object:moved', onObjectModified);
    canvas.on('object:scaled', onObjectModified);
    canvas.on('object:rotated', onObjectModified);
    canvas.on('selection:created',  onSelectionChange);
    canvas.on('selection:updated',  onSelectionChange);
    canvas.on('selection:cleared',  onSelectionCleared);

    // Keyboard shortcuts
    document.addEventListener('keydown', e => {
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
        if (e.key === 'Delete' || e.key === 'Backspace') deleteSelected();
        if (e.key === 'z' && (e.ctrlKey || e.metaKey)) undo();
        if (e.key === 'Escape') setTool('select');
        if (e.key === ' ') { e.preventDefault(); togglePlay(); }
    });
}

// ── Resize + Viewport ────────────────────────────────────────
function resizeCanvas() {
    const wrap = document.getElementById('canvas-wrap');
    const maxW = wrap.clientWidth  - 20;
    const maxH = wrap.clientHeight - 20;
    const s = Math.min(maxW / CANVAS_W, maxH / CANVAS_H, 1);
    canvas.setWidth(CANVAS_W * s);
    canvas.setHeight(CANVAS_H * s);
    canvas.viewportTransform = [s, 0, 0, s, 0, 0];
    canvas.renderAll();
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
    canvas.add(arc(`M ${pad+crx} ${pad} A ${crx} ${cry} 0 0 1 ${pad} ${pad+cry}`));
    canvas.add(arc(`M ${W-pad-crx} ${pad} A ${crx} ${cry} 0 0 1 ${W-pad} ${pad+cry}`));
    canvas.add(arc(`M ${pad} ${H-pad-cry} A ${crx} ${cry} 0 0 1 ${pad+crx} ${H-pad}`));
    canvas.add(arc(`M ${W-pad} ${H-pad-cry} A ${crx} ${cry} 0 0 1 ${W-pad-crx} ${H-pad}`));

    canvas.renderAll();
}

// ── Place player with specific jersey number (for init) ───────
function placePlayer(team, num, x, y) {
    const colors  = { red:'#e24b4a', blue:'#185fa5', yellow:'#f5a623' };
    const borders = { red:'#8b1a1a', blue:'#0d3d7a', yellow:'#8b5e00' };
    const circle  = new fabric.Circle({ radius:18, fill:colors[team], stroke:borders[team], strokeWidth:2.5, originX:'center', originY:'center' });
    const text    = new fabric.Text(String(num), { fontSize:12, fontWeight:'bold', fill:'#fff', fontFamily:'Arial', originX:'center', originY:'center' });
    const group   = new fabric.Group([circle, text], {
        left: x - 18, top: y - 18,
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'player', _team:team, _num:num,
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
    const colors = { red:'#e24b4a', blue:'#185fa5', yellow:'#f5a623' };
    const borders = { red:'#8b1a1a', blue:'#0d3d7a', yellow:'#8b5e00' };
    const num = playerCounter[team]++;
    if (num > 11) { playerCounter[team] = 2; }

    const circle = new fabric.Circle({ radius:18, fill:colors[team], stroke:borders[team], strokeWidth:2.5, originX:'center', originY:'center' });
    const text   = new fabric.Text(String(num), { fontSize:12, fontWeight:'bold', fill:'#fff', fontFamily:'Arial', originX:'center', originY:'center' });
    const group  = new fabric.Group([circle, text], {
        left: cx - 18, top: cy - 18,
        hasControls: true, hasBorders: true,
        cornerSize: 7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'player', _team:team, _num:num,
        lockScalingX:true, lockScalingY:true,
    });

    pushUndo();
    canvas.add(group);
    canvas.setActiveObject(group);
    captureKF();
    addToAllKeyframes(group);
    canvas.renderAll();
    return group;
}

function addBall(cx, cy) {
    const outer = new fabric.Circle({ radius:13, fill:'white', stroke:'#333', strokeWidth:1.5, originX:'center', originY:'center' });
    const inner = new fabric.Circle({ radius:5, fill:'#333', originX:'center', originY:'center' });
    const group = new fabric.Group([outer, inner], {
        left: cx-13, top: cy-13,
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'ball',
    });
    pushUndo();
    canvas.add(group);
    canvas.setActiveObject(group);
    captureKF();
    addToAllKeyframes(group);
    canvas.renderAll();
    return group;
}

function addCone(cx, cy) {
    const tri = new fabric.Triangle({ width:26, height:30, fill:'#f5a623', stroke:'#c75c00', strokeWidth:1.5, originX:'center', originY:'center' });
    const group = new fabric.Group([tri], {
        left:cx-13, top:cy-15,
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'cone',
    });
    pushUndo();
    canvas.add(group);
    canvas.setActiveObject(group);
    captureKF();
    addToAllKeyframes(group);
    canvas.renderAll();
    return group;
}

function addGoalPost(cx, cy) {
    const rect = new fabric.Rect({ width:70, height:14, fill:'rgba(255,255,255,.15)', stroke:'white', strokeWidth:2.5, originX:'center', originY:'center' });
    const group = new fabric.Group([rect], {
        left:cx-35, top:cy-7,
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        _kfId: uid(), _type:'goal',
    });
    pushUndo();
    canvas.add(group);
    canvas.setActiveObject(group);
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
    pushUndo();
    canvas.add(group);
    captureKF();
    addToAllKeyframes(group);
    canvas.renderAll();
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
    pushUndo();
    canvas.add(group);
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
    pushUndo();
    canvas.add(group);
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
    pushUndo();
    canvas.add(t);
    canvas.setActiveObject(t);
    t.enterEditing();
    captureKF();
    addToAllKeyframes(t);
    canvas.renderAll();
    return t;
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
    if (tool === 'ball')  { addBall(ptr.x, ptr.y); setTool('select'); return; }
    if (tool === 'cone')  { addCone(ptr.x, ptr.y); setTool('select'); return; }
    if (tool === 'goal')  { addGoalPost(ptr.x, ptr.y); setTool('select'); return; }
    if (tool === 'text')  { addText(ptr.x, ptr.y); setTool('select'); return; }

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

function onObjectModified() { hasUnsavedChanges = true; captureKF(); }

// ── Tool Selection ────────────────────────────────────────────
function setTool(name) {
    currentTool = name;
    document.querySelectorAll('.tool-btn[data-tool]').forEach(b => b.classList.toggle('active', b.dataset.tool === name));
    const isDrawingTool = ['arrow-solid','arrow-dashed','arrow-curved','zone-rect','zone-circle'].includes(name);
    canvas.isDrawingMode = false;
    canvas.selection     = !isDrawingTool;
    canvas.defaultCursor = isDrawingTool ? 'crosshair' : 'default';
    if (['player-red','player-blue','player-yellow','ball','cone','goal','text'].includes(name)) {
        canvas.defaultCursor = 'crosshair';
        canvas.selection = false;
    }
}

function bindTools() {
    document.querySelectorAll('.tool-btn[data-tool]').forEach(btn => {
        btn.addEventListener('click', () => setTool(btn.dataset.tool));
    });
    document.getElementById('btn-undo').addEventListener('click', undo);
    document.getElementById('btn-del').addEventListener('click', deleteSelected);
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
    return { left: obj.left, top: obj.top, angle: obj.angle||0, scaleX: obj.scaleX||1, scaleY: obj.scaleY||1 };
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
        if (s) { obj.set({ left:s.left, top:s.top, angle:s.angle||0, scaleX:s.scaleX||1, scaleY:s.scaleY||1 }); obj.setCoords(); }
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
            if (!toState) return;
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

async function stepForward() {
    captureKF();
    if (currentKF < keyframes.length - 1) {
        const speed = parseFloat(document.getElementById('speed-select').value) || 1;
        await animateToKF(currentKF, currentKF + 1, speed);
        currentKF++;
        renderTimeline();
    }
}

function stepBack() {
    captureKF();
    if (currentKF > 0) restoreKF(currentKF - 1);
}

function togglePlay() {
    if (isPlaying) stopAnimation();
    else playAnimation();
}

function delay(ms) { return new Promise(r => setTimeout(r, ms)); }

// ── Rotate Pitch ──────────────────────────────────────────────

// ── Undo ─────────────────────────────────────────────────────
function pushUndo() {
    hasUnsavedChanges = true;
    undoStack.push(JSON.stringify(canvas.toJSON(['_isPitch','_kfId','_type','_team','_num','_style','_color'])));
    if (undoStack.length > 30) undoStack.shift();
}

function undo() {
    if (!undoStack.length) return;
    const prev = undoStack.pop();
    const pitchCount = canvas.getObjects().filter(o=>o._isPitch).length;
    canvas.loadFromJSON(prev, () => {
        canvas.renderAll();
        captureKF();
    });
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
    pushUndo();
    const objs = obj.type === 'activeSelection' ? obj.getObjects() : [obj];
    objs.forEach(o => { if (o._kfId) removeFromAllKeyframes(o._kfId); canvas.remove(o); });
    canvas.discardActiveObject();
    canvas.renderAll();
    captureKF();
}

// ── Properties Panel ─────────────────────────────────────────
function onSelectionChange(e) {
    activeObj = canvas.getActiveObject();
    if (!activeObj || activeObj._isPitch) { onSelectionCleared(); return; }
    document.getElementById('prop-no-sel').style.display  = 'none';
    document.getElementById('prop-selected').style.display = 'block';

    const isPlayer = activeObj._type === 'player';
    document.getElementById('prop-number-row').style.display = isPlayer ? 'block' : 'none';
    if (isPlayer) document.getElementById('prop-number').value = activeObj._num || 1;
    document.getElementById('prop-opacity').value = Math.round((activeObj.opacity || 1) * 100);
    document.getElementById('prop-size').value = Math.round((activeObj.scaleX || 1) * 100);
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
            pushUndo();
            canvas.add(clone);
            canvas.setActiveObject(clone);
            captureKF();
            addToAllKeyframes(clone);
            canvas.renderAll();
        }, ['_kfId','_type','_team','_num','_style','_color']);
    });
    document.getElementById('prop-number').addEventListener('change', e => {
        if (activeObj && activeObj._type === 'player') {
            activeObj._num = parseInt(e.target.value);
            const textObj = activeObj.getObjects().find(o => o.type === 'text');
            if (textObj) { textObj.set('text', String(activeObj._num)); canvas.renderAll(); }
        }
    });
    document.getElementById('prop-opacity').addEventListener('input', e => {
        if (activeObj) { activeObj.set('opacity', parseInt(e.target.value)/100); canvas.renderAll(); captureKF(); }
    });
    document.getElementById('prop-size').addEventListener('input', e => {
        if (activeObj) {
            const s = parseInt(e.target.value)/100;
            activeObj.set({ scaleX:s, scaleY:s });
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
}

// ── Save / Load ───────────────────────────────────────────────
async function saveScene() {
    captureKF();
    const title  = document.getElementById('scene-title').value || 'Skenë e re';
    const desc   = document.getElementById('scene-desc').value  || '';
    const thumb  = canvas.toDataURL({ format:'jpeg', quality:0.5, multiplier:0.25 });

    // Build objects list — full fabric.js JSON so arrows/zones/text survive reload
    const objsList = getMovableObjects().map(o =>
        o.toJSON(['_kfId', '_type', '_team', '_num', '_style', '_color'])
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
            if (!SCENE_ID && data.id) {
                history.replaceState({}, '', `/trainer/tactical/${data.id}/edit`);
            }
        }
    } else {
        alert('Gabim gjatë ruajtjes. Provo përsëri.');
    }
}

function initDemo() {
    // Të njëjtat shkallë si fusha: 750px=105m, 510px=68m
    const sx = (CANVAS_W - 50) / 105;
    const sy = (CANVAS_H - 50) / 68;
    const L  = 25, R = CANVAS_W - 25, cy = CANVAS_H / 2;
    const p  = (v) => Math.round(v);

    // ── Home (kuq) — sulmon djathtas, porta e vet majtas ──
    placePlayer('yellow', 1,  p(L + 5*sx),  p(cy));           // PO
    placePlayer('red',    2,  p(L + 22*sx), p(cy - 26*sy));   // MB djathtas
    placePlayer('red',    5,  p(L + 22*sx), p(cy - 10*sy));   // MB qendror
    placePlayer('red',    6,  p(L + 22*sx), p(cy + 10*sy));   // MB qendror
    placePlayer('red',    3,  p(L + 22*sx), p(cy + 26*sy));   // MB majtas
    placePlayer('red',    8,  p(L + 38*sx), p(cy - 14*sy));   // ML djathtas
    placePlayer('red',    4,  p(L + 36*sx), p(cy));           // ML qendror
    placePlayer('red',    10, p(L + 38*sx), p(cy + 14*sy));   // ML majtas
    placePlayer('red',    7,  p(L + 62*sx), p(cy - 28*sy));   // SU djathtas
    placePlayer('red',    9,  p(L + 60*sx), p(cy));           // SU qendror
    placePlayer('red',    11, p(L + 62*sx), p(cy + 28*sy));   // SU majtas

    // ── Away (blu) — sulmon majtas, porta e vet djathtas ──
    placePlayer('yellow', 1,  p(R - 5*sx),  p(cy));           // PO
    placePlayer('blue',   2,  p(R - 22*sx), p(cy - 26*sy));   // MB djathtas
    placePlayer('blue',   5,  p(R - 22*sx), p(cy - 10*sy));   // MB qendror
    placePlayer('blue',   6,  p(R - 22*sx), p(cy + 10*sy));   // MB qendror
    placePlayer('blue',   3,  p(R - 22*sx), p(cy + 26*sy));   // MB majtas
    placePlayer('blue',   8,  p(R - 38*sx), p(cy - 14*sy));   // ML djathtas
    placePlayer('blue',   4,  p(R - 36*sx), p(cy));           // ML qendror
    placePlayer('blue',   10, p(R - 38*sx), p(cy + 14*sy));   // ML majtas
    placePlayer('blue',   7,  p(R - 62*sx), p(cy - 28*sy));   // SU djathtas
    placePlayer('blue',   9,  p(R - 60*sx), p(cy));           // SU qendror
    placePlayer('blue',   11, p(R - 62*sx), p(cy + 28*sy));   // SU majtas

    addBall(CANVAS_W / 2, cy);

    document.getElementById('scene-title').value = 'Skenë e re';
    canvas.renderAll();
    captureKF();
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
</script>
@endpush
