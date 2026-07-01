@extends('layouts.admin')
@section('title', __('Cilësimet e sezonit'))
@section('module-label', __('Cilësimet'))

@section('sidebar-nav')
@include('admin.settings._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Cilësimet e sezonit') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Menaxhimi i sezoneve dhe viteve sportive') }}</div>
    </div>
    <button onclick="document.getElementById('modalSeason').style.display='flex'" class="btn">{{ __('+ Sezon i ri') }}</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #1a9e5c44;border-radius:8px;padding:10px 14px;margin-bottom:12px;font-size:12px;color:#0d5c36;">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="background:#fdecea;border:1px solid #e24b4a44;border-radius:8px;padding:10px 14px;margin-bottom:12px;font-size:12px;color:#c0392b;">
    {{ session('error') }}
</div>
@endif

{{-- Active season banner --}}
@if($active)
<div style="background:#e8f7f0;border:1px solid #1a9e5c33;border-radius:10px;padding:14px 16px;margin-bottom:14px;display:flex;align-items:center;gap:12px;">
    <div style="width:8px;height:8px;border-radius:50%;background:#1a9e5c;flex-shrink:0;"></div>
    <div style="flex:1;">
        <div style="font-size:13px;font-weight:600;color:#0d5c36;">{{ __('Sezoni aktiv:') }} {{ $active->name }}</div>
        <div style="font-size:11px;color:#1a9e5c;margin-top:1px;">
            {{ \Carbon\Carbon::parse($active->start_date)->format('d/m/Y') }} —
            {{ \Carbon\Carbon::parse($active->end_date)->format('d/m/Y') }}
        </div>
    </div>
    <span class="pill pill-g">{{ __('Aktiv') }}</span>
</div>
@else
<div style="background:#fff8ec;border:1px solid #f5a62333;border-radius:10px;padding:12px 16px;margin-bottom:14px;font-size:12px;color:#ba7517;">
    {{ __('Nuk ka sezon aktiv. Krijoni një sezon të ri dhe aktivizojeni.') }}
</div>
@endif

{{-- Seasons table --}}
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Të gjitha sezontë') }}</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $seasons->count() }} gjithsej</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Emri') }}</th>
                <th>{{ __('Data e fillimit') }}</th>
                <th>{{ __('Data e mbarimit') }}</th>
                <th>{{ __('Kohëzgjatja') }}</th>
                <th>{{ __('Statusi') }}</th>
                <th>{{ __('Veprimet') }}</th>
            </tr></thead>
            <tbody>
                @forelse($seasons as $s)
                @php
                    $start = \Carbon\Carbon::parse($s->start_date);
                    $end   = \Carbon\Carbon::parse($s->end_date);
                    $days  = $start->diffInDays($end);
                @endphp
                <tr>
                    <td style="padding-left:14px;" class="name">{{ $s->name }}</td>
                    <td style="font-size:12px;">{{ $start->format('d/m/Y') }}</td>
                    <td style="font-size:12px;">{{ $end->format('d/m/Y') }}</td>
                    <td style="font-size:11px;color:#6b6b6b;">{{ $days }} {{ __('ditë') }}</td>
                    <td>
                        @if($s->is_active)
                            <span class="pill pill-g">{{ __('{{ __('Aktiv') }}') }}</span>
                        @elseif($end->isPast())
                            <span class="pill pill-gr">{{ __('Mbyllur') }}</span>
                        @else
                            <span class="pill pill-y">{{ __('Planifikuar') }}</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;align-items:center;">
                            @if(!$s->is_active)
                            <form method="POST" action="{{ route('admin.club.seasons.activate', $s) }}" style="display:inline;">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-o" style="font-size:10px;padding:3px 8px;">{{ __('Aktiv') }}izo</button>
                            </form>
                            @endif
                            @if(!$s->is_active)
                            <form method="POST" action="{{ route('admin.club.seasons.destroy', $s) }}"
                                  style="display:inline;"
                                  onsubmit="return confirm('Fshi sezonin \'{{ $s->name }}\'?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:none;border:none;cursor:pointer;font-size:10px;color:#e24b4a;padding:3px 6px;">{{ __('Fshi') }}</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:24px;color:#9a9a9a;font-size:12px;">
                    {{ __('Nuk ka sezone të krijuara.') }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal: New Season --}}
