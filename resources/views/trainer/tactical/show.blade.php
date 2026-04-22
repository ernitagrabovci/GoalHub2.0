@extends('layouts.trainer')
@section('title', $scene->title)

@push('styles')
<style>
.show-wrap { display:flex;flex-direction:column;height:calc(100vh - 60px);background:#1a1a2e;border-radius:12px;overflow:hidden;user-select:none; }

/* Toolbar */
.show-toolbar { display:flex;align-items:center;gap:6px;padding:8px 12px;background:#16213e;border-bottom:1px solid #0f3460;flex-shrink:0; }
.show-toolbar .t-sep { width:1px;height:24px;background:#0f3460;margin:0 4px; }
.t-btn { display:flex;align-items:center;gap:5px;padding:5px 10px;border-radius:6px;border:1px solid #0f3460;background:#1a1a2e;color:#a0aec0;font-size:11px;cursor:pointer;transition:all .15s; }
.t-btn:hover { background:#0f3460;color:#fff; }
.t-btn.active { background:#1a9e5c;border-color:#1a9e5c;color:#fff; }
.t-title { font-size:14px;font-weight:600;color:#e2e8f0;padding:4px 8px;flex:1; }
.speed-select { background:#1a1a2e;border:1px solid #0f3460;color:#a0aec0;font-size:11px;padding:4px 8px;border-radius:6px;outline:none; }

/* Canvas */
.show-canvas-wrap { flex:1;display:flex;align-items:center;justify-content:center;background:#0d1117;overflow:hidden;position:relative; }
#show-canvas { border-radius:4px;box-shadow:0 4px 30px rgba(0,0,0,.5); }

/* Timeline */
.show-timeline { height:90px;background:#16213e;border-top:1px solid #0f3460;display:flex;align-items:center;padding:0 12px;gap:8px;flex-shrink:0;overflow-x:auto; }
.kf-item { display:flex;flex-direction:column;align-items:center;gap:3px;flex-shrink:0;cursor:pointer; }
.kf-thumb { width:80px;height:50px;border-radius:6px;border:2px solid #0f3460;background:#0d1117;overflow:hidden;transition:border-color .15s; }
.kf-thumb img { width:100%;height:100%;object-fit:cover; }
.kf-thumb.active-kf { border-color:#1a9e5c; }
.kf-label { font-size:9px;color:#718096; }
.playhead-bar { height:4px;background:linear-gradient(90deg,#1a9e5c,#185fa5);position:absolute;bottom:0;left:0;transition:width .1s; }

/* Info bar */
.info-bar { display:flex;align-items:center;gap:12px;padding:6px 12px;background:#0f3460;border-bottom:1px solid #16213e;flex-shrink:0; }
.info-bar span { font-size:10px;color:#718096; }
.info-bar strong { color:#a0aec0; }
</style>
@endpush

@section('content')
<div class="show-wrap">

    {{-- Toolbar --}}
    <div class="show-toolbar">
        <a href="{{ route('trainer.tactical.index') }}" class="t-btn" style="padding:5px 8px">← Kthehu</a>
        <div class="t-sep"></div>

        <span class="t-title">{{ $scene->title }}</span>

        <div class="t-sep"></div>

        <button class="t-btn" id="btn-step-back" title="Hapi i mëparshëm">⏮</button>
        <button class="t-btn active" id="btn-play" title="Ludo animacionin">▶ Ludo</button>
        <button class="t-btn" id="btn-step-fwd" title="Hapi tjetër">⏭</button>
        <button class="t-btn" id="btn-stop" title="Ndalo">⏹</button>
        <select class="speed-select" id="speed-select">
            <option value="0.5">0.5×</option>
            <option value="1" selected>1×</option>
            <option value="1.5">1.5×</option>
            <option value="2">2×</option>
        </select>

        <div class="t-sep"></div>
        <button class="t-btn" id="btn-loop" title="Cikël">🔁 Cikël</button>

        <div class="t-sep"></div>
        <a href="{{ route('trainer.tactical.edit', $scene) }}" class="t-btn" style="background:#185fa5;border-color:#185fa5;color:#fff">✏ Edito</a>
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
        <div class="playhead-bar" id="playhead" style="width:0"></div>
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
/* ─── Scene Data ─── */
const SCENE_DATA = @json($scene->data);
const parsed = (typeof SCENE_DATA === 'string') ? JSON.parse(SCENE_DATA) : SCENE_DATA;
const keyframes = parsed.keyframes || [];

/* ─── Canvas setup ─── */
const PITCH_W = 680, PITCH_H = 1050;
const wrap = document.getElementById('canvas-wrap');
let scale = 1;

const canvas = new fabric.Canvas('show-canvas', {
    width: PITCH_W, height: PITCH_H,
    selection: false,
    hoverCursor: 'default',
    moveCursor: 'default',
});
canvas.getObjects().forEach(o => { o.selectable = false; o.evented = false; });

function resizeCanvas() {
    const maxW = wrap.clientWidth  - 20;
    const maxH = wrap.clientHeight - 20;
    scale = Math.min(maxW / PITCH_W, maxH / PITCH_H, 1);
    canvas.setWidth(PITCH_W * scale);
    canvas.setHeight(PITCH_H * scale);
    canvas.setZoom(scale);
    canvas.renderAll();
}
window.addEventListener('resize', resizeCanvas);

/* ─── Draw Pitch ─── */
function drawPitch() {
    const W = PITCH_W, H = PITCH_H;
    const add = obj => { obj.selectable = false; obj.evented = false; canvas.add(obj); };

    // Grass stripes
    for (let i = 0; i < 14; i++) {
        add(new fabric.Rect({ left:0, top: i*(H/14), width:W, height:H/14,
            fill: i%2===0 ? '#2d7a3a' : '#267a34', selectable:false }));
    }
    // Outline
    add(new fabric.Rect({ left:30, top:30, width:W-60, height:H-60,
        fill:'transparent', stroke:'rgba(255,255,255,.7)', strokeWidth:2, rx:2 }));
    // Half-way line
    add(new fabric.Line([30, H/2, W-30, H/2],
        { stroke:'rgba(255,255,255,.7)', strokeWidth:2 }));
    // Centre circle
    add(new fabric.Circle({ left:W/2-60, top:H/2-60, radius:60,
        fill:'transparent', stroke:'rgba(255,255,255,.7)', strokeWidth:2 }));
    add(new fabric.Circle({ left:W/2-3, top:H/2-3, radius:3, fill:'rgba(255,255,255,.7)' }));
    // Penalty areas
    const paW = 320, paH = 120;
    add(new fabric.Rect({ left:(W-paW)/2, top:30, width:paW, height:paH,
        fill:'transparent', stroke:'rgba(255,255,255,.7)', strokeWidth:2 }));
    add(new fabric.Rect({ left:(W-paW)/2, top:H-30-paH, width:paW, height:paH,
        fill:'transparent', stroke:'rgba(255,255,255,.7)', strokeWidth:2 }));
    // Goal areas
    const gaW = 180, gaH = 55;
    add(new fabric.Rect({ left:(W-gaW)/2, top:30, width:gaW, height:gaH,
        fill:'transparent', stroke:'rgba(255,255,255,.7)', strokeWidth:2 }));
    add(new fabric.Rect({ left:(W-gaW)/2, top:H-30-gaH, width:gaW, height:gaH,
        fill:'transparent', stroke:'rgba(255,255,255,.7)', strokeWidth:2 }));
    // Goals
    const goalW = 100, goalD = 22;
    add(new fabric.Rect({ left:(W-goalW)/2, top:30-goalD, width:goalW, height:goalD,
        fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.7)', strokeWidth:2 }));
    add(new fabric.Rect({ left:(W-goalW)/2, top:H-30, width:goalW, height:goalD,
        fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.7)', strokeWidth:2 }));
    // Penalty spots
    add(new fabric.Circle({ left:W/2-4, top:30+paH-45, radius:4, fill:'rgba(255,255,255,.8)' }));
    add(new fabric.Circle({ left:W/2-4, top:H-30-paH+38, radius:4, fill:'rgba(255,255,255,.8)' }));
    // Penalty arcs
    add(new fabric.Circle({ left:W/2-50, top:30+paH-50, radius:50,
        fill:'transparent', stroke:'rgba(255,255,255,.5)', strokeWidth:2,
        clipPath: new fabric.Rect({ left:-50, top:-60, width:100, height:60 }) }));
    add(new fabric.Circle({ left:W/2-50, top:H-30-paH, radius:50,
        fill:'transparent', stroke:'rgba(255,255,255,.5)', strokeWidth:2,
        clipPath: new fabric.Rect({ left:-50, top:0, width:100, height:60 }) }));
    // Corner arcs
    [30,30, W-30,30, 30,H-30, W-30,H-30].reduce((a,v,i,arr) => {
        if (i%2===0) {
            const cx=arr[i], cy=arr[i+1];
            add(new fabric.Circle({ left:cx-10, top:cy-10, radius:10,
                fill:'transparent', stroke:'rgba(255,255,255,.6)', strokeWidth:2 }));
        }
    }, null);
}

/* ─── Rebuild objects from keyframe data ─── */
const objMap = {}; // id → fabric object

function buildObjects() {
    if (!keyframes.length) return;
    const kf0 = keyframes[0];
    if (!kf0 || !kf0.objects) return;

    kf0.objects.forEach(od => {
        let obj = null;
        const common = {
            left: od.left, top: od.top,
            angle: od.angle || 0,
            selectable: false, evented: false,
            opacity: od.opacity !== undefined ? od.opacity : 1,
            _tacId: od.id, _tacType: od.type,
        };

        if (od.type === 'player') {
            const g = buildPlayer(od.color || '#e24b4a', od.label || '', od.radius || 22);
            Object.assign(g, common);
            obj = g;
        } else if (od.type === 'ball') {
            obj = buildBall(od);
            Object.assign(obj, common);
        } else if (od.type === 'cone') {
            obj = buildCone(od);
            Object.assign(obj, common);
        } else if (od.type === 'goal') {
            obj = buildGoalPost(od);
            Object.assign(obj, common);
        } else if (od.type === 'arrow' || od.type === 'arrow-dashed') {
            obj = buildArrow(od);
        } else if (od.type === 'zone') {
            obj = buildZone(od);
            Object.assign(obj, common);
        } else if (od.type === 'text') {
            obj = new fabric.Text(od.text || '', {
                ...common,
                fontSize: od.fontSize || 18,
                fill: od.fill || '#fff',
                fontFamily: 'Inter, sans-serif',
                fontWeight: 'bold',
            });
        }
        if (obj) {
            canvas.add(obj);
            objMap[od.id] = obj;
        }
    });
}

function buildPlayer(color, label, radius) {
    radius = radius || 22;
    const circle = new fabric.Circle({ radius, fill:color, stroke:'#fff', strokeWidth:2, left:-radius, top:-radius });
    const body = new fabric.Ellipse({ rx:radius*0.55, ry:radius*0.35, fill:color, stroke:'#fff', strokeWidth:1.5,
        left:-radius*0.55, top:radius*0.3 });
    const head = new fabric.Circle({ radius:radius*0.35, fill:'#f5cba7', stroke:'#fff', strokeWidth:1.5,
        left:-radius*0.35, top:-radius*0.05 });
    const txt = new fabric.Text(String(label), { fontSize:radius*0.7, fill:'#fff', fontWeight:'bold',
        fontFamily:'Inter,sans-serif', originX:'center', originY:'center', left:0, top:radius*0.15 });
    return new fabric.Group([circle, body, head, txt], { originX:'center', originY:'center' });
}
function buildBall(od) {
    const r = od.radius || 14;
    const c = new fabric.Circle({ radius:r, fill:'#fff', stroke:'#333', strokeWidth:2, left:-r, top:-r });
    const p1 = new fabric.Circle({ radius:r*0.3, fill:'#222', left:-r*0.3, top:-r*0.3 });
    return new fabric.Group([c, p1], { originX:'center', originY:'center' });
}
function buildCone(od) {
    const tri = new fabric.Triangle({ width:22, height:22, fill:'#f5a623', stroke:'#c0720d', strokeWidth:1.5 });
    return new fabric.Group([tri], { originX:'center', originY:'center' });
}
function buildGoalPost(od) {
    const bar = new fabric.Rect({ width:80, height:10, fill:'#fff', stroke:'#ccc', strokeWidth:1, left:-40, top:-5 });
    const lp  = new fabric.Rect({ width:8,  height:30, fill:'#fff', stroke:'#ccc', strokeWidth:1, left:-44, top:0 });
    const rp  = new fabric.Rect({ width:8,  height:30, fill:'#fff', stroke:'#ccc', strokeWidth:1, left:36,  top:0 });
    return new fabric.Group([bar, lp, rp], { originX:'center', originY:'center' });
}
function buildArrow(od) {
    const line = new fabric.Line([od.x1||0, od.y1||0, od.x2||100, od.y2||100], {
        stroke: od.stroke || '#fff',
        strokeWidth: od.strokeWidth || 2,
        strokeDashArray: od.dashed ? [6,4] : null,
        selectable: false, evented: false,
    });
    return line;
}
function buildZone(od) {
    if (od.shape === 'circle') {
        return new fabric.Circle({
            left: od.left, top: od.top,
            radius: od.radius || 60,
            fill: od.fill || 'rgba(26,158,92,.25)',
            stroke: od.stroke || '#1a9e5c',
            strokeWidth: od.strokeWidth || 2,
            selectable: false, evented: false,
        });
    }
    return new fabric.Rect({
        left: od.left, top: od.top,
        width: od.width || 120, height: od.height || 80,
        fill: od.fill || 'rgba(26,158,92,.25)',
        stroke: od.stroke || '#1a9e5c',
        strokeWidth: od.strokeWidth || 2,
        selectable: false, evented: false,
    });
}

/* ─── Keyframe state restore ─── */
function restoreState(kfIndex) {
    if (!keyframes[kfIndex]) return;
    const kf = keyframes[kfIndex];
    if (!kf.objects) return;
    kf.objects.forEach(od => {
        const obj = objMap[od.id];
        if (!obj) return;
        obj.set({ left: od.left, top: od.top, angle: od.angle || 0,
                   opacity: od.opacity !== undefined ? od.opacity : 1 });
        obj.setCoords();
    });
    canvas.renderAll();
}

/* ─── Timeline render ─── */
const tl = document.getElementById('timeline-wrap');
function renderTimeline() {
    tl.innerHTML = '';
    keyframes.forEach((kf, i) => {
        const item = document.createElement('div');
        item.className = 'kf-item';
        item.innerHTML = `
            <div class="kf-thumb ${i===currentKF?'active-kf':''}">
                ${kf.thumb ? `<img src="${kf.thumb}">` : ''}
            </div>
            <span class="kf-label">KF ${i+1}</span>`;
        item.addEventListener('click', () => { stopAnimation(); gotoKF(i); });
        tl.appendChild(item);
    });
}

/* ─── Playback ─── */
let currentKF = 0;
let isPlaying = false;
let loopMode = false;
let animTimeout = null;

function gotoKF(idx) {
    currentKF = Math.max(0, Math.min(idx, keyframes.length - 1));
    restoreState(currentKF);
    updatePlayhead();
    renderTimeline();
}

function updatePlayhead() {
    const ph = document.getElementById('playhead');
    const pct = keyframes.length > 1 ? (currentKF / (keyframes.length-1)) * 100 : 0;
    ph.style.width = pct + '%';
}

function animateToKF(fromIdx, toIdx) {
    return new Promise(resolve => {
        if (!keyframes[fromIdx] || !keyframes[toIdx]) { resolve(); return; }
        const from = keyframes[fromIdx];
        const to   = keyframes[toIdx];
        if (!from.objects || !to.objects) { resolve(); return; }

        const speed = parseFloat(document.getElementById('speed-select').value) || 1;
        const dur   = ((to.duration || 1000) / 1000) / speed;

        const tween = { t: 0 };
        gsap.to(tween, {
            t: 1,
            duration: dur,
            ease: 'power1.inOut',
            onUpdate: function() {
                const p = tween.t;
                to.objects.forEach(tod => {
                    const fod = from.objects.find(o => o.id === tod.id);
                    if (!fod) return;
                    const obj = objMap[tod.id];
                    if (!obj) return;
                    obj.set({
                        left:  fod.left  + (tod.left  - fod.left)  * p,
                        top:   fod.top   + (tod.top   - fod.top)   * p,
                        angle: (fod.angle||0) + ((tod.angle||0) - (fod.angle||0)) * p,
                        opacity: ((fod.opacity!==undefined?fod.opacity:1)) +
                                 (((tod.opacity!==undefined?tod.opacity:1)) -
                                  ((fod.opacity!==undefined?fod.opacity:1))) * p,
                    });
                    obj.setCoords();
                });
                canvas.renderAll();
                const totalPct = ((fromIdx + p) / Math.max(keyframes.length-1, 1)) * 100;
                document.getElementById('playhead').style.width = totalPct + '%';
            },
            onComplete: resolve,
        });
    });
}

async function playAnimation() {
    if (keyframes.length < 2) { isPlaying = false; return; }
    isPlaying = true;
    document.getElementById('btn-play').textContent = '⏸ Ndalo';
    document.getElementById('btn-play').classList.add('active');

    do {
        for (let i = currentKF; i < keyframes.length - 1; i++) {
            if (!isPlaying) break;
            currentKF = i;
            renderTimeline();
            await animateToKF(i, i + 1);
            if (!isPlaying) break;
            currentKF = i + 1;
        }
        if (!loopMode) break;
        if (isPlaying) { currentKF = 0; restoreState(0); renderTimeline(); }
    } while (loopMode && isPlaying);

    isPlaying = false;
    document.getElementById('btn-play').innerHTML = '▶ Ludo';
    document.getElementById('btn-play').classList.add('active');
}

function stopAnimation() {
    isPlaying = false;
    gsap.killTweensOf('*');
    document.getElementById('btn-play').innerHTML = '▶ Ludo';
    document.getElementById('btn-play').classList.add('active');
}

/* ─── Controls ─── */
document.getElementById('btn-play').addEventListener('click', () => {
    if (isPlaying) { stopAnimation(); }
    else { if (currentKF >= keyframes.length - 1) currentKF = 0; playAnimation(); }
});
document.getElementById('btn-stop').addEventListener('click', () => {
    stopAnimation(); gotoKF(0);
});
document.getElementById('btn-step-back').addEventListener('click', () => {
    stopAnimation(); gotoKF(currentKF - 1);
});
document.getElementById('btn-step-fwd').addEventListener('click', () => {
    stopAnimation(); gotoKF(currentKF + 1);
});
document.getElementById('btn-loop').addEventListener('click', function() {
    loopMode = !loopMode;
    this.classList.toggle('active', loopMode);
});

/* ─── Keyboard ─── */
document.addEventListener('keydown', e => {
    if (e.code === 'Space') {
        e.preventDefault();
        if (isPlaying) stopAnimation();
        else { if (currentKF >= keyframes.length - 1) currentKF = 0; playAnimation(); }
    }
    if (e.code === 'ArrowLeft')  { stopAnimation(); gotoKF(currentKF - 1); }
    if (e.code === 'ArrowRight') { stopAnimation(); gotoKF(currentKF + 1); }
});

/* ─── Init ─── */
drawPitch();
buildObjects();
restoreState(0);
renderTimeline();
resizeCanvas();
</script>
@endpush
