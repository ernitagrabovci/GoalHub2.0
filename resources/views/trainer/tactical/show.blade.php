@extends('layouts.trainer')
@section('title', $scene->title)

@push('styles')
<style>
.show-wrap { display:flex;flex-direction:column;height:calc(100vh - 60px);background:#1a1a2e;border-radius:12px;overflow:hidden;user-select:none; }

.show-toolbar { display:flex;align-items:center;gap:6px;padding:8px 12px;background:#16213e;border-bottom:1px solid #0f3460;flex-shrink:0; }
.show-toolbar .t-sep { width:1px;height:24px;background:#0f3460;margin:0 4px; }
.t-btn { display:flex;align-items:center;gap:5px;padding:5px 10px;border-radius:6px;border:1px solid #0f3460;background:#1a1a2e;color:#a0aec0;font-size:11px;cursor:pointer;transition:all .15s; }
.t-btn:hover { background:#0f3460;color:#fff; }
.t-btn.active { background:#1a9e5c;border-color:#1a9e5c;color:#fff; }
.speed-select { background:#1a1a2e;border:1px solid #0f3460;color:#a0aec0;font-size:11px;padding:4px 8px;border-radius:6px;outline:none; }

.show-canvas-wrap { flex:1;display:flex;align-items:center;justify-content:center;background:#0d1117;overflow:hidden;position:relative; }
#show-canvas { border-radius:4px;box-shadow:0 4px 30px rgba(0,0,0,.5); }

.show-timeline { height:90px;background:#16213e;border-top:1px solid #0f3460;display:flex;align-items:center;padding:0 12px;gap:8px;flex-shrink:0;overflow-x:auto; }
.kf-item { display:flex;flex-direction:column;align-items:center;gap:3px;flex-shrink:0;cursor:pointer; }
.kf-thumb { width:80px;height:50px;border-radius:6px;border:2px solid #0f3460;background:#0d1117;overflow:hidden;transition:border-color .15s; }
.kf-thumb img { width:100%;height:100%;object-fit:cover; }
.kf-thumb.active-kf { border-color:#1a9e5c; }
.kf-label { font-size:9px;color:#718096; }

.info-bar { display:flex;align-items:center;gap:12px;padding:6px 12px;background:#0f3460;border-bottom:1px solid #16213e;flex-shrink:0; }
.info-bar span { font-size:10px;color:#718096; }
.info-bar strong { color:#a0aec0; }
</style>
@endpush

@section('content')
<div class="show-wrap">

    {{-- Toolbar --}}
    <div class="show-toolbar">
        <a href="{{ route('trainer.tactical.index') }}" class="t-btn" style="padding:5px 8px">{{ __('← Kthehu') }}</a>
        <div class="t-sep"></div>
        <span style="font-size:14px;font-weight:600;color:#e2e8f0;flex:1;">{{ $scene->title }}</span>
        <div class="t-sep"></div>

        <button class="t-btn" id="btn-step-back">⏮</button>
        <button class="t-btn active" id="btn-play">{{ __('▶ Ludo') }}</button>
        <button class="t-btn" id="btn-step-fwd">⏭</button>
        <button class="t-btn" id="btn-stop">⏹</button>
        <select class="speed-select" id="speed-select">
            <option value="0.5">0.5×</option>
            <option value="1" selected>1×</option>
            <option value="1.5">1.5×</option>
            <option value="2">2×</option>
        </select>
        <div class="t-sep"></div>
        <button class="t-btn" id="btn-loop">{{ __('🔁 Cikël') }}</button>
        <div class="t-sep"></div>
        <a href="{{ route('trainer.tactical.edit', $scene) }}" class="t-btn" style="background:#185fa5;border-color:#185fa5;color:#fff">✏ Edito</a>
        <button class="t-btn" id="btn-fullscreen" title="Ekran i plotë">⛶</button>
    </div>

    {{-- Info bar --}}
    <div class="info-bar">
        @if($scene->description)
        <span>{{ $scene->description }}</span>
        <span>•</span>
        @endif
        <span>Krijuar: <strong>{{ $scene->created_at->format('d M Y') }}</strong></span>
        @if($scene->is_shared)
        <span style="background:#1a9e5c20;color:#1a9e5c;padding:2px 8px;border-radius:10px;font-size:9px;font-weight:600">↗ Ndarë me lojtarët</span>
        @endif
    </div>

    {{-- Canvas --}}
    <div class="show-canvas-wrap" id="canvas-wrap">
        <canvas id="show-canvas"></canvas>
    </div>

    {{-- Timeline --}}
    <div class="show-timeline" id="timeline-wrap"></div>

</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
(function(){

/* ── Scene data (same format editor saves) ── */
const RAW = @json($scene->data);
const data = (typeof RAW === 'string') ? JSON.parse(RAW) : (RAW || {});
const sceneObjects = data.objects  || [];
const keyframes    = data.keyframes || [];

/* ── Canvas — always horizontal (TV view) ── */
const CANVAS_W = 800;
const CANVAS_H = 560;
const wrap = document.getElementById('canvas-wrap');

const canvas = new fabric.Canvas('show-canvas', {
    width: CANVAS_W, height: CANVAS_H,
    selection: false,
    hoverCursor: 'default',
});

let baseScale       = 1;
let objCounterScale = 1;

function resizeCanvas() {
    const maxW = wrap.clientWidth  - 20;
    const maxH = wrap.clientHeight - 20;
    const s = Math.min(maxW / CANVAS_W, maxH / CANVAS_H);

    const prevObjCounterScale = objCounterScale;

    if (!document.fullscreenElement) {
        baseScale       = s;
        objCounterScale = 1;
    } else {
        objCounterScale = baseScale / s;
    }

    canvas.setWidth(CANVAS_W * s);
    canvas.setHeight(CANVAS_H * s);
    canvas.viewportTransform = [s, 0, 0, s, 0, 0];

    const f = objCounterScale / prevObjCounterScale;
    if (Math.abs(f - 1) > 0.001) {
        canvas.getObjects().forEach(obj => {
            if (!obj._isPitch) {
                obj.set({ scaleX: (obj.scaleX || 1) * f, scaleY: (obj.scaleY || 1) * f });
                obj.setCoords();
            }
        });
    }

    canvas.renderAll();
}
window.addEventListener('resize', resizeCanvas);

/* ── Draw pitch horizontal (TV view) — dimensione FIFA proporcionale ── */
// Scale: 750×510 px = 105×68 m
function drawPitchHorizontal() {
    const W = CANVAS_W, H = CANVAS_H;
    const opts = { selectable:false, evented:false, _isPitch:true };
    const pad = 25, cx = W/2, cy = H/2;

    const sx = (W - pad*2) / 105;
    const sy = (H - pad*2) / 68;

    const line = (x1,y1,x2,y2) => new fabric.Line([x1,y1,x2,y2], {...opts, stroke:'rgba(255,255,255,.9)', strokeWidth:2});
    const rect = (l,t,w,h)      => new fabric.Rect({...opts, left:l, top:t, width:w, height:h, fill:'transparent', stroke:'rgba(255,255,255,.9)', strokeWidth:2});
    const dot  = (x,y,r=3)      => new fabric.Circle({...opts, left:x-r, top:y-r, radius:r, fill:'rgba(255,255,255,.9)'});
    const arc  = (d)             => new fabric.Path(d, {...opts, fill:'transparent', stroke:'rgba(255,255,255,.85)', strokeWidth:2});

    canvas.add(new fabric.Rect({...opts, left:0, top:0, width:W, height:H, fill:'#2d7a3a'}));
    for (let i = 0; i < 12; i++) {
        const x = pad + i*((W-pad*2)/12), sw = (W-pad*2)/12;
        if (i%2===0) canvas.add(new fabric.Rect({...opts, left:x, top:pad, width:sw, height:H-pad*2, fill:'rgba(0,0,0,.06)'}));
    }

    canvas.add(rect(pad, pad, W-pad*2, H-pad*2));
    canvas.add(line(cx, pad, cx, H-pad));

    const ccRx = 9.15*sx, ccRy = 9.15*sy;
    canvas.add(new fabric.Ellipse({...opts, left:cx-ccRx, top:cy-ccRy, rx:ccRx, ry:ccRy, fill:'transparent', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));
    canvas.add(dot(cx, cy));

    const penD = 16.5*sx, penHH = 20.16*sy;
    canvas.add(rect(pad,        cy-penHH, penD, penHH*2));
    canvas.add(rect(W-pad-penD, cy-penHH, penD, penHH*2));

    const gaD = 5.5*sx, gaHH = 9.16*sy;
    canvas.add(rect(pad,       cy-gaHH, gaD, gaHH*2));
    canvas.add(rect(W-pad-gaD, cy-gaHH, gaD, gaHH*2));

    const sX = 11*sx;
    canvas.add(dot(pad+sX, cy));
    canvas.add(dot(W-pad-sX, cy));

    const aRx = 9.15*sx, aRy = 9.15*sy;
    const dh  = penD - sX;
    const aHY = aRy * Math.sqrt(Math.max(0, 1 - (dh/aRx)**2));
    if (aHY > 0) {
        const lE = pad+penD, rE = W-pad-penD;
        canvas.add(arc(`M ${lE} ${cy-aHY} A ${aRx} ${aRy} 0 0 1 ${lE} ${cy+aHY}`));
        canvas.add(arc(`M ${rE} ${cy-aHY} A ${aRx} ${aRy} 0 0 0 ${rE} ${cy+aHY}`));
    }

    const gHH = 3.66*sy, gD = 2.44*sx;
    canvas.add(new fabric.Rect({...opts, left:pad-gD, top:cy-gHH, width:gD, height:gHH*2, fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));
    canvas.add(new fabric.Rect({...opts, left:W-pad,  top:cy-gHH, width:gD, height:gHH*2, fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));

    const crx = 1*sx, cry = 1*sy;
    canvas.add(arc(`M ${pad+crx} ${pad} A ${crx} ${cry} 0 0 1 ${pad} ${pad+cry}`));           // majtas-lart
    canvas.add(arc(`M ${W-pad-crx} ${pad} A ${crx} ${cry} 0 0 0 ${W-pad} ${pad+cry}`));       // djathtas-lart
    canvas.add(arc(`M ${pad} ${H-pad-cry} A ${crx} ${cry} 0 0 1 ${pad+crx} ${H-pad}`));       // majtas-poshtë
    canvas.add(arc(`M ${W-pad} ${H-pad-cry} A ${crx} ${cry} 0 0 0 ${W-pad-crx} ${H-pad}`));  // djathtas-poshtë

    canvas.renderAll();
}

/* ── Build movable objects from saved fabric JSON (v1.2) ── */
const objMap = {}; // kfId → fabric object

function buildObjects(callback) {
    if (!sceneObjects.length) { callback(); return; }
    fabric.util.enlivenObjects(sceneObjects, function(objects) {
        objects.forEach(obj => {
            obj.set({ selectable:false, evented:false });
            canvas.add(obj);
            if (obj._kfId) objMap[obj._kfId] = obj;
        });
        callback();
    });
}

/* ── Restore positions from keyframe state ── */
function restoreKF(idx) {
    const kf = keyframes[idx];
    if (!kf || !kf.state) return;
    Object.entries(kf.state).forEach(([kfId, s]) => {
        const obj = objMap[kfId];
        if (!obj) return;
        obj.set({ left: s.left, top: s.top, angle: s.angle || 0, scaleX: (s.scaleX || 1) * objCounterScale, scaleY: (s.scaleY || 1) * objCounterScale });
        obj.setCoords();
    });
    canvas.renderAll();
}

/* ── Timeline ── */
let currentKF = 0;

function renderTimeline() {
    const tl = document.getElementById('timeline-wrap');
    tl.innerHTML = '';
    keyframes.forEach((kf, i) => {
        const item = document.createElement('div');
        item.className = 'kf-item';
        item.innerHTML = `
            <div class="kf-thumb ${i === currentKF ? 'active-kf' : ''}">
                ${kf.thumbnail ? `<img src="${kf.thumbnail}" style="width:100%;height:100%;object-fit:cover">` : `<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#4a5568;font-size:11px">${i+1}</div>`}
            </div>
            <span class="kf-label">${kf.label || ('Hapi ' + (i+1))}</span>`;
        item.querySelector('.kf-thumb').addEventListener('click', () => {
            stopAnimation();
            currentKF = i;
            restoreKF(i);
            renderTimeline();
        });
        tl.appendChild(item);
    });
}

/* ── Animation ── */
let isPlaying = false;
let isLooping = false;

function animateToKF(fromIdx, toIdx) {
    return new Promise(resolve => {
        const from = keyframes[fromIdx];
        const to   = keyframes[toIdx];
        if (!from || !to || !from.state || !to.state) { resolve(); return; }

        const speed = parseFloat(document.getElementById('speed-select').value) || 1;
        const dur   = (to.duration || 800) / 1000 / speed;
        const tl    = gsap.timeline({ onComplete: resolve });

        Object.entries(to.state).forEach(([kfId, toS]) => {
            const fromS = from.state[kfId];
            const obj   = objMap[kfId];
            if (!obj || !fromS) return;
            tl.to(obj, {
                left: toS.left, top: toS.top, angle: toS.angle || 0,
                duration: dur, ease: 'power1.inOut',
                onUpdate: () => { obj.setCoords(); canvas.renderAll(); }
            }, 0);
        });

        if (Object.keys(to.state).length === 0) setTimeout(resolve, (to.duration || 800) / speed);
    });
}

async function playAnimation() {
    if (keyframes.length < 2) return;
    isPlaying = true;
    document.getElementById('btn-play').innerHTML = '⏸ Pauzë';

    do {
        for (let i = currentKF; i < keyframes.length - 1; i++) {
            if (!isPlaying) break;
            currentKF = i;
            renderTimeline();
            await animateToKF(i, i + 1);
            if (!isPlaying) break;
            currentKF = i + 1;
        }
        if (!isLooping) break;
        if (isPlaying) { currentKF = 0; restoreKF(0); renderTimeline(); }
    } while (isLooping && isPlaying);

    isPlaying = false;
    document.getElementById('btn-play').innerHTML = '▶ Ludo';
}

function stopAnimation() {
    isPlaying = false;
    gsap.killTweensOf('*');
    document.getElementById('btn-play').innerHTML = '▶ Ludo';
}

function gotoKF(idx) {
    stopAnimation();
    currentKF = Math.max(0, Math.min(idx, keyframes.length - 1));
    restoreKF(currentKF);
    renderTimeline();
}

/* ── Controls ── */
document.getElementById('btn-play').addEventListener('click', () => {
    if (isPlaying) stopAnimation();
    else { if (currentKF >= keyframes.length - 1) currentKF = 0; playAnimation(); }
});
document.getElementById('btn-stop').addEventListener('click', () => { stopAnimation(); gotoKF(0); });
document.getElementById('btn-step-back').addEventListener('click', () => gotoKF(currentKF - 1));
document.getElementById('btn-step-fwd').addEventListener('click',  () => gotoKF(currentKF + 1));
document.getElementById('btn-loop').addEventListener('click', function() {
    isLooping = !isLooping;
    this.classList.toggle('active', isLooping);
});
document.addEventListener('keydown', e => {
    if (e.code === 'Space')      { e.preventDefault(); if (isPlaying) stopAnimation(); else { if (currentKF >= keyframes.length-1) currentKF=0; playAnimation(); } }
    if (e.code === 'ArrowLeft')  gotoKF(currentKF - 1);
    if (e.code === 'ArrowRight') gotoKF(currentKF + 1);
});

/* ── Fullscreen ── */
function toggleFullscreen() {
    const el = document.querySelector('.show-wrap');
    if (!document.fullscreenElement) {
        el.requestFullscreen().catch(() => {});
    } else {
        document.exitFullscreen();
    }
}
document.getElementById('btn-fullscreen').addEventListener('click', toggleFullscreen);
document.addEventListener('fullscreenchange', () => {
    setTimeout(resizeCanvas, 150);
    const btn = document.getElementById('btn-fullscreen');
    btn.textContent = document.fullscreenElement ? '✕' : '⛶';
    btn.title = document.fullscreenElement ? 'Dil nga ekrani i plotë (ESC)' : 'Ekran i plotë';
});

/* ── Init ── */
drawPitchHorizontal();
buildObjects(function() {
    restoreKF(0);
    renderTimeline();
    resizeCanvas();
});

})();
</script>
@endpush
