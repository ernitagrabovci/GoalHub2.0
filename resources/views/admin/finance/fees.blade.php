@extends('layouts.admin')
@section('title', __('Kuotat e anëtarësisë'))
@section('module-label', __('Pagesat'))

@section('sidebar-nav')
@include('admin.finance._sidebar')
@endsection

@section('content')

@php
    $isDrillDown = isset($player);
    $statusOrder = ['overdue' => 0, 'unpaid' => 1, 'paid' => 2];
    $statusPill  = ['paid'=>'pill-g','unpaid'=>'pill-y','overdue'=>'pill-r'];
    $statusLabel = ['paid'=>__('Paguar'),'unpaid'=>__('Pa paguar'),'overdue'=>__('Skaduar')];
@endphp

<a href="{{ $isDrillDown ? route('admin.finance.fees', array_filter(['team_id'=>request('team_id'),'search'=>request('search')])) : 'javascript:history.back()' }}" class="btn-back">
    {{ __('←') }} {{ $isDrillDown ? __('Kthehu te lista') : __('Kthehu') }}
</a>

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        @if($isDrillDown)
        <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:36px;height:36px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:500;color:#6b6b6b;">
                {{ strtoupper(substr($player->user->name,0,2)) }}
            </div>
            <div>
                <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ $player->user->name }}</div>
                <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $player->team?->name ?? '—' }} · {{ __('Të gjitha kuotat') }}</div>
            </div>
        </div>
        @else
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Kuotat e anëtarësisë') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Menaxhimi i pagesave të lojtarëve') }} · {{ __('Toleranca:') }} <strong>{{ $graceDays }} {{ __('ditë') }}</strong></div>
        @endif
    </div>
    <button class="btn" onclick="openPayModal()">{{ __('+ Regjistro pagesën') }}</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:14px;">
    <div class="stat-card" style="border-left:2px solid #1a9e5c;">
        <div class="stat-label">{{ $isDrillDown ? __('Paguar') : __('Kuota të mbledhura') }}</div>
        <div class="stat-val" style="color:#1a9e5c;">{{ $isDrillDown ? $stats['paid'].' '.__('kuota') : '€'.number_format($stats['collected'],0) }}</div>
        <div class="stat-sub">{{ $isDrillDown ? '€'.number_format($stats['collected'],2).' '.__('gjithsej') : $stats['paid'].' '.__('pagesa të kryera') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #f5a623;">
        <div class="stat-label">{{ __('Pa paguar') }}</div>
        <div class="stat-val" style="color:#f5a623;">{{ $stats['unpaid'] }}</div>
        <div class="stat-sub">{{ $isDrillDown ? '€'.number_format($stats['pending'],2).' '.__('në pritje') : __('brenda afatit') }}</div>
    </div>
    <div class="stat-card" style="border-left:2px solid #e24b4a;">
        <div class="stat-label">{{ __('Skaduar') }}</div>
        <div class="stat-val" style="color:#e24b4a;">{{ $stats['overdue'] }}</div>
        <div class="stat-sub" style="color:#e24b4a;">{{ __('pas') }} {{ $graceDays }} {{ __('ditësh tolerancë') }}</div>
    </div>
</div>

{{-- Filtrat --}}
@if($isDrillDown)
<div style="display:flex;gap:6px;margin-bottom:14px;flex-wrap:wrap;">
    @php $activeStatus = request('status'); @endphp
    @foreach(['' => __('Të gjitha'), 'paid' => __('Paguar'), 'unpaid' => __('Pa paguar'), 'overdue' => __('Skaduar')] as $val => $label)
    <a href="{{ route('admin.finance.fees', ['player_id' => $player->id, 'status' => $val]) }}"
       style="padding:4px 12px;border-radius:6px;font-size:11px;font-weight:500;text-decoration:none;
              border:1px solid {{ $activeStatus === $val ? '#1a9e5c' : '#e0e0e0' }};
              background:{{ $activeStatus === $val ? '#1a9e5c' : '#fff' }};
              color:{{ $activeStatus === $val ? '#fff' : '#6b6b6b' }};">
        {{ $label }}
    </a>
    @endforeach
</div>
@else
<form method="GET" action="{{ route('admin.finance.fees') }}" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
    <select name="team_id" class="select" onchange="this.form.submit()">
        <option value="">{{ __('Të gjitha ekipet') }}</option>
        @foreach($teams as $t)
        <option value="{{ $t->id }}" {{ request('team_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
        @endforeach
    </select>
    <input type="text" name="search" class="input" placeholder="{{ __('Kërko me emër lojtari...') }}"
           value="{{ request('search') }}" style="min-width:200px;">
    <button type="submit" class="btn-o">{{ __('Kërko') }}</button>
    @if(request('team_id') || request('search'))
    <a href="{{ route('admin.finance.fees') }}" class="btn-o">{{ __('Pastro') }}</a>
    @endif
</form>
@endif

{{-- ════════════════════════════════════════════════════════════
     MËNYRA KRYESORE: Lista e lojtarëve (1 rresht = 1 lojtar)
     ════════════════════════════════════════════════════════════ --}}
@if(!$isDrillDown)
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Lojtarët') }}</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $players->count() }} {{ $players->count()===1 ? __('lojtar') : __('lojtarë') }}</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Lojtari') }}</th>
                <th>{{ __('Ekipi') }}</th>
                <th>{{ __('Kuotat') }}</th>
                <th>{{ __('Mbledhur') }}</th>
                <th>{{ __('Në pritje') }}</th>
                <th style="padding-right:14px;">{{ __('Statuset') }}</th>
            </tr></thead>
            <tbody>
                @forelse($players as $p)
                @php
                    $pFees      = $p->fees;
                    $paidCnt    = $pFees->where('status','paid')->count();
                    $unpaidCnt  = $pFees->where('status','unpaid')->count();
                    $overdueCnt = $pFees->where('status','overdue')->count();
                    $totalCnt   = $pFees->count();
                    $collected  = $pFees->where('status','paid')->sum(fn($f) => $f->final_amount);
                    $pending    = $pFees->whereIn('status',['unpaid','overdue'])->sum(fn($f) => $f->final_amount);
                    // Worst status
                    $worstStatus = $overdueCnt > 0 ? 'overdue' : ($unpaidCnt > 0 ? 'unpaid' : 'paid');
                @endphp
                <tr onclick="location.href='{{ route('admin.finance.fees', ['player_id'=>$p->id]) }}'"
                    style="cursor:pointer;" class="tr-hover">
                    <td style="padding-left:14px;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:28px;height:28px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:500;color:#6b6b6b;flex-shrink:0;">
                                {{ strtoupper(substr($p->user->name,0,2)) }}
                            </div>
                            <span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $p->user->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:11px;color:#6b6b6b;">{{ $p->team?->name ?? '—' }}</td>
                    <td>
                        @if($totalCnt === 0)
                        <span style="font-size:11px;color:#9a9a9a;">—</span>
                        @else
                        <span style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $paidCnt }}/{{ $totalCnt }}</span>
                        <span style="font-size:10px;color:#9a9a9a;margin-left:4px;">{{ __('paguar') }}</span>
                        @endif
                    </td>
                    <td style="font-size:12px;font-weight:500;color:#1a9e5c;">
                        {{ $collected > 0 ? '€'.number_format($collected,2) : '—' }}
                    </td>
                    <td style="font-size:12px;font-weight:500;color:{{ $pending > 0 ? '#e24b4a' : '#9a9a9a' }};">
                        {{ $pending > 0 ? '€'.number_format($pending,2) : '—' }}
                    </td>
                    <td style="padding-right:14px;">
                        <div style="display:flex;gap:4px;flex-wrap:wrap;">
                            @if($overdueCnt > 0)
                            <span class="pill pill-r">{{ $overdueCnt }} {{ __('skaduar') }}</span>
                            @endif
                            @if($unpaidCnt > 0)
                            <span class="pill pill-y">{{ $unpaidCnt }} {{ __('papaguar') }}</span>
                            @endif
                            @if($paidCnt > 0)
                            <span class="pill pill-g">{{ $paidCnt }} {{ __('paguar') }}</span>
                            @endif
                            @if($totalCnt === 0)
                            <span style="font-size:11px;color:#9a9a9a;">{{ __('Pa kuota') }}</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">{{ __('Nuk u gjet asnjë lojtar.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════
     MËNYRA DRILL-DOWN: Fees individuale të një lojtari
     ════════════════════════════════════════════════════════════ --}}
