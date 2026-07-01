@extends('layouts.admin')
@section('title', __('Regjistro lojtar'))
@section('module-label', __('Lojtarët'))

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Regjistro lojtar të ri') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;" id="step-sub">{{ __('Hapi 1 nga 2 — Të dhënat personale & sportive') }}</div>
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
            <div class="card-head"><span class="card-title">{{ __('Të dhënat personale') }}</span></div>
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
                            {{ __('Ngarko foto') }}
                            <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" style="display:none;" onchange="previewAvCreate(this)">
                        </label>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">{{ __('JPG, PNG ose WEBP · max 2 MB · Opsionale') }}</div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri i plotë *') }}</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input" placeholder="Ardit Berisha" style="width:100%;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Email *') }}</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="input" placeholder="ardit@email.com" style="width:100%;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Data e lindjes') }}</label>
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
                            <button type="button" onclick="document.getElementById('dob-picker').showPicker()" title="{{ __('Kalendar') }}" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </button>
                            <input type="date" id="dob-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Nacionaliteti') }}</label>
                        <input type="text" name="nationality" value="{{ old('nationality','Kosovar') }}" class="input" style="width:100%;">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Fjalëkalimi *') }}</label>
                        <input type="password" name="password" required class="input" placeholder="{{ __('Min. 8 karaktere') }}" style="width:100%;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Konfirmo *') }}</label>
                        <input type="password" name="password_confirmation" required class="input" style="width:100%;">
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">{{ __('Të dhënat sportive') }}</span></div>
            <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
                <div style="display:grid;grid-template-columns:80px 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Nr. fanellës') }}</label>
                        <input type="number" name="jersey_number" value="{{ old('jersey_number') }}" min="1" max="99" class="input" placeholder="10" style="width:100%;">
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Pozicioni *') }}</label>
                        <input type="hidden" name="position" id="pos-hidden" value="{{ old('position') }}">
                        <div style="display:flex;gap:6px;">
                            <select id="pos-select" class="select" style="flex:1;" onchange="onPosSelect(this)">
                                <option value="">{{ __('— Zgjidh —') }}</option>
                                @foreach($positions as $p)
                                <option value="{{ $p->code }}" {{ old('position')===$p->code ? 'selected' : '' }}>{{ $p->name }} ({{ $p->code }})</option>
                                @endforeach
                            </select>
                            <button type="button" onclick="openPosModal()" title="{{ __('Shto pozicion të ri') }}"
                                    style="padding:6px 10px;border:1px solid #1a9e5c;border-radius:8px;background:#e8f7f0;color:#1a9e5c;cursor:pointer;white-space:nowrap;font-size:12px;font-weight:600;display:inline-flex;align-items:center;gap:4px;">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M6 1v10M1 6h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                {{ __('E re') }}
                            </button>
                        </div>
                        <div id="pos-actions" style="display:none;margin-top:6px;padding:6px 10px;background:#f8f8f8;border-radius:7px;align-items:center;gap:8px;">
                            <span id="pos-badge" style="font-size:11px;font-weight:600;color:#1a1a1a;"></span>
                            <button type="button" id="pos-edit-btn" onclick="editSelectedPos()" style="background:none;border:none;cursor:pointer;color:#185fa5;font-size:11px;padding:2px 6px;text-decoration:underline;">{{ __('Edito') }}</button>
                            <button type="button" id="pos-delete-btn" onclick="deleteSelectedPos()" style="background:none;border:none;cursor:pointer;color:#e24b4a;font-size:11px;padding:2px 6px;text-decoration:underline;">{{ __('Fshi') }}</button>
                        </div>
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Ekipi *') }}</label>
                    <select name="team_id" required class="select" style="width:100%;">
                        <option value="">{{ __('— Zgjidh ekipin —') }}</option>
                        @foreach($teams as $t)
                        <option value="{{ $t->id }}" {{ old('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Fillimi kontratës *') }}</label>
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
                            <button type="button" onclick="document.getElementById('cs-picker').showPicker()" title="{{ __('Kalendar') }}" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </button>
                            <input type="date" id="cs-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                        </div>
                        @error('contract_start')
                        <div style="font-size:10px;color:#e24b4a;margin-top:3px;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Mbarimi kontratës') }}</label>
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
                            <button type="button" onclick="document.getElementById('ce-picker').showPicker()" title="{{ __('Kalendar') }}" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </button>
                            <input type="date" id="ce-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                        </div>
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Licenca FFK') }}</label>
                    <input type="text" name="ffk_license" value="{{ old('ffk_license') }}" class="input" placeholder="p.sh. FFK-2024-0234" style="width:100%;">
                    <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">{{ __('Lëhet bosh nëse nuk është licencuar ende') }}</div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Lloji i anëtarësimit *') }}</label>
                    <div style="display:flex;gap:8px;">
                        <label style="flex:1;display:flex;align-items:center;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;" id="lbl-anetare">
                            <input type="radio" name="contract_type" value="anetare" {{ old('contract_type','anetare')==='anetare'?'checked':'' }} onchange="updateContractType()" style="accent-color:#1a9e5c;">
                            <div>
                                <div style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Nxënës / Anëtar') }}</div>
                                <div style="font-size:10px;color:#9a9a9a;">{{ __('Paguan kuotë mujore') }}</div>
                            </div>
                        </label>
                        <label style="flex:1;display:flex;align-items:center;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;" id="lbl-kontraktual">
                            <input type="radio" name="contract_type" value="kontraktual" {{ old('contract_type')==='kontraktual'?'checked':'' }} onchange="updateContractType()" style="accent-color:#1a9e5c;">
                            <div>
                                <div style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Kontraktual') }}</div>
                                <div style="font-size:10px;color:#9a9a9a;">{{ __('Merr pagë mujore') }}</div>
                            </div>
                        </label>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;" id="lbl-amount">{{ __('Kuota mujore (€) *') }}</label>
                        <input type="number" name="monthly_amount" id="monthly_amount" value="{{ old('monthly_amount','30') }}" step="0.01" min="0" class="input" placeholder="30.00" style="width:100%;" required>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:3px;" id="amount-hint">{{ __('Krijohet kuotë automatikisht pas regjistrimit.') }}</div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Afati i pagesës (ditë) *') }}</label>
                        <input type="number" name="payment_deadline_days" value="{{ old('payment_deadline_days', 7) }}" min="1" max="90" class="input" placeholder="7" style="width:100%;" required>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">{{ __('Ditë nga fillimi i periudhës deri në afat') }}</div>
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Cikli i faturimit *') }}</label>
                    <div style="display:flex;gap:8px;">
                        <label style="flex:1;display:flex;align-items:flex-start;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;" id="lbl-anniversary">
                            <input type="radio" name="billing_cycle" value="anniversary" {{ old('billing_cycle','anniversary')==='anniversary'?'checked':'' }} style="accent-color:#1a9e5c;margin-top:2px;">
                            <div>
                                <div style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Nga data e fillimit') }}</div>
                                <div style="font-size:10px;color:#9a9a9a;">{{ __('P.sh. 13 Feb→13 Mar, 13 Mar→13 Apr') }}</div>
                            </div>
                        </label>
                        <label style="flex:1;display:flex;align-items:flex-start;gap:8px;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;" id="lbl-calendar">
                            <input type="radio" name="billing_cycle" value="calendar_month" {{ old('billing_cycle')==='calendar_month'?'checked':'' }} style="accent-color:#1a9e5c;margin-top:2px;">
                            <div>
                                <div style="font-size:12px;font-weight:600;color:#1a1a1a;">{{ __('Fillimi i muajit') }}</div>
                                <div style="font-size:10px;color:#9a9a9a;">{{ __('P.sh. 13→28 Feb (proporcional), 1→31 Mar') }}</div>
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
    document.getElementById('lbl-amount').textContent = isKontraktual ? '{{ __('Paga mujore (€) *') }}' : '{{ __('Kuota mujore (€) *') }}';
    document.getElementById('amount-hint').textContent = isKontraktual
        ? '{{ __('Do të regjistrohet si shpenzim mujor automatikisht.') }}'
        : '{{ __('Do të krijohet kuota mujore automatikisht pas regjistrimit.') }}';
}
updateContractType();
</script>

    <div style="display:flex;gap:8px;justify-content:flex-end;">
        <a href="{{ route('admin.players.index') }}" class="btn-o">{{ __('Anulo') }}</a>
        <button type="button" class="btn" onclick="goStep2()">{{ __('Vazhdo → Konfirmimi') }}</button>
    </div>
