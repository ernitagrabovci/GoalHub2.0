@extends('layouts.trainer')
@section('title', __('Profili i Lojtarit'))
@section('content')

@php
    $posColors    = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623'];
    $posColor     = $posColors[$player->position] ?? '#6b6b6b';
    $statusColors = ['active'=>'#1a9e5c','injured'=>'#e24b4a','rehabilitation'=>'#185fa5','suspended'=>'#f5a623'];
    $statusLabels = ['active'=>__('Aktiv'),'injured'=>__('I Lënduar'),'rehabilitation'=>__('Rehabilitim'),'suspended'=>__('Pezulluar')];
    $praniaColor  = $stats['prani'] >= 75 ? '#1a9e5c' : ($stats['prani'] >= 50 ? '#f5a623' : '#e24b4a');
@endphp

<style>
.player-select {
    width: 100%; padding: 9px 36px 9px 12px; border: 1px solid #e5e5e5;
    border-radius: 8px; font-size: 13px; font-weight: 500; color: #1a1a1a;
    background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%236b6b6b' stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' fill='none'/%3E%3C/svg%3E") no-repeat right 12px center;
    outline: none; appearance: none; cursor: pointer;
}
.player-select:focus { border-color: #1a9e5c; box-shadow: 0 0 0 3px #1a9e5c18; }
.scard { background:#fff; border-radius:10px; padding:12px; text-align:center; box-shadow:0 1px 3px rgba(0,0,0,.06); }
.scard .val { font-size:20px; font-weight:700; line-height:1; }
.scard .lbl { font-size:9.5px; color:#9b9b9b; margin-top:4px; letter-spacing:.3px; text-transform:uppercase; }
.prog-bar { height:7px; border-radius:4px; background:#f0f0f0; overflow:hidden; margin-top:5px; }
.prog-fill { height:100%; border-radius:4px; background:#1a9e5c; }
</style>

{{-- Kthehu --}}
<div class="mb-4">
    <a href="{{ route('trainer.team.index') }}" class="btn-back" style="margin-bottom:12px;">{{ __('← Kthehu te lista') }}</a>
</div>

{{-- Dropdown lojtar --}}
<div class="mb-5" style="max-width:320px;">
    <select class="player-select" onchange="window.location.href='/trainer/team/'+this.value">
        @foreach($teamPlayers as $tp)
            <option value="{{ $tp->id }}" {{ $tp->id === $player->id ? 'selected' : '' }}>
                {{ $tp->user->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- Paraqitja -- 2 kolona --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5">

    {{-- KOLONA E MAJTË --}}
    <div class="space-y-4">

        {{-- Karta e lojtarit --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
            {{-- Foto / Avatar --}}
            <div class="relative flex items-end justify-center pt-4 pb-2"
                 style="background: linear-gradient(170deg, {{ $posColor }}30 0%, {{ $posColor }}08 60%, #fff 100%); min-height:170px">
                @if($player->user->avatar)
                    <img src="{{ asset('storage/' . $player->user->avatar) }}"
                         alt="{{ $player->user->name }}"
                         class="w-28 h-28 rounded-full object-cover object-top border-4 border-white shadow-md">
                @else
                {{-- EA FC Career Mode placeholder --}}
                <div class="relative" style="width:140px;height:160px">
                    <img src="{{ asset('images/player-placeholder.jpg') }}"
                         alt="Player"
                         style="width:100%;height:100%;object-fit:cover;object-position:center top;border-radius:8px;filter:drop-shadow(0 4px 12px rgba(0,0,0,0.15))">
                    {{-- Overlay me ngjyrën e pozicionit --}}
                    <div class="absolute inset-0 rounded-lg" style="background:linear-gradient(to bottom, transparent 50%, {{ $posColor }}40 100%)"></div>
                    {{-- Badge pozicioni --}}
                    <div class="absolute top-1 left-1 text-white text-xs font-bold px-2 py-0.5 rounded-full"
                         style="background:{{ $posColor }};font-size:10px;letter-spacing:.5px">
                        {{ $player->position }}
                    </div>
                    {{-- Numri fanellës --}}
                    <div class="absolute bottom-2 right-2 text-white font-black"
                         style="font-size:22px;text-shadow:0 2px 6px rgba(0,0,0,0.5);line-height:1">
                        {{ $player->jersey_number }}
                    </div>
                </div>
                @endif
            </div>

            <div class="px-5 pb-5">
                <div class="text-center mb-4">
                    <div class="font-bold text-base" style="color:#1a1a1a">{{ $player->user->name }}</div>
                    <div class="text-xs mt-0.5" style="color:#9b9b9b">
                        Nr.{{ $player->jersey_number }} · {{ $player->position }} · {{ $player->team->name ?? '' }}
                    </div>
                </div>
            <div class="flex items-center justify-center">
                <span class="text-xs font-medium px-3 py-1 rounded-full"
                      style="background:{{ ($statusColors[$player->health_status] ?? '#9a9a9a') }}18;color:{{ $statusColors[$player->health_status] ?? '#9a9a9a' }}">
                    {{ $statusLabels[$player->health_status] ?? $player->health_status }}
                </span>
            </div>
            </div>{{-- /px-5 pb-5 --}}
        </div>

        {{-- Stat cards --}}
        <div class="grid grid-cols-2 gap-2">
            <div class="scard" style="border-left:2px solid #185fa5">
                <div class="val" style="color:#1a1a1a">{{ $stats['matches'] }}</div>
                <div class="lbl">{{ __('Ndeshjet') }}</div>
            </div>
            <div class="scard" style="border-left:2px solid #1a9e5c">
                <div class="val" style="color:#1a9e5c">{{ $stats['goals'] }}</div>
                <div class="lbl">{{ __('Golat') }}</div>
            </div>
            <div class="scard" style="border-left:2px solid #185fa5">
                <div class="val" style="color:#185fa5">{{ $stats['assists'] }}</div>
                <div class="lbl">{{ __('Asiste') }}</div>
            </div>
            <div class="scard" style="border-left:2px solid {{ $praniaColor }}">
                <div class="val" style="color:{{ $praniaColor }}">{{ $stats['prani'] }}%</div>
                <div class="lbl">{{ __('Prani') }}</div>
            </div>
            <div class="scard" style="border-left:2px solid #f5a623">
                <div class="val" style="color:#f5a623">{{ $stats['yellow_cards'] }}</div>
                <div class="lbl">{{ __('Kartona të verdha') }}</div>
            </div>
            <div class="scard" style="border-left:2px solid #e24b4a">
                <div class="val" style="color:#e24b4a">{{ $stats['red_cards'] }}</div>
                <div class="lbl">{{ __('Kartona të kuq') }}</div>
            </div>
        </div>

        <div class="scard" style="text-align:left;border-left:2px solid #185fa5">
            <div class="lbl">{{ __('Minutat e luajtura') }}</div>
            <div class="val mt-1" style="color:#1a1a1a">{{ number_format($stats['minutes']) }}'</div>
        </div>

        {{-- Blloku i prezencës --}}
        @php
            $attPresent     = $player->attendances->where('status', 'present')->count();
            $attAbsent      = $player->attendances->where('status', 'absent')->count();
            $attUnconfirmed = $player->attendances->where('status', 'unconfirmed')->count();
            $praniaColor2   = $stats['prani'] >= 75 ? '#1a9e5c' : ($stats['prani'] >= 50 ? '#f5a623' : '#e24b4a');
        @endphp
        <div class="bg-white rounded-xl p-4 shadow-sm" style="border:1.5px solid #1a9e5c">
            <div class="flex justify-between items-center mb-3">
                <span class="text-xs font-semibold tracking-wide" style="color:#6b6b6b">{{ __('PREZENCA') }}</span>
                <span class="text-lg font-bold" style="color:{{ $praniaColor2 }}">{{ $stats['prani'] }}%</span>
            </div>
            {{-- Progress bar --}}
            <div style="height:6px;background:#f0f0f0;border-radius:4px;overflow:hidden;margin-bottom:10px;">
                <div style="height:100%;width:{{ $stats['prani'] }}%;background:{{ $praniaColor2 }};border-radius:4px;"></div>
            </div>
            {{-- Detajet --}}
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-1.5">
                        <span style="width:7px;height:7px;border-radius:50%;background:#1a9e5c;display:inline-block;"></span>
                        <span class="text-xs" style="color:#6b6b6b">{{ __('Prezent') }}</span>
                    </div>
                    <span class="text-xs font-semibold" style="color:#1a1a1a">{{ $attPresent }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-1.5">
                        <span style="width:7px;height:7px;border-radius:50%;background:#e24b4a;display:inline-block;"></span>
                        <span class="text-xs" style="color:#6b6b6b">{{ __('Mungues') }}</span>
                    </div>
                    <span class="text-xs font-semibold" style="color:#1a1a1a">{{ $attAbsent }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-1.5">
                        <span style="width:7px;height:7px;border-radius:50%;background:#d0d0d0;display:inline-block;"></span>
                        <span class="text-xs" style="color:#6b6b6b">{{ __('Pa status') }}</span>
                    </div>
                    <span class="text-xs font-semibold" style="color:#1a1a1a">{{ $attUnconfirmed }}</span>
                </div>
                <div class="flex justify-between items-center pt-2" style="border-top:1px solid #f0f0f0;">
                    <span class="text-xs" style="color:#9b9b9b">{{ __('Total stërvitje') }}</span>
                    <span class="text-xs font-semibold" style="color:#1a1a1a">{{ $totalTrainings }}</span>
                </div>
            </div>
        </div>

        {{-- Info shtesë --}}
        <div class="bg-white rounded-xl p-4 shadow-sm text-sm space-y-2" style="border:1.5px solid #1a9e5c">
            @if($player->date_of_birth)
            <div class="flex justify-between">
                <span style="color:#9b9b9b">{{ __('Mosha') }}</span>
                <span class="font-medium" style="color:#1a1a1a">{{ __(':age vjeç', ['age' => $player->date_of_birth->age]) }}</span>
            </div>
            @endif
            @if($player->nationality)
            <div class="flex justify-between">
                <span style="color:#9b9b9b">{{ __('Kombësia') }}</span>
                <span class="font-medium" style="color:#1a1a1a">{{ $player->nationality }}</span>
            </div>
            @endif
            @if($player->ffk_license)
            <div class="flex justify-between">
                <span style="color:#9b9b9b">{{ __('Licenca FFK') }}</span>
                <span class="font-medium" style="color:#1a1a1a">{{ $player->ffk_license }}</span>
            </div>
            @endif
            @if($player->contract_end)
            <div class="flex justify-between">
                <span style="color:#9b9b9b">{{ __('Kontrata deri') }}</span>
                <span class="font-medium" style="color:#1a1a1a">{{ \Carbon\Carbon::parse($player->contract_end)->format('d M Y') }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- KOLONA E DJATHTË --}}
    <div class="md:col-span-2 space-y-4">

        {{-- Vlerësimet e fundit --}}
        <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold" style="color:#1a1a1a">{{ __('Vlerësimet e fundit') }}</h3>
                @if($lastRating)
                <span class="text-3xl font-bold" style="color:#1a9e5c">{{ number_format($lastRating->average, 1) }}</span>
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
            <div class="space-y-4">
                @foreach($criteria as $key => $label)
                @php $val = $lastRating->$key; @endphp
                <div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm" style="color:#1a1a1a">{{ $label }}</span>
                        <span class="text-sm font-bold" style="color:#1a9e5c">{{ number_format($val, 1) }}</span>
                    </div>
                    <div class="prog-bar">
                        <div class="prog-fill" style="width:{{ ($val / 10) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 pt-3 border-t text-xs" style="border-color:#f0f0f0;color:#9b9b9b">
                {{ __(':count vlerësime gjithsej', ['count' => $player->ratings->count()]) }} · {{ __('I fundit:') }} {{ $lastRating->rated_at->format('d M Y') }}
            </div>
            @else
            <div class="text-center py-8" style="color:#9b9b9b">
                <div class="text-3xl mb-2">⭐</div>
                <p class="text-sm">{{ __('Nuk ka vlerësime akoma.') }}</p>
            </div>
            @endif
        </div>

        {{-- Lakorja e vlerësimeve --}}
        @if($player->ratings->count() >= 2)
        @php
            $ratingsChart = $player->ratings->sortBy('rated_at')->values();
        @endphp
        <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold" style="color:#1a1a1a">{{ __('Progresi i vlerësimeve') }}</h3>
                <span class="text-xs px-2 py-1 rounded-full" style="background:#e8f7f0;color:#1a9e5c">
                    {{ __(':count vlerësime', ['count' => $ratingsChart->count()]) }}
                </span>
            </div>
            <canvas id="ratingsChart" height="120"></canvas>
        </div>
        @endif

        {{-- Historiku i lëndimeve --}}
        <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
            <h3 class="font-semibold mb-4" style="color:#1a1a1a">{{ __('Historiku i Lëndimeve') }}</h3>
            @forelse($player->injuries->sortByDesc('injury_date') as $inj)
            <div class="flex items-center justify-between py-2.5 border-b last:border-0 text-sm" style="border-color:#f5f5f5">
                <div>
                    <div class="font-medium" style="color:#1a1a1a">{{ $inj->injury_type }}</div>
                    <div class="text-xs mt-0.5" style="color:#9b9b9b">
                        {{ __('Lënduar:') }} {{ $inj->injury_date->format('d M Y') }}
                        @if($inj->recovered_at)
                            · <span style="color:#1a9e5c">{{ __('Shëruar:') }} {{ $inj->recovered_at->format('d M Y') }}</span>
                        @elseif($inj->expected_return)
                            · {{ __('Kthim i pritshëm:') }} {{ $inj->expected_return->format('d M Y') }}
                        @endif
                    </div>
                </div>
                <span class="text-xs px-2 py-1 rounded-full"
                      style="background:{{ $inj->status==='recovered'?'#e8f7f0':'#fff0f0' }};color:{{ $inj->status==='recovered'?'#1a9e5c':'#e24b4a' }}">
                    {{ $inj->status === 'recovered' ? __('I shëruar') : ($inj->status === 'injured' ? __('I lënduar') : __('Rehabilitim')) }}
                </span>
            </div>
            @empty
            <p class="text-sm text-center py-4" style="color:#9b9b9b">{{ __('Nuk ka lëndime të regjistruara.') }}</p>
            @endforelse
        </div>

    </div>
</div>

@endsection

@if($player->ratings->count() >= 2)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
@php
    $ratingsChart = $player->ratings->sortBy('rated_at')->values();
    $labels   = $ratingsChart->map(fn($r) => $r->rated_at->format('M Y'))->toJson();
    $averages = $ratingsChart->map(fn($r) => round((float)$r->average, 1))->toJson();
    $technique   = $ratingsChart->map(fn($r) => round((float)$r->technique,   1))->toJson();
    $physical    = $ratingsChart->map(fn($r) => round((float)$r->physical,    1))->toJson();
    $tactics     = $ratingsChart->map(fn($r) => round((float)$r->tactics,     1))->toJson();
    $consistency = $ratingsChart->map(fn($r) => round((float)$r->consistency, 1))->toJson();
    $teamwork    = $ratingsChart->map(fn($r) => round((float)$r->teamwork,    1))->toJson();
@endphp

new Chart(document.getElementById('ratingsChart'), {
    type: 'line',
    data: {
        labels: {!! $labels !!},
        datasets: [
            {
                label: '{{ __('Mesatarja') }}',
                data: {!! $averages !!},
                borderColor: '#1a9e5c',
                backgroundColor: 'rgba(26,158,92,0.08)',
                borderWidth: 2.5,
                pointBackgroundColor: '#1a9e5c',
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.35,
                fill: true,
            },
            {
                label: '{{ __('Teknika') }}',
                data: {!! $technique !!},
                borderColor: '#185fa5',
                borderWidth: 1.5,
                pointRadius: 3,
                borderDash: [4,3],
                tension: 0.35,
                fill: false,
            },
            {
                label: '{{ __('Fiziku') }}',
                data: {!! $physical !!},
                borderColor: '#f5a623',
                borderWidth: 1.5,
                pointRadius: 3,
                borderDash: [4,3],
                tension: 0.35,
                fill: false,
            },
            {
                label: '{{ __('Taktika') }}',
                data: {!! $tactics !!},
                borderColor: '#534ab7',
                borderWidth: 1.5,
                pointRadius: 3,
                borderDash: [4,3],
                tension: 0.35,
                fill: false,
            },
            {
                label: '{{ __('Qëndrueshmëria') }}',
                data: {!! $consistency !!},
                borderColor: '#e24b4a',
                borderWidth: 1.5,
                pointRadius: 3,
                borderDash: [4,3],
                tension: 0.35,
                fill: false,
            },
            {
                label: '{{ __('Puna ekipore') }}',
                data: {!! $teamwork !!},
                borderColor: '#9b9b9b',
                borderWidth: 1.5,
                pointRadius: 3,
                borderDash: [4,3],
                tension: 0.35,
                fill: false,
            },
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: {
                position: 'bottom',
                labels: { font: { size: 11 }, boxWidth: 12, padding: 12 }
            },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + ctx.dataset.label + ': ' + ctx.parsed.y.toFixed(1)
                }
            }
        },
        scales: {
            y: {
                min: 1, max: 10,
                ticks: { stepSize: 1, font: { size: 11 } },
                grid: { color: '#f0f0f0' }
            },
            x: {
                ticks: { font: { size: 11 } },
                grid: { display: false }
            }
        }
    }
});
</script>
@endpush
@endif
