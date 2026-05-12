@extends('layouts.admin')
@section('title', 'Fushat e stërvitjes')
@section('module-label', 'Klubi')

@section('sidebar-nav')
@include('admin.club._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Fushat e stërvitjes</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $club->trainingFields->count() }} fusha të regjistruara</div>
    </div>
    <button onclick="document.getElementById('modal-fusha').classList.add('open')" class="btn">+ Shto fushë</button>
</div>

@php
    $fields     = $club->trainingFields;
    $selectedId = (int) request('field', $fields->first()?->id);
    $field      = $fields->firstWhere('id', $selectedId) ?? $fields->first();
    $stMap      = ['active'=>['pill-g','Aktive'],'inactive'=>['pill-gr','Joaktive'],'maintenance'=>['pill-y','Mirëmbajtje']];
    $typeMap    = ['artificial'=>'Artificiale','natural'=>'Natyrale','indoor'=>'Sallë'];
    $dayOrder   = ['e_hene'=>'E Hënë','e_marte'=>'E Martë','e_merkure'=>'E Mërkurë','e_enjte'=>'E Enjte','e_premte'=>'E Premte','e_shtune'=>'E Shtunë','e_diele'=>'E Dielë'];
@endphp

@if($fields->isEmpty())
<div class="card" style="padding:48px 24px;text-align:center;border:1.5px solid #1a9e5c;">
    <div style="font-size:32px;margin-bottom:8px;">🏟</div>
    <div style="font-size:13px;font-weight:500;color:#1a1a1a;margin-bottom:4px;">Asnjë fushë e regjistruar</div>
    <div style="font-size:11px;color:#9a9a9a;margin-bottom:16px;">Shto fushën e parë të stërvitjes.</div>
    <button onclick="document.getElementById('modal-fusha').classList.add('open')" class="btn" style="display:inline-block;">+ Shto fushë</button>
</div>
@else

{{-- Dropdown selector --}}
<div class="card" style="padding:10px 14px;margin-bottom:12px;border:1.5px solid #1a9e5c;">
    <div style="display:flex;align-items:center;gap:10px;">
        <span style="font-size:11px;font-weight:600;color:#6b6b6b;white-space:nowrap;">Fusha:</span>
        <select onchange="window.location='{{ route('admin.club.fushat') }}?field='+this.value"
                style="border:1px solid #e8e8e8;border-radius:7px;padding:6px 10px;font-size:12px;color:#1a1a1a;background:#fff;flex:1;max-width:320px;cursor:pointer;">
            @foreach($fields as $f)
            <option value="{{ $f->id }}" {{ $f->id === $selectedId ? 'selected' : '' }}>
                {{ $f->name }} — {{ $typeMap[$f->type] ?? $f->type }}
            </option>
            @endforeach
        </select>
    </div>
</div>

{{-- Karta e fushës së zgjedhur --}}
@if($field)
@php [$stPill,$stLabel] = $stMap[$field->status] ?? ['pill-gr','—']; @endphp
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <div style="display:flex;align-items:center;gap:8px;">
            <span style="font-size:13px;font-weight:600;color:#1a1a1a;">{{ $field->name }}</span>
            <span class="pill {{ $stPill }}">{{ $stLabel }}</span>
            <span class="pill pill-gr">{{ $typeMap[$field->type] ?? $field->type }}</span>
        </div>
        <div style="display:flex;gap:6px;">
            <button class="btn-o" style="font-size:11px;padding:3px 9px;"
                onclick="openEditField({{ $field->id }},'{{ addslashes($field->name) }}','{{ $field->type }}','{{ $field->status }}','{{ addslashes($field->address ?? '') }}','{{ $field->capacity }}','{{ addslashes($field->dimensions ?? '') }}',{{ $field->has_lighting?1:0 }},'{{ $field->locker_rooms }}',{{ json_encode($field->availability ?? null) }},'{{ addslashes($field->notes ?? '') }}')">
                Edito
            </button>
            <form method="POST" action="{{ route('admin.club.fields.destroy', $field) }}"
                  onsubmit="return confirm('Fshi fushën {{ addslashes($field->name) }}?')" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn-o" style="font-size:11px;padding:3px 9px;color:#e24b4a;border-color:#e24b4a44;">Fshi</button>
            </form>
        </div>
    </div>
    @if($field->status === 'maintenance')
    <div style="background:#fff8e6;border-bottom:1px solid #f5a62322;padding:7px 14px;font-size:11px;color:#633806;">
        ⚠ Fusha është në mirëmbajtje dhe nuk mund të rezervohet.
    </div>
    @endif
    <div style="padding:14px;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            {{-- Informacioni --}}
            <div style="display:flex;flex-direction:column;gap:0;">
                @if($field->address)
                <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f5f5f5;"><span style="font-size:11px;color:#9a9a9a;">Adresa</span><span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $field->address }}</span></div>
                @endif
                @if($field->capacity)
                <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f5f5f5;"><span style="font-size:11px;color:#9a9a9a;">Kapaciteti</span><span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ number_format($field->capacity) }} spekt.</span></div>
                @endif
                @if($field->dimensions)
                <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f5f5f5;"><span style="font-size:11px;color:#9a9a9a;">Dimensionet</span><span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $field->dimensions }}</span></div>
                @endif
                <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f5f5f5;"><span style="font-size:11px;color:#9a9a9a;">Ndriçimi</span><span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $field->has_lighting ? 'Po' : 'Jo' }}</span></div>
                @if($field->locker_rooms)
                <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f5f5f5;"><span style="font-size:11px;color:#9a9a9a;">Zhveshtorja</span><span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $field->locker_rooms }} dhoma</span></div>
                @endif
                @if($field->notes)
                <div style="padding:5px 0;"><span style="font-size:11px;color:#9a9a9a;font-style:italic;">{{ $field->notes }}</span></div>
                @endif
            </div>
            {{-- Disponueshmëria --}}
            <div>
                <div style="font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:6px;">Disponueshmëria javore</div>
                @if($field->availability && is_array($field->availability))
                @php $hasOpen = collect($field->availability)->contains(fn($d) => !empty($d['open'])); @endphp
                @if($hasOpen)
                <div style="display:flex;flex-direction:column;gap:0;">
                    @foreach($dayOrder as $k => $label)
                    @if(!empty($field->availability[$k]['open']))
                    <div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #f5f5f5;">
                        <span style="font-size:11px;color:#9a9a9a;">{{ $label }}</span>
                        <span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $field->availability[$k]['from'] }}–{{ $field->availability[$k]['to'] }}</span>
                    </div>
                    @endif
                    @endforeach
                </div>
                @else
                <div style="font-size:11px;color:#9a9a9a;">Asnjë ditë e hapur.</div>
                @endif
                @else
                <div style="font-size:11px;color:#9a9a9a;">Nuk është caktuar.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endif