@else
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Kuotat e') }} {{ $player->user->name }}</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $fees->count() }} {{ __('gjithsej') }}</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Periudha') }}</th>
                <th>{{ __('Shuma') }}</th>
                <th>{{ __('Afati') }}</th>
                <th>{{ __('U pagua') }}</th>
                <th>{{ __('Statusi') }}</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @forelse($fees as $fee)
                @php
                    $periodLabel = $fee->month->format('d/m/Y')
                        . ($fee->period_end ? ' — '.$fee->period_end->format('d/m/Y') : '');
                @endphp
                <tr onclick="location.href='{{ route('admin.finance.show',$fee) }}'"
                    style="cursor:pointer;" class="tr-hover">
                    <td style="padding-left:14px;font-size:11px;color:#6b6b6b;">{{ $periodLabel }}</td>
                    <td style="font-size:13px;font-weight:600;color:#1a1a1a;">€{{ number_format($fee->final_amount,2) }}</td>
                    <td style="font-size:11px;color:{{ $fee->status==='overdue'?'#e24b4a':'#6b6b6b' }};">
                        {{ $fee->due_date->format('d/m/Y') }}
                    </td>
                    <td style="font-size:11px;color:#9a9a9a;">
                        {{ $fee->paid_at ? $fee->paid_at->format('d/m/Y') : '—' }}
                    </td>
                    <td><span class="pill {{ $statusPill[$fee->status] ?? 'pill-gr' }}">{{ $statusLabel[$fee->status] ?? '—' }}</span></td>
                    <td style="padding-right:14px;">
                        <a href="{{ route('admin.finance.show',$fee) }}" class="btn-o" style="font-size:11px;padding:3px 9px;" onclick="event.stopPropagation()">{{ __('Detajet') }}</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">{{ __('Nuk ka kuota të regjistruara.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Modal: Regjistro pagesën --}}
