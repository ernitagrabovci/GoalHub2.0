@extends('layouts.admin')
@section('title', 'Detajet e kuotës — ' . $fee->player->user->name)
@section('module-label', __('Pagesat'))

@section('sidebar-nav')
@include('admin.finance._sidebar')
@endsection

@section('content')

@php
    $statusPill  = ['paid'=>'pill-g','unpaid'=>'pill-r','overdue'=>'pill-r','delayed'=>'pill-y','critical'=>'pill-r'];
    $statusLabel = ['paid'=>__('Paguar'),'unpaid'=>__('Papaguar'),'overdue'=>__('Skaduar'),'delayed'=>__('Vonuar'),'critical'=>__('Kritike')];
    $methodLabel = ['cash'=>__('Kesh'),'bank_transfer'=>__('Transfer Bankar'),'card'=>__('Kartë')];
    $ctLabel     = ['anetare'=>__('Nxënës / Anëtar'),'kontraktual'=>__('Kontraktual')];
    $posLabel    = ['PO'=>__('Portier'),'MB'=>__('Mbrojtës'),'ML'=>__('Mesfushor'),'SU'=>__('Sulmues')];

    $player   = $fee->player;
    $period   = $fee->month->format('d/m/Y') . ($fee->period_end ? ' — ' . $fee->period_end->format('d/m/Y') : '');
    $isPaid   = $fee->status === 'paid';
    $hasDisc  = $fee->discount > 0;
@endphp

