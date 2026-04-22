@extends('layouts.player')

@section('title', 'Profili Im')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Profili Im</h1>
        <p class="text-gray-500 text-sm">Të dhënat e profilit (vetëm lexim)</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Personal info --}}
    <div class="bg-white rounded-xl shadow-sm p-6 lg:col-span-2">
        <h2 class="font-semibold text-gray-700 mb-4 pb-2 border-b">Të dhënat personale</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Emri</div>
                <div class="font-medium text-gray-800 mt-1">{{ auth()->user()->name }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Email</div>
                <div class="font-medium text-gray-800 mt-1">{{ auth()->user()->email }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Pozicioni</div>
                <div class="font-medium text-gray-800 mt-1">{{ $player->position }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Nr. Fanellës</div>
                <div class="font-medium text-gray-800 mt-1">{{ $player->jersey_number }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Ekipi</div>
                <div class="font-medium text-gray-800 mt-1">{{ $player->team->name ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Datëlindja</div>
                <div class="font-medium text-gray-800 mt-1">{{ $player->date_of_birth?->format('d.m.Y') ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Kombësia</div>
                <div class="font-medium text-gray-800 mt-1">{{ $player->nationality ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Licenca FFK</div>
                <div class="font-medium text-gray-800 mt-1">{{ $player->ffk_license ?? '—' }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Kontrata</div>
                <div class="font-medium text-gray-800 mt-1">
                    {{ $player->contract_start?->format('d.m.Y') ?? '—' }} — {{ $player->contract_end?->format('d.m.Y') ?? '—' }}
                </div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">Statusi shëndetësor</div>
                <div class="mt-1">
                    @php
                        $colors = ['active'=>'#1a9e5c','injured'=>'#e24b4a','suspended'=>'#f5a623','resting'=>'#185fa5'];
                        $labels = ['active'=>'Aktiv','injured'=>'I lënduar','suspended'=>'I pezulluar','resting'=>'Duke pushuar'];
                        $c = $colors[$player->health_status] ?? '#6b6b6b';
                        $l = $labels[$player->health_status] ?? $player->health_status;
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-semibold text-white" style="background:{{ $c }};">{{ $l }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats sidebar --}}
    <div class="space-y-4">

        {{-- Prezenca --}}
        @php
            $praniaColor = $attendanceRate >= 75 ? '#1a9e5c' : ($attendanceRate >= 50 ? '#f5a623' : '#e24b4a');
            $attUnconfirmed = $attendanceTotal - $attendancePresent - $attendanceAbsent;
        @endphp
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex justify-between items-center mb-3">
                <h2 class="font-semibold text-sm" style="color:#1a1a1a">Prezenca</h2>
                <span class="text-xl font-bold" style="color:{{ $praniaColor }}">{{ $attendanceRate }}%</span>
            </div>
            <div style="height:6px;background:#f0f0f0;border-radius:4px;overflow:hidden;margin-bottom:12px;">
                <div style="height:100%;width:{{ $attendanceRate }}%;background:{{ $praniaColor }};border-radius:4px;"></div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <span style="width:8px;height:8px;border-radius:50%;background:#1a9e5c;display:inline-block;flex-shrink:0;"></span>
                        <span class="text-xs" style="color:#6b6b6b">Prezent</span>
                    </div>
                    <span class="text-xs font-bold" style="color:#1a1a1a">{{ $attendancePresent }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <span style="width:8px;height:8px;border-radius:50%;background:#e24b4a;display:inline-block;flex-shrink:0;"></span>
                        <span class="text-xs" style="color:#6b6b6b">Mungues</span>
                    </div>
                    <span class="text-xs font-bold" style="color:#1a1a1a">{{ $attendanceAbsent }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <span style="width:8px;height:8px;border-radius:50%;background:#d0d0d0;display:inline-block;flex-shrink:0;"></span>
                        <span class="text-xs" style="color:#6b6b6b">Pa status</span>
                    </div>
                    <span class="text-xs font-bold" style="color:#1a1a1a">{{ $attUnconfirmed }}</span>
                </div>
                <div class="flex justify-between items-center pt-2" style="border-top:1px solid #f0f0f0;">
                    <span class="text-xs" style="color:#9b9b9b">Total stërvitje</span>
                    <span class="text-xs font-semibold" style="color:#1a1a1a">{{ $attendanceTotal }}</span>
                </div>
            </div>
        </div>

        {{-- Statistikat e ndeshjeve --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="font-semibold text-sm mb-3" style="color:#1a1a1a">Statistikat</h2>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span style="color:#6b6b6b">Ndeshje</span>
                    <span class="font-semibold" style="color:#1a1a1a">{{ $totalMatches }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span style="color:#6b6b6b">Gola</span>
                    <span class="font-semibold" style="color:#f5a623;">{{ $totalGoals }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span style="color:#6b6b6b">Asiste</span>
                    <span class="font-semibold" style="color:#185fa5;">{{ $totalAssists }}</span>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- Ratings --}}
@if($player->ratings->count())
<div class="mt-6 bg-white rounded-xl shadow-sm p-6">
    <h2 class="font-semibold text-gray-700 mb-4">⭐ Vlerësimet e mia</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2 text-gray-500 font-medium">Data</th>
                    <th class="text-center py-2 text-gray-500 font-medium">Teknikë</th>
                    <th class="text-center py-2 text-gray-500 font-medium">Fizik</th>
                    <th class="text-center py-2 text-gray-500 font-medium">Taktikë</th>
                    <th class="text-center py-2 text-gray-500 font-medium">Vazhdim.</th>
                    <th class="text-center py-2 text-gray-500 font-medium">Ekip</th>
                    <th class="text-center py-2 text-gray-500 font-medium">Mesatare</th>
                </tr>
            </thead>
            <tbody>
                @foreach($player->ratings as $r)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-2 text-gray-600">{{ $r->rated_at ?? $r->created_at->format('d.m.Y') }}</td>
                    <td class="py-2 text-center">{{ $r->technique }}</td>
                    <td class="py-2 text-center">{{ $r->physical }}</td>
                    <td class="py-2 text-center">{{ $r->tactics }}</td>
                    <td class="py-2 text-center">{{ $r->consistency }}</td>
                    <td class="py-2 text-center">{{ $r->teamwork }}</td>
                    <td class="py-2 text-center font-bold" style="color:#1a9e5c;">{{ number_format($r->average, 1) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Injuries --}}
@if($player->injuries->count())
<div class="mt-6 bg-white rounded-xl shadow-sm p-6">
    <h2 class="font-semibold text-gray-700 mb-4">🏥 Historia mjekësore</h2>
    <div class="space-y-3">
        @foreach($player->injuries as $inj)
        <div class="p-4 rounded-lg border" style="{{ $inj->status === 'active' ? 'border-color:#e24b4a;background:#fde8e8;' : 'border-color:#e5e7eb;' }}">
            <div class="flex justify-between items-start">
                <div>
                    <div class="font-medium text-gray-800">{{ $inj->injury_type }}</div>
                    <div class="text-sm text-gray-500 mt-1">{{ $inj->description }}</div>
                </div>
                <span class="text-xs px-2 py-1 rounded-full font-semibold text-white ml-4"
                      style="background:{{ $inj->status === 'active' ? '#e24b4a' : '#1a9e5c' }};">
                    {{ $inj->status === 'active' ? 'Aktive' : 'Shëruar' }}
                </span>
            </div>
            <div class="text-xs text-gray-400 mt-2">
                {{ $inj->injury_date }} @if($inj->recovery_date) — Shërim: {{ $inj->recovery_date }} @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Fees --}}
@if($player->fees->count())
<div class="mt-6 bg-white rounded-xl shadow-sm p-6">
    <h2 class="font-semibold text-gray-700 mb-4">Kuotat e anëtarësisë</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2 text-gray-500 font-medium">Periudha</th>
                    <th class="text-right py-2 text-gray-500 font-medium">Shuma</th>
                    <th class="text-center py-2 text-gray-500 font-medium">Afati</th>
                    <th class="text-center py-2 text-gray-500 font-medium">Statusi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($player->fees->sortByDesc('month') as $fee)
                @php
                    $isPartial   = $fee->discount > 0 && $fee->discount_note;
                    $periodLabel = $fee->month->format('d/m/Y')
                                 . ($fee->period_end ? ' — ' . $fee->period_end->format('d/m/Y') : '');
                    $statusColor = match($fee->status) {
                        'paid'    => '#1a9e5c',
                        'unpaid'  => '#f5a623',
                        'overdue' => '#e24b4a',
                        default   => '#6b6b6b',
                    };
                    $statusLabel = match($fee->status) {
                        'paid'    => 'Paguar',
                        'unpaid'  => 'Pa paguar',
                        'overdue' => 'Skaduar',
                        default   => $fee->status,
                    };
                @endphp
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-2">
                        <div style="font-size:12px;color:#1a1a1a;">{{ $periodLabel }}</div>
                        @if($isPartial)
                        <div style="font-size:10px;color:#185fa5;margin-top:1px;">Muaj jo i plotë · {{ $fee->discount_note }}</div>
                        @endif
                    </td>
                    <td class="py-2 text-right font-medium" style="color:#1a1a1a;">
                        €{{ number_format($fee->final_amount, 2) }}
                    </td>
                    <td class="py-2 text-center" style="font-size:12px;color:#6b6b6b;">
                        {{ $fee->due_date->format('d/m/Y') }}
                    </td>
                    <td class="py-2 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold text-white"
                              style="background:{{ $statusColor }};">{{ $statusLabel }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
