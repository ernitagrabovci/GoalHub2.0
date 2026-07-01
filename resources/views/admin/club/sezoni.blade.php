@extends('layouts.admin')
@section('title', __('Sezoni'))
@section('module-label', __('Klubi'))

@section('sidebar-nav')
@include('admin.club._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Sezoni') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Menaxhimi i sezoneve sportive') }}</div>
    </div>
    <button onclick="document.getElementById('modal-sezon').classList.add('open')" class="btn">{{ __('+ Hap sezon të ri') }}</button>
</div>

{{-- Sezoni aktiv --}}
@if($season)


@php
    $clubId = $club?->id;
    $selectedComp = request('comp', $availableCompetitions->first()?->name);
@endphp

@if($availableCompetitions->isNotEmpty())

    {{-- Dropdown zgjedhës --}}
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
        <label style="font-size:12px;font-weight:600;color:#6b6b6b;white-space:nowrap;">{{ __('Kompeticion:') }}</label>
        <form method="GET" action="{{ route('admin.club.sezoni') }}" style="display:flex;align-items:center;gap:8px;flex:1;">
            <select name="comp" class="select" onchange="this.form.submit()" style="min-width:220px;">
                @foreach($availableCompetitions as $c)
                <option value="{{ $c->name }}" {{ $selectedComp === $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @php
        $comp = $selectedComp;
        $baseQ = \App\Models\GameMatch::whereHas('team', fn($q) => $q->where('club_id', $clubId))
                    ->where('competition', $comp);
        $total   = (clone $baseQ)->count();
        $played  = (clone $baseQ)->where('status','played');
        $wins    = (clone $played)->whereRaw('goals_for > goals_against')->count();
        $draws   = (clone $played)->whereRaw('goals_for = goals_against')->count();
        $losses  = (clone $played)->whereRaw('goals_for < goals_against')->count();
        $goalsF  = (clone $played)->sum('goals_for');
        $goalsA  = (clone $played)->sum('goals_against');
        $played_count = (clone $played)->count();

        // Historia: sezoni e kaluara ku ky kompeticion u luajt
        $history = \App\Models\Season::where('id', '!=', $season->id)
            ->where('is_active', false)
            ->get()
            ->filter(fn($s) => in_array($comp, $s->competitions ?? []));
    @endphp

    <div class="card" style="margin-bottom:14px;border:1.5px solid #1a9e5c;">
        {{-- Header kompeticionit --}}
        <div class="card-head">
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="width:8px;height:8px;border-radius:50%;background:#1a9e5c;flex-shrink:0;display:inline-block;"></span>
                <span class="card-title" style="font-size:13px;">{{ $comp }}</span>
            </div>
            <span style="font-size:11px;color:#9a9a9a;">{{ $total }} {{ __('ndeshje gjithsej') }}</span>
        </div>

        <div style="padding:14px;display:flex;flex-direction:column;gap:16px;">

            {{-- INFORMACIONI --}}
            <div>
                <div style="font-size:10.5px;font-weight:700;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;">{{ __('Informacioni') }}</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;border:1px solid #f0f0f0;border-radius:8px;overflow:hidden;">
                    @php
                        $infoRows = [
                            [__('Sezoni'),      $season->name],
                            [__('Kompeticion'), $comp],
                            [__('Filloi'),      $season->start_date->format('d M Y')],
                            [__('Mbaron'),      $season->end_date->format('d M Y')],
                            [__('Ndeshje luajtur'), $played_count . ' / ' . $total],
                            [__('Golat'),       $goalsF . ' ' . __('shënuar') . ' · ' . $goalsA . ' ' . __('pësuar')],
                        ];
                    @endphp
                    @foreach($infoRows as [$lbl, $val])
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 12px;border-bottom:1px solid #f5f5f5;{{ $loop->index % 2 === 1 ? 'border-left:1px solid #f5f5f5;' : '' }}">
                        <span style="font-size:11px;color:#9a9a9a;">{{ $lbl }}</span>
                        <span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $val }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- STATISTIKAT --}}
            <div>
                <div style="font-size:10.5px;font-weight:700;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;">{{ __('Statistikat e sezonit') }}</div>
                <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:6px;">
                    <div style="background:#f5f5f5;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#1a1a1a;">{{ $total }}</div>
                        <div style="font-size:9px;color:#9a9a9a;margin-top:2px;">{{ __('Ndeshje') }}</div>
                    </div>
                    <div style="background:#e8f7f0;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#1a9e5c;">{{ $wins }}</div>
                        <div style="font-size:9px;color:#1a9e5c;margin-top:2px;">{{ __('Fitore') }}</div>
                    </div>
                    <div style="background:#fff8e6;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#f5a623;">{{ $draws }}</div>
                        <div style="font-size:9px;color:#f5a623;margin-top:2px;">{{ __('Barazime') }}</div>
                    </div>
                    <div style="background:#fce8e8;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#e24b4a;">{{ $losses }}</div>
                        <div style="font-size:9px;color:#e24b4a;margin-top:2px;">{{ __('Humbje') }}</div>
                    </div>
                    <div style="background:#f5f5f5;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#185fa5;">{{ $goalsF }}</div>
                        <div style="font-size:9px;color:#9a9a9a;margin-top:2px;">{{ __('Gola') }}</div>
                    </div>
                </div>
                @if($played_count > 0)
                @php
                    $pct = round(($wins / $played_count) * 100);
                @endphp
                <div style="margin-top:8px;">
                    <div style="display:flex;justify-content:space-between;font-size:10px;color:#9a9a9a;margin-bottom:3px;">
                        <span>{{ __('Shkalla e fitores') }}</span>
                        <span style="font-weight:600;color:#1a9e5c;">{{ $pct }}%</span>
                    </div>
                    <div style="height:5px;background:#f0f0f0;border-radius:10px;overflow:hidden;">
                        <div style="height:5px;background:#1a9e5c;border-radius:10px;width:{{ $pct }}%;transition:width .4s;"></div>
                    </div>
                </div>
                @endif
            </div>

            {{-- HISTORIA --}}
            <div>
                <div style="font-size:10.5px;font-weight:700;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;">
                    {{ __('Historia') }} — {{ $comp }}
                </div>
                @if($history->isEmpty())
                <div style="font-size:11px;color:#9a9a9a;font-style:italic;padding:8px 0;">
                    {{ __('Ky kompeticion nuk është luajtur në sezoni e mëparshme.') }}
                </div>
                @else
                <div style="display:flex;flex-direction:column;gap:6px;">
                    @foreach($history as $hs)
                    @php
                        $hQ = \App\Models\GameMatch::whereHas('team', fn($q) => $q->where('club_id', $clubId))
                                ->where('competition', $comp)
                                ->where('status','played');
                        $hW = (clone $hQ)->whereRaw('goals_for > goals_against')->count();
                        $hD = (clone $hQ)->whereRaw('goals_for = goals_against')->count();
                        $hL = (clone $hQ)->whereRaw('goals_for < goals_against')->count();
                        $hG = (clone $hQ)->sum('goals_for');
                        $hN = $hW + $hD + $hL;
                    @endphp
                    <div style="background:#f8f8f8;border-radius:8px;padding:10px 12px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                        <div>
                            <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $hs->name }}</div>
                            <div style="font-size:10px;color:#9a9a9a;margin-top:1px;">{{ $hs->start_date->format('d M Y') }} — {{ $hs->end_date->format('d M Y') }}</div>
                        </div>
                        <div style="display:flex;gap:10px;font-size:11px;">
                            <span style="color:#1a1a1a;font-weight:600;">{{ $hN }} {{ __('nd.') }}</span>
                            <span style="color:#1a9e5c;">{{ $hW }}{{ __('F') }}</span>
                            <span style="color:#f5a623;">{{ $hD }}{{ __('B') }}</span>
                            <span style="color:#e24b4a;">{{ $hL }}{{ __('H') }}</span>
                            <span style="color:#185fa5;">{{ $hG }} {{ __('gola') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>
    </div>

@else
<div style="background:#f8f8f8;border:1px solid #f0f0f0;border-radius:10px;padding:14px;font-size:12px;color:#9a9a9a;margin-bottom:14px;">
    {{ __('Sezoni aktiv nuk ka kompeticioneve të regjistruara.') }}
</div>
@endif

@else
<div style="background:#fff8e6;border:1px solid #f5a62344;border-radius:10px;padding:12px 16px;font-size:12px;color:#633806;margin-bottom:14px;">
    {{ __('Nuk ka sezon aktiv. Krijo një sezon të ri duke klikuar butonin lartë.') }}
</div>
@endif

{{-- Historia e sezoneve --}}
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head"><span class="card-title">{{ __('Historia e sezoneve') }}</span></div>
    <div style="padding:14px;display:flex;flex-direction:column;gap:8px;">
        @forelse($club->seasons->where('is_active', false) as $s)
        <div style="background:#f8f8f8;border-radius:8px;border:1px solid #f0f0f0;overflow:hidden;">
            <div style="padding:10px 12px;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $s->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:2px;">{{ $s->start_date->format('d M Y') }} — {{ $s->end_date->format('d M Y') }}</div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="pill pill-gr">{{ __('I mbyllur') }}</span>
                    <form method="POST" action="{{ route('admin.club.seasons.activate', $s) }}" style="display:inline;">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-o" style="font-size:10px;padding:3px 9px;color:#1a9e5c;border-color:#1a9e5c44;">{{ __('Aktivizo') }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.club.seasons.destroy', $s) }}" style="display:inline;"
                          onsubmit="return confirm('{{ __('Fshi sezonin') }} {{ addslashes($s->name) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-o" style="font-size:10px;padding:3px 9px;color:#e24b4a;border-color:#e24b4a44;">{{ __('Fshi') }}</button>
                    </form>
                </div>
            </div>
            @if($s->competitions)
            <div style="padding:6px 12px 10px;display:flex;gap:4px;flex-wrap:wrap;">
                @foreach($s->competitions as $comp)
                <span style="font-size:10px;font-weight:500;background:#e6f1fb;color:#185fa5;border-radius:10px;padding:2px 8px;">{{ $comp }}</span>
                @endforeach
            </div>
            @endif
        </div>
        @empty
        <div style="text-align:center;padding:24px;font-size:12px;color:#9a9a9a;">{{ __('Nuk ka sezone të mëparshme.') }}</div>
        @endforelse
    </div>
</div>

{{-- MODAL: Sezon i ri --}}
<div id="modal-sezon" class="modal-bg" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="modal">
        <button class="modal-close" onclick="document.getElementById('modal-sezon').classList.remove('open')">✕</button>
        <h3>{{ __('Hap sezon të ri') }}</h3>
        <div style="background:#fff8e6;border:1px solid #f5a62344;border-radius:6px;padding:8px 10px;font-size:11px;color:#633806;margin-bottom:14px;">
            {{ __('Sezoni aktual do të mbetet aktiv derisa ta mbyllni manualisht.') }}
        </div>
        <form method="POST" action="{{ route('admin.club.seasons.store') }}">
            @csrf
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri i sezonit *') }}</label>
                <input type="text" name="name" placeholder="p.sh. Sezoni 2025/26" required class="input" style="width:100%;box-sizing:border-box;">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Data e fillimit') }}</label>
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
                    <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">{{ __('Data e mbarimit') }}</label>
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
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:6px;">{{ __('Kompeticionet') }}</label>
                @if($availableCompetitions->isEmpty())
                <div style="font-size:11px;color:#9a9a9a;font-style:italic;padding:6px 0;">
                    {{ __('Nuk ka kompeticioneve aktive. Shto nga moduli') }} <strong>{{ __('Kompeticionet') }}</strong>.
                </div>
                @else
                <div style="display:flex;flex-direction:column;gap:6px;max-height:180px;overflow-y:auto;border:1px solid #f0f0f0;border-radius:8px;padding:8px 10px;">
                    @foreach($availableCompetitions as $c)
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:12px;color:#1a1a1a;">
                        <input type="checkbox" name="competitions[]" value="{{ $c->name }}"
                               style="accent-color:#1a9e5c;width:14px;height:14px;">
                        {{ $c->name }}
                        <span style="font-size:10px;color:#9a9a9a;">({{ [__('league')=>__('Ligë'),__('cup')=>__('Kupë'),__('friendly')=>__('Miqësore')][$c->type] ?? $c->type }})</span>
                    </label>
                    @endforeach
                </div>
                @endif
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modal-sezon').classList.remove('open')" class="btn-o">{{ __('Anulo') }}</button>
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