{{-- Header --}}
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:44px;height:44px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:500;color:#6b6b6b;flex-shrink:0;">
            {{ strtoupper(substr($player->user->name, 0, 2)) }}
        </div>
        <div>
            <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ $player->user->name }}</div>
            <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">
                {{ $player->team?->name ?? '—' }} ·
                {{ $posLabel[$player->position] ?? $player->position }} ·
                {{ __('Periudha:') }} {{ $period }}
            </div>
        </div>
    </div>
    <span class="pill {{ $statusPill[$fee->status] ?? 'pill-gr' }}" style="font-size:12px;padding:4px 12px;">
        {{ $statusLabel[$fee->status] ?? '—' }}
    </span>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:260px 1fr;gap:12px;align-items:start;">

    {{-- Kolona e majtë: Profili i lojtarit --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        <div class="card">
            <div class="card-head">
                <span class="card-title">{{ __('Profili i lojtarit') }}</span>
            </div>
            <div style="padding:12px 14px;display:flex;flex-direction:column;gap:0;">
                @php
                    $ir = fn($l,$v) =>
                        '<div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0;border-bottom:1px solid #f5f5f5;">'
                        .'<span style="font-size:11px;color:#9a9a9a;">'.$l.'</span>'
                        .'<span style="font-size:11px;font-weight:500;color:#1a1a1a;">'.$v.'</span></div>';
                @endphp
                {!! $ir(__('Ekipi'),      $player->team?->name ?? '—') !!}
                {!! $ir(__('Pozicioni'),  $posLabel[$player->position] ?? $player->position) !!}
                {!! $ir(__('Nr. fanellës'), $player->jersey_number ?? '—') !!}
                {!! $ir(__('Email'),      $player->user->email) !!}
                {!! $ir(__('Lloji'),      $ctLabel[$player->contract_type] ?? '—') !!}
                {!! $ir(__('Kuota mujore'), '€'.number_format($player->monthly_amount ?? 0, 2)) !!}
                {!! $ir(__('Afati (ditë)'), $player->payment_deadline_days ?? 7) !!}
                {!! $ir(__('Cikli'), $player->billing_cycle === 'calendar_month' ? __('Fillimi muajit') : __('Nga data fillimit')) !!}
                {!! $ir(__('Kontr. fillon'), $player->contract_start?->format('d/m/Y') ?? '—') !!}
                <div style="display:flex;justify-content:space-between;align-items:center;padding:5px 0;">
                    <span style="font-size:11px;color:#9a9a9a;">{{ __('Kontr. skadon') }}</span>
                    <span style="font-size:11px;font-weight:500;color:{{ $player->contract_end?->isPast() ? '#e24b4a' : '#1a1a1a' }};">
                        {{ $player->contract_end?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>
            </div>
            <div style="padding:10px 14px;border-top:1px solid #f5f5f5;">
                <a href="{{ route('admin.players.show', $player) }}"
                   style="font-size:11px;color:#185fa5;text-decoration:none;display:flex;align-items:center;gap:4px;">
                    {{ __('↗ Shiko profilin e plotë') }}
                </a>
            </div>
        </div>

    </div>

    {{-- Kolona e djathtë --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Detajet e kuotës --}}
        <div class="card">
            <div class="card-head">
                <span class="card-title">{{ __('Detajet e kuotës') }}</span>
            </div>
            <div style="padding:12px 14px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

                    {{-- Shuma --}}
                    <div style="background:#f8f8f8;border-radius:8px;padding:12px 14px;text-align:center;">
                        @if($hasDisc && $fee->discount_note)
                        {{-- Muaj jo i plotë: proporcionale --}}
                        <div style="font-size:10px;color:#185fa5;font-weight:500;margin-bottom:6px;text-transform:uppercase;letter-spacing:.5px;">{{ __('Pagesa për muaj jo të plotë') }}</div>
                        <div style="font-size:22px;font-weight:700;color:#1a9e5c;">€{{ number_format($fee->final_amount,2) }}</div>
                        <div style="font-size:10px;color:#9a9a9a;margin-top:4px;">{{ $fee->discount_note }}</div>
                        @elseif($hasDisc)
                        {{-- Zbritje manuale nga admini --}}
                        <div style="font-size:10px;color:#9a9a9a;margin-bottom:4px;text-transform:uppercase;letter-spacing:.5px;">Shuma</div>
                        <div style="font-size:11px;color:#9a9a9a;text-decoration:line-through;margin-bottom:2px;">€{{ number_format($fee->amount,2) }}</div>
                        <div style="font-size:22px;font-weight:700;color:#1a9e5c;">€{{ number_format($fee->final_amount,2) }}</div>
                        <div style="font-size:10px;color:#f5a623;margin-top:2px;">-€{{ number_format($fee->discount,2) }} {{ __('zbritje') }}</div>
                        @else
                        {{-- Muaj i plotë --}}
                        <div style="font-size:10px;color:#9a9a9a;margin-bottom:4px;text-transform:uppercase;letter-spacing:.5px;">Shuma</div>
                        <div style="font-size:22px;font-weight:700;color:#1a9e5c;">€{{ number_format($fee->final_amount,2) }}</div>
                        @endif
                    </div>

                    {{-- Datat --}}
                    <div style="background:#f8f8f8;border-radius:8px;padding:12px 14px;">
                        @php
                            $dr = fn($l,$v,$c='#1a1a1a') =>
                                '<div style="margin-bottom:8px;">'
                                .'<div style="font-size:10px;color:#9a9a9a;margin-bottom:2px;">'.$l.'</div>'
                                .'<div style="font-size:12px;font-weight:500;color:'.$c.';">'.$v.'</div></div>';
                        @endphp
                        {!! $dr(__('Periudha'),   $period) !!}
                        {!! $dr(__('Afati i pagesës'), $fee->due_date->format('d/m/Y'),
                            $fee->due_date->isPast() && !$isPaid ? '#e24b4a' : '#1a1a1a') !!}
                        @if($isPaid)
                        {!! $dr(__('U pagua më'), $fee->paid_at->format('d/m/Y'), '#1a9e5c') !!}
                        @endif
                    </div>
                </div>

                {{-- Dëshmi pagese --}}
                @if($isPaid && $fee->payment_method)
                <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f5f5f5;">
                    <div style="font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:8px;">{{ __('Dëshmi e pagesës') }}</div>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                        <div style="background:#e8f7f0;border-radius:7px;padding:7px 12px;">
                            <div style="font-size:10px;color:#0d5c36;">{{ __('Metoda') }}</div>
                            <div style="font-size:12px;font-weight:600;color:#0d5c36;">{{ $methodLabel[$fee->payment_method] ?? $fee->payment_method }}</div>
                        </div>
                        @if($fee->invoice_number)
                        <div style="background:#f8f8f8;border-radius:7px;padding:7px 12px;">
                            <div style="font-size:10px;color:#9a9a9a;">{{ __('Nr. Fatura') }}</div>
                            <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $fee->invoice_number }}</div>
                        </div>
                        @endif
                        @if($fee->transaction_number)
                        <div style="background:#f8f8f8;border-radius:7px;padding:7px 12px;">
                            <div style="font-size:10px;color:#9a9a9a;">{{ __('Nr. Transaksioni') }}</div>
                            <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $fee->transaction_number }}</div>
                        </div>
                        @endif
                        @if($fee->authorization_number)
                        <div style="background:#f8f8f8;border-radius:7px;padding:7px 12px;">
                            <div style="font-size:10px;color:#9a9a9a;">{{ __('Nr. Autorizimi') }}</div>
                            <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $fee->authorization_number }}</div>
                        </div>
                        @endif
                    </div>
                    @if($fee->document_path)
                    <div style="margin-top:10px;">
                        <a href="{{ Storage::url($fee->document_path) }}" target="_blank"
                           style="display:inline-flex;align-items:center;gap:6px;font-size:11px;color:#185fa5;text-decoration:none;background:#f0f5ff;padding:6px 12px;border-radius:7px;">
                            <svg width="13" height="13" viewBox="0 0 14 14" fill="none"><path d="M2 12h10M7 2v8M3.5 6.5L7 10l3.5-3.5" stroke="#185fa5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ __('Shiko dokumentin e pagesës') }}
                        </a>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Konfirmim paguar --}}
                @if($isPaid)
                <div style="margin-top:12px;background:#e8f7f0;border-radius:8px;padding:10px 14px;display:flex;align-items:center;gap:10px;">
                    <svg width="18" height="18" viewBox="0 0 22 22" fill="none"><path d="M5 11l4 4 8-8" stroke="#1a9e5c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span style="font-size:12px;color:#0d5c36;font-weight:500;">{{ __('Kuota u pagua me sukses më') }} {{ $fee->paid_at->format('d M Y') }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Forma e regjistrimit (vetëm nëse nuk është paguar) --}}
        @if(!$isPaid)
        <div class="card">
            <div class="card-head"><span class="card-title">{{ __('Regjistro pagesën') }}</span></div>
            <div style="padding:14px;">
                <form method="POST" action="{{ route('admin.finance.pay', $fee) }}" enctype="multipart/form-data">
                @csrf @method('PATCH')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Data e pagesës') }} *</label>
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
                        <div style="font-size:10px;color:#9a9a9a;margin-top:2px;">{{ __('Mund të zgjedhësh datë të kaluar') }}</div>
                    </div>
                    <div>
                        <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Metoda e pagesës') }} *</label>
                        <select name="method" class="select" style="width:100%;" onchange="toggleFields(this.value)" required>
                            <option value="cash">{{ __('Kesh') }}</option>
                            <option value="bank_transfer">{{ __('Transfer Bankar') }}</option>
                            <option value="card">{{ __('Kartë') }}</option>
                        </select>
                    </div>
                </div>
                <div id="f-cash" style="margin-bottom:10px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Nr. Fatura') }}</label>
                    <input type="text" name="invoice_number" class="input" style="width:100%;" placeholder="F-2025-001">
                </div>
                <div id="f-bank" style="display:none;margin-bottom:10px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Nr. Transaksioni') }}</label>
                    <input type="text" name="transaction_number" class="input" style="width:100%;" placeholder="TRX-...">
                </div>
                <div id="f-card" style="display:none;margin-bottom:10px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Nr. Autorizimi') }}</label>
                    <input type="text" name="authorization_number" class="input" style="width:100%;" placeholder="AUTH-...">
                </div>
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Dokumenti (opsional)') }}</label>
                    <input type="file" name="document" accept=".pdf,.jpg,.png" style="font-size:12px;width:100%;">
                </div>
                <button type="submit" class="btn" style="width:100%;">{{ __('Regjistro pagesën') }}</button>
                </form>
            </div>
        </div>
        @endif

        {{-- Historia e kuotave të këtij lojtari --}}
        @php
            $allFees = $player->fees->sortByDesc('month');
        @endphp
        @if($allFees->count() > 1)
        <div class="card">
            <div class="card-head">
                <span class="card-title">{{ __('Kuotat e tjera') }} — {{ $player->user->name }}</span>
                <a href="{{ route('admin.finance.fees', ['player_id' => $player->id]) }}"
                   style="font-size:11px;color:#185fa5;text-decoration:none;">{{ __('Shiko të gjitha') }}</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="tbl">
                    <thead><tr>
                        <th style="padding-left:14px;">{{ __('Periudha') }}</th>
                        <th>{{ __('Shuma') }}</th>
                        <th>{{ __('Statusi') }}</th>
                        <th style="padding-right:14px;">{{ __('Afati') }}</th>
                    </tr></thead>
                    <tbody>
                        @foreach($allFees->where('id','!=',$fee->id)->take(5) as $f)
                        @php
                            $fp = ['paid'=>'pill-g','unpaid'=>'pill-r','overdue'=>'pill-r','delayed'=>'pill-y','critical'=>'pill-r'];
                            $fl = ['paid'=>__('Paguar'),'unpaid'=>__('Papaguar'),'overdue'=>__('Skaduar'),'delayed'=>__('Vonuar'),'critical'=>__('Kritik')];
                        @endphp
                        <tr onclick="location.href='{{ route('admin.finance.show',$f) }}'" style="cursor:pointer;">
                            <td style="padding-left:14px;font-size:11px;color:#6b6b6b;">
                                {{ $f->month->format('d/m/Y') }}{{ $f->period_end ? ' — '.$f->period_end->format('d/m/Y') : '' }}
                            </td>
                            <td style="font-size:12px;font-weight:500;color:#1a1a1a;">€{{ number_format($f->final_amount,2) }}</td>
                            <td><span class="pill {{ $fp[$f->status] ?? 'pill-gr' }}">{{ $fl[$f->status] ?? '—' }}</span></td>
                            <td style="padding-right:14px;font-size:11px;color:#9a9a9a;">{{ $f->due_date?->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>
</div>

<script>
(function(){
    var f=[{id:'paid_d',len:2,max:31,next:'paid_m'},{id:'paid_m',len:2,max:12,next:'paid_y'},{id:'paid_y',len:4,max:null,next:null}];
    function build(){var d=document.getElementById('paid_d').value,m=document.getElementById('paid_m').value,y=document.getElementById('paid_y').value,p=function(n){return String(n).padStart(2,'0');};document.getElementById('paid-val').value=(d&&m&&y)?y+'-'+p(m)+'-'+p(d):'';}
    f.forEach(function(fi,idx){var el=document.getElementById(fi.id);if(!el)return;el.addEventListener('input',function(){var v=this.value.replace(/\D/g,'').slice(0,fi.len);if(fi.max!==null&&v.length>0&&parseInt(v)>fi.max)v=String(fi.max);this.value=v;if(fi.len===2&&v.length===1&&fi.max!==null&&parseInt(v)*10>fi.max){this.value='0'+v;if(fi.next)document.getElementById(fi.next).focus();build();return;}if(v.length===fi.len&&fi.next)document.getElementById(fi.next).focus();build();});el.addEventListener('keydown',function(e){if(e.key==='Backspace'&&this.value===''&&idx>0)document.getElementById(f[idx-1].id).focus();});});
})();

function toggleFields(val) {
    document.getElementById('f-cash').style.display = val === 'cash' ? 'block' : 'none';
    document.getElementById('f-bank').style.display = val === 'bank_transfer' ? 'block' : 'none';
    document.getElementById('f-card').style.display = val === 'card' ? 'block' : 'none';
}
</script>

@endsection