</div>

{{-- STEP 2: Confirm --}}
<div id="step2" style="display:none;">
    <div class="card" style="margin-bottom:12px;">
        <div class="card-head"><span class="card-title">{{ __('Konfirmo regjistrimin') }}</span></div>
        <div style="padding:14px;" id="confirm-content"></div>
    </div>
    <div style="display:flex;gap:8px;justify-content:flex-end;">
        <button type="submit" class="btn" style="min-width:140px;">{{ __('Konfirmo') }}</button>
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
        alert('{{ __('Plotëso fushat e detyrueshme: Emri, Email, Pozicioni, Ekipi.') }}');
        return;
    }
    if (pwd.length < 8) { alert('{{ __('Fjalëkalimi duhet të ketë minimum 8 karaktere.') }}'); return; }
    if (pwd !== cpwd)   { alert('{{ __('Fjalëkalimet nuk përputhen.') }}'); return; }

    // Sigurohu që datat të jenë ndërtuar në fushat e fshehura
    syncDateField('dob', 'dob-val');
    syncDateField('cs', 'cs-val');
    syncDateField('ce', 'ce-val');

    var dob = document.querySelector('[name="date_of_birth"]').value;
    var cs  = document.querySelector('[name="contract_start"]').value;
    var ce  = document.querySelector('[name="contract_end"]').value;

    if (!cs) { alert('{{ __('Plotëso datën e fillimit të kontratës.') }}'); return; }

    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = 'block';
    document.getElementById('step-sub').textContent = '{{ __('Hapi 2 nga 2 — Konfirmimi') }}';

    var lic = document.querySelector('[name="ffk_license"]').value || '—';
    var ct  = document.querySelector('[name="contract_type"]:checked').value;
    var amt = document.querySelector('[name="monthly_amount"]').value || '—';
    var ctLabel  = ct === 'kontraktual' ? '{{ __('Kontraktual') }}' : '{{ __('Nxënës / Anëtar') }}';
    var amtLabel = ct === 'kontraktual' ? '{{ __('Paga mujore') }}' : '{{ __('Kuota mujore') }}';
    var deadline  = document.querySelector('[name="payment_deadline_days"]').value || '7';
    var cycleVal  = document.querySelector('[name="billing_cycle"]:checked')?.value || 'anniversary';
    var cycleLabel = cycleVal === 'calendar_month' ? '{{ __('Fillimi i muajit') }}' : '{{ __('Nga data e fillimit') }}';

    var avHtml = _avDataUrl
        ? '<img src="'+_avDataUrl+'" style="width:36px;height:36px;border-radius:50%;object-fit:cover;vertical-align:middle;margin-right:6px;">{{ __('foto e ngarkuar') }}'
        : '<span style="color:#9a9a9a;">—</span>';

    document.getElementById('confirm-content').innerHTML =
        '<div style="display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f5f5f5;"><span style="font-size:11px;color:#6b6b6b;">{{ __('Foto profili') }}</span><span style="font-size:12px;font-weight:500;color:#1a1a1a;">'+avHtml+'</span></div>' +
        row('{{ __('Emri i plotë') }}', name) + row('{{ __('Email') }}', email) +
        row('{{ __('Nr. fanellës') }}', nr) + row('{{ __('Pozicioni') }}', pos) +
        row('{{ __('Ekipi') }}', teamName) + row('{{ __('Data e lindjes') }}', dob || '—') +
        row('{{ __('Kontr. skadon') }}', ce || '—') + row('{{ __('Licenca FFK') }}', lic) +
        row('{{ __('Lloji') }}', ctLabel) + row(amtLabel, '€' + parseFloat(amt).toFixed(2)) +
        row('{{ __('Afati i pagesës') }}', deadline + ' {{ __('ditë') }}') +
        row('{{ __('Cikli i faturimit') }}', cycleLabel);
}
function row(label, val) {
    return '<div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f5f5f5;">' +
        '<span style="font-size:11px;color:#6b6b6b;">' + label + '</span>' +
        '<span style="font-size:12px;font-weight:500;color:#1a1a1a;">' + val + '</span></div>';
}
function backStep1() {
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step1').style.display = 'block';
    document.getElementById('step-sub').textContent = '{{ __('Hapi 1 nga 2 — Të dhënat personale & sportive') }}';
}