{{-- MODAL: Shto / Edito Fushë --}}
<div id="modal-fusha" class="modal-bg" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="modal" style="width:460px;">
        <button class="modal-close" onclick="closeFieldModal()">✕</button>
        <h3 id="modal-fusha-title">Shto fushë të re</h3>
        <form id="modal-fusha-form" method="POST" action="{{ route('admin.club.fields.store') }}">
            @csrf
            <span id="modal-fusha-method"></span>
            <div style="display:flex;flex-direction:column;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Emri i fushës *</label>
                    <input type="text" id="f-name" name="name" required placeholder="p.sh. Fusha C" class="input" style="width:100%;box-sizing:border-box;">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Lloji</label>
                        <select id="f-type" name="type" class="select" style="width:100%;">
                            <option value="artificial">Artificiale</option>
                            <option value="natural">Natyrale</option>
                            <option value="indoor">Sallë</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Statusi</label>
                        <select id="f-status" name="status" class="select" style="width:100%;">
                            <option value="active">Aktive</option>
                            <option value="inactive">Joaktive</option>
                            <option value="maintenance">Mirëmbajtje</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Adresa</label>
                    <input type="text" id="f-addr" name="address" class="input" style="width:100%;box-sizing:border-box;">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Kapaciteti (spekt.)</label>
                        <input type="number" id="f-cap" name="capacity" min="0" class="input" style="width:100%;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Dimensionet</label>
                        <input type="text" id="f-dim" name="dimensions" placeholder="105×68 m" class="input" style="width:100%;box-sizing:border-box;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:flex;align-items:center;gap:8px;font-size:11px;font-weight:600;color:#6b6b6b;cursor:pointer;margin-top:4px;">
                            <input type="checkbox" id="f-light" name="has_lighting" value="1" style="accent-color:#1a9e5c;"> Ndriçim i instaluar
                        </label>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Dhoma zhveshtorjeje</label>
                        <input type="number" id="f-lock" name="locker_rooms" min="0" max="10" class="input" style="width:100%;box-sizing:border-box;">
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:6px;">Disponueshmëria javore</label>
                    <div style="border:1px solid #e8e8e8;border-radius:8px;overflow:hidden;">
                        @php
                        $dayKeys   = ['e_hene','e_marte','e_merkure','e_enjte','e_premte','e_shtune','e_diele'];
                        $dayLabels = ['E Hënë','E Martë','E Mërkurë','E Enjte','E Premte','E Shtunë','E Dielë'];
                        @endphp
                        <div style="display:grid;grid-template-columns:82px 1fr 1fr 36px;gap:0;background:#f8f8f8;padding:5px 10px;border-bottom:1px solid #e8e8e8;">
                            <span style="font-size:10px;font-weight:700;color:#9a9a9a;">DITA</span>
                            <span style="font-size:10px;font-weight:700;color:#9a9a9a;">NGA</span>
                            <span style="font-size:10px;font-weight:700;color:#9a9a9a;">DERI</span>
                            <span style="font-size:10px;font-weight:700;color:#9a9a9a;text-align:center;">HAPUR</span>
                        </div>
                        @foreach($dayKeys as $i => $key)
                        <div style="display:grid;grid-template-columns:82px 1fr 1fr 36px;gap:0;align-items:center;padding:5px 10px;border-bottom:{{ $i < 6 ? '1px solid #f0f0f0' : 'none' }};">
                            <span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $dayLabels[$i] }}</span>
                            {{-- NGA --}}
                            <div style="display:flex;align-items:center;gap:2px;">
                                <select id="avail_{{ $key }}_from_h" onchange="syncTime('{{ $key }}','from')"
                                        style="border:1px solid #e8e8e8;border-radius:5px;padding:3px 2px;font-size:11px;color:#1a1a1a;background:#fff;width:44px;text-align:center;">
                                    @for($h = 0; $h < 24; $h++)
                                    <option value="{{ str_pad($h,2,'0',STR_PAD_LEFT) }}" {{ $h === 7 ? 'selected' : '' }}>{{ str_pad($h,2,'0',STR_PAD_LEFT) }}</option>
                                    @endfor
                                </select>
                                <span style="font-size:11px;color:#9a9a9a;font-weight:600;">:</span>
                                <select id="avail_{{ $key }}_from_m" onchange="syncTime('{{ $key }}','from')"
                                        style="border:1px solid #e8e8e8;border-radius:5px;padding:3px 2px;font-size:11px;color:#1a1a1a;background:#fff;width:44px;text-align:center;">
                                    @for($m = 0; $m < 60; $m++)
                                    <option value="{{ str_pad($m,2,'0',STR_PAD_LEFT) }}">{{ str_pad($m,2,'0',STR_PAD_LEFT) }}</option>
                                    @endfor
                                </select>
                                <input type="hidden" id="avail_{{ $key }}_from" name="avail_{{ $key }}_from" value="07:00">
                            </div>
                            {{-- DERI --}}
                            <div style="display:flex;align-items:center;gap:2px;">
                                <select id="avail_{{ $key }}_to_h" onchange="syncTime('{{ $key }}','to')"
                                        style="border:1px solid #e8e8e8;border-radius:5px;padding:3px 2px;font-size:11px;color:#1a1a1a;background:#fff;width:44px;text-align:center;">
                                    @for($h = 0; $h < 24; $h++)
                                    <option value="{{ str_pad($h,2,'0',STR_PAD_LEFT) }}" {{ $h === 22 ? 'selected' : '' }}>{{ str_pad($h,2,'0',STR_PAD_LEFT) }}</option>
                                    @endfor
                                </select>
                                <span style="font-size:11px;color:#9a9a9a;font-weight:600;">:</span>
                                <select id="avail_{{ $key }}_to_m" onchange="syncTime('{{ $key }}','to')"
                                        style="border:1px solid #e8e8e8;border-radius:5px;padding:3px 2px;font-size:11px;color:#1a1a1a;background:#fff;width:44px;text-align:center;">
                                    @for($m = 0; $m < 60; $m++)
                                    <option value="{{ str_pad($m,2,'0',STR_PAD_LEFT) }}">{{ str_pad($m,2,'0',STR_PAD_LEFT) }}</option>
                                    @endfor
                                </select>
                                <input type="hidden" id="avail_{{ $key }}_to" name="avail_{{ $key }}_to" value="22:00">
                            </div>
                            <div style="text-align:center;">
                                <input type="checkbox" name="avail_{{ $key }}_open" id="avail_{{ $key }}_open"
                                       value="1" {{ in_array($i, [0,1,2,3,4]) ? 'checked' : '' }}
                                       style="accent-color:#1a9e5c;width:15px;height:15px;"
                                       onchange="toggleDay('{{ $key }}', this.checked)">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Shënime</label>
                    <textarea id="f-notes" name="notes" rows="2" class="input" style="resize:vertical;width:100%;box-sizing:border-box;"></textarea>
                </div>
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px;">
                <button type="button" onclick="closeFieldModal()" class="btn-o">Anulo</button>
                <button type="submit" class="btn">Ruaj fushën</button>
            </div>
        </form>
    </div>