<div id="modalSeason" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;"
     onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#fff;border-radius:12px;border:1.5px solid #1a9e5c;padding:20px;width:420px;max-width:95vw;" onclick="event.stopPropagation()">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <div style="font-size:14px;font-weight:600;color:#1a1a1a;">{{ __('Sezon i ri') }}</div>
            <button onclick="document.getElementById('modalSeason').style.display='none'"
                    style="background:none;border:none;cursor:pointer;font-size:18px;color:#9a9a9a;line-height:1;">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.club.seasons.store') }}">
            @csrf
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Emri i sezonit') }} *</label>
                <input name="name" type="text" class="input" placeholder="p.sh. Sezoni 2025/26" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:0;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Data e fillimit') }} *</label>
                    <input type="hidden" name="start_date" id="s-val">
                    <div style="display:flex;align-items:center;gap:3px;">
                        <input type="text" inputmode="numeric" id="s_d" maxlength="2" placeholder="DD" style="width:34px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <span style="color:#9a9a9a;font-size:12px;">/</span>
                        <input type="text" inputmode="numeric" id="s_m" maxlength="2" placeholder="MM" style="width:34px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <span style="color:#9a9a9a;font-size:12px;">/</span>
                        <input type="text" inputmode="numeric" id="s_y" maxlength="4" placeholder="YYYY" style="width:50px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <button type="button" onclick="document.getElementById('s-picker').showPicker()" title="Kalendar" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </button>
                        <input type="date" id="s-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                    </div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:3px;">{{ __('Data e mbarimit') }} *</label>
                    <input type="hidden" name="end_date" id="e-val">
                    <div style="display:flex;align-items:center;gap:3px;">
                        <input type="text" inputmode="numeric" id="e_d" maxlength="2" placeholder="DD" style="width:34px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <span style="color:#9a9a9a;font-size:12px;">/</span>
                        <input type="text" inputmode="numeric" id="e_m" maxlength="2" placeholder="MM" style="width:34px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <span style="color:#9a9a9a;font-size:12px;">/</span>
                        <input type="text" inputmode="numeric" id="e_y" maxlength="4" placeholder="YYYY" style="width:50px;padding:6px 4px;border-radius:8px;border:1px solid #e5e5e5;background:#f9f9f9;font-size:12px;text-align:center;outline:none;">
                        <button type="button" onclick="document.getElementById('e-picker').showPicker()" title="Kalendar" style="padding:5px 6px;border:1px solid #e5e5e5;border-radius:7px;background:#f9f9f9;cursor:pointer;display:inline-flex;align-items:center;color:#6b6b6b;flex-shrink:0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </button>
                        <input type="date" id="e-picker" style="position:absolute;opacity:0;pointer-events:none;width:0;height:0;">
                    </div>
                </div>
            </div>
            <div style="display:flex;gap:8px;margin-top:14px;justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalSeason').style.display='none'" class="btn-o">{{ __('Anulo') }}</button>
                <button type="submit" class="btn">{{ __('Krijo sezonin') }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function(){
    function df(prefix,hiddenId){var f=[{id:prefix+'_d',len:2,max:31,next:prefix+'_m'},{id:prefix+'_m',len:2,max:12,next:prefix+'_y'},{id:prefix+'_y',len:4,max:null,next:null}];function build(){var d=document.getElementById(prefix+'_d').value,m=document.getElementById(prefix+'_m').value,y=document.getElementById(prefix+'_y').value,p=function(n){return String(n).padStart(2,'0');};document.getElementById(hiddenId).value=(d&&m&&y)?y+'-'+p(m)+'-'+p(d):'';}f.forEach(function(fi,idx){var el=document.getElementById(fi.id);if(!el)return;el.addEventListener('input',function(){var v=this.value.replace(/\D/g,'').slice(0,fi.len);if(fi.max!==null&&v.length>0&&parseInt(v)>fi.max)v=String(fi.max);this.value=v;if(fi.len===2&&v.length===1&&fi.max!==null&&parseInt(v)*10>fi.max){this.value='0'+v;if(fi.next)document.getElementById(fi.next).focus();build();return;}if(v.length===fi.len&&fi.next)document.getElementById(fi.next).focus();build();});el.addEventListener('keydown',function(e){if(e.key==='Backspace'&&this.value===''&&idx>0)document.getElementById(f[idx-1].id).focus();});});}
    df('s','s-val'); df('e','e-val');
    document.getElementById('s-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('s_d').value=p[2];document.getElementById('s_m').value=p[1];document.getElementById('s_y').value=p[0];document.getElementById('s-val').value=this.value;});
    document.getElementById('e-picker').addEventListener('change',function(){if(!this.value)return;var p=this.value.split('-');document.getElementById('e_d').value=p[2];document.getElementById('e_m').value=p[1];document.getElementById('e_y').value=p[0];document.getElementById('e-val').value=this.value;});
})();
</script>
@endpush
@endsection
