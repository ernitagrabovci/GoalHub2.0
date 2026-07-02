@extends('layouts.trainer')
@section('title', $drill->title ?? 'Stërvitje e re')
@section('content')

<style>
.drill-wrap { display:flex;flex-direction:column;height:calc(100vh - 54px);background:#1a1a2e;overflow:hidden; }
.drill-toolbar { display:flex;align-items:center;gap:6px;padding:8px 12px;background:#16213e;border-bottom:1px solid #0f3460;flex-shrink:0;flex-wrap:wrap; }
.drill-toolbar .sep { width:1px;height:24px;background:#0f3460;margin:0 4px; }
.d-btn { padding:5px 9px;border-radius:6px;border:1px solid #0f3460;background:#1a1a2e;color:#a0aec0;font-size:11px;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:4px;white-space:nowrap; }
.d-btn:hover { background:#0f3460;color:#fff; }
.d-btn.active { background:#1a9e5c20;border-color:#1a9e5c;color:#1a9e5c; }
.d-btn.primary { background:#185fa5;border-color:#185fa5;color:#fff; }
.d-btn.save { background:#1a9e5c;border-color:#1a9e5c;color:#fff; }

.drill-main { display:flex;flex:1;overflow:hidden; }
.drill-tools { width:60px;background:#16213e;border-right:1px solid #0f3460;display:flex;flex-direction:column;align-items:center;padding:8px 4px;gap:2px;flex-shrink:0; }
.d-tool { width:48px;height:44px;border-radius:6px;border:1px solid transparent;background:transparent;cursor:pointer;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1px;color:#a0aec0;font-size:9px;transition:all .1s; }
.d-tool:hover { background:#0f3460;color:#fff; }
.d-tool.active { background:#1a9e5c20;border-color:#1a9e5c;color:#1a9e5c; }
.d-tool .icon { font-size:18px;line-height:1; }

.drill-canvas-wrap { flex:1;display:flex;align-items:center;justify-content:center;background:#0d1117;overflow:hidden;position:relative; }
#drill-canvas { border-radius:4px;box-shadow:0 4px 30px rgba(0,0,0,.5); }

.drill-sidebar { width:180px;background:#16213e;border-left:1px solid #0f3460;padding:10px;overflow-y:auto;flex-shrink:0; }
.side-title { font-size:10px;font-weight:600;color:#4a5568;letter-spacing:.06em;margin-bottom:6px; }
.side-input { width:100%;background:#1a1a2e;border:1px solid #0f3460;color:#e2e8f0;font-size:11px;padding:5px 7px;border-radius:5px;outline:none;margin-bottom:8px; }
.side-input:focus { border-color:#1a9e5c; }
.side-label { font-size:10px;color:#718096;margin-bottom:2px; }
.side-row { display:flex;gap:6px;margin-bottom:8px; }
.side-row .side-input { margin-bottom:0; }
.side-textarea { width:100%;background:#1a1a2e;border:1px solid #0f3460;color:#a0aec0;font-size:10px;padding:5px 7px;border-radius:5px;outline:none;resize:none;margin-bottom:4px; }

.drill-timeline { height:70px;background:#16213e;border-top:1px solid #0f3460;display:flex;align-items:center;padding:0 12px;gap:8px;flex-shrink:0;overflow-x:auto; }
.phase-item { display:flex;flex-direction:column;align-items:center;gap:2px;flex-shrink:0;cursor:pointer; }
.phase-thumb { width:70px;height:40px;border-radius:5px;border:2px solid #0f3460;background:#0d1117;overflow:hidden;transition:border-color .15s;position:relative; }
.phase-thumb.active-phase { border-color:#1a9e5c; }
.phase-del { position:absolute;top:-6px;right:-6px;width:16px;height:16px;border-radius:50%;background:#e24b4a;color:#fff;border:none;font-size:9px;line-height:16px;text-align:center;cursor:pointer;display:none;z-index:5; }
.phase-item:hover .phase-del { display:block; }
.phase-label { font-size:8px;color:#718096; }
.phase-add { width:70px;height:40px;border-radius:5px;border:2px dashed #0f3460;background:transparent;color:#4a5568;font-size:20px;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
.phase-add:hover { border-color:#1a9e5c;color:#1a9e5c; }

#save-status { font-size:10px;color:#1a9e5c;display:none; }

/* Timer */
.timer-display { font-size:18px;font-weight:700;color:#e2e8f0;font-family:monospace;min-width:70px;text-align:center; }
.timer-btn { padding:3px 8px;border-radius:4px;border:1px solid #0f3460;background:#1a1a2e;color:#a0aec0;font-size:10px;cursor:pointer; }
.timer-btn:hover { background:#0f3460;color:#fff; }
.timer-btn.running { background:#e24b4a;border-color:#e24b4a;color:#fff; }
</style>

<div class="drill-wrap" id="drill-wrap">
    {{-- Toolbar --}}
    <div class="drill-toolbar">
        <a href="{{ route('trainer.drills.index') }}" class="d-btn" style="padding:5px 8px;">←</a>
        <div class="sep"></div>

        <span class="timer-display" id="timer-display">00:00</span>
        <button class="timer-btn" id="timer-start">▶</button>
        <button class="timer-btn" id="timer-reset">■</button>
        <div class="sep"></div>

        <button class="d-btn" id="btn-play">▶</button>
        <button class="d-btn" id="btn-stop">⏹</button>
        <select id="speed-select" style="background:#1a1a2e;border:1px solid #0f3460;color:#a0aec0;font-size:10px;padding:4px;border-radius:4px;">
            <option value="0.25">0.25×</option>
            <option value="0.5">0.5×</option>
            <option value="0.75">0.75×</option>
            <option value="1" selected>1×</option>
            <option value="1.5">1.5×</option>
            <option value="2">2×</option>
        </select>
        <div class="sep"></div>

        <span style="font-size:10px;color:#4a5568;">x</span>
        <input type="number" id="drill-reps" value="5" min="1" max="99"
               style="width:36px;background:#1a1a2e;border:1px solid #0f3460;color:#a0aec0;font-size:11px;padding:3px 5px;border-radius:4px;text-align:center;">
        <div class="sep"></div>

        <button class="d-btn" id="btn-half-pitch" title="Gjysmë fushë" style="flex-shrink:0;">½ Fushë</button>
        <button class="d-btn" id="btn-fullscreen" title="Ekran i plotë" style="flex-shrink:0;">⛶</button>
        <div class="sep"></div>
        <button class="d-btn" id="btn-undo" title="Mbrapa">↩</button>
        <button class="d-btn" id="btn-redo" title="Para">↪</button>
        <button class="d-btn" id="btn-del" title="Fshi" style="color:#e24b4a;">🗑</button>
        <div class="sep"></div>

        <button class="d-btn save" id="btn-save">💾 Ruaj</button>
        <span id="save-status">✓</span>
        <div class="sep"></div>
        <button class="d-btn" id="btn-ai-generate" style="background:linear-gradient(135deg,#1a9e5c22,#185fa522);border-color:#534ab7;color:#a78bfa;">🤖 Gjenero me AI</button>
    </div>

    {{-- Main --}}
    <div class="drill-main">
        {{-- Left tools --}}
        <div class="drill-tools">
            <div class="d-tool active" data-tool="select"><span class="icon">↖</span>Poziciono</div>
            <div class="d-tool" data-tool="animate"><span class="icon">🎬</span>Animo</div>
            <div class="d-tool" data-tool="player-red"><span class="icon" style="color:#e24b4a;">🔴</span>Shtëpi</div>
            <div class="d-tool" data-tool="player-blue"><span class="icon" style="color:#185fa5;">🔵</span>Mysafir</div>
            <div class="d-tool" data-tool="player-yellow"><span class="icon" style="color:#f5a623;">🟡</span>Portier</div>
            <div class="d-tool" data-tool="ball"><span class="icon">⚽</span>Top</div>
            <div class="d-tool" data-tool="cone"><span class="icon">🟧</span>Kon</div>
            <div class="d-tool" data-tool="arrow-solid"><span class="icon">➡</span>Lëvizje</div>
            <div class="d-tool" data-tool="arrow-dashed"><span class="icon">⤑</span>Pasim</div>
            <div class="d-tool" data-tool="line"><span class="icon">╱</span>Vijë</div>
            <div class="d-tool" data-tool="zone-rect"><span class="icon">▭</span>Zonë</div>
            <div class="d-tool" data-tool="text"><span class="icon">T</span>Tekst</div>
            <div class="d-tool" data-tool="cone-small"><span class="icon">🟠</span>Kon i vogël</div>
        </div>

        {{-- Canvas --}}
        <div class="drill-canvas-wrap" id="canvas-wrap">
            <canvas id="drill-canvas"></canvas>
        </div>

        {{-- Sidebar --}}
        <div class="drill-sidebar">
            <div class="side-title">DETAJET E USHTRIMIT</div>
            <input type="text" id="drill-title" class="side-input" placeholder="Titulli..."
                   value="{{ $drill->title ?? '' }}" maxlength="200">
            <textarea id="drill-desc" class="side-textarea" rows="3" placeholder="Përshkrimi...">{{ $drill->description ?? '' }}</textarea>

            <div class="side-label">Kategoria</div>
            <select id="drill-category" class="side-input">
                <option value="">— Zgjidh —</option>
                <option value="passing" {{ ($drill->category ?? '') === 'passing' ? 'selected' : '' }}>Pasim</option>
                <option value="shooting" {{ ($drill->category ?? '') === 'shooting' ? 'selected' : '' }}>Goditje</option>
                <option value="dribbling" {{ ($drill->category ?? '') === 'dribbling' ? 'selected' : '' }}>Dribling</option>
                <option value="defense" {{ ($drill->category ?? '') === 'defense' ? 'selected' : '' }}>Mbrojtje</option>
                <option value="fitness" {{ ($drill->category ?? '') === 'fitness' ? 'selected' : '' }}>Fizik</option>
                <option value="possession" {{ ($drill->category ?? '') === 'possession' ? 'selected' : '' }}>Topmbajtje</option>
                <option value="coordination" {{ ($drill->category ?? '') === 'coordination' ? 'selected' : '' }}>Koordinim</option>
                <option value="other" {{ ($drill->category ?? '') === 'other' ? 'selected' : '' }}>Tjetër</option>
            </select>

            <div class="side-row">
                <div style="flex:1">
                    <div class="side-label">Koha (min)</div>
                    <input type="number" id="drill-duration" class="side-input" value="{{ $drill->duration_minutes ?? 10 }}" min="1" max="180">
                </div>
                <div style="flex:1">
                    <div class="side-label">Përsëritje</div>
                    <input type="number" id="drill-reps-side" value="{{ $drill->repetitions ?? 5 }}" min="1" max="99" class="side-input">
                </div>
            </div>

            <div class="side-title" style="margin-top:12px;">VETITË</div>
            <div id="prop-no-sel" style="font-size:10px;color:#4a5568;text-align:center;padding:8px 0;">
                Zgjidh një objekt për të parë vetitë
            </div>
            <div id="prop-selected" style="display:none">
                <div class="side-label">Ngjyra</div>
                <div style="display:flex;gap:4px;flex-wrap:wrap;margin-bottom:6px;" id="color-swatches">
                    <div class="color-swatch" data-color="#e24b4a" style="width:18px;height:18px;border-radius:3px;background:#e24b4a;cursor:pointer;border:2px solid transparent;"></div>
                    <div class="color-swatch" data-color="#185fa5" style="width:18px;height:18px;border-radius:3px;background:#185fa5;cursor:pointer;border:2px solid transparent;"></div>
                    <div class="color-swatch" data-color="#1a9e5c" style="width:18px;height:18px;border-radius:3px;background:#1a9e5c;cursor:pointer;border:2px solid transparent;"></div>
                    <div class="color-swatch" data-color="#f5a623" style="width:18px;height:18px;border-radius:3px;background:#f5a623;cursor:pointer;border:2px solid transparent;"></div>
                    <div class="color-swatch" data-color="#ffffff" style="width:18px;height:18px;border-radius:3px;background:#fff;cursor:pointer;border:2px solid #4a5568;"></div>
                    <div class="color-swatch" data-color="#534ab7" style="width:18px;height:18px;border-radius:3px;background:#534ab7;cursor:pointer;border:2px solid transparent;"></div>
                    <div class="color-swatch" data-color="#0ea5e9" style="width:18px;height:18px;border-radius:3px;background:#0ea5e9;cursor:pointer;border:2px solid transparent;"></div>
                </div>
                <button id="btn-del-sel" style="width:100%;padding:5px;background:#e24b4a20;border:1px solid #e24b4a;color:#e24b4a;border-radius:5px;font-size:10px;cursor:pointer;">🗑 Fshi objektin</button>
            </div>
        </div>
    </div>

    {{-- Timeline --}}
    <div class="drill-timeline" id="timeline">
        <div id="phase-list" style="display:flex;align-items:center;gap:6px"></div>
        <button class="phase-add" id="btn-add-phase">+</button>
    </div>
</div>

{{-- Save Modal --}}
<div id="save-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);align-items:center;justify-content:center;z-index:99999;" onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#16213e;border:1px solid #0f3460;border-radius:12px;padding:20px;width:340px;">
        <h3 style="color:#e2e8f0;font-size:14px;font-weight:600;margin-bottom:14px;">💾 Ruaj ushtrimin</h3>
        <input id="save-title" type="text" class="side-input" placeholder="Titulli i ushtrimit..." style="margin-bottom:10px;">
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button onclick="document.getElementById('save-modal').style.display='none'" class="d-btn">Anulo</button>
            <button id="btn-confirm-save" class="d-btn save">Ruaj</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
<script>
const DRILL_ID   = {{ $drill->id ?: 'null' }};
const SAVE_URL   = DRILL_ID ? '/trainer/drills/' + DRILL_ID : '/trainer/drills';
const CSRF       = document.querySelector('meta[name="csrf-token"]')?.content || '';

const W = 800, H = 560, pad = 25;
let canvas, currentTool = 'select', arrowColor = '#ffffff', isHalfPitch = false;
// Minimum 5 faza për çdo stërvitje
function initDefaultPhases() {
    return [{ id: 'p1', label: 'Faza 1', duration: 3000, state: {} }];
}
let phases = initDefaultPhases();
let phaseMovements = {};
let currentPhase = 0, isPlaying = false;
let undoStack = [], redoStack = [], _lastState = null;
let hasUnsaved = false, _idCnt = 0;
let timerInterval = null, timerSeconds = 0, timerRunning = false;
const uid = () => 'o' + (++_idCnt) + '_' + Date.now();

// ── Init ──
document.addEventListener('DOMContentLoaded', () => {
    initCanvas();
    drawPitch();
    bindTools();
    bindTimeline();
    bindSidebar();
    bindTimer();
    loadDrill();
});

function initCanvas() {
    canvas = new fabric.Canvas('drill-canvas', { width: W, height: H, selection: true, preserveObjectStacking: true });
    canvas.on('mouse:down', onMouseDown);
    canvas.on('mouse:move', onMouseMove);
    canvas.on('mouse:up', onMouseUp);
    canvas.on('selection:created', onSelection);
    canvas.on('selection:updated', onSelection);
    canvas.on('selection:cleared', () => { document.getElementById('prop-no-sel').style.display = 'block'; document.getElementById('prop-selected').style.display = 'none'; canvas.getObjects().filter(function(x){return x._type==='drag-line'||x._type==='ctrl-point'||x._type==='ghost';}).forEach(function(x){x.set({visible:false});});canvas.renderAll(); });
    canvas.on('object:modified', () => { pushUndo(); commit(); });
    // 👻 Ghost + vijë + pika kontrolli + Catmull-Rom + faza
    let _gT=null,_gS=null,_gE=null,_gK=null,_gSh=false,_gL=null,_c1=null,_c2=null;
    canvas.on('mouse:down',function(o){
        if(currentTool==='animate'&&o&&o.target&&o.target._type==='player'){
            if(_gK&&_gK!==o.target._kfId)canvas.getObjects().filter(function(x){return x._type==='drag-line'||x._type==='ctrl-point'||x._type==='ghost';}).forEach(function(x){x.set({visible:false});});
            _gL=canvas.getObjects().find(function(x){return x._type==='drag-line'&&x._parentKfId===o.target._kfId&&x._phase===currentPhase;});
            _c1=canvas.getObjects().find(function(x){return x._type==='ctrl-point'&&x._parentKfId===o.target._kfId&&x._phase===currentPhase;});
            _c2=_c1?canvas.getObjects().find(function(x){return x._type==='ctrl-point'&&x._parentKfId===o.target._kfId&&x._phase===currentPhase&&x!==_c1;}):null;
            var _rd=phaseMovements[currentPhase]?phaseMovements[currentPhase][o.target._kfId]:null,_fa=_rd?(_rd.frames||_rd):null;
            var _gh=canvas.getObjects().find(function(x){return x._type==='ghost'&&x._parentKfId===o.target._kfId&&x._phase===currentPhase;});
            _gT=o.target;_gS=_gh?{x:_gh.left,y:_gh.top}:{x:o.target.left,y:o.target.top};_gK=o.target._kfId;_gSh=false;if(_fa&&_fa.length>1)_gE={x:_fa[_fa.length-1].left,y:_fa[_fa.length-1].top};
            canvas.getObjects().filter(function(x){return (x._type==='drag-line'||x._type==='ctrl-point'||x._type==='ghost')&&x._parentKfId===o.target._kfId&&x._phase===currentPhase;}).forEach(function(x){x.set({visible:true});});canvas.renderAll();
        }else if(!o||!o.target||o.target._type!=='ctrl-point'){_gT=null;_gS=null;_gK=null;_gSh=false;}
    });
    function _rebC(){if(!_gL||!_c1||!_c2||!_gS||!_gE)return;
        var p=[{x:_gS.x,y:_gS.y},{x:_c1.left,y:_c1.top},{x:_c2.left,y:_c2.top},{x:_gE.x,y:_gE.y}];
        var d='M '+p[0].x+' '+p[0].y;for(var i=0;i<3;i++){var p0=p[i-1]||p[i],p1=p[i],p2=p[i+1],p3=p[i+2]||p2;
        d+=' C '+(p1.x+(p2.x-p0.x)/6)+' '+(p1.y+(p2.y-p0.y)/6)+', '+(p2.x-(p3.x-p1.x)/6)+' '+(p2.y-(p3.y-p1.y)/6)+', '+p2.x+' '+p2.y;}
        var np=new fabric.Path(d,{stroke:'#ffffff66',strokeWidth:2,strokeDashArray:[6,4],fill:'transparent',selectable:false,evented:false,_type:'drag-line',_parentKfId:_gK,_phase:currentPhase});
        canvas.remove(_gL);_gL=np;canvas.add(_gL);canvas.renderAll();
    }
    function _rebP(){if(!_gS||!_gE||!_gK)return;
        var tgt=canvas.getObjects().find(function(o){return o._kfId===_gK;});if(!tgt)return;
        var sx=_gS.x,sy=_gS.y,ex=_gE.x,ey=_gE.y,c1x=_c1? _c1.left:sx+(ex-sx)*0.33,c1y=_c1? _c1.top:sy+(ey-sy)*0.33,c2x=_c2? _c2.left:sx+(ex-sx)*0.66,c2y=_c2? _c2.top:sy+(ey-sy)*0.66;
        var pts=[{x:sx,y:sy},{x:c1x,y:c1y},{x:c2x,y:c2y},{x:ex,y:ey}],np=[];capturePhase();
        np.push({id:'p1',label:'Gati',duration:300,state:JSON.parse(JSON.stringify(phases[currentPhase]?.state||{}))});
        for(var f=1;f<=60;f++){var rawT=f/61;var et=rawT<0.5?2*rawT*rawT:1-Math.pow(-2*rawT+2,2)/2;var st=et*3,si=Math.min(Math.floor(st),2),lt=st-si;
            var p0=pts[Math.max(0,si-1)],p1=pts[si],p2=pts[Math.min(si+1,3)],p3=pts[Math.min(si+2,3)]||p2;
            var cx=p1.x+(p2.x-p0.x)/6,cy=p1.y+(p2.y-p0.y)/6,cx2_=p2.x-(p3.x-p1.x)/6,cy2_=p2.y-(p3.y-p1.y)/6;
            var u=1-lt,px=u*u*u*p1.x+3*u*u*lt*cx+3*u*lt*lt*cx2_+lt*lt*lt*p2.x,py=u*u*u*p1.y+3*u*u*lt*cy+3*u*lt*lt*cy2_+lt*lt*lt*p2.y;
            var st2=JSON.parse(JSON.stringify(np[0].state));if(st2[tgt._kfId]){st2[tgt._kfId].left=px;st2[tgt._kfId].top=py;}
            np.push({id:'p'+(f+1),label:'',duration:17,state:st2});}
        np[np.length-1].duration=400;np[np.length-1].label='Stop';
        phaseMovements[currentPhase]=phaseMovements[currentPhase]||{};var frames=[{left:_gS.x,top:_gS.top}];for(var fi=1;fi<np.length;fi++){var s=np[fi].state[tgt._kfId];if(s)frames.push({left:s.left,top:s.top});}
        phaseMovements[currentPhase][tgt._kfId]=frames;
        renderTimeline();restorePhase(currentPhase);canvas.renderAll();
    }
    canvas.on('object:moving',function(e){
        // Nëse po tërhiqet pika e kontrollit, mos ndërhy
        var movingObj=e?e.target||e:null;if(movingObj&&movingObj._type==='ctrl-point')return;
        if(!_gS||!_gK)return;var tgt=canvas.getObjects().find(function(o){return o._kfId===_gK;});if(!tgt)return;
        if(!_gSh){_gSh=true;var gx=_gS.x,gy=_gS.y;_gE={x:tgt.left,y:tgt.top};
            tgt.clone(function(c){if(!c)return;c.set({opacity:0.30,selectable:false,evented:false,hasControls:false,hasBorders:false,left:gx,top:gy,_type:'ghost',_parentKfId:_gK,_phase:currentPhase});canvas.add(c);canvas.renderAll();});
            var dx=_gE.x-gx,dy=_gE.y-gy;_gL=new fabric.Path('M '+gx+' '+gy+' L '+_gE.x+' '+_gE.y,{stroke:'#ffffff66',strokeWidth:2,strokeDashArray:[6,4],fill:'transparent',selectable:false,evented:false,_type:'drag-line',_parentKfId:_gK,_phase:currentPhase});
            canvas.add(_gL);
            _c1=new fabric.Circle({left:gx+dx*0.33,top:gy+dy*0.33,radius:6,fill:'#1a9e5c',stroke:'#fff',strokeWidth:2,originX:'center',originY:'center',hasControls:false,hasBorders:false,selectable:true,evented:true,_type:'ctrl-point',_parentKfId:_gK,_phase:currentPhase});
            _c2=new fabric.Circle({left:gx+dx*0.66,top:gy+dy*0.66,radius:6,fill:'#1a9e5c',stroke:'#fff',strokeWidth:2,originX:'center',originY:'center',hasControls:false,hasBorders:false,selectable:true,evented:true,_type:'ctrl-point',_parentKfId:_gK,_phase:currentPhase});
            _c1.on('moving',function(){_rebC();_rebP();});_c2.on('moving',function(){_rebC();_rebP();});
            canvas.add(_c1,_c2);canvas.renderAll();
        }else{_gE={x:tgt.left,y:tgt.top};var dx=_gE.x-_gS.x,dy=_gE.y-_gS.y;_c1.left=_gS.x+dx*0.33;_c1.top=_gS.y+dy*0.33;_c1.setCoords();_c2.left=_gS.x+dx*0.66;_c2.top=_gS.y+dy*0.66;_c2.setCoords();_rebC();}
    });
    canvas.on('mouse:up',function(){if(_gT&&_gS){_gE={x:_gT.left,y:_gT.top};_rebP();}_gT=null;_gSh=false;});
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
}

function resizeCanvas() {
    const wrap = document.getElementById('canvas-wrap');
    if (!wrap) return;
    const s = Math.min((wrap.clientWidth - 20) / W, (wrap.clientHeight - 20) / H);
    canvas.setDimensions({ width: W * s, height: H * s });
    canvas.setZoom(s);
    canvas.renderAll();
}

function drawPitch() {
    const opts = { selectable:false, evented:false, _isPitch:true };
    const cx = W/2, cy = H/2;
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

    // Center circle — ellipse proporcionale
    const ccRx = 9.15*sx, ccRy = 9.15*sy;
    canvas.add(new fabric.Ellipse({...opts, left:cx-ccRx, top:cy-ccRy, rx:ccRx, ry:ccRy, fill:'transparent', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));
    canvas.add(dot(cx, cy));

    // Penalty areas — 16.5m deep × 40.32m wide
    const penD = 16.5*sx, penHH = 20.16*sy;
    canvas.add(rect(pad,        cy-penHH, penD,  penHH*2));
    canvas.add(rect(W-pad-penD, cy-penHH, penD,  penHH*2));

    // Goal areas — 5.5m deep × 18.32m wide
    const gaD = 5.5*sx, gaHH = 9.16*sy;
    canvas.add(rect(pad,        cy-gaHH, gaD,   gaHH*2));
    canvas.add(rect(W-pad-gaD,  cy-gaHH, gaD,   gaHH*2));

    // Penalty spots — 11m
    const sX = 11*sx;
    canvas.add(dot(pad+sX, cy));
    canvas.add(dot(W-pad-sX, cy));

    // Penalty arcs
    const aRx = 9.15*sx, aRy = 9.15*sy, dh = penD - sX;
    const aHY = aRy * Math.sqrt(Math.max(0, 1 - (dh/aRx)**2));
    if (aHY > 0) {
        canvas.add(arc(`M ${pad+penD} ${cy-aHY} A ${aRx} ${aRy} 0 0 1 ${pad+penD} ${cy+aHY}`));
        canvas.add(arc(`M ${W-pad-penD} ${cy-aHY} A ${aRx} ${aRy} 0 0 0 ${W-pad-penD} ${cy+aHY}`));
    }

    // Goals — 7.32m wide, ~2.44m thellësi
    const gHH = 3.66*sy, gD = 2.44*sx;
    canvas.add(new fabric.Rect({...opts, left:pad-gD, top:cy-gHH, width:gD, height:gHH*2, fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));
    canvas.add(new fabric.Rect({...opts, left:W-pad,  top:cy-gHH, width:gD, height:gHH*2, fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));

    // Corner arcs — 1m radius
    const crx = 1*sx, cry = 1*sy;
    canvas.add(arc(`M ${pad+crx} ${pad} A ${crx} ${cry} 0 0 1 ${pad} ${pad+cry}`));
    canvas.add(arc(`M ${W-pad-crx} ${pad} A ${crx} ${cry} 0 0 0 ${W-pad} ${pad+cry}`));
    canvas.add(arc(`M ${pad} ${H-pad-cry} A ${crx} ${cry} 0 0 1 ${pad+crx} ${H-pad}`));
    canvas.add(arc(`M ${W-pad} ${H-pad-cry} A ${crx} ${cry} 0 0 0 ${W-pad-crx} ${H-pad}`));

    canvas.renderAll();
}

function drawHalfPitch() {
    const opts = { selectable:false, evented:false, _isPitch:true };
    const cy = H/2;
    const sx = (W - pad*2) / 105;
    const sy = (H - pad*2) / 68;

    const rect = (l,t,w,h) => new fabric.Rect({...opts, left:l, top:t, width:w, height:h, fill:'transparent', stroke:'rgba(255,255,255,.9)', strokeWidth:2});
    const dot  = (x,y,r=3) => new fabric.Circle({...opts, left:x-r, top:y-r, radius:r, fill:'rgba(255,255,255,.9)'});
    const arc  = (d) => new fabric.Path(d, {...opts, fill:'transparent', stroke:'rgba(255,255,255,.85)', strokeWidth:2});

    canvas.add(new fabric.Rect({...opts, left:0, top:0, width:W, height:H, fill:'#2d7a3a'}));
    for (let i = 0; i < 6; i++) {
        const x = pad + i*((W-pad*2)/6), sw = (W-pad*2)/6;
        if (i%2===0) canvas.add(new fabric.Rect({...opts, left:x, top:pad, width:sw, height:H-pad*2, fill:'rgba(0,0,0,.06)'}));
    }
    // Gjysmë fushë: vija e mesit në të djathtë
    canvas.add(rect(pad, pad, W-pad*2, H-pad*2));
    canvas.add(new fabric.Line([W-pad, pad, W-pad, H-pad], {...opts, stroke:'rgba(255,255,255,.4)', strokeWidth:2, strokeDashArray:[10,8]}));

    // Zona e penalltisë
    const penD = 16.5*sx, penHH = 20.16*sy;
    canvas.add(rect(W-pad-penD, cy-penHH, penD, penHH*2));

    // Zona e portës
    const gaD = 5.5*sx, gaHH = 9.16*sy;
    canvas.add(rect(W-pad-gaD,  cy-gaHH, gaD,  gaHH*2));

    // Pika e penalltisë 11m
    canvas.add(dot(W-pad-11*sx, cy));

    // Harku i penalltisë
    const aRx = 9.15*sx, aRy = 9.15*sy;
    const aHY = aRy * Math.sqrt(Math.max(0, 1 - ((penD-11)*sx/aRx)**2));
    if (aHY > 0) canvas.add(arc(`M ${W-pad-penD} ${cy-aHY} A ${aRx} ${aRy} 0 0 0 ${W-pad-penD} ${cy+aHY}`));

    // Porta
    const gHH = 3.66*sy, gD = 2.44*sx;
    canvas.add(new fabric.Rect({...opts, left:W-pad, top:cy-gHH, width:gD, height:gHH*2, fill:'rgba(255,255,255,.15)', stroke:'rgba(255,255,255,.9)', strokeWidth:2}));

    canvas.renderAll();
}

function toggleHalfPitch() {
    isHalfPitch = !isHalfPitch;
    document.getElementById('btn-half-pitch').classList.toggle('active', isHalfPitch);

    // Fshi të gjitha objektet: pitch + lojtarët
    canvas.getObjects().forEach(o => canvas.remove(o));

    if (isHalfPitch) drawHalfPitch();
    else drawPitch();

    // Restauro objektet e lojtarëve nëse ka
    phases = initDefaultPhases();
    phaseMovements = {};
    currentPhase = 0;
    renderTimeline();
    canvas.renderAll();
}

// ── Tools ──
function setTool(name) {
    currentTool = name;
    document.querySelectorAll('[data-tool]').forEach(b => b.classList.toggle('active', b.dataset.tool === name));
    var isSel=name==='select'||name==='animate';
    canvas.selection = name === 'select';
    canvas.defaultCursor = isSel ? 'default' : 'crosshair';
    canvas.getObjects().forEach(o => { if (!o._isPitch) { o.selectable = isSel; o.evented = isSel; } });
    canvas.discardActiveObject();
    canvas.renderAll();
}

function bindTools() {
    document.querySelectorAll('[data-tool]').forEach(b => b.addEventListener('click', () => setTool(b.dataset.tool)));
    document.getElementById('btn-undo').addEventListener('click', undo);
    document.getElementById('btn-redo').addEventListener('click', redo);
    document.getElementById('btn-del').addEventListener('click', deleteSelected);
    document.getElementById('btn-del-sel').addEventListener('click', deleteSelected);
    document.getElementById('btn-play').addEventListener('click', togglePlay);
    document.getElementById('btn-stop').addEventListener('click', stopPlay);
    document.getElementById('btn-save').addEventListener('click', showSaveModal);
    document.getElementById('btn-confirm-save').addEventListener('click', saveDrill);
    document.getElementById('btn-half-pitch').addEventListener('click', toggleHalfPitch);
    document.getElementById('btn-fullscreen').addEventListener('click', toggleFullscreen);
    document.querySelectorAll('.color-swatch').forEach(sw => sw.addEventListener('click', () => {
        arrowColor = sw.dataset.color;
        document.querySelectorAll('.color-swatch').forEach(s => s.style.borderColor = 'transparent');
        sw.style.borderColor = '#fff';
    }));
}

// ── Mouse ──
let isDrawing = false, drawStart = null, previewObj = null;

function onMouseDown(e) {
    const ptr = canvas.getPointer(e.e);
    if (currentTool === 'select') return;
    if (['player-red','player-blue','player-yellow'].includes(currentTool)) {
        const team = currentTool.split('-')[1];
        addPlayer(team, team === 'yellow' ? 1 : getNextPlayerNum(team), ptr.x, ptr.y);
        return;
    }
    if (currentTool === 'ball') { addBall(ptr.x, ptr.y); setTool('select'); return; }
    if (currentTool === 'cone') { addCone(ptr.x, ptr.y); return; }
    if (currentTool === 'cone-small') { addConeSmall(ptr.x, ptr.y); return; }
    if (currentTool === 'text') { addText(ptr.x, ptr.y); setTool('select'); return; }
    if (['arrow-solid','arrow-dashed','line','zone-rect'].includes(currentTool)) {
        isDrawing = true; drawStart = { x: ptr.x, y: ptr.y };
    }
}

function onMouseMove(e) {
    if (!isDrawing || !drawStart) return;
    const ptr = canvas.getPointer(e.e);
    if (previewObj) canvas.remove(previewObj);
    if (['arrow-solid','arrow-dashed','line'].includes(currentTool)) {
        previewObj = new fabric.Line([drawStart.x, drawStart.y, ptr.x, ptr.y], {
            stroke: arrowColor, strokeWidth: currentTool === 'line' ? 2 : 2.5,
            strokeDashArray: currentTool === 'arrow-dashed' ? [10,7] : [],
            selectable: false, evented: false, opacity: 0.6,
        });
    } else if (currentTool === 'zone-rect') {
        previewObj = new fabric.Rect({
            left: Math.min(drawStart.x, ptr.x), top: Math.min(drawStart.y, ptr.y),
            width: Math.abs(ptr.x-drawStart.x), height: Math.abs(ptr.y-drawStart.y),
            fill: arrowColor + '22', stroke: arrowColor, strokeWidth: 2,
            selectable: false, evented: false, opacity: 0.7,
        });
    }
    if (previewObj) canvas.add(previewObj);
    canvas.renderAll();
}

function onMouseUp(e) {
    if (!isDrawing) return;
    const ptr = canvas.getPointer(e.e);
    isDrawing = false; canvas.selection = true;
    if (previewObj) { canvas.remove(previewObj); previewObj = null; }
    const dx = ptr.x - drawStart.x, dy = ptr.y - drawStart.y;
    if (Math.sqrt(dx*dx+dy*dy) < 10) { drawStart = null; return; }
    if (currentTool === 'arrow-solid') addArrow(drawStart.x, drawStart.y, ptr.x, ptr.y, 'solid');
    else if (currentTool === 'arrow-dashed') addArrow(drawStart.x, drawStart.y, ptr.x, ptr.y, 'dashed');
    else if (currentTool === 'line') addLine(drawStart.x, drawStart.y, ptr.x, ptr.y);
    else if (currentTool === 'zone-rect') addZone(drawStart.x, drawStart.y, dx, dy);
    drawStart = null;
    canvas.renderAll();
}

// ── Objects ──
function playerShape(team, num) {
    const c = { red: { j:'#e24b4a', s:'#8b1a1a', t:'#c0392b' }, blue: { j:'#185fa5', s:'#0d3d7a', t:'#0d3d7a' }, yellow: {j:'#f5a623',s:'#5a3e00',t:'#b7860b'} }[team] || {j:'#e24b4a',s:'#8b1a1a',t:'#c0392b'};
    return [
        new fabric.Path('M -6 -5 L -12 -1 L -13 8 L -9 9 L -6 13 L 6 13 L 9 9 L 13 8 L 12 -1 L 6 -5 Q 4 -7 2.5 -9 A 3 3 0 0 0 -2.5 -9 Q -4 -7 -6 -5 Z',
            { fill: c.j, stroke: c.t, strokeWidth: 1.5, originX: 'center', originY: 'center' }),
        new fabric.Path('M -8 13 L -9 23 L -2 23 L -2 17 L 2 17 L 2 23 L 9 23 L 8 13 Z',
            { fill: c.s, stroke: c.t, strokeWidth: 1, originX: 'center', originY: 'center', top: 18 }),
        new fabric.Circle({ radius: 6, fill: '#f0c8a0', stroke: '#c8a070', strokeWidth: 1, originX: 'center', originY: 'center', top: -17 }),
        new fabric.Text(String(num), { fontSize: num>9?10:14, fontWeight:'bold', fill:'#fff', fontFamily:'Arial', originX:'center', originY:'center', top: 3 }),
    ];
}

function getNextPlayerNum(team) {
    var used=[];canvas.getObjects().filter(function(o){return o._type==='player'&&o._team===team;}).forEach(function(o){used.push(o._num);});
    used.sort(function(a,b){return a-b;});var n=1;
    for(var i=0;i<used.length;i++){if(used[i]===n)n++;else if(used[i]>n)break;}
    return n;
}
function addPlayer(team, num, x, y) {
    const g = new fabric.Group(playerShape(team, num), {
        left: x, top: y, originX:'center', originY:'center',
        hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c',
        lockScalingX:true, lockScalingY:true, _kfId:uid(), _type:'player', _team:team, _num:num,
    });
    pushUndo(); canvas.add(g); commit(); addToPhase(g); canvas.renderAll();
}

function addBall(x, y) {
    const g = new fabric.Group([
        new fabric.Circle({ radius:9, fill:'#f5f5f5', stroke:'#2a2a2a', strokeWidth:1.5, originX:'center', originY:'center' }),
        new fabric.Circle({ radius:1.6, fill:'#2a2a2a', originX:'center',originY:'center', top:-6 }),
        new fabric.Circle({ radius:1.6, fill:'#2a2a2a', originX:'center',originY:'center', left:5.7, top:-1.9 }),
        new fabric.Circle({ radius:1.6, fill:'#2a2a2a', originX:'center',originY:'center', left:3.5, top:4.9 }),
        new fabric.Circle({ radius:1.6, fill:'#2a2a2a', originX:'center',originY:'center', left:-3.5, top:4.9 }),
        new fabric.Circle({ radius:1.6, fill:'#2a2a2a', originX:'center',originY:'center', left:-5.7, top:-1.9 }),
    ], { left:x, top:y, originX:'center', originY:'center', hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c', _kfId:uid(), _type:'ball' });
    pushUndo(); canvas.add(g); canvas.setActiveObject(g); commit(); addToPhase(g); canvas.renderAll();
}

function addCone(x, y) {
    const c = new fabric.Triangle({ width:22, height:26, fill:'#f5a623', stroke:'#c75c00', strokeWidth:1.5, originX:'center', originY:'center' });
    const g = new fabric.Group([c], { left:x, top:y, originX:'center', originY:'center', hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c', _kfId:uid(), _type:'cone' });
    pushUndo(); canvas.add(g); canvas.setActiveObject(g); commit(); addToPhase(g); canvas.renderAll();
}

function addConeSmall(x, y) {
    const c = new fabric.Triangle({ width:14, height:17, fill:'#f5a623', stroke:'#c75c00', strokeWidth:1.5, originX:'center', originY:'center' });
    const g = new fabric.Group([c], { left:x, top:y, originX:'center', originY:'center', hasControls:true, hasBorders:true, cornerSize:5, cornerStyle:'circle', cornerColor:'#1a9e5c', _kfId:uid(), _type:'cone-small' });
    pushUndo(); canvas.add(g); canvas.setActiveObject(g); commit(); addToPhase(g); canvas.renderAll();
}

function addLine(x1, y1, x2, y2) {
    const len = Math.sqrt((x2-x1)**2+(y2-y1)**2);
    if (len < 10) return;
    // Vija fillon nga (x1,y1) — përdorim koordinata absolute brenda grupit
    const g = new fabric.Group([
        new fabric.Line([0, 0, len, 0], { stroke:arrowColor, strokeWidth:2, originX:'left', originY:'center' }),
    ], { left:x1, top:y1, angle:Math.atan2(y2-y1, x2-x1)*180/Math.PI, originX:'left', originY:'center', hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c', _kfId:uid(), _type:'line', _color:arrowColor });
    pushUndo(); canvas.add(g); commit(); addToPhase(g); canvas.renderAll();
}

function addArrow(x1, y1, x2, y2, style) {
    const len = Math.sqrt((x2-x1)**2+(y2-y1)**2);
    if (len < 10) return;
    const a = Math.atan2(y2-y1, x2-x1);
    const headLen = 14;
    // Vijë nga fillimi deri para majës së shigjetës
    const lineLen = len - headLen;
    const g = new fabric.Group([
        new fabric.Line([0, 0, lineLen, 0], { stroke:arrowColor, strokeWidth:2.5, strokeDashArray: style==='dashed'?[10,7]:[], originX:'left', originY:'center' }),
        new fabric.Triangle({ width:14, height:16, fill:arrowColor, left:lineLen+2, top:0, angle:90, originX:'center', originY:'center' }),
    ], { left:x1, top:y1, angle:a*180/Math.PI, originX:'left', originY:'center', hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c', _kfId:uid(), _type:'arrow', _style:style, _color:arrowColor });
    pushUndo(); canvas.add(g); commit(); addToPhase(g); canvas.renderAll();
}

function addZone(x, y, w, h) {
    const g = new fabric.Group([
        new fabric.Rect({ left:0, top:0, width:Math.abs(w), height:Math.abs(h), fill:arrowColor+'33', stroke:arrowColor, strokeWidth:2, rx:3, ry:3 })
    ], { left:Math.min(x,x+w), top:Math.min(y,y+h), hasControls:true, hasBorders:true, cornerSize:7, cornerStyle:'circle', cornerColor:'#1a9e5c', _kfId:uid(), _type:'zone' });
    pushUndo(); canvas.add(g); commit(); addToPhase(g); canvas.renderAll();
}

function addText(x, y) {
    const t = new fabric.IText('Tekst', { left:x, top:y, fontSize:16, fontFamily:'Arial', fontWeight:'bold', fill:'white', hasControls:true, hasBorders:true, cornerSize:7, _kfId:uid(), _type:'text' });
    pushUndo(); canvas.add(t); canvas.setActiveObject(t); t.enterEditing(); commit(); addToPhase(t); canvas.renderAll();
}

function deleteSelected() {
    const obj = canvas.getActiveObject();
    if (!obj) return;
    pushUndo();
    if (obj.type === 'activeSelection') obj.getObjects().forEach(o => canvas.remove(o));
    else canvas.remove(obj);
    canvas.discardActiveObject();
    commit(); capturePhase(); canvas.renderAll();
}

function onSelection() {
    document.getElementById('prop-no-sel').style.display = 'none';
    document.getElementById('prop-selected').style.display = 'block';
    var sel=canvas.getActiveObject();if(sel&&sel._kfId){canvas.getObjects().filter(function(x){return (x._type==='drag-line'||x._type==='ctrl-point'||x._type==='ghost')&&x._parentKfId===sel._kfId&&x._phase===currentPhase;}).forEach(function(x){x.set({visible:true});});canvas.renderAll();}
}

// ── Undo/Redo ──
function snapshot() { return JSON.stringify(canvas.toJSON(['_kfId','_type','_team','_num','_style','_color'])); }
function pushUndo() { if (_lastState !== null) { undoStack.push(_lastState); if (undoStack.length > 30) undoStack.shift(); redoStack = []; hasUnsaved = true; } }
function commit() { _lastState = snapshot(); }

function undo() {
    if (!undoStack.length) return;
    redoStack.push(_lastState || snapshot());
    const state = JSON.parse(undoStack.pop());
    _applyState(state);
}

function redo() {
    if (!redoStack.length) return;
    undoStack.push(_lastState || snapshot());
    const state = JSON.parse(redoStack.pop());
    _applyState(state);
}

function _applyState(state) {
    fabric.util.enlivenObjects(state, (objs) => {
        canvas.getObjects().filter(o => !o._isPitch).forEach(o => canvas.remove(o));
        objs.forEach(o => { o.set({ selectable:true,evented:true,hasControls:true,hasBorders:true,cornerSize:7,cornerStyle:'circle',cornerColor:'#1a9e5c' }); canvas.add(o); });
        canvas.renderAll();
        _lastState = snapshot();
    });
}

// ── Phases ──
function addToPhase(obj) {
    if (!phases[currentPhase]) return;
    const s = phases[currentPhase].state;
    s[obj._kfId] = { left: obj.left, top: obj.top, angle: obj.angle || 0, scaleX: obj.scaleX||1, scaleY: obj.scaleY||1, visible: true };
}

function capturePhase() {
    if (!phases[currentPhase]) return;
    const state = {};
    canvas.getObjects().filter(o => !o._isPitch && o._kfId).forEach(o => {
        state[o._kfId] = { left: o.left, top: o.top, angle: o.angle||0, scaleX: o.scaleX||1, scaleY: o.scaleY||1, visible: o.visible!==false };
    });
    phases[currentPhase].state = state;
    renderTimeline();
}

function restorePhase(idx) {
    if (!phases[idx]) return;
    const state = phases[idx].state;
    canvas.getObjects().filter(o => !o._isPitch && o._kfId).forEach(o => {
        const s = state[o._kfId];
        if (s) o.set({ left:s.left, top:s.top, angle:s.angle||0, scaleX:s.scaleX||1, scaleY:s.scaleY||1, visible:s.visible!==false });
        else o.set({ visible: false });
        o.setCoords();
    });
    canvas.renderAll();
}

function addPhase() {
    capturePhase();
    const newState = {};
    canvas.getObjects().filter(o => !o._isPitch && o._kfId).forEach(o => {
        newState[o._kfId] = { left:o.left, top:o.top, angle:o.angle||0, scaleX:o.scaleX||1, scaleY:o.scaleY||1, visible:o.visible!==false };
    });
    phases.push({ id: uid(), label: 'Faza ' + (phases.length+1), duration: 1500, state: newState });
    currentPhase = phases.length - 1;
    renderTimeline();
    showPhasePaths(currentPhase);
}
function deletePhase(idx) {
    if(phases.length<=1)return;
    phases.splice(idx,1);
    var newM={};Object.keys(phaseMovements).forEach(function(k){var ki=parseInt(k);if(ki<idx)newM[k]=phaseMovements[k];else if(ki>idx)newM[ki-1]=phaseMovements[k];});
    phaseMovements=newM;
    if(currentPhase>=phases.length)currentPhase=phases.length-1;
    renderTimeline();restorePhase(currentPhase);canvas.renderAll();
}

function bindTimeline() {
    document.getElementById('btn-add-phase').addEventListener('click', addPhase);
}

function renderTimeline() {
    const list = document.getElementById('phase-list');
    list.innerHTML = '';
    phases.forEach((p, i) => {
        const item = document.createElement('div');
        item.className = 'phase-item';
        item.innerHTML = `
            <div class="phase-thumb ${i===currentPhase?'active-phase':''}">
                ${phases.length>1?'<button class="phase-del" data-idx="'+i+'">✕</button>':''}
            </div>
            <span class="phase-label">${p.label}</span>`;
        item.querySelector('.phase-thumb').addEventListener('click', (e) => { if(e.target.classList.contains('phase-del'))return;capturePhase();var switched=i!==currentPhase;currentPhase=i;restorePhase(i);renderTimeline();if(switched){showPhasePaths(i);} });
        var delBtn=item.querySelector('.phase-del');if(delBtn)delBtn.addEventListener('click',function(e){e.stopPropagation();deletePhase(parseInt(this.dataset.idx));});
        list.appendChild(item);
    });
}

function showPhasePaths(idx) {
    canvas.getObjects().filter(function(x){return x._type==='drag-line'||x._type==='ctrl-point'||x._type==='ghost';}).forEach(function(x){x.set({visible:false});});
    canvas.renderAll();
}
// ── Playback ──
async function togglePlay() {
    if (isPlaying) { stopPlay(); return; }
    isPlaying = true;
    document.getElementById('btn-play').textContent = '⏸';
    canvas.getObjects().filter(function(x){return x._type==='drag-line'||x._type==='ctrl-point'||x._type==='ghost';}).forEach(function(x){x.set({visible:false});});
    const speed = parseFloat(document.getElementById('speed-select').value) || 1;
    restorePhase(0);
    for (let i = 0; i < phases.length; i++) {
        if (!isPlaying) break;
        currentPhase = i;
        renderTimeline();
        canvas.renderAll();
        const moves=phaseMovements[i];if(moves){var kfIds=Object.keys(moves),maxFrames=0;kfIds.forEach(function(k){var fr=(moves[k].frames||moves[k]);if(fr.length>maxFrames)maxFrames=fr.length;});
        if(maxFrames>0){kfIds.forEach(function(k){var fr=(moves[k].frames||moves[k]);var obj=canvas.getObjects().find(function(o){return o._kfId===k;});if(obj&&fr[0]){obj.set({left:fr[0].left,top:fr[0].top,visible:true});obj.setCoords();}});canvas.renderAll();var base=phases[i].duration/speed;for(var f=0;f<maxFrames;f++){if(!isPlaying)break;kfIds.forEach(function(k){var fr=(moves[k].frames||moves[k]);var fi=Math.min(f,fr.length-1);var obj=canvas.getObjects().find(function(o){return o._kfId===k;});if(obj&&fr[fi]){obj.set({left:fr[fi].left,top:fr[fi].top,visible:true});obj.setCoords();}});canvas.renderAll();await new Promise(function(r){return setTimeout(r,base/maxFrames);});}continue;}
        }
        await new Promise(r => setTimeout(r, phases[i].duration / speed));
    }
    stopPlay();
}

function stopPlay() {
    isPlaying = false;
    document.getElementById('btn-play').textContent = '▶';
}

// ── Fullscreen ──
function toggleFullscreen() {
    const el = document.getElementById('drill-wrap');
    if (document.fullscreenElement) {
        document.exitFullscreen();
    } else if (el._cssFs) {
        _exitLayoutFullscreen();
    } else {
        el.requestFullscreen().catch(() => _enterLayoutFullscreen());
    }
}

function _enterLayoutFullscreen() {
    const el     = document.getElementById('drill-wrap');
    const btn    = document.getElementById('btn-fullscreen');
    const topnav = document.querySelector('.topnav');
    const aside  = document.querySelector('aside');
    if (topnav) topnav.style.display = 'none';
    if (aside)  aside.style.display  = 'none';
    el.style.cssText = 'position:fixed;inset:0;z-index:9998;height:100vh;width:100vw;border-radius:0;';
    el._cssFs = true;
    btn.textContent = '✕';
    btn.title = 'Dil nga ekrani i plotë (ESC)';
    requestAnimationFrame(() => {
        resizeCanvas();
        setTimeout(resizeCanvas, 150);
    });
}

function _exitLayoutFullscreen() {
    const el     = document.getElementById('drill-wrap');
    const btn    = document.getElementById('btn-fullscreen');
    const topnav = document.querySelector('.topnav');
    const aside  = document.querySelector('aside');
    el.style.cssText = '';
    el._cssFs = false;
    if (topnav) topnav.style.display = '';
    if (aside)  aside.style.display  = '';
    btn.textContent = '⛶';
    btn.title = 'Ekran i plotë';
    requestAnimationFrame(() => {
        resizeCanvas();
        setTimeout(resizeCanvas, 150);
    });
}

// Mbyll fullscreen me Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        const el = document.getElementById('drill-wrap');
        if (el._cssFs) _exitLayoutFullscreen();
    }
});

// ── Timer ──
function bindTimer() {
    document.getElementById('timer-start').addEventListener('click', () => {
        if (timerRunning) {
            clearInterval(timerInterval);
            timerRunning = false;
            document.getElementById('timer-start').textContent = '▶';
            document.getElementById('timer-start').classList.remove('running');
        } else {
            timerRunning = true;
            document.getElementById('timer-start').textContent = '⏸';
            document.getElementById('timer-start').classList.add('running');
            timerInterval = setInterval(() => {
                timerSeconds++;
                const m = String(Math.floor(timerSeconds/60)).padStart(2,'0');
                const s = String(timerSeconds%60).padStart(2,'0');
                document.getElementById('timer-display').textContent = m+':'+s;
            }, 1000);
        }
    });
    document.getElementById('timer-reset').addEventListener('click', () => {
        clearInterval(timerInterval); timerRunning = false; timerSeconds = 0;
        document.getElementById('timer-display').textContent = '00:00';
        document.getElementById('timer-start').textContent = '▶';
        document.getElementById('timer-start').classList.remove('running');
    });
}

// ── Sidebar ──
function bindSidebar() {
    document.getElementById('drill-reps').addEventListener('change', function() {
        document.getElementById('drill-reps-side').value = this.value;
    });
    document.getElementById('drill-reps-side').addEventListener('change', function() {
        document.getElementById('drill-reps').value = this.value;
    });
}

// ── Save ──
function showSaveModal() {
    const t = document.getElementById('drill-title').value.trim();
    document.getElementById('save-title').value = t || 'Stërvitje e re';
    document.getElementById('save-modal').style.display = 'flex';
}

async function saveDrill() {
    capturePhase();
    const btn = document.getElementById('btn-confirm-save');
    btn.disabled = true; btn.textContent = 'Duke ruajtur...';

    const title = document.getElementById('save-title').value.trim() || document.getElementById('drill-title').value.trim() || 'Stërvitje';
    const desc = document.getElementById('drill-desc').value;
    const cat = document.getElementById('drill-category').value;
    const dur = document.getElementById('drill-duration').value;
    const reps = document.getElementById('drill-reps').value;
    const thumb = canvas.toDataURL({ format:'jpeg', quality:0.3, multiplier:0.2 });

    const objects = canvas.getObjects().filter(o => !o._isPitch).map(o => o.toJSON(['_kfId','_type','_team','_num','_style','_color']));
    const data = JSON.stringify({ version:'1.0', objects, phases, phaseMovements });

    const body = { title, description:desc, category:cat, duration_minutes:dur, repetitions:reps, data, thumbnail:thumb, _method: DRILL_ID ? 'PUT' : 'POST' };

    try {
        const res = await fetch(SAVE_URL, {
            method: 'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept':'application/json' },
            body: JSON.stringify(body),
        });
        const json = await res.json();
        if (json.success) {
            hasUnsaved = false;
            document.getElementById('save-modal').style.display = 'none';
            const status = document.getElementById('save-status');
            status.style.display = 'inline';
            setTimeout(() => status.style.display = 'none', 2000);
            if (json.id && !DRILL_ID) window.history.replaceState(null, '', '/trainer/drills/'+json.id);
        } else throw new Error('Gabim');
    } catch(e) {
        alert('Gabim gjatë ruajtjes.');
    }
    btn.disabled = false; btn.textContent = 'Ruaj';
}

// ── Load ──
function loadDrill() {
    @php $drillData = $drill->data ? json_decode($drill->data, true) : null; @endphp
    const raw = @json($drillData);
    if (!raw) return;

    try {
        const data = typeof raw === 'string' ? JSON.parse(raw) : raw;
        if (data.objects && data.objects.length) {
            fabric.util.enlivenObjects(data.objects, (objs) => {
                objs.forEach(o => {
                    o.set({ selectable:true,evented:true,hasControls:true,hasBorders:true,cornerSize:7,cornerStyle:'circle',cornerColor:'#1a9e5c' });
                    canvas.add(o);
                });
                canvas.renderAll();
            });
        }
        if (data.phases && data.phases.length) {
            phases = data.phases;
            phaseMovements = data.phaseMovements || {};
            currentPhase = 0;
            renderTimeline();
            restorePhase(0);
        }
    } catch(e) { console.warn('Load drill error:', e); }
}

// ── AI Generate ──
document.getElementById('btn-ai-generate').addEventListener('click', async function() {
    const userText = prompt('Përshkruaj stërvitjen që dëshiron të gjenerosh:\n(p.sh. "Pasime në trekëndësh me 3 lojtarë dhe 3 konë")');
    if (!userText) return;

    const btn = this;
    btn.disabled = true;
    btn.textContent = '⏳ Duke gjeneruar...';

    try {
        const res = await fetch('{{ route("trainer.drills.ai-generate") }}', {
            method: 'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept':'application/json' },
            body: JSON.stringify({ prompt: userText }),
        });
        const data = await res.json();
        if (!data.success) throw new Error(data.error || 'Gabim');

        document.getElementById('drill-title').value = data.title || '';
        document.getElementById('drill-desc').value = data.description || '';
        document.getElementById('drill-category').value = data.category || 'other';
        document.getElementById('drill-duration').value = data.duration || 10;
        document.getElementById('drill-reps').value = data.repetitions || 5;
        document.getElementById('drill-reps-side').value = data.repetitions || 5;

        canvas.getObjects().filter(o => !o._isPitch).forEach(o => canvas.remove(o));

        // Ruaj referencat e objekteve për shigjeta dhe faza
        const objRefs = [];

        if (data.objects && data.objects.length) {
            data.objects.forEach((o, idx) => {
                if (o.type === 'player') { addPlayer(o.team||'red', o.num||1, o.left, o.top); objRefs[idx] = canvas.getObjects().filter(o => !o._isPitch).pop(); }
                else if (o.type === 'cone') { addCone(o.left, o.top); objRefs[idx] = canvas.getObjects().filter(o => !o._isPitch).pop(); }
                else if (o.type === 'ball') { addBall(o.left, o.top); objRefs[idx] = canvas.getObjects().filter(o => !o._isPitch).pop(); }
                else if (o.type === 'arrow') {
                    const from = objRefs[o.from];
                    const to = objRefs[o.to];
                    if (from && to) {
                        // Ruaj arrowColor-en aktuale, ndrysho, krijo shigjetën, kthe mbrapsht
                        const oldColor = arrowColor;
                        if (o.color) arrowColor = o.color;
                        // Pozicionet nga qendra e objekteve
                        const fx = from.left + (from.width || 0) / 2;
                        const fy = from.top;
                        const tx = to.left;
                        const ty = to.top;
                        addArrow(fx, fy, tx, ty, o.style || 'solid');
                        arrowColor = oldColor;
                    }
                }
            });
        }

        // Krijo minimumi 5 faza
        phases = [];
        const aiPhases = data.phases && data.phases.length > 0 ? data.phases : [];

        for (let pi = 0; pi < Math.max(5, aiPhases.length); pi++) {
            const ph = aiPhases[pi] || {};
            if (pi === 0) {
                phases.push({ id:'p1', label: ph.label || 'Faza 1', duration:1500, state: {} });
                currentPhase = 0;
                capturePhase();
            } else {
                const prevState = JSON.parse(JSON.stringify(phases[phases.length-1].state));
                if (ph.movements) {
                    Object.keys(ph.movements).forEach(idx => {
                        const obj = objRefs[parseInt(idx)];
                        if (obj && prevState[obj._kfId]) {
                            prevState[obj._kfId].left = ph.movements[idx].left;
                            prevState[obj._kfId].top = ph.movements[idx].top;
                        }
                    });
                }
                phases.push({ id:'p'+(pi+1), label: ph.label || 'Faza '+(pi+1), duration:1500, state: prevState });
            }
        }

        renderTimeline();
        canvas.renderAll();
        alert('✅ Stërvitja u gjenerua! Rregullo sipas nevojës dhe ruaj.');
    } catch(e) {
        alert('Gabim: ' + (e.message || 'Provoni përsëri'));
    }
    btn.disabled = false;
    btn.textContent = '🤖 Gjenero me AI';
});
</script>
@endsection
