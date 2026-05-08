@extends('layouts.admin')
@section('title', 'Regjistro lojtar')
@section('module-label', 'Lojtarët')

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Regjistro lojtar të ri</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;" id="step-sub">Hapi 1 nga 2 — Të dhënat personale & sportive</div>
    </div>
</div>


@if($errors->any())
<div style="background:#fff0f0;border:1px solid #f5c0c0;border-radius:8px;padding:10px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('admin.players.store') }}" id="playerForm" enctype="multipart/form-data">
@csrf

{{-- STEP 1 --}}
<div id="step1">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">

        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">Të dhënat personale</span></div>
            <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">

                {{-- Avatar upload --}}
                <div style="display:flex;align-items:center;gap:12px;padding-bottom:12px;border-bottom:1px solid #f0f0f0;">
                    <div id="av-wrap" style="flex-shrink:0;">
                        <div id="av-placeholder" style="width:52px;height:52px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;">
                            <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><circle cx="11" cy="8" r="4" stroke="#b0b0b0" stroke-width="1.5"/><path d="M3 19c0-4 3.6-7 8-7s8 3 8 7" stroke="#b0b0b0" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </div>
                    </div>
                    <div>
                        <label style="display:inline-block;padding:5px 12px;border-radius:7px;font-size:11px;font-weight:500;border:1px solid #d0d0d0;color:#6b6b6b;cursor:pointer;background:#fff;">
                            Ngarko foto
                            <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" style="display:none;" onchange="previewAvCreate(this)">
                        </label>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">JPG, PNG ose WEBP · max 2 MB · Opsionale</div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Emri i plotë *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input" placeholder="Ardit Berisha" style="width:100%;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="input" placeholder="ardit@email.com" style="width:100%;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Data e lindjes</label>
                        @php $dp = old('date_of_birth') ? \Carbon\Carbon::parse(old('date_of_birth')) : null; @endphp
                        <input type="hidden" name="date_of_birth" id="dob-val" value="{{ old('date_of_birth') }}">
                        <div style="display:flex;align-items:center;gap:4px;">
                            <input type="text" inputmode="numeric" id="dob_d" maxlength="2" placeholder="DD"
                                   value="{{ $dp?->format('d') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                            <span style="color:#9a9a9a;">/</span>
                            <input type="text" inputmode="numeric" id="dob_m" maxlength="2" placeholder="MM"
                                   value="{{ $dp?->format('m') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                            <span style="color:#9a9a9a;">/</span>
                            <input type="text" inputmode="numeric" id="dob_y" maxlength="4" placeholder="YYYY"
                                   value="{{ $dp?->format('Y') }}" class="input" style="width:66px;text-align:center;padding:8px 4px;">
                            <button type="button" onclick="document.getElementById('dob-picker').showPicker()" title="Kalendar" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </button>
                            <input type="date" id="dob-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Nacionaliteti</label>
                        <input type="text" name="nationality" value="{{ old('nationality','Kosovar') }}" class="input" style="width:100%;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Fjalëkalimi *</label>
                        <input type="password" name="password" required class="input" placeholder="Min. 8 karaktere" style="width:100%;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Konfirmo *</label>
                        <input type="password" name="password_confirmation" required class="input" style="width:100%;">
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">Të dhënat sportive</span></div>
            <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
                <div style="display:grid;grid-template-columns:80px 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Nr. fanellës</label>
                        <input type="number" name="jersey_number" value="{{ old('jersey_number') }}" min="1" max="99" class="input" placeholder="10" style="width:100%;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Pozicioni *</label>
                        @php
                        $stdPositions = ['PO'=>'Portier (PO)','BDJ'=>'Bek Djathtas (BDJ)','QBM'=>'Qendërmbrojtës (QBM)','BSI'=>'Bek Sinistër (BSI)','MMB'=>'Mesfushor Mbrojtës (MMB)','MQ'=>'Mesfushor Qendror (MQ)','MO'=>'Mesfushor Ofensiv (MO)','KDJ'=>'Krahësor Djathtas (KDJ)','KSI'=>'Krahësor Sinistër (KSI)','SU'=>'Sulmues (SU)','SS'=>'Sulmues i Dytë (SS)'];
                        $oldPos  = old('position');
                        $isCustom = $oldPos && !array_key_exists($oldPos, $stdPositions);
                        @endphp
                        <input type="hidden" name="position" id="pos-hidden" value="{{ $oldPos }}">
                        <select id="pos-select" class="select" style="width:100%;" onchange="posChange(this.value)">
                            <option value="">— Zgjidh —</option>
                            @foreach($stdPositions as $v=>$l)
                            <option value="{{ $v }}" {{ (!$isCustom && $oldPos===$v) ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                            <option value="tjeter" {{ $isCustom ? 'selected' : '' }}>Tjetër...</option>
                        </select>
                        <input type="text" id="pos-custom" class="input" style="margin-top:6px;{{ $isCustom ? '' : 'display:none;' }}"
                               placeholder="Shkruaj pozicionin..." value="{{ $isCustom ? $oldPos : '' }}"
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
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Ekipi *</label>
                    <select name="team_id" required class="select" style="width:100%;">
                        <option value="">— Zgjidh ekipin —</option>
                        @foreach($teams as $t)
                        <option value="{{ $t->id }}" {{ old('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Fillimi kontratës *</label>
                        @php $cs = old('contract_start') ? \Carbon\Carbon::parse(old('contract_start')) : null; @endphp
                        <input type="hidden" name="contract_start" id="cs-val" value="{{ old('contract_start') }}">
                        <div style="display:flex;align-items:center;gap:4px;" class="{{ $errors->has('contract_start') ? 'has-error' : '' }}">
                            <input type="text" inputmode="numeric" id="cs_d" maxlength="2" placeholder="DD"
                                   value="{{ $cs?->format('d') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;{{ $errors->has('contract_start') ? 'border-color:#e24b4a;' : '' }}">
                            <span style="color:#9a9a9a;">/</span>
                            <input type="text" inputmode="numeric" id="cs_m" maxlength="2" placeholder="MM"
                                   value="{{ $cs?->format('m') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;{{ $errors->has('contract_start') ? 'border-color:#e24b4a;' : '' }}">
                            <span style="color:#9a9a9a;">/</span>
                            <input type="text" inputmode="numeric" id="cs_y" maxlength="4" placeholder="YYYY"
                                   value="{{ $cs?->format('Y') }}" class="input" style="width:66px;text-align:center;padding:8px 4px;{{ $errors->has('contract_start') ? 'border-color:#e24b4a;' : '' }}">
                            <button type="button" onclick="document.getElementById('cs-picker').showPicker()" title="Kalendar" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </button>
                            <input type="date" id="cs-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                        </div>
                        @error('contract_start')
                        <div style="font-size:10px;color:#e24b4a;margin-top:3px;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Mbarimi kontratës</label>
                        @php $ce = old('contract_end') ? \Carbon\Carbon::parse(old('contract_end')) : null; @endphp
                        <input type="hidden" name="contract_end" id="ce-val" value="{{ old('contract_end') }}">
                        <div style="display:flex;align-items:center;gap:4px;">
                            <input type="text" inputmode="numeric" id="ce_d" maxlength="2" placeholder="DD"
                                   value="{{ $ce?->format('d') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                            <span style="color:#9a9a9a;">/</span>
                            <input type="text" inputmode="numeric" id="ce_m" maxlength="2" placeholder="MM"
                                   value="{{ $ce?->format('m') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                            <span style="color:#9a9a9a;">/</span>
                            <input type="text" inputmode="numeric" id="ce_y" maxlength="4" placeholder="YYYY"
                                   value="{{ $ce?->format('Y') }}" class="input" style="width:66px;text-align:center;padding:8px 4px;">
                            <button type="button" onclick="document.getElementById('ce-picker').showPicker()" title="Kalendar" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </button>
                            <input type="date" id="ce-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                        </div>
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Licenca FFK</label>
                    <input type="text" name="ffk_license" value="{{ old('ffk_license') }}" class="input" placeholder="p.sh. FFK-2024-0234" style="width:100%;">
                    <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">Lëhet bosh nëse nuk është licencuar ende</div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">Lloji i anëtarësimit *</label>
                    <div style="display:flex;gap:8px;">
                        <label style="flex:1;display:flex;align-items:center;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;" id="lbl-anetare">
                            <input type="radio" name="contract_type" value="anetare" {{ old('contract_type','anetare')==='anetare'?'checked':'' }} onchange="updateContractType()" style="accent-color:#1a9e5c;">
                            <div>
                                <div style="font-size:12px;font-weight:600;color:#1a1a1a;">Nxënës / Anëtar</div>
                                <div style="font-size:10px;color:#9a9a9a;">Paguan kuotë mujore</div>
                            </div>
                        </label>
                        <label style="flex:1;display:flex;align-items:center;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;" id="lbl-kontraktual">
                            <input type="radio" name="contract_type" value="kontraktual" {{ old('contract_type')==='kontraktual'?'checked':'' }} onchange="updateContractType()" style="accent-color:#1a9e5c;">
                            <div>
                                <div style="font-size:12px;font-weight:600;color:#1a1a1a;">Kontraktual</div>
                                <div style="font-size:10px;color:#9a9a9a;">Merr pagë mujore</div>
                            </div>
                        </label>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;" id="lbl-amount">Kuota mujore (€) *</label>
                        <input type="number" name="monthly_amount" id="monthly_amount" value="{{ old('monthly_amount','30') }}" step="0.01" min="0" class="input" placeholder="30.00" style="width:100%;" required>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:3px;" id="amount-hint">Krijohet kuotë automatikisht pas regjistrimit.</div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Afati i pagesës (ditë) *</label>
                        <input type="number" name="payment_deadline_days" value="{{ old('payment_deadline_days', 7) }}" min="1" max="90" class="input" placeholder="7" style="width:100%;" required>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">Ditë nga fillimi i periudhës deri në afat</div>
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">Cikli i faturimit *</label>
                    <div style="display:flex;gap:8px;">
                        <label style="flex:1;display:flex;align-items:flex-start;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;" id="lbl-anniversary">
                            <input type="radio" name="billing_cycle" value="anniversary" {{ old('billing_cycle','anniversary')==='anniversary'?'checked':'' }} style="accent-color:#1a9e5c;margin-top:2px;">
                            <div>
                                <div style="font-size:12px;font-weight:600;color:#1a1a1a;">Nga data e fillimit</div>
                                <div style="font-size:10px;color:#9a9a9a;">P.sh. 13 Feb→13 Mar, 13 Mar→13 Apr</div>
                            </div>
                        </label>
                        <label style="flex:1;display:flex;align-items:flex-start;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;" id="lbl-calendar">
                            <input type="radio" name="billing_cycle" value="calendar_month" {{ old('billing_cycle')==='calendar_month'?'checked':'' }} style="accent-color:#1a9e5c;margin-top:2px;">
                            <div>
                                <div style="font-size:12px;font-weight:600;color:#1a1a1a;">Fillimi i muajit</div>
                                <div style="font-size:10px;color:#9a9a9a;">P.sh. 13→28 Feb (proporcional), 1→31 Mar</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
var _avDataUrl = null;
function previewAvCreate(input) {
    if (!input.files || !input.files[0]) return;
    var reader = new FileReader();
    reader.onload = function(e) {
        _avDataUrl = e.target.result;
        document.getElementById('av-wrap').innerHTML =
            '<img src="'+e.target.result+'" style="width:52px;height:52px;border-radius:50%;object-fit:cover;">';
    };
    reader.readAsDataURL(input.files[0]);
}
function updateContractType() {
    var isKontraktual = document.querySelector('[name="contract_type"]:checked').value === 'kontraktual';
    document.getElementById('lbl-amount').textContent = isKontraktual ? 'Paga mujore (€) *' : 'Kuota mujore (€) *';
    document.getElementById('amount-hint').textContent = isKontraktual
        ? 'Do të regjistrohet si shpenzim mujor automatikisht.'
        : 'Do të krijohet kuota mujore automatikisht pas regjistrimit.';
}
updateContractType();
</script>

    <div style="display:flex;gap:8px;justify-content:flex-end;">
        <a href="{{ route('admin.players.index') }}" class="btn-o">Anulo</a>
        <button type="button" class="btn" onclick="goStep2()">Vazhdo → Konfirmimi</button>
    </div>
</div>

{{-- STEP 2: Confirm --}}
<div id="step2" style="display:none;">
    <div class="card" style="margin-bottom:12px;">
        <div class="card-head"><span class="card-title">Konfirmo regjistrimin</span></div>
        <div style="padding:14px;" id="confirm-content"></div>
    </div>
    <div style="display:flex;gap:8px;justify-content:flex-end;">
        <button type="button" class="btn-o" onclick="backStep1()">← Kthehu</button>
        <button type="submit" class="btn">Regjistro lojtarin</button>
    </div>
</div>

</form>

<script>
function goStep2() {
    var name  = document.querySelector('[name="name"]').value.trim();
    var email = document.querySelector('[name="email"]').value.trim();
    var pos   = document.querySelector('[name="position"]').value;
    var team  = document.querySelector('[name="team_id"]');
    var teamName = team.options[team.selectedIndex]?.text || '—';
    var nr    = document.querySelector('[name="jersey_number"]').value || '—';
    var pwd   = document.querySelector('[name="password"]').value;
    var cpwd  = document.querySelector('[name="password_confirmation"]').value;

    if (!name || !email || !pos || !team.value) {
        alert('Plotëso fushat e detyrueshme: Emri, Email, Pozicioni, Ekipi.');
        return;
    }
    if (pwd.length < 8) { alert('Fjalëkalimi duhet të ketë minimum 8 karaktere.'); return; }
    if (pwd !== cpwd)   { alert('Fjalëkalimet nuk përputhen.'); return; }

    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = 'block';
    document.getElementById('step-sub').textContent = 'Hapi 2 nga 2 — Konfirmimi';

    var dob = document.querySelector('[name="date_of_birth"]').value;
    var ce  = document.querySelector('[name="contract_end"]').value;
    var lic = document.querySelector('[name="ffk_license"]').value || '—';
    var ct  = document.querySelector('[name="contract_type"]:checked').value;
    var amt = document.querySelector('[name="monthly_amount"]').value || '—';
    var ctLabel  = ct === 'kontraktual' ? 'Kontraktual' : 'Nxënës / Anëtar';
    var amtLabel = ct === 'kontraktual' ? 'Paga mujore' : 'Kuota mujore';
    var deadline  = document.querySelector('[name="payment_deadline_days"]').value || '7';
    var cycleVal  = document.querySelector('[name="billing_cycle"]:checked')?.value || 'anniversary';
    var cycleLabel = cycleVal === 'calendar_month' ? 'Fillimi i muajit' : 'Nga data e fillimit';

    var avHtml = _avDataUrl
        ? '<img src="'+_avDataUrl+'" style="width:36px;height:36px;border-radius:50%;object-fit:cover;vertical-align:middle;margin-right:6px;">foto e ngarkuar'
        : '<span style="color:#9a9a9a;">—</span>';

    document.getElementById('confirm-content').innerHTML =
        '<div style="display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f5f5f5;"><span style="font-size:11px;color:#6b6b6b;">Foto profili</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">'+avHtml+'</span></div>' +
        row('Emri i plotë', name) + row('Email', email) +
        row('Nr. fanellës', nr) + row('Pozicioni', pos) +
        row('Ekipi', teamName) + row('Data e lindjes', dob || '—') +
        row('Kontr. skadon', ce || '—') + row('Licenca FFK', lic) +
        row('Lloji', ctLabel) + row(amtLabel, '€' + parseFloat(amt).toFixed(2)) +
        row('Afati i pagesës', deadline + ' ditë') +
        row('Cikli i faturimit', cycleLabel);
}
function row(label, val) {
    return '<div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f5f5f5;">' +
        '<span style="font-size:11px;color:#6b6b6b;">' + label + '</span>' +
        '<span style="font-size:12px;font-weight:500;color:#1a1a1a;">' + val + '</span></div>';
}
function backStep1() {
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step1').style.display = 'block';
    document.getElementById('step-sub').textContent = 'Hapi 1 nga 2 — Të dhënat personale & sportive';
}

// ── Date auto-advance helper ────────────────────────────
function _dateFields(prefix, hiddenId){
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
_dateFields('cs','cs-val');
_dateFields('ce','ce-val');
_dateFields('dob','dob-val');

document.getElementById('dob-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('dob_d').value=p[2];document.getElementById('dob_m').value=p[1];document.getElementById('dob_y').value=p[0];document.getElementById('dob-val').value=this.value;});
document.getElementById('cs-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('cs_d').value=p[2];document.getElementById('cs_m').value=p[1];document.getElementById('cs_y').value=p[0];document.getElementById('cs-val').value=this.value;});
document.getElementById('ce-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('ce_d').value=p[2];document.getElementById('ce_m').value=p[1];document.getElementById('ce_y').value=p[0];document.getElementById('ce-val').value=this.value;});
</script>

@endsection
