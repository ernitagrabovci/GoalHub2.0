@extends('layouts.admin')
@section('title', 'Edito ' . $player->user->name)
@section('module-label', 'Lojtarët')

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
    <div style="display:flex;align-items:center;gap:10px;">
        @php $pcH = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'][$player->position] ?? '#6b6b6b'; @endphp
        @if($player->user->avatar)
        <img src="{{ Storage::url($player->user->avatar) }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;">
        @else
        <div style="width:36px;height:36px;border-radius:50%;background:{{ $pcH }}22;color:{{ $pcH }};font-size:12px;font-weight:600;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            {{ strtoupper(substr($player->user->name,0,2)) }}
        </div>
        @endif
        <div>
            <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ $player->user->name }}</div>
            <div style="font-size:11px;color:#9a9a9a;">{{ $player->team?->name }} · Nr. {{ $player->jersey_number ?? '—' }}</div>
        </div>
    </div>
</div>

@if($errors->any())
<div style="background:#fff0f0;border:1px solid #f5c0c0;border-radius:8px;padding:10px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('admin.players.update', $player) }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">

    <div class="card">
        <div class="card-head"><span class="card-title">Të dhënat personale</span></div>
        <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">

            {{-- Avatar upload --}}
            @php $pc = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'][$player->position] ?? '#6b6b6b'; @endphp
            <div style="display:flex;align-items:center;gap:12px;padding-bottom:12px;border-bottom:1px solid #f0f0f0;">
                <div id="av-wrap" style="flex-shrink:0;">
                    @if($player->user->avatar)
                    <img id="av-img" src="{{ Storage::url($player->user->avatar) }}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;">
                    @else
                    <div id="av-initials" style="width:52px;height:52px;border-radius:50%;background:{{ $pc }}22;color:{{ $pc }};font-size:15px;font-weight:600;display:flex;align-items:center;justify-content:center;">
                        {{ strtoupper(substr($player->user->name,0,2)) }}
                    </div>
                    @endif
                </div>
                <div>
                    <label style="display:inline-block;padding:5px 12px;border-radius:7px;font-size:11px;font-weight:500;border:1px solid #d0d0d0;color:#6b6b6b;cursor:pointer;background:#fff;">
                        Ndrysho foton
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" style="display:none;" onchange="previewAv(this)">
                    </label>
                    @if($player->user->avatar)
                    <button type="button" onclick="removeAv()" style="margin-left:6px;font-size:11px;color:#e24b4a;background:none;border:none;cursor:pointer;padding:0;">Hiq foton</button>
                    @endif
                    <input type="hidden" name="remove_avatar" id="remove-av" value="">
                    <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">JPG, PNG ose WEBP · max 2 MB</div>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Emri i plotë *</label>
                    <input type="text" name="name" value="{{ old('name',$player->user->name) }}" required class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Email *</label>
                    <input type="email" name="email" value="{{ old('email',$player->user->email) }}" required class="input" style="width:100%;">
                </div>
            </div>
            @php
            $dobRaw = old('date_of_birth', $player->date_of_birth?->format('Y-m-d'));
            $dobP   = $dobRaw ? \Carbon\Carbon::parse($dobRaw) : null;
            @endphp
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Data e lindjes</label>
                    <input type="hidden" name="date_of_birth" id="dob-val" value="{{ $dobRaw }}">
                    <div style="display:flex;align-items:center;gap:4px;">
                        <input type="text" inputmode="numeric" id="dob_d" maxlength="2" placeholder="DD" value="{{ $dobP?->format('d') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                        <span style="color:#9a9a9a;">/</span>
                        <input type="text" inputmode="numeric" id="dob_m" maxlength="2" placeholder="MM" value="{{ $dobP?->format('m') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                        <span style="color:#9a9a9a;">/</span>
                        <input type="text" inputmode="numeric" id="dob_y" maxlength="4" placeholder="YYYY" value="{{ $dobP?->format('Y') }}" class="input" style="width:66px;text-align:center;padding:8px 4px;">
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Nacionaliteti</label>
                    <input type="text" name="nationality" value="{{ old('nationality',$player->nationality) }}" class="input" style="width:100%;">
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><span class="card-title">Të dhënat sportive</span></div>
        <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
            <div style="display:grid;grid-template-columns:80px 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Nr. fanellës</label>
                    <input type="number" name="jersey_number" value="{{ old('jersey_number',$player->jersey_number) }}" min="1" max="99" class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Pozicioni *</label>
                    @php
                    $stdPositions = ['PO'=>'Portier (PO)','BDJ'=>'Bek Djathtas (BDJ)','QBM'=>'Qendërmbrojtës (QBM)','BSI'=>'Bek Sinistër (BSI)','MMB'=>'Mesfushor Mbrojtës (MMB)','MQ'=>'Mesfushor Qendror (MQ)','MO'=>'Mesfushor Ofensiv (MO)','KDJ'=>'Krahësor Djathtas (KDJ)','KSI'=>'Krahësor Sinistër (KSI)','SU'=>'Sulmues (SU)','SS'=>'Sulmues i Dytë (SS)'];
                    $curPos   = old('position', $player->position);
                    $isCustom = $curPos && !array_key_exists($curPos, $stdPositions);
                    @endphp
                    <input type="hidden" name="position" id="pos-hidden" value="{{ $curPos }}">
                    <select id="pos-select" class="select" style="width:100%;" onchange="posChange(this.value)">
                        @foreach($stdPositions as $v=>$l)
                        <option value="{{ $v }}" {{ (!$isCustom && $curPos===$v) ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                        <option value="tjeter" {{ $isCustom ? 'selected' : '' }}>Tjetër...</option>
                    </select>
                    <input type="text" id="pos-custom" class="input" style="margin-top:6px;{{ $isCustom ? '' : 'display:none;' }}"
                           placeholder="Shkruaj pozicionin..." value="{{ $isCustom ? $curPos : '' }}"
                           oninput="document.getElementById('pos-hidden').value=this.value.trim()"
                           maxlength="50">
                    <script>
                    function posChange(val){
                        var h=document.getElementById('pos-hidden');
                        var c=document.getElementById('pos-custom');
                        if(val==='tjeter'){c.style.display='';c.focus();h.value=c.value.trim();}
                        else{c.style.display='none';h.value=val;}
                    }
                    </script>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Ekipi *</label>
                    <select name="team_id" required class="select" style="width:100%;">
                        @foreach($teams as $t)
                        <option value="{{ $t->id }}" {{ old('team_id',$player->team_id)==$t->id?'selected':'' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Statusi shëndetësor</label>
                    <select name="health_status" class="select" style="width:100%;">
                        @foreach(['active'=>'Aktiv','injured'=>'Lënduar','rehabilitation'=>'Rehabilitim','suspended'=>'Pezulluar'] as $v=>$l)
                        <option value="{{ $v }}" {{ old('health_status',$player->health_status)===$v?'selected':'' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                @php
                $csRaw = old('contract_start', $player->contract_start?->format('Y-m-d'));
                $ceRaw = old('contract_end',   $player->contract_end?->format('Y-m-d'));
                $csP   = $csRaw ? \Carbon\Carbon::parse($csRaw) : null;
                $ceP   = $ceRaw ? \Carbon\Carbon::parse($ceRaw) : null;
                @endphp
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Fillimi kontratës</label>
                    <input type="hidden" name="contract_start" id="cs-val" value="{{ $csRaw }}">
                    <div style="display:flex;align-items:center;gap:4px;">
                        <input type="text" inputmode="numeric" id="cs_d" maxlength="2" placeholder="DD" value="{{ $csP?->format('d') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                        <span style="color:#9a9a9a;">/</span>
                        <input type="text" inputmode="numeric" id="cs_m" maxlength="2" placeholder="MM" value="{{ $csP?->format('m') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                        <span style="color:#9a9a9a;">/</span>
                        <input type="text" inputmode="numeric" id="cs_y" maxlength="4" placeholder="YYYY" value="{{ $csP?->format('Y') }}" class="input" style="width:66px;text-align:center;padding:8px 4px;">
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Mbarimi kontratës</label>
                    <input type="hidden" name="contract_end" id="ce-val" value="{{ $ceRaw }}">
                    <div style="display:flex;align-items:center;gap:4px;">
                        <input type="text" inputmode="numeric" id="ce_d" maxlength="2" placeholder="DD" value="{{ $ceP?->format('d') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                        <span style="color:#9a9a9a;">/</span>
                        <input type="text" inputmode="numeric" id="ce_m" maxlength="2" placeholder="MM" value="{{ $ceP?->format('m') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                        <span style="color:#9a9a9a;">/</span>
                        <input type="text" inputmode="numeric" id="ce_y" maxlength="4" placeholder="YYYY" value="{{ $ceP?->format('Y') }}" class="input" style="width:66px;text-align:center;padding:8px 4px;">
                    </div>
                </div>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Licenca FFK</label>
                <input type="text" name="ffk_license" value="{{ old('ffk_license',$player->ffk_license) }}" class="input" style="width:100%;">
            </div>
        </div>
    </div>
</div>

{{-- Finance fields --}}
<div class="card" style="margin-bottom:12px;">
    <div class="card-head"><span class="card-title">Të dhënat financiare</span></div>
    <div style="padding:14px;display:flex;flex-direction:column;gap:12px;">

        {{-- Contract type --}}
        <div>
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">Lloji i anëtarësimit *</label>
            <div style="display:flex;gap:8px;" id="ct-wrap">
                <label style="flex:1;display:flex;align-items:center;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;">
                    <input type="radio" name="contract_type" value="anetare"
                        {{ old('contract_type', $player->contract_type) === 'anetare' ? 'checked' : '' }}
                        onchange="updateCtLabels()" style="accent-color:#1a9e5c;">
                    <div>
                        <div style="font-size:12px;font-weight:600;color:#1a1a1a;">Nxënës / Anëtar</div>
                        <div style="font-size:10px;color:#9a9a9a;">Paguan kuotë mujore</div>
                    </div>
                </label>
                <label style="flex:1;display:flex;align-items:center;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;">
                    <input type="radio" name="contract_type" value="kontraktual"
                        {{ old('contract_type', $player->contract_type) === 'kontraktual' ? 'checked' : '' }}
                        onchange="updateCtLabels()" style="accent-color:#1a9e5c;">
                    <div>
                        <div style="font-size:12px;font-weight:600;color:#1a1a1a;">Kontraktual</div>
                        <div style="font-size:10px;color:#9a9a9a;">Merr pagë mujore</div>
                    </div>
                </label>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            {{-- Monthly amount --}}
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;" id="lbl-amount-edit">Kuota mujore (€) *</label>
                <input type="number" name="monthly_amount" id="monthly_amount_edit"
                    value="{{ old('monthly_amount', $player->monthly_amount) }}"
                    step="0.01" min="0" class="input" style="width:100%;" required>
                <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">Ndryshimi nuk ndikon kuotat ekzistuese</div>
            </div>
            {{-- Deadline days --}}
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Afati i pagesës (ditë) *</label>
                <input type="number" name="payment_deadline_days"
                    value="{{ old('payment_deadline_days', $player->payment_deadline_days ?? 7) }}"
                    min="1" max="90" class="input" style="width:100%;" required>
                <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">Ditë nga fillimi i periudhës deri në afat</div>
            </div>
        </div>

        {{-- Billing cycle --}}
        <div>
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">Cikli i faturimit *</label>
            <div style="display:flex;gap:8px;">
                <label style="flex:1;display:flex;align-items:flex-start;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;">
                    <input type="radio" name="billing_cycle" value="anniversary"
                        {{ old('billing_cycle', $player->billing_cycle) === 'anniversary' ? 'checked' : '' }}
                        style="accent-color:#1a9e5c;margin-top:2px;">
                    <div>
                        <div style="font-size:12px;font-weight:600;color:#1a1a1a;">Nga data e fillimit</div>
                        <div style="font-size:10px;color:#9a9a9a;">P.sh. 13 Feb→13 Mar, 13 Mar→13 Apr</div>
                    </div>
                </label>
                <label style="flex:1;display:flex;align-items:flex-start;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;">
                    <input type="radio" name="billing_cycle" value="calendar_month"
                        {{ old('billing_cycle', $player->billing_cycle) === 'calendar_month' ? 'checked' : '' }}
                        style="accent-color:#1a9e5c;margin-top:2px;">
                    <div>
                        <div style="font-size:12px;font-weight:600;color:#1a1a1a;">Fillimi i muajit</div>
                        <div style="font-size:10px;color:#9a9a9a;">P.sh. 13→28 Feb (proporcional), 1→31 Mar</div>
                    </div>
                </label>
            </div>
        </div>
    </div>
</div>

<script>
function previewAv(input) {
    if (!input.files || !input.files[0]) return;
    document.getElementById('remove-av').value = '';
    var reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('av-wrap').innerHTML =
            '<img id="av-img" src="'+e.target.result+'" style="width:52px;height:52px;border-radius:50%;object-fit:cover;">';
    };
    reader.readAsDataURL(input.files[0]);
}
function removeAv() {
    document.getElementById('remove-av').value = '1';
    document.getElementById('av-wrap').innerHTML =
        '<div style="width:52px;height:52px;border-radius:50%;background:#f0f0f0;color:#9a9a9a;font-size:15px;font-weight:600;display:flex;align-items:center;justify-content:center;">{{ strtoupper(substr($player->user->name,0,2)) }}</div>';
}
function updateCtLabels() {
    var isK = document.querySelector('[name="contract_type"]:checked')?.value === 'kontraktual';
    document.getElementById('lbl-amount-edit').textContent = isK ? 'Paga mujore (€) *' : 'Kuota mujore (€) *';
}
updateCtLabels();
</script>

<div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="{{ route('admin.players.show', $player) }}" class="btn-o">Anulo</a>
    <button type="submit" class="btn">Ruaj ndryshimet</button>
</div>
</form>

<script>
function _dateFields(prefix,hiddenId){
    var fields=[
        {id:prefix+'_d',len:2,max:31,next:prefix+'_m'},
        {id:prefix+'_m',len:2,max:12,next:prefix+'_y'},
        {id:prefix+'_y',len:4,max:null,next:null},
    ];
    function build(){
        var d=document.getElementById(prefix+'_d').value,
            m=document.getElementById(prefix+'_m').value,
            y=document.getElementById(prefix+'_y').value,
            p=function(n){return String(n).padStart(2,'0');};
        document.getElementById(hiddenId).value=(d&&m&&y)?y+'-'+p(m)+'-'+p(d):'';
    }
    fields.forEach(function(f,idx){
        var el=document.getElementById(f.id);
        el.addEventListener('input',function(){
            var v=this.value.replace(/\D/g,'').slice(0,f.len);
            if(f.max!==null&&v.length>0&&parseInt(v)>f.max) v=String(f.max);
            this.value=v;
            if(f.len===2&&v.length===1&&f.max!==null&&parseInt(v)*10>f.max){
                this.value='0'+v;
                if(f.next) document.getElementById(f.next).focus();
                build(); return;
            }
            if(v.length===f.len&&f.next) document.getElementById(f.next).focus();
            build();
        });
        el.addEventListener('keydown',function(e){
            if(e.key==='Backspace'&&this.value===''&&idx>0)
                document.getElementById(fields[idx-1].id).focus();
        });
    });
}
_dateFields('dob','dob-val');
_dateFields('cs','cs-val');
_dateFields('ce','ce-val');
</script>

@endsection
