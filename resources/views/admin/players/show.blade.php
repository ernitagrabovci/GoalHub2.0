@extends('layouts.admin')
@section('title', $player->user->name)
@section('module-label', __('Lojtarët'))

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@push('styles')
<style>
.player-sel{width:100%;padding:9px 36px 9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;font-weight:500;color:#111827;background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%236b7280' stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' fill='none'/%3E%3C/svg%3E") no-repeat right 12px center;outline:none;appearance:none;cursor:pointer;font-family:inherit;}
.player-sel:focus{border-color:#1a9e5c;box-shadow:0 0 0 3px rgba(26,158,92,.12);}
.scard{background:#fff;border-radius:10px;padding:12px;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,.07);border:1px solid #f3f4f6;}
.scard .sv{font-size:20px;font-weight:700;line-height:1;}
.scard .sl{font-size:9.5px;color:#9ca3af;margin-top:4px;letter-spacing:.3px;text-transform:uppercase;}
.pbar{height:7px;border-radius:4px;background:#f3f4f6;overflow:hidden;margin-top:5px;}
.pfill{height:100%;border-radius:4px;background:#1a9e5c;}
.fee-box{background:#fff;border-radius:10px;padding:14px 16px;box-shadow:0 1px 3px rgba(0,0,0,.07);border:1px solid #f3f4f6;}
.fee-box .fv{font-size:22px;font-weight:700;line-height:1;margin-top:6px;}
.fee-box .fl{font-size:10px;letter-spacing:.3px;text-transform:uppercase;margin-bottom:4px;}
@media(max-width:900px){
    .show-grid{grid-template-columns:1fr!important;}
    .stat-grid{grid-template-columns:repeat(3,1fr)!important;}
}
@media(max-width:520px){
    .stat-grid{grid-template-columns:repeat(2,1fr)!important;}
    .fee-grid{grid-template-columns:repeat(2,1fr)!important;}
}
</style>
@endpush

@section('content')

@php
$posColors    = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'];
$posLabels    = ['PO'=>__('Portier'),'MB'=>__('Mbrojtës'),'ML'=>__('Mesfushor'),'SU'=>__('Sulmues')];
$posColor     = $posColors[$player->position] ?? '#6b6b6b';
$statusColors = ['active'=>'#1a9e5c','injured'=>'#e24b4a','rehabilitation'=>'#185fa5','suspended'=>'#d97706'];
$statusLabels = ['active'=>__('Aktiv'),'injured'=>__('I Lënduar'),'rehabilitation'=>__('Rehabilitim'),'suspended'=>__('Pezulluar')];
$praniaColor  = $playerStats['prani'] >= 75 ? '#1a9e5c' : ($playerStats['prani'] >= 50 ? '#d97706' : '#dc2626');
@endphp

{{-- Back link --}}
<div style="margin-bottom:12px;">
    <a href="javascript:history.back()" style="font-size:12.5px;color:#1a9e5c;text-decoration:none;">{{ __('← Kthehu') }}</a>
</div>

{{-- Player switcher --}}
<div style="margin-bottom:18px;max-width:320px;">
    @php $teamParam = request('team_id') ? '?team_id='.request('team_id') : ''; @endphp
    <select class="player-sel" onchange="window.location.href='{{ url('admin/players') }}/'+this.value+'{{ $teamParam }}'">
        @foreach($teamPlayers as $tp)
            <option value="{{ $tp->id }}" {{ $tp->id === $player->id ? 'selected' : '' }}>
                {{ $tp->user->name }}
            </option>
        @endforeach
    </select>
</div>

@if(session('success'))
<div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:8px;padding:10px 14px;font-size:12px;color:#065f46;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

{{-- 2-column grid --}}
<div class="show-grid" style="display:grid;grid-template-columns:290px 1fr;gap:14px;align-items:start;">

    {{-- ══ LEFT COLUMN ══ --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        {{-- Hero card --}}
        <div style="background:#fff;border-radius:14px;box-shadow:0 1px 3px rgba(0,0,0,.08);overflow:hidden;border:1px solid #f3f4f6;">
            {{-- Gradient header + photo --}}
            <div style="position:relative;display:flex;align-items:flex-end;justify-content:center;padding:20px 16px 16px;min-height:180px;background:linear-gradient(170deg,{{ $posColor }}30 0%,{{ $posColor }}08 60%,#fff 100%);">
                @if($player->user->avatar)
                    <img src="{{ asset('storage/'.$player->user->avatar) }}"
                         alt="{{ $player->user->name }}"
                         style="width:110px;height:110px;border-radius:50%;object-fit:cover;object-position:center top;border:4px solid #fff;box-shadow:0 4px 12px rgba(0,0,0,.12);">
                @else
                    <div style="position:relative;width:130px;height:150px;">
                        <img src="{{ asset('images/player-placeholder.jpg') }}"
                             alt="Player"
                             style="width:100%;height:100%;object-fit:cover;object-position:center top;border-radius:10px;filter:drop-shadow(0 4px 12px rgba(0,0,0,.15));">
                        <div style="position:absolute;inset:0;border-radius:10px;background:linear-gradient(to bottom,transparent 50%,{{ $posColor }}40 100%);"></div>
                        <div style="position:absolute;top:6px;left:6px;background:{{ $posColor }};color:#fff;font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;letter-spacing:.4px;">
                            {{ $player->position }}
                        </div>
                        <div style="position:absolute;bottom:8px;right:8px;color:#fff;font-size:22px;font-weight:900;text-shadow:0 2px 6px rgba(0,0,0,.5);line-height:1;">
                            {{ $player->jersey_number }}
                        </div>
                    </div>
                @endif
            </div>

            {{-- Name + info --}}
            <div style="padding:0 16px 16px;">
                <div style="text-align:center;margin-bottom:12px;">
                    <div style="font-size:16px;font-weight:700;color:#111827;">{{ $player->user->name }}</div>
                    <div style="font-size:11.5px;color:#9ca3af;margin-top:3px;">
                        {{ __('Nr.') }}{{ $player->jersey_number ?? '—' }} · {{ $posLabels[$player->position] ?? $player->position }} · {{ $player->team?->name ?? '—' }}
                    </div>
                </div>

                {{-- Status badge --}}
                <div style="text-align:center;margin-bottom:12px;">
                    <span style="display:inline-flex;align-items:center;border-radius:20px;font-size:10.5px;font-weight:600;padding:3px 10px;background:{{ ($statusColors[$player->health_status] ?? '#9ca3af') }}18;color:{{ $statusColors[$player->health_status] ?? '#9ca3af' }};">
                        {{ $statusLabels[$player->health_status] ?? $player->health_status }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Stat cards 2×3 --}}
        <div class="stat-grid" style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;">
            <div class="scard"><div class="sv" style="color:#111827;">{{ $playerStats['matches'] }}</div><div class="sl">{{ __('Ndeshjet') }}</div></div>
            <div class="scard"><div class="sv" style="color:#1a9e5c;">{{ $playerStats['goals'] }}</div><div class="sl">{{ __('Golat') }}</div></div>
            <div class="scard"><div class="sv" style="color:#185fa5;">{{ $playerStats['assists'] }}</div><div class="sl">{{ __('Asiste') }}</div></div>
            <div class="scard"><div class="sv" style="color:{{ $praniaColor }};">{{ $playerStats['prani'] }}%</div><div class="sl">{{ __('Prani') }}</div></div>
            <div class="scard"><div class="sv" style="color:#d97706;">{{ $playerStats['yellow_cards'] }}</div><div class="sl">{{ __('K. Verdha') }}</div></div>
            <div class="scard"><div class="sv" style="color:#dc2626;">{{ $playerStats['red_cards'] }}</div><div class="sl">{{ __('K. Kuq') }}</div></div>
        </div>

        {{-- Minutes --}}
        <div class="scard" style="text-align:left;">
            <div class="sl">{{ __('Minutat e luajtura') }}</div>
            <div class="sv" style="color:#111827;font-size:22px;margin-top:4px;">{{ number_format($playerStats['minutes']) }}'</div>
        </div>

        {{-- Attendance breakdown --}}
        @php
            $attPresent     = $player->attendances->where('status','present')->count();
            $attAbsent      = $player->attendances->where('status','absent')->count();
            $attUnconfirmed = $player->attendances->where('status','unconfirmed')->count();
        @endphp
        <div style="background:#fff;border-radius:10px;padding:14px 16px;box-shadow:0 1px 3px rgba(0,0,0,.07);border:1px solid #f3f4f6;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <span style="font-size:10px;font-weight:600;letter-spacing:.3px;text-transform:uppercase;color:#6b7280;">{{ __('Prezenca') }}</span>
                <span style="font-size:17px;font-weight:700;color:{{ $praniaColor }};">{{ $playerStats['prani'] }}%</span>
            </div>
            <div style="height:6px;background:#f3f4f6;border-radius:4px;overflow:hidden;margin-bottom:12px;">
                <div style="height:100%;width:{{ $playerStats['prani'] }}%;background:{{ $praniaColor }};border-radius:4px;"></div>
            </div>
            <div style="display:flex;flex-direction:column;gap:7px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div style="display:flex;align-items:center;gap:7px;">
                        <span style="width:7px;height:7px;border-radius:50%;background:#1a9e5c;display:inline-block;"></span>
                        <span style="font-size:11.5px;color:#6b7280;">{{ __('Prezent') }}</span>
                    </div>
                    <span style="font-size:11.5px;font-weight:600;color:#111827;">{{ $attPresent }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div style="display:flex;align-items:center;gap:7px;">
                        <span style="width:7px;height:7px;border-radius:50%;background:#dc2626;display:inline-block;"></span>
                        <span style="font-size:11.5px;color:#6b7280;">{{ __('Mungues') }}</span>
                    </div>
                    <span style="font-size:11.5px;font-weight:600;color:#111827;">{{ $attAbsent }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div style="display:flex;align-items:center;gap:7px;">
                        <span style="width:7px;height:7px;border-radius:50%;background:#d1d5db;display:inline-block;"></span>
                        <span style="font-size:11.5px;color:#6b7280;">{{ __('Pa status') }}</span>
                    </div>
                    <span style="font-size:11.5px;font-weight:600;color:#111827;">{{ $attUnconfirmed }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding-top:8px;border-top:1px solid #f3f4f6;">
                    <span style="font-size:11px;color:#9ca3af;">{{ __('Total stërvitje') }}</span>
                    <span style="font-size:11.5px;font-weight:600;color:#111827;">{{ $totalTrainings }}</span>
                </div>
            </div>
        </div>

        {{-- Bio info --}}
        <div style="background:#fff;border-radius:10px;padding:14px 16px;box-shadow:0 1px 3px rgba(0,0,0,.07);border:1px solid #f3f4f6;display:flex;flex-direction:column;gap:6px;">
            @if($player->date_of_birth)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:4px 0;border-bottom:1px solid #f9fafb;">
                <span style="font-size:11.5px;color:#9ca3af;">{{ __('Mosha') }}</span>
                <span style="font-size:11.5px;font-weight:500;color:#111827;">{{ $player->date_of_birth->age }} {{ __('vjeç') }}</span>
            </div>
            @endif
            @if($player->nationality)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:4px 0;border-bottom:1px solid #f9fafb;">
                <span style="font-size:11.5px;color:#9ca3af;">{{ __('Kombësia') }}</span>
                <span style="font-size:11.5px;font-weight:500;color:#111827;">{{ $player->nationality }}</span>
            </div>
            @endif
            <div style="display:flex;justify-content:space-between;align-items:center;padding:4px 0;border-bottom:1px solid #f9fafb;">
                <span style="font-size:11.5px;color:#9ca3af;">{{ __('Email') }}</span>
                <span style="font-size:11.5px;font-weight:500;color:#111827;">{{ $player->user->email }}</span>
            </div>
            @if($player->ffk_license)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:4px 0;border-bottom:1px solid #f9fafb;">
                <span style="font-size:11.5px;color:#9ca3af;">{{ __('Licenca FFK') }}</span>
                <span style="font-size:11.5px;font-weight:500;color:#111827;">{{ $player->ffk_license }}</span>
            </div>
            @endif
            @if($player->contract_start)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:4px 0;border-bottom:1px solid #f9fafb;">
                <span style="font-size:11.5px;color:#9ca3af;">{{ __('Kontrata nga') }}</span>
                <span style="font-size:11.5px;font-weight:500;color:#111827;">{{ $player->contract_start->format('d M Y') }}</span>
            </div>
            @endif
            @if($player->contract_end)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:4px 0;">
                <span style="font-size:11.5px;color:#9ca3af;">{{ __('Kontrata deri') }}</span>
                <span style="font-size:11.5px;font-weight:500;color:{{ $player->contract_end->isPast() ? '#dc2626' : '#111827' }};">
                    {{ $player->contract_end->format('d M Y') }}
                </span>
            </div>
            @endif
        </div>

    </div>{{-- /LEFT --}}

    {{-- ══ RIGHT COLUMN ══ --}}
    <div style="display:flex;flex-direction:column;gap:14px;">

        {{-- ── Financial summary (admin-exclusive) ── --}}
        <div style="background:#fff;border-radius:14px;padding:18px 20px;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;">
            <div style="margin-bottom:14px;">
                <h3 style="font-size:14px;font-weight:700;color:#111827;">{{ __('Gjendja Financiare') }}</h3>
            </div>
            <div class="fee-grid" style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:14px;">
                <div class="fee-box">
                    <div class="fl" style="color:#065f46;">{{ __('Paguar') }}</div>
                    <div class="fv" style="color:#1a9e5c;">{{ $feeSummary['paid'] }}</div>
                </div>
                <div class="fee-box">
                    <div class="fl" style="color:#92400e;">{{ __('Pa paguar') }}</div>
                    <div class="fv" style="color:#d97706;">{{ $feeSummary['unpaid'] }}</div>
                </div>
                <div class="fee-box">
                    <div class="fl" style="color:#b45309;">{{ __('Me vonesë') }}</div>
                    <div class="fv" style="color:#f59e0b;">{{ $feeSummary['delayed'] }}</div>
                </div>
                <div class="fee-box">
                    <div class="fl" style="color:#991b1b;">{{ __('Kritike') }}</div>
                    <div class="fv" style="color:#dc2626;">{{ $feeSummary['critical'] }}</div>
                </div>
            </div>
            <div style="background:#f9fafb;border-radius:8px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:12px;color:#6b7280;">{{ __('Totali i paguar') }}</span>
                <span style="font-size:17px;font-weight:700;color:#1a9e5c;">€{{ number_format($feeSummary['total_paid'], 2) }}</span>
            </div>
        </div>

        {{-- ── Latest ratings ── --}}
        <div style="background:#fff;border-radius:14px;padding:18px 20px;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <h3 style="font-size:14px;font-weight:700;color:#111827;">{{ __('Vlerësimet e fundit') }}</h3>
                @if($lastRating)
                <span style="font-size:28px;font-weight:800;color:#1a9e5c;line-height:1;">{{ number_format($lastRating->average, 1) }}</span>
                @endif
            </div>

            @if($lastRating)
            @php
                $criteria = [
                    'technique'   => __('Teknika'),
                    'physical'    => __('Fiziku'),
                    'tactics'     => __('Taktika'),
                    'consistency' => __('Qëndrueshmëria'),
                    'teamwork'    => __('Puna ekipore'),
                ];
            @endphp
            <div style="display:flex;flex-direction:column;gap:14px;">
                @foreach($criteria as $key => $label)
                @php $val = $lastRating->$key; @endphp
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                        <span style="font-size:12.5px;color:#111827;">{{ $label }}</span>
                        <span style="font-size:12.5px;font-weight:700;color:#1a9e5c;">{{ number_format($val, 1) }}</span>
                    </div>
                    <div class="pbar"><div class="pfill" style="width:{{ ($val / 10) * 100 }}%;"></div></div>
                </div>
                @endforeach
            </div>
            <div style="margin-top:14px;padding-top:12px;border-top:1px solid #f3f4f6;font-size:11px;color:#9ca3af;">
                {{ $player->ratings->count() }} {{ __('vlerësime gjithsej') }} · {{ __('I fundit') }}: {{ $lastRating->rated_at->format('d M Y') }}
            </div>
            @else
            <div style="text-align:center;padding:24px 0;color:#9ca3af;">
                <div style="font-size:28px;margin-bottom:8px;">⭐</div>
                <p style="font-size:12.5px;">{{ __('Nuk ka vlerësime akoma.') }}</p>
            </div>
            @endif
        </div>

        {{-- ── Ratings chart ── --}}
        @if($player->ratings->count() >= 2)
        @php $ratingsChart = $player->ratings->sortBy('rated_at')->values(); @endphp
        <div style="background:#fff;border-radius:14px;padding:18px 20px;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <h3 style="font-size:14px;font-weight:700;color:#111827;">{{ __('Progresi i vlerësimeve') }}</h3>
                <span style="font-size:11px;padding:3px 9px;border-radius:20px;background:#ecfdf5;color:#1a9e5c;font-weight:500;">
                    {{ $ratingsChart->count() }} {{ __('vlerësime') }}
                </span>
            </div>
            <canvas id="ratingsChart" height="120"></canvas>
        </div>
        @endif

        {{-- ── Injury history ── --}}
        <div style="background:#fff;border-radius:14px;padding:18px 20px;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;">
            <h3 style="font-size:14px;font-weight:700;color:#111827;margin-bottom:14px;">{{ __('Historiku i Lëndimeve') }}</h3>
            @forelse($player->injuries->sortByDesc('injury_date') as $inj)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f9fafb;">
                <div>
                    <div style="font-size:13px;font-weight:600;color:#111827;">{{ $inj->injury_type }}</div>
                    <div style="font-size:11px;color:#9ca3af;margin-top:2px;">
                        {{ __('Lënduar') }}: {{ $inj->injury_date->format('d M Y') }}
                        @if($inj->expected_return)
                            · {{ __('Kthim i pritshëm') }}: {{ $inj->expected_return->format('d M Y') }}
                        @endif
                    </div>
                </div>
                <span style="font-size:10.5px;font-weight:600;padding:3px 10px;border-radius:20px;white-space:nowrap;
                      background:{{ $inj->status==='recovered' ? '#ecfdf5' : '#fef2f2' }};
                      color:{{ $inj->status==='recovered' ? '#1a9e5c' : '#dc2626' }};">
                    {{ $inj->status === 'recovered' ? __('I shëruar') : ($inj->status === 'injured' ? __('I lënduar') : __('Rehabilitim')) }}
                </span>
            </div>
            @empty
            <p style="font-size:12.5px;color:#9ca3af;text-align:center;padding:16px 0;">{{ __('Nuk ka lëndime të regjistruara.') }}</p>
            @endforelse
        </div>

    </div>{{-- /RIGHT --}}

</div>{{-- /show-grid --}}

@endsection

@if($player->ratings->count() >= 2)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
@php
    $rc          = $player->ratings->sortBy('rated_at')->values();
    $rcLabels    = $rc->map(fn($r) => $r->rated_at->format('M Y'))->toJson();
    $rcAverages  = $rc->map(fn($r) => round((float)$r->average,    1))->toJson();
    $rcTechnique = $rc->map(fn($r) => round((float)$r->technique,  1))->toJson();
    $rcPhysical  = $rc->map(fn($r) => round((float)$r->physical,   1))->toJson();
    $rcTactics   = $rc->map(fn($r) => round((float)$r->tactics,    1))->toJson();
    $rcConsist   = $rc->map(fn($r) => round((float)$r->consistency,1))->toJson();
    $rcTeamwork  = $rc->map(fn($r) => round((float)$r->teamwork,   1))->toJson();
@endphp
new Chart(document.getElementById('ratingsChart'), {
    type: 'line',
    data: {
        labels: {!! $rcLabels !!},
        datasets: [
            { label:'{{ __('Mesatarja') }}',      data:{!! $rcAverages !!},  borderColor:'#1a9e5c', backgroundColor:'rgba(26,158,92,.08)', borderWidth:2.5, pointBackgroundColor:'#1a9e5c', pointRadius:4, pointHoverRadius:6, tension:.35, fill:true },
            { label:'{{ __('Teknika') }}',        data:{!! $rcTechnique !!}, borderColor:'#185fa5', borderWidth:1.5, pointRadius:3, borderDash:[4,3], tension:.35, fill:false },
            { label:'{{ __('Fiziku') }}',         data:{!! $rcPhysical !!},  borderColor:'#d97706', borderWidth:1.5, pointRadius:3, borderDash:[4,3], tension:.35, fill:false },
            { label:'{{ __('Taktika') }}',        data:{!! $rcTactics !!},   borderColor:'#534ab7', borderWidth:1.5, pointRadius:3, borderDash:[4,3], tension:.35, fill:false },
            { label:'{{ __('Qëndrueshmëria') }}', data:{!! $rcConsist !!},   borderColor:'#dc2626', borderWidth:1.5, pointRadius:3, borderDash:[4,3], tension:.35, fill:false },
            { label:'{{ __('Puna ekipore') }}',   data:{!! $rcTeamwork !!},  borderColor:'#9ca3af', borderWidth:1.5, pointRadius:3, borderDash:[4,3], tension:.35, fill:false },
        ]
    },
    options: {
        responsive:true,
        interaction:{ mode:'index', intersect:false },
        plugins:{
            legend:{ position:'bottom', labels:{ font:{size:11}, boxWidth:12, padding:12 } },
            tooltip:{ callbacks:{ label: ctx => ' '+ctx.dataset.label+': '+ctx.parsed.y.toFixed(1) } }
        },
        scales:{
            y:{ min:1, max:10, ticks:{ stepSize:1, font:{size:11} }, grid:{ color:'#f3f4f6' } },
            x:{ ticks:{ font:{size:11} }, grid:{ display:false } }
        }
    }
});
</script>
@endpush
@endif