</div>

<script>
var _days=['e_hene','e_marte','e_merkure','e_enjte','e_premte','e_shtune','e_diele'];

function syncTime(key,slot){
    var h=document.getElementById('avail_'+key+'_'+slot+'_h').value;
    var m=document.getElementById('avail_'+key+'_'+slot+'_m').value;
    document.getElementById('avail_'+key+'_'+slot).value=h+':'+m;
}

function toggleDay(key,isOpen){
    ['from_h','from_m','to_h','to_m'].forEach(function(s){
        var el=document.getElementById('avail_'+key+'_'+s);
        el.disabled=!isOpen;
        el.style.opacity=isOpen?'1':'0.35';
    });
}

function setTime(key,slot,val){
    var parts=(val||'').split(':');
    var h=parts[0]||'00';
    var m=parts[1]||'00';
    document.getElementById('avail_'+key+'_'+slot+'_h').value=h;
    document.getElementById('avail_'+key+'_'+slot+'_m').value=m;
    document.getElementById('avail_'+key+'_'+slot).value=h+':'+m;
}

function openEditField(id,name,type,status,address,capacity,dimensions,lighting,lockers,avail,notes){
    document.getElementById('modal-fusha-title').textContent='Edito fushën';
    var form=document.getElementById('modal-fusha-form');
    form.action='/admin/club/fields/'+id;
    document.getElementById('modal-fusha-method').innerHTML='<input type="hidden" name="_method" value="PUT">';
    document.getElementById('f-name').value=name;
    document.getElementById('f-type').value=type;
    document.getElementById('f-status').value=status;
    document.getElementById('f-addr').value=address;
    document.getElementById('f-cap').value=capacity;
    document.getElementById('f-dim').value=dimensions;
    document.getElementById('f-light').checked=lighting==1;
    document.getElementById('f-lock').value=lockers;
    _days.forEach(function(key){
        var d=avail&&avail[key]?avail[key]:{};
        var isOpen=d.open===true||d.open==1;
        document.getElementById('avail_'+key+'_open').checked=isOpen;
        setTime(key,'from',d.from||'07:00');
        setTime(key,'to',d.to||'22:00');
        toggleDay(key,isOpen);
    });
    document.getElementById('f-notes').value=notes;
    document.getElementById('modal-fusha').classList.add('open');
}

function closeFieldModal(){
    document.getElementById('modal-fusha').classList.remove('open');
    document.getElementById('modal-fusha-title').textContent='Shto fushë të re';
    document.getElementById('modal-fusha-form').action='{{ route('admin.club.fields.store') }}';
    document.getElementById('modal-fusha-method').innerHTML='';
    document.getElementById('modal-fusha-form').reset();
    _days.forEach(function(key){ syncTime(key,'from'); syncTime(key,'to'); toggleDay(key,true); });
}
</script>

@endsection