// ── Siguron që fusha e fshehur e datës të ketë vlerën e saktë ──
function syncDateField(prefix, hiddenId) {
    var d = document.getElementById(prefix + '_d').value;
    var m = document.getElementById(prefix + '_m').value;
    var y = document.getElementById(prefix + '_y').value;
    if (d && m && y && y.length === 4) {
        var pad = function(n){ return String(n).padStart(2, '0'); };
        document.getElementById(hiddenId).value = y + '-' + pad(m) + '-' + pad(d);
    }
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

{{-- Modal për shtimin/editimin e pozicionit --}}
<div id="posModalOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:200;" onclick="closePosModal(event)"></div>
<div id="posModal" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);z-index:201;background:#fff;border-radius:12px;padding:20px;width:340px;max-width:90vw;box-shadow:0 8px 40px rgba(0,0,0,.18);">
    <div style="font-size:15px;font-weight:600;color:#1a1a1a;margin-bottom:14px;" id="pos-modal-title">{{ __('Shto pozicion të ri') }}</div>
    <div>
        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri i pozicionit *') }}</label>
        <input type="text" id="pos-name" class="input" style="width:100%;" placeholder="{{ __('p.sh. Sulmues i Majtë') }}" maxlength="100" onkeydown="if(event.key==='Enter'){event.preventDefault();savePosition();}">
        <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">{{ __('Kodi dhe ngjyra caktohen automatikisht.') }}</div>
        <div id="pos-error" style="display:none;font-size:11px;color:#e24b4a;background:#fff0f0;border-radius:6px;padding:8px 10px;margin-top:8px;"></div>
    </div>
    <div style="display:flex;gap:8px;margin-top:14px;justify-content:flex-end;">
        <button type="button" class="btn-o" onclick="closePosModal()">{{ __('Anulo') }}</button>
        <button type="button" class="btn" onclick="savePosition()" id="pos-save-btn">{{ __('Shto') }}</button>
    </div>