<div id="modal-fee" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;">
    <div style="background:#fff;border-radius:12px;border:1.5px solid #1a9e5c;padding:20px;width:460px;max-height:90vh;overflow-y:auto;">
        <div style="font-size:14px;font-weight:500;color:#1a1a1a;margin-bottom:4px;">{{ __('Regjistro pagesën') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-bottom:16px;">{{ __('Zgjedh lojtarin dhe shëno datën e dokumentit të pagesës') }}</div>

        <form method="POST" action="{{ route('admin.finance.store') }}" enctype="multipart/form-data" id="fee-form">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Ekipi') }}</label>
                <select id="reg-team" class="select" style="width:100%;" onchange="filterPlayers(this.value)">
                    <option value="">{{ __('— Të gjitha —') }}</option>
                    @foreach($teams as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Lojtari') }} *</label>
                <select name="player_id" id="reg-player" class="select" style="width:100%;" required onchange="loadUnpaidFees(this.value)">
                    <option value="">{{ __('— Zgjidh lojtarin —') }}</option>
                    @foreach($allPlayers as $p)
                    <option value="{{ $p->id }}" data-team="{{ $p->team_id }}">{{ $p->user->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="margin-bottom:12px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Zgjedh periudhat') }} *</label>
            <div id="fees-empty" style="font-size:11px;color:#9a9a9a;padding:6px 0;">{{ __('Zgjidh lojtarin për të parë kuotat.') }}</div>
            <div id="fees-loading" style="display:none;font-size:11px;color:#9a9a9a;padding:6px 0;">{{ __('Duke ngarkuar...') }}</div>
            <div id="section-unpaid" style="display:none;margin-bottom:8px;">
                <div style="font-size:10px;font-weight:600;color:#6b6b6b;text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;">{{ __('Kuota të hapura') }}</div>
                <div id="list-unpaid" style="border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;"></div>
            </div>
            <div id="section-future" style="display:none;">
                <div style="font-size:10px;font-weight:600;color:#6b6b6b;text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;">{{ __('Periudha të ardhshme (parapagim)') }}</div>
                <div id="list-future" style="border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;max-height:240px;overflow-y:auto;"></div>
            </div>
            <div id="fees-total" style="display:none;margin-top:8px;font-size:12px;font-weight:600;color:#1a1a1a;text-align:right;">
                {{ __('Totali:') }} <span id="total-val" style="color:#1a9e5c;">€0.00</span>
            </div>
        </div>

        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Data e dokumentit të pagesës') }} *</label>
            <input type="hidden" name="paid_at" id="paid-val" value="{{ date('Y-m-d') }}">
            <div style="display:flex;align-items:center;gap:4px;">
                <input type="text" inputmode="numeric" id="paid_d" maxlength="2" placeholder="DD"
                       value="{{ date('d') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                <span style="color:#9a9a9a;">/</span>
                <input type="text" inputmode="numeric" id="paid_m" maxlength="2" placeholder="MM"
                       value="{{ date('m') }}" class="input" style="width:46px;text-align:center;padding:8px 4px;">
                <span style="color:#9a9a9a;">/</span>
                <input type="text" inputmode="numeric" id="paid_y" maxlength="4" placeholder="YYYY"
                       value="{{ date('Y') }}" class="input" style="width:66px;text-align:center;padding:8px 4px;">
            </div>
        </div>
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Metoda e pagesës') }} *</label>
            <select name="payment_method" class="select" style="width:100%;" id="reg-method" onchange="toggleMethodFields(this.value)" required>
                <option value="cash">{{ __('Kesh') }}</option>
                <option value="bank_transfer">{{ __('Transfer Bankar') }}</option>
                <option value="card">{{ __('Kartë') }}</option>
            </select>
        </div>
        <div id="reg-field-cash" style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Nr. Fatura') }}</label>
            <input type="text" name="invoice_number" class="input" style="width:100%;" placeholder="F-2025-001">
        </div>
        <div id="reg-field-bank" style="display:none;margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Nr. Transaksioni') }}</label>
            <input type="text" name="transaction_number" class="input" style="width:100%;" placeholder="TRX-...">
        </div>
        <div id="reg-field-card" style="display:none;margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Nr. Autorizimi') }}</label>
            <input type="text" name="authorization_number" class="input" style="width:100%;" placeholder="AUTH-...">
        </div>
        <div style="margin-bottom:16px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Dokumenti i pagesës') }}</label>
            <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" style="font-size:12px;width:100%;">
            <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">{{ __('PDF, JPG ose PNG · maks. 5MB') }}</div>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="closePayModal()">{{ __('Anulo') }}</button>
            <button type="submit" class="btn" id="submit-btn" disabled>{{ __('Regjistro pagesën') }}</button>
        </div>
        </form>
    </div>
</div>

<script>
(function(){
    var f=[{id:'paid_d',len:2,max:31,next:'paid_m'},{id:'paid_m',len:2,max:12,next:'paid_y'},{id:'paid_y',len:4,max:null,next:null}];
    function build(){var d=document.getElementById('paid_d').value,m=document.getElementById('paid_m').value,y=document.getElementById('paid_y').value,p=function(n){return String(n).padStart(2,'0');};document.getElementById('paid-val').value=(d&&m&&y)?y+'-'+p(m)+'-'+p(d):'';}
    f.forEach(function(fi,idx){var el=document.getElementById(fi.id);if(!el)return;el.addEventListener('input',function(){var v=this.value.replace(/\D/g,'').slice(0,fi.len);if(fi.max!==null&&v.length>0&&parseInt(v)>fi.max)v=String(fi.max);this.value=v;if(fi.len===2&&v.length===1&&fi.max!==null&&parseInt(v)*10>fi.max){this.value='0'+v;if(fi.next)document.getElementById(fi.next).focus();build();return;}if(v.length===fi.len&&fi.next)document.getElementById(fi.next).focus();build();});el.addEventListener('keydown',function(e){if(e.key==='Backspace'&&this.value===''&&idx>0)document.getElementById(f[idx-1].id).focus();});});
})();

var selectedAmounts = {};

function openPayModal()  { document.getElementById('modal-fee').style.display = 'flex'; }
function closePayModal() { document.getElementById('modal-fee').style.display = 'none'; }
document.getElementById('modal-fee').addEventListener('click', function(e) {
    if (e.target === this) closePayModal();
});

function filterPlayers(teamId) {
    document.getElementById('reg-player').querySelectorAll('option').forEach(function(o) {
        if (!o.value) return;
        o.style.display = (!teamId || o.dataset.team == teamId) ? '' : 'none';
    });
    document.getElementById('reg-player').value = '';
    resetFees();
}

function resetFees() {
    document.getElementById('fees-empty').style.display     = 'block';
    document.getElementById('fees-loading').style.display   = 'none';
    document.getElementById('section-unpaid').style.display = 'none';
    document.getElementById('section-future').style.display = 'none';
    document.getElementById('fees-total').style.display     = 'none';
    document.getElementById('submit-btn').disabled          = true;
    document.getElementById('list-unpaid').innerHTML        = '';
    document.getElementById('list-future').innerHTML        = '';
    selectedAmounts = {};
}

function loadUnpaidFees(playerId) {
    resetFees();
    if (!playerId) return;
    document.getElementById('fees-empty').style.display   = 'none';
    document.getElementById('fees-loading').style.display = 'block';
    fetch('{{ route("admin.finance.player.unpaid", ":id") }}'.replace(':id', playerId))
        .then(r => r.json())
        .then(data => {
            document.getElementById('fees-loading').style.display = 'none';
            renderSection('list-unpaid', 'section-unpaid', data.unpaid, false);
            renderSection('list-future', 'section-future', data.future, false);
        });
}

function renderSection(listId, sectionId, items, autoCheck) {
    if (!items || items.length === 0) return;
    var list = document.getElementById(listId);
    items.forEach(function(f) { list.appendChild(makeRow(f, autoCheck)); });
    document.getElementById(sectionId).style.display = 'block';
    updateTotal();
}

function makeRow(f, autoCheck) {
    var statusColor = f.status === 'overdue' ? '#e24b4a' : (f.is_new ? '#9a9a9a' : '#f5a623');
    var statusLabel = f.status === 'overdue' ? 'Skaduar' : (f.is_new ? 'E ardhshme' : 'Pa paguar');
    var key = f.is_new ? ('new_' + f.period_start) : ('ex_' + f.id);

    var row = document.createElement('label');
    row.style.cssText = 'display:flex;align-items:center;gap:10px;padding:10px 12px;border-bottom:1px solid #f5f5f5;cursor:pointer;';

    var cb = document.createElement('input');
    cb.type  = 'checkbox';
    cb.name  = f.is_new ? 'new_periods[]' : 'fee_ids[]';
    cb.value = f.is_new ? (f.period_start + '|' + f.period_end) : f.id;
    cb.checked = autoCheck;
    cb.style.accentColor = '#1a9e5c';
    cb.addEventListener('change', function() {
        if (this.checked) selectedAmounts[key] = f.final_amount;
        else delete selectedAmounts[key];
        updateTotal();
    });
    if (autoCheck) selectedAmounts[key] = f.final_amount;

    var info = document.createElement('div');
    info.style.flex = '1';
    info.innerHTML =
        '<div style="font-size:12px;font-weight:500;color:#1a1a1a;">' + f.period + '</div>' +
        '<div style="font-size:10px;color:#9a9a9a;">Afati: ' + f.due_date + '</div>';

    var right = document.createElement('div');
    right.style.cssText = 'text-align:right;';
    right.innerHTML =
        '<div style="font-size:13px;font-weight:700;color:#1a1a1a;">€' + f.final_amount.toFixed(2) + '</div>' +
        '<span style="font-size:9px;color:' + statusColor + ';">' + statusLabel + '</span>';

    row.appendChild(cb); row.appendChild(info); row.appendChild(right);
    return row;
}

function updateTotal() {
    var total = Object.values(selectedAmounts).reduce(function(s,v){ return s+v; }, 0);
    var count = Object.keys(selectedAmounts).length;
    document.getElementById('total-val').textContent    = '€' + total.toFixed(2);
    document.getElementById('fees-total').style.display = count > 0 ? 'block' : 'none';
    document.getElementById('submit-btn').disabled       = count === 0;
}

function toggleMethodFields(val) {
    document.getElementById('reg-field-cash').style.display = val === 'cash'          ? 'block' : 'none';
    document.getElementById('reg-field-bank').style.display = val === 'bank_transfer' ? 'block' : 'none';
    document.getElementById('reg-field-card').style.display = val === 'card'          ? 'block' : 'none';
}
</script>

@endsection
