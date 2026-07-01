@extends('layouts.trainer')
@section('title', __('Dashboard'))
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Dashboard') }}</h1>
    <p class="text-sm" style="color:#6b6b6b">{{ __('Mirë se vini') }}, {{ auth()->user()->name }}</p>
</div>

@if(!$team)
<div class="bg-white rounded-xl p-8 shadow-sm text-center" style="border:1.5px solid #1a9e5c">
    <div class="text-4xl mb-3">🏆</div>
    <p class="font-medium" style="color:#1a1a1a">{{ __('Nuk keni asnjë ekip të caktuar.') }}</p>
    <p class="text-sm mt-1" style="color:#6b6b6b">{{ __('Kontaktoni administratorin për të lidhur me ekipin tuaj.') }}</p>
</div>
@else

{{-- ===== 1.1 KARTAT E STATISTIKAVE ===== --}}
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #1a9e5c">
        <div class="text-3xl font-bold" style="color:#1a9e5c">{{ $stats['players'] }}</div>
        <div class="text-sm mt-1" style="color:#6b6b6b">{{ __('Lojtarë Aktiv') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #e24b4a">
        <div class="text-3xl font-bold" style="color:#e24b4a">{{ $stats['injured'] }}</div>
        <div class="text-sm mt-1" style="color:#6b6b6b">{{ __('Të Lënduar') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #f5a623">
        <div class="text-3xl font-bold" style="color:#f5a623">{{ $stats['trainings_month'] }}</div>
        <div class="text-sm mt-1" style="color:#6b6b6b">{{ __('Stërvitje (muaj)') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #185fa5">
        <div class="text-3xl font-bold" style="color:#185fa5">{{ $stats['matches_upcoming'] }}</div>
        <div class="text-sm mt-1" style="color:#6b6b6b">{{ __('Ndeshje Ardhshme') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #534ab7">
        <div class="text-3xl font-bold" style="color:#534ab7">{{ $stats['attendance_rate'] }}%</div>
        <div class="text-sm mt-1" style="color:#6b6b6b">{{ __('Prani Mesatare') }}</div>
    </div>
</div>

{{-- ===== 1.2 STËRVITJA E SOTME ===== --}}
<div class="bg-white rounded-xl p-6 shadow-sm mb-6" style="border:1.5px solid #1a9e5c">
    <div class="flex justify-between items-center mb-4">
        <h2 class="font-semibold" style="color:#1a1a1a">{{ __('Stërvitja e Sotme') }}</h2>
        @if($todayTraining)
        <a href="{{ route('trainer.trainings.show', $todayTraining) }}" class="text-sm" style="color:#1a9e5c">{{ __('Shiko të gjitha') }} →</a>
        @endif
    </div>

    @if(!$todayTraining)
    <div class="text-center py-6" style="color:#6b6b6b">
        <div class="text-2xl mb-2">📅</div>
        <p class="text-sm">{{ __('Nuk ka stërvitje të planifikuar për sot.') }}</p>
    </div>
    @else
    <div class="flex flex-wrap gap-4 mb-4 p-3 rounded-lg" style="background:#f8f8f8">
        <div><span style="color:#6b6b6b;font-size:12px">{{ __('Ora') }}</span><div class="font-medium text-sm" style="color:#1a1a1a">{{ $todayTraining->scheduled_at->format('H:i') }}</div></div>
        <div><span style="color:#6b6b6b;font-size:12px">{{ __('Lloji') }}</span><div class="font-medium text-sm" style="color:#1a1a1a">{{ ucfirst($todayTraining->type) }}</div></div>
        <div><span style="color:#6b6b6b;font-size:12px">{{ __('Fusha') }}</span><div class="font-medium text-sm" style="color:#1a1a1a">{{ $todayTraining->field ?? '—' }}</div></div>
        <div><span style="color:#6b6b6b;font-size:12px">{{ __('Kohëzgjatja') }}</span><div class="font-medium text-sm" style="color:#1a1a1a">{{ $todayTraining->duration_minutes }} {{ __('min') }}</div></div>
        @php
            $presentCount = $todayAttendances->where('status','present')->count();
            $absentCount  = $todayAttendances->where('status','absent')->count();
            $unconfCount  = $todayAttendances->where('status','unconfirmed')->count();
        @endphp
        <div><span style="color:#6b6b6b;font-size:12px">{{ __('Prezent') }}</span><div class="font-bold text-sm" style="color:#1a9e5c">{{ $presentCount }}</div></div>
        <div><span style="color:#6b6b6b;font-size:12px">{{ __('Mungojnë') }}</span><div class="font-bold text-sm" style="color:#e24b4a">{{ $absentCount }}</div></div>
        <div><span style="color:#6b6b6b;font-size:12px">{{ __('Pakonfirm.') }}</span><div class="font-bold text-sm" style="color:#f5a623">{{ $unconfCount }}</div></div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr style="background:#f8f8f8;border-bottom:1px solid #eee">
                <th class="px-3 py-2 text-left font-medium" style="color:#6b6b6b">{{ __('Lojtari') }}</th>
                <th class="px-3 py-2 text-left font-medium" style="color:#6b6b6b">{{ __('Pozicioni') }}</th>
                <th class="px-3 py-2 text-left font-medium" style="color:#6b6b6b">{{ __('Statusi') }}</th>
                <th class="px-3 py-2 text-left font-medium" style="color:#6b6b6b">{{ __('Veprimi') }}</th>
            </tr></thead>
            <tbody>
            @foreach($todayAttendances as $att)
            @php
                $statusColor = match($att->status) {
                    'present'     => '#1a9e5c',
                    'absent'      => '#e24b4a',
                    default       => '#f5a623',
                };
                $statusLabel = match($att->status) {
                    'present'  => __('Prezent'),
                    'absent'   => __('Mungon'),
                    default    => __('Pakonfirmuar'),
                };
            @endphp
            <tr class="border-b" style="border-color:#f0f0f0">
                <td class="px-3 py-2">
                    <div class="flex items-center gap-2">
                        @php $pos = $att->player->position ?? 'PO'; @endphp
                        @php $posColors = ['PO'=>'#e24b4a','MB'=>'#1a9e5c','ML'=>'#185fa5','SU'=>'#f5a623']; @endphp
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:{{ $posColors[$pos] ?? '#1a9e5c' }}">
                            {{ strtoupper(substr($att->player->user->name ?? '', 0, 2)) }}
                        </div>
                        <span style="color:#1a1a1a">{{ $att->player->user->name ?? '—' }}</span>
                    </div>
                </td>
                <td class="px-3 py-2"><span class="text-xs px-2 py-1 rounded font-bold" style="background:#e8f7f0;color:#1a9e5c">{{ $att->player->position ?? '—' }}</span></td>
                <td class="px-3 py-2"><span class="text-xs font-medium" style="color:{{ $statusColor }}">{{ $statusLabel }}</span></td>
                <td class="px-3 py-2">
                    @if($att->status !== 'present')
                    <form method="POST" action="{{ route('trainer.trainings.attendance', $todayTraining) }}" class="inline">
                        @csrf
                        <input type="hidden" name="attendance[{{ $att->player_id }}][status]" value="present">
                        <button type="submit" class="text-xs px-3 py-1 rounded font-medium mr-1" style="background:#e8f7f0;color:#1a9e5c">{{ __('✓ Prezent') }}</button>
                    </form>
                    @endif
                    @if($att->status !== 'absent')
                    <form method="POST" action="{{ route('trainer.trainings.attendance', $todayTraining) }}" class="inline">
                        @csrf
                        <input type="hidden" name="attendance[{{ $att->player_id }}][status]" value="absent">
                        <button type="submit" class="text-xs px-3 py-1 rounded font-medium" style="background:#fff0f0;color:#e24b4a">{{ __('✗ Mungon') }}</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- ===== 1.1 STËRVITJET DHE NDESHJET E ARDHSHME ===== --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-semibold" style="color:#1a1a1a">{{ __('Stërvitjet e Ardhshme') }}</h2>
            <a href="{{ route('trainer.trainings.index') }}" class="text-sm" style="color:#1a9e5c">{{ __('Shiko të gjitha') }} →</a>
        </div>
        @forelse($upcomingTrainings as $t)
        <div class="flex items-center justify-between py-2 border-b last:border-0" style="border-color:#f0f0f0">
            <div>
                <div class="text-sm font-medium" style="color:#1a1a1a">{{ ucfirst($t->type) }}</div>
                <div class="text-xs" style="color:#6b6b6b">{{ $t->field ?? __('Fushë') }} · {{ $t->duration_minutes }} {{ __('min') }}</div>
            </div>
            <div class="text-sm font-medium" style="color:#1a9e5c">{{ $t->scheduled_at->format('d M, H:i') }}</div>
        </div>
        @empty
        <p class="text-sm" style="color:#6b6b6b">{{ __('Nuk ka stërvitje të planifikuara.') }}</p>
        @endforelse
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-semibold" style="color:#1a1a1a">{{ __('Ndeshjet e Ardhshme') }}</h2>
            <a href="{{ route('trainer.matches.index') }}" class="text-sm" style="color:#1a9e5c">{{ __('Shiko të gjitha') }} →</a>
        </div>
        @forelse($upcomingMatches as $m)
        <div class="flex items-center justify-between py-2 border-b last:border-0" style="border-color:#f0f0f0">
            <div>
                <div class="text-sm font-medium" style="color:#1a1a1a">{{ __('vs') }} {{ $m->opponent }}</div>
                <div class="text-xs" style="color:#6b6b6b">
                    <span class="px-1 py-0.5 rounded text-xs" style="background:{{ $m->venue==='home' ? '#e8f7f0' : '#fff3e0' }};color:{{ $m->venue==='home' ? '#1a9e5c' : '#f5a623' }}">{{ $m->venue === 'home' ? __('Shtëpi') : __('Jashtë') }}</span>
                    · {{ $m->competition }}
                </div>
            </div>
            <div class="text-sm font-medium" style="color:#185fa5">{{ $m->scheduled_at->format('d M, H:i') }}</div>
        </div>
        @empty
        <p class="text-sm" style="color:#6b6b6b">{{ __('Nuk ka ndeshje të planifikuara.') }}</p>
        @endforelse
    </div>
</div>

{{-- ===== 1.3 STATUSI SHËNDETËSOR ===== --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-semibold" style="color:#1a1a1a">{{ __('Lëndimet Aktive') }}</h2>
            <a href="{{ route('trainer.medical.index') }}" class="text-sm" style="color:#1a9e5c">{{ __('Shiko') }} →</a>
        </div>
        @forelse($activeInjuries as $inj)
        <div class="flex items-center justify-between py-2 border-b last:border-0" style="border-color:#f0f0f0">
            <div>
                <div class="text-sm font-medium" style="color:#1a1a1a">{{ $inj->player->user->name }}</div>
                <div class="text-xs" style="color:#6b6b6b">{{ $inj->injury_type }} · {{ $inj->injury_date->format('d M Y') }}</div>
            </div>
            <span class="text-xs px-2 py-1 rounded-full" style="background:#fff0f0;color:#e24b4a">
                {{ $inj->status === 'injured' ? __('I Lënduar') : __('Rehabilitim') }}
            </span>
        </div>
        @empty
        <div class="text-center py-4">
            <p class="text-sm" style="color:#1a9e5c">{{ __('✓ Asnjë lëndim aktiv') }}</p>
        </div>
        @endforelse
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
        <h2 class="font-semibold mb-4" style="color:#1a1a1a">{{ __('Lojtarët Pezulluar') }}</h2>
        @forelse($suspendedPlayers as $sp)
        <div class="flex items-center justify-between py-2 border-b last:border-0" style="border-color:#f0f0f0">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#f5a623">
                    {{ strtoupper(substr($sp->user->name, 0, 2)) }}
                </div>
                <div>
                    <div class="text-sm font-medium" style="color:#1a1a1a">{{ $sp->user->name }}</div>
                    <div class="text-xs" style="color:#6b6b6b">{{ __('Nr.') }}{{ $sp->jersey_number }} · {{ $sp->position }}</div>
                </div>
            </div>
            <span class="text-xs px-2 py-1 rounded-full" style="background:#fff8e0;color:#f5a623">{{ __('Pezulluar') }}</span>
        </div>
        @empty
        <div class="text-center py-4">
            <p class="text-sm" style="color:#1a9e5c">{{ __('✓ Asnjë lojtar i pezulluar') }}</p>
        </div>
        @endforelse
    </div>
</div>

{{-- ===== 1.4 KËRKESAT PËR KONFIRMIM ===== --}}
@if($unconfirmedCount > 0 || $pendingMatchReports->isNotEmpty())
<div class="bg-white rounded-xl p-6 shadow-sm mb-6" style="border:1.5px solid #1a9e5c">
    <h2 class="font-semibold mb-4" style="color:#1a1a1a">{{ __('Kërkesat për Konfirmim') }}</h2>
    <div class="flex flex-col gap-3">
        @if($unconfirmedCount > 0)
        <div class="flex items-center justify-between p-3 rounded-lg" style="background:#fff8e0">
            <div class="flex items-center gap-3">
                <span style="font-size:20px">⚠️</span>
                <div>
                    <div class="text-sm font-medium" style="color:#1a1a1a">{{ $unconfirmedCount }} {{ __('prezencë të pakonfirmuara') }}</div>
                    <div class="text-xs" style="color:#6b6b6b">{{ __('Stërvitjet e 7 ditëve të fundit') }}</div>
                </div>
            </div>
            <a href="{{ route('trainer.trainings.index') }}" class="text-xs px-3 py-1 rounded font-medium" style="background:#f5a623;color:#fff">{{ __('Konfirmo') }}</a>
        </div>
        @endif

        @foreach($pendingMatchReports as $pm)
        <div class="flex items-center justify-between p-3 rounded-lg" style="background:#f0f4ff">
            <div class="flex items-center gap-3">
                <span style="font-size:20px">📋</span>
                <div>
                    <div class="text-sm font-medium" style="color:#1a1a1a">{{ __('Raport i munguar') }} — vs {{ $pm->opponent }}</div>
                    <div class="text-xs" style="color:#6b6b6b">{{ $pm->scheduled_at->format('d M Y') }} · {{ $pm->competition }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ===== 1.6 PAGESAT E SKADUARA ===== --}}
@if($overdueFeePlayers->isNotEmpty())
<div class="bg-white rounded-xl p-6 shadow-sm mb-6" style="border:1.5px solid #1a9e5c;">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold" style="color:#1a1a1a;">{{ __('Pagesat e skaduara') }}</h2>
        <span class="text-xs px-2 py-1 rounded-full font-medium" style="background:#fff0f0;color:#e24b4a;">
            {{ $overdueFeePlayers->count() }} {{ __('lojtar') }}
        </span>
    </div>
    <div class="flex flex-col gap-2">
        @foreach($overdueFeePlayers as $playerId => $fees)
        @php $player = $fees->first()->player; @endphp
        <div class="flex items-center justify-between p-3 rounded-lg" style="background:#fff8f8;">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0" style="background:#e24b4a;">
                    {{ strtoupper(substr($player->user->name, 0, 2)) }}
                </div>
                <div>
                    <div class="text-sm font-medium" style="color:#1a1a1a;">{{ $player->user->name }}</div>
                    <div class="text-xs" style="color:#9a9a9a;">{{ $fees->count() }} {{ __('muaj') }} · €{{ number_format($fees->sum('amount'), 0) }}</div>
                </div>
            </div>
            <span class="text-xs px-2 py-1 rounded-full" style="background:#fff0f0;color:#e24b4a;">{{ __('Skaduar') }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ===== 1.5 NJOFTIME TË FUNDIT ===== --}}
<div class="bg-white rounded-xl p-6 shadow-sm" style="border:1.5px solid #1a9e5c">
    <div class="flex justify-between items-center mb-4">
        <h2 class="font-semibold" style="color:#1a1a1a">{{ __('Njoftime të Fundit') }}</h2>
        <a href="{{ route('trainer.communication.index') }}" class="text-sm" style="color:#1a9e5c">{{ __('Shiko të gjitha') }} →</a>
    </div>
    @forelse($recentNotifications as $notif)
    <div class="flex items-start gap-3 py-3 border-b last:border-0" style="border-color:#f0f0f0;{{ !$notif->is_read ? 'background:#fafff8' : '' }}">
        <div class="w-2 h-2 rounded-full mt-2 flex-shrink-0" style="background:{{ !$notif->is_read ? '#1a9e5c' : '#e0e0e0' }}"></div>
        <div class="flex-1">
            <div class="text-sm font-medium" style="color:#1a1a1a">{{ $notif->title }}</div>
            @if($notif->body)
            <div class="text-xs mt-0.5" style="color:#6b6b6b">{{ Str::limit($notif->body, 80) }}</div>
            @endif
            <div class="text-xs mt-1" style="color:#9b9b9b">{{ $notif->created_at?->diffForHumans() ?? '—' }}</div>
        </div>
        @php
            $sourceColors = ['admin'=>'#185fa5','trainer'=>'#1a9e5c','platform'=>'#534ab7'];
            $sourceLabels = ['admin'=>__('Admin'),'trainer'=>__('Trajner'),'platform'=>__('Sistem')];
        @endphp
        <span class="text-xs px-2 py-0.5 rounded-full flex-shrink-0" style="background:{{ ($sourceColors[$notif->source] ?? '#9b9b9b') }}20;color:{{ $sourceColors[$notif->source] ?? '#9b9b9b' }}">
            {{ $sourceLabels[$notif->source] ?? $notif->source }}
        </span>
    </div>
    @empty
    <p class="text-sm text-center py-4" style="color:#6b6b6b">{{ __('Nuk ka njoftime.') }}</p>
    @endforelse
</div>

@endif
@endsection