</div>

<script>
var posModalOpen = false;
var posEditCode = null; // nese != null, po editojme
var posList = []; // cache per te gjetur emrin nga kodi
@foreach($positions as $p)
posList.push({code:'{{ $p->code }}', name:'{{ $p->name }}'});
@endforeach

function onPosSelect(sel) {
    var h = document.getElementById('pos-hidden');
    var actions = document.getElementById('pos-actions');
    var badge = document.getElementById('pos-badge');
    h.value = sel.value;
    if (sel.value) {
        var opt = sel.options[sel.selectedIndex];
        badge.textContent = sel.value + ' · ' + opt.textContent.split(' (')[0];
        actions.style.display = 'flex';
    } else {
        actions.style.display = 'none';
    }
}

function editSelectedPos() {
    var sel = document.getElementById('pos-select');
    var code = sel.value;
    var opt = sel.options[sel.selectedIndex];
    var name = opt.textContent.split(' (')[0];
    posEditCode = code;
    document.getElementById('pos-modal-title').textContent = '{{ __('Edito pozicionin') }}';
    document.getElementById('pos-save-btn').textContent = '{{ __('Ruaj') }}';
    document.getElementById('pos-name').value = name;
    document.getElementById('pos-error').style.display = 'none';
    document.getElementById('posModalOverlay').style.display = 'block';
    document.getElementById('posModal').style.display = 'block';
    document.getElementById('pos-name').focus();
    posModalOpen = true;
}

