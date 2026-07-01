@extends('layouts.player')
@section('title', __('Profili Im'))

@push('styles')
<style>
.scard{background:#fff;border-radius:10px;padding:12px;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,.07);border:1px solid #f3f4f6;}
.scard .sv{font-size:20px;font-weight:700;line-height:1;}
.scard .sl{font-size:9.5px;color:#9ca3af;margin-top:4px;letter-spacing:.3px;text-transform:uppercase;}
.pbar{height:7px;border-radius:4px;background:#f3f4f6;overflow:hidden;margin-top:5px;}
.pfill{height:100%;border-radius:4px;background:#1a9e5c;}
</style>
@endpush

@section('content')

@php
$posColors    = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'];
$posLabels    = ['PO'=>__('Portier'),'MB'=>__('Mbrojtës'),'ML'=>__('Mesfushor'),'SU'=>__('Sulmues')];
$posColor     = $posColors[$player->position] ?? '#6b6b6b';
$statusColors = ['active'=>'#1a9e5c','injured'=>'#e24b4a','rehabilitation'=>'#185fa5','suspended'=>'#d97706'];
$statusLabels = ['active'=>__('Aktiv'),'injured'=>__('I Lënduar'),'rehabilitation'=>__('Rehabilitim'),'suspended'=>__('Pezulluar')];
$praniaColor  = $attendanceRate >= 75 ? '#1a9e5c' : ($attendanceRate >= 50 ? '#d97706' : '#dc2626');
$attUnconfirmed = $attendanceTotal - $attendancePresent - $attendanceAbsent;
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-5">

    {{-- ══ LEFT COLUMN ══ --}}
    <div class="space-y-4">

        {{-- Hero card --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
            <div class="relative flex items-end justify-center pt-5 pb-3"
                 style="background:linear-gradient(170deg,{{ $posColor }}30 0%,{{ $posColor }}08 60%,#fff 100%);min-height:185px;">
                @if($player->user->avatar)
                    <img src="{{ asset('storage/'.$player->user->avatar) }}"
                         alt="{{ $player->user->name }}"
                         class="rounded-full object-cover border-4 border-white shadow-md"
                         style="width:110px;height:110px;object-position:center top;">
                @else
                    <div class="relative" style="width:130px;height:150px;">
                        <img src="{{ asset('images/player-placeholder.jpg') }}"
                             alt="Player"
                             style="width:100%;height:100%;object-fit:cover;object-position:center top;border-radius:10px;filter:drop-shadow(0 4px 12px rgba(0,0,0,.15));">
                        <div class="absolute inset-0 rounded-lg" style="background:linear-gradient(to bottom,transparent 50%,{{ $posColor }}40 100%);"></div>
                        <div class="absolute top-1.5 left-1.5 text-white text-xs font-bold px-2 py-0.5 rounded-full"
                             style="background:{{ $posColor }};font-size:10px;letter-spacing:.4px;">{{ $player->position }}</div>
                        <div class="absolute bottom-2 right-2 text-white font-black"
                             style="font-size:22px;text-shadow:0 2px 6px rgba(0,0,0,.5);line-height:1;">{{ $player->jersey_number }}</div>
                    </div>
                @endif
            </div>
            <div class="px-5 pb-5">
                <div class="text-center mb-4">
                    <div class="font-bold text-base" style="color:#111827;">{{ $player->user->name }}</div>
                    <div class="text-xs mt-0.5" style="color:#9ca3af;">
                        {{ __('Nr.') }}{{ $player->jersey_number ?? '—' }} · {{ $posLabels[$player->position] ?? $player->position }} · {{ $player->team->name ?? '—' }}
                    </div>
                </div>
                <div class="text-center">
                    <span class="inline-flex items-center rounded-full text-xs font-semibold px-3 py-1"
                          style="background:{{ ($statusColors[$player->health_status] ?? '#9ca3af') }}18;color:{{ $statusColors[$player->health_status] ?? '#9ca3af' }};">
                        {{ $statusLabels[$player->health_status] ?? $player->health_status }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Stat cards 2×3 --}}
        <div class="grid grid-cols-2 gap-2">
            <div class="scard"><div class="sv" style="color:#111827;">{{ $totalMatches }}</div><div class="sl">{{ __('Ndeshjet') }}</div></div>
            <div class="scard"><div class="sv" style="color:#1a9e5c;">{{ $totalGoals }}</div><div class="sl">{{ __('Golat') }}</div></div>
            <div class="scard"><div class="sv" style="color:#185fa5;">{{ $totalAssists }}</div><div class="sl">{{ __('Asiste') }}</div></div>
            <div class="scard"><div class="sv" style="color:{{ $praniaColor }};">{{ $attendanceRate }}%</div><div class="sl">{{ __('Prani') }}</div></div>
            <div class="scard"><div class="sv" style="color:#d97706;">{{ $totalYellow }}</div><div class="sl">{{ __('K. Verdha') }}</div></div>
            <div class="scard"><div class="sv" style="color:#dc2626;">{{ $totalRed }}</div><div class="sl">{{ __('K. Kuq') }}</div></div>
        </div>

        {{-- Minutes --}}
        <div class="scard" style="text-align:left;">
            <div class="sl">{{ __('Minutat e luajtura') }}</div>
            <div class="sv mt-1" style="color:#111827;font-size:22px;">{{ number_format($totalMinutes) }}'</div>
        </div>

        {{-- Attendance breakdown --}}
        <div class="bg-white rounded-xl p-4 shadow-sm" style="border:1.5px solid #1a9e5c;">
            <div class="flex justify-between items-center mb-3">
                <span class="text-xs font-semibold tracking-wide uppercase" style="color:#6b7280;">{{ __('Prezenca') }}</span>
                <span class="text-lg font-bold" style="color:{{ $praniaColor }};">{{ $attendanceRate }}%</span>
            </div>
            <div style="height:6px;background:#f3f4f6;border-radius:4px;overflow:hidden;margin-bottom:12px;">
                <div style="height:100%;width:{{ $attendanceRate }}%;background:{{ $praniaColor }};border-radius:4px;"></div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-1.5">
                        <span style="width:7px;height:7px;border-radius:50%;background:#1a9e5c;display:inline-block;"></span>
                        <span class="text-xs" style="color:#6b7280;">{{ __('Prezent') }}</span>
                    </div>
                    <span class="text-xs font-semibold" style="color:#111827;">{{ $attendancePresent }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-1.5">
                        <span style="width:7px;height:7px;border-radius:50%;background:#dc2626;display:inline-block;"></span>
                        <span class="text-xs" style="color:#6b7280;">{{ __('Mungues') }}</span>
                    </div>
                    <span class="text-xs font-semibold" style="color:#111827;">{{ $attendanceAbsent }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-1.5">
                        <span style="width:7px;height:7px;border-radius:50%;background:#d1d5db;display:inline-block;"></span>
                        <span class="text-xs" style="color:#6b7280;">{{ __('Pa status') }}</span>
                    </div>
                    <span class="text-xs font-semibold" style="color:#111827;">{{ $attUnconfirmed }}</span>
                </div>
                <div class="flex justify-between items-center pt-2" style="border-top:1px solid #f3f4f6;">
                    <span class="text-xs" style="color:#9ca3af;">{{ __('Total stërvitje') }}</span>
                    <span class="text-xs font-semibold" style="color:#111827;">{{ $attendanceTotal }}</span>
                </div>
            </div>
        </div>

        {{-- Bio info --}}
        <div class="bg-white rounded-xl p-4 shadow-sm text-sm space-y-1.5" style="border:1.5px solid #1a9e5c;">
            @if($player->date_of_birth)
            <div class="flex justify-between py-1" style="border-bottom:1px solid #f9fafb;">
                <span style="color:#9ca3af;">{{ __('Mosha') }}</span>
                <span class="font-medium" style="color:#111827;">{{ $player->date_of_birth->age }} {{ __('vjeç') }}</span>
            </div>
            @endif
            @if($player->nationality)
            <div class="flex justify-between py-1" style="border-bottom:1px solid #f9fafb;">
                <span style="color:#9ca3af;">{{ __('Kombësia') }}</span>
                <span class="font-medium" style="color:#111827;">{{ $player->nationality }}</span>
            </div>
            @endif
            <div class="flex justify-between py-1" style="border-bottom:1px solid #f9fafb;">
                <span style="color:#9ca3af;">{{ __('Email') }}</span>
                <span class="font-medium" style="color:#111827;">{{ $player->user->email }}</span>
            </div>
            @if($player->ffk_license)
            <div class="flex justify-between py-1" style="border-bottom:1px solid #f9fafb;">
                <span style="color:#9ca3af;">{{ __('Licenca FFK') }}</span>
                <span class="font-medium" style="color:#111827;">{{ $player->ffk_license }}</span>
            </div>
            @endif
            @if($player->contract_end)
            <div class="flex justify-between py-1">
                <span style="color:#9ca3af;">{{ __('Kontrata deri') }}</span>
                <span class="font-medium" style="color:{{ $player->contract_end->isPast() ? '#dc2626' : '#111827' }};">
                    {{ $player->contract_end->format('d M Y') }}
                </span>
            </div>
            @endif
        </div>

    </div>{{-- /LEFT --}}

    {{-- ══ RIGHT COLUMN ══ --}}
    <div class="md:col-span-2 space-y-4">

        {{-- Financial summary --}}
        @php
            $feeGroups = [
                'paid'     => ['label'=>__('Paguar'),              'labelColor'=>'#065f46', 'numColor'=>'#1a9e5c', 'bg'=>'#f0fdf4', 'border'=>'#bbf7d0', 'rowBg'=>'#f0fdf4', 'rowBorder'=>'#bbf7d0', 'rowText'=>'#1a9e5c'],
                'unpaid'   => ['label'=>__('Në afat për pagesë'),  'labelColor'=>'#92400e', 'numColor'=>'#d97706', 'bg'=>'#fffbeb', 'border'=>'#fde68a', 'rowBg'=>'#fffbeb', 'rowBorder'=>'#fde68a', 'rowText'=>'#d97706'],
                'delayed'  => ['label'=>__('Me vonesë'),           'labelColor'=>'#9a3412', 'numColor'=>'#ea580c', 'bg'=>'#fff7ed', 'border'=>'#fed7aa', 'rowBg'=>'#fff7ed', 'rowBorder'=>'#fed7aa', 'rowText'=>'#ea580c'],
                'critical' => ['label'=>__('Kritike'),             'labelColor'=>'#991b1b', 'numColor'=>'#dc2626', 'bg'=>'#fef2f2', 'border'=>'#fecaca', 'rowBg'=>'#fef2f2', 'rowBorder'=>'#fecaca', 'rowText'=>'#dc2626'],
            ];
        @endphp
        <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c;" x-data="{ open: null }">
            <h3 class="font-semibold mb-4" style="color:#111827;">{{ __('Gjendja Financiare') }}</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                @foreach($feeGroups as $status => $cfg)
                @php $count = $feeSummary[$status] ?? 0; @endphp
                <button
                    type="button"
                    @click="{{ $count }} > 0 ? (open === '{{ $status }}' ? open = null : open = '{{ $status }}') : null"
                    class="rounded-xl p-3 text-center w-full transition-all duration-150"
                    style="background:{{ $cfg['bg'] }};border:2px solid {{ $cfg['border'] }};{{ $count > 0 ? 'cursor:pointer;' : 'opacity:0.5;cursor:default;' }}"
                    :style="open === '{{ $status }}' ? 'box-shadow:0 0 0 3px {{ $cfg['border'] }};' : ''"
                >
                    <div class="text-xs font-semibold uppercase tracking-wide mb-1" style="color:{{ $cfg['labelColor'] }};">{{ $cfg['label'] }}</div>
                    <div class="text-2xl font-bold" style="color:{{ $cfg['numColor'] }};">{{ $count }}</div>
                    @if($count > 0)
                    <div class="text-xs mt-1" style="color:{{ $cfg['labelColor'] }};" x-text="open === '{{ $status }}' ? '{{ __('▲ mbyll') }}' : '{{ __('▼ shfaq') }}'"></div>
                    @endif
                </button>
                @endforeach
            </div>

            {{-- Accordion lists --}}
            @foreach($feeGroups as $status => $cfg)
            @php $fees = $player->fees->where('status', $status)->sortByDesc('month'); @endphp
            @if($fees->count())
            <div x-show="open === '{{ $status }}'" x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                 class="mb-3 space-y-2">
                <div class="text-xs font-semibold uppercase tracking-wide mb-2" style="color:#9ca3af;">{{ $cfg['label'] }}</div>
                @foreach($fees as $fee)
                <div class="flex items-center justify-between rounded-lg px-4 py-3"
                     style="background:{{ $cfg['rowBg'] }};border:1px solid {{ $cfg['rowBorder'] }};">
                    <div>
                        <div class="text-sm font-semibold" style="color:#111827;">
                            {{ \Carbon\Carbon::parse($fee->month)->translatedFormat('F Y') }}
                        </div>
                        <div class="text-xs mt-0.5" style="color:#9ca3af;">
                            {{ __('Afati:') }} {{ \Carbon\Carbon::parse($fee->due_date)->format('d M Y') }}
                            @if($fee->paid_at)
                                · {{ __('Paguar:') }} {{ \Carbon\Carbon::parse($fee->paid_at)->format('d M Y') }}
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold" style="color:#111827;">€{{ number_format($fee->final_amount, 2) }}</div>
                        <div class="text-xs font-semibold mt-0.5" style="color:{{ $cfg['rowText'] }};">{{ $cfg['label'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
            @endforeach

        </div>

        {{-- Latest ratings --}}
        <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c;">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold" style="color:#111827;">{{ __('Vlerësimet e fundit') }}</h3>
                @if($lastRating)
                <span class="text-3xl font-bold" style="color:#1a9e5c;">{{ number_format($lastRating->average, 1) }}</span>
                @endif
            </div>
            @if($lastRating)
            @php
                $criteria = ['technique'=>__('Teknika'),'physical'=>__('Fiziku'),'tactics'=>__('Taktika'),'consistency'=>__('Qëndrueshmëria'),'teamwork'=>__('Puna ekipore')];
            @endphp
            <div class="space-y-4">
                @foreach($criteria as $key => $label)
                @php $val = $lastRating->$key; @endphp
                <div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm" style="color:#111827;">{{ $label }}</span>
                        <span class="text-sm font-bold" style="color:#1a9e5c;">{{ number_format($val, 1) }}</span>
                    </div>
                    <div class="pbar"><div class="pfill" style="width:{{ ($val/10)*100 }}%;"></div></div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 pt-3 text-xs" style="border-top:1px solid #f3f4f6;color:#9ca3af;">
                {{ $player->ratings->count() }} {{ __('vlerësime gjithsej') }} · {{ __('I fundit:') }} {{ $lastRating->rated_at->format('d M Y') }}
            </div>
            @else
            <div class="text-center py-8" style="color:#9ca3af;">
                <div class="text-3xl mb-2">⭐</div>
                <p class="text-sm">{{ __('Nuk ka vlerësime akoma.') }}</p>
            </div>
            @endif
        </div>

        {{-- Ratings chart --}}
        @if($player->ratings->count() >= 2)
        @php $ratingsChart = $player->ratings->sortBy('rated_at')->values(); @endphp
        <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c;">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold" style="color:#111827;">{{ __('Progresi i vlerësimeve') }}</h3>
                <span class="text-xs px-2 py-1 rounded-full font-medium" style="background:#ecfdf5;color:#1a9e5c;">
                    {{ $ratingsChart->count() }} {{ __('vlerësime') }}
                </span>
            </div>
            <canvas id="ratingsChart" height="120"></canvas>
        </div>
        @endif

        {{-- Injury history --}}
        <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c;">
            <h3 class="font-semibold mb-4" style="color:#111827;">{{ __('Historiku i Lëndimeve') }}</h3>
            @forelse($player->injuries->sortByDesc('injury_date') as $inj)
            <div class="flex items-center justify-between py-2.5 text-sm" style="border-bottom:1px solid #f9fafb;">
                <div>
                    <div class="font-medium" style="color:#111827;">{{ $inj->injury_type }}</div>
                    <div class="text-xs mt-0.5" style="color:#9ca3af;">
                        {{ __('Lënduar:') }} {{ $inj->injury_date->format('d M Y') }}
                        @if($inj->expected_return)
                            · {{ __('Kthim i pritshëm:') }} {{ $inj->expected_return->format('d M Y') }}
                        @endif
                    </div>
                </div>
                <span class="text-xs font-semibold px-2 py-1 rounded-full ml-3"
                      style="background:{{ $inj->status==='recovered'?'#ecfdf5':'#fef2f2' }};color:{{ $inj->status==='recovered'?'#1a9e5c':'#dc2626' }};">
                    {{ $inj->status==='recovered' ? __('I shëruar') : ($inj->status==='injured' ? __('I lënduar') : __('Rehabilitim')) }}
                </span>
            </div>
            @empty
            <p class="text-sm text-center py-4" style="color:#9ca3af;">{{ __('Nuk ka lëndime të regjistruara.') }}</p>
            @endforelse
        </div>

    </div>{{-- /RIGHT --}}

</div>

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