function deleteSelectedPos() {
    var sel = document.getElementById('pos-select');
    var code = sel.value;
    var opt = sel.options[sel.selectedIndex];
    var name = opt.textContent.split(' (')[0];
    if (!confirm('{{ __('Fshi pozicionin') }} "' + name + '" (' + code + ')?\n\n{{ __('Lojtarët ekzistues do ta mbajnë pozicionin, por nuk do të shfaqet më në listë.') }}')) return;

    var btn = document.getElementById('pos-delete-btn');
    btn.disabled = true;
    btn.textContent = '...';

    fetch('/admin/players/positions/' + code, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
    })
    .then(function(r) { return r.json(); })
    .then(function(d) {
        if (!d.success) throw new Error('{{ __('Gabim gjatë fshirjes.') }}');
        // Hiq opsionin nga dropdown
        sel.remove(sel.selectedIndex);
        sel.value = '';
        document.getElementById('pos-hidden').value = '';
        document.getElementById('pos-actions').style.display = 'none';
        btn.disabled = false;
        btn.textContent = '{{ __('Fshi') }}';
    })
    .catch(function(err) {
        alert(err.message || '{{ __('Gabim gjatë fshirjes.') }}');
        btn.disabled = false;
        btn.textContent = '{{ __('Fshi') }}';
    });
}

function openPosModal() {
    posEditCode = null;
    posModalOpen = true;
    document.getElementById('pos-modal-title').textContent = '{{ __('Shto pozicion të ri') }}';
    document.getElementById('pos-save-btn').textContent = '{{ __('Shto') }}';
    document.getElementById('posModalOverlay').style.display = 'block';
    document.getElementById('posModal').style.display = 'block';
    document.getElementById('pos-name').value = '';
    document.getElementById('pos-error').style.display = 'none';
    document.getElementById('pos-save-btn').disabled = false;
    document.getElementById('pos-name').focus();
}

function closePosModal(e) {
    if (e && e.target !== document.getElementById('posModalOverlay')) return;
    posModalOpen = false;
    posEditCode = null;
    document.getElementById('posModalOverlay').style.display = 'none';
    document.getElementById('posModal').style.display = 'none';
}

function savePosition() {
    var name = document.getElementById('pos-name').value.trim();
    var errEl = document.getElementById('pos-error');
    var btn   = document.getElementById('pos-save-btn');

    if (!name) { errEl.textContent = '{{ __('Shkruaj emrin e pozicionit.') }}'; errEl.style.display = 'block'; return; }

    btn.disabled = true;
    btn.textContent = '{{ __('Duke u ruajtur...') }}';
    errEl.style.display = 'none';

    var url, method;
    if (posEditCode) {
        url = '/admin/players/positions/' + posEditCode;
        method = 'PUT';
    } else {
        url = '{{ route("admin.players.positions.store") }}';
        method = 'POST';
    }

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ name: name }),
    })
    .then(function(r) { return r.json().then(function(d) { return { status: r.status, data: d }; }); })
    .then(function(resp) {
        if (!resp.data.success) {
            var msg = resp.data.errors ? Object.values(resp.data.errors).flat().join(', ') : '{{ __('Gabim gjatë ruajtjes.') }}';
            throw new Error(msg);
        }
        var p = resp.data.position;
        var sel = document.getElementById('pos-select');

        if (posEditCode) {
            // Ndërro emrin te option-i ekzistues
            for (var i = 0; i < sel.options.length; i++) {
                if (sel.options[i].value === p.code) {
                    sel.options[i].textContent = p.name + ' (' + p.code + ')';
                    break;
                }
            }
            // Përditëso badge
            document.getElementById('pos-badge').textContent = p.code + ' · ' + p.name;
        } else {
            // Shto option të ri
            var opt = document.createElement('option');
            opt.value = p.code;
            opt.textContent = p.name + ' (' + p.code + ')';
            sel.appendChild(opt);
            sel.value = p.code;
            document.getElementById('pos-hidden').value = p.code;
            // Shfaq actions
            document.getElementById('pos-badge').textContent = p.code + ' · ' + p.name;
            document.getElementById('pos-actions').style.display = 'flex';
        }
        closePosModal();
    })
    .catch(function(err) {
        errEl.textContent = err.message || '{{ __('Gabim gjatë ruajtjes.') }}';
        errEl.style.display = 'block';
        btn.disabled = false;
        btn.textContent = posEditCode ? '{{ __('Ruaj') }}' : '{{ __('Shto') }}';
    });
}

// Mbyll me Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && posModalOpen) closePosModal();
});

// Nëse ka pozicion të selektuar në fillim (edit) shfaq actions
(function() {
    var sel = document.getElementById('pos-select');
    if (sel.value) onPosSelect(sel);
})();
</script>

@endsection
