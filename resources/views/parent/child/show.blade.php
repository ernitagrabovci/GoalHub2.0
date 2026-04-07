@extends('layouts.parent')

@section('title', 'Profili — ' . ($child->user->name ?? ''))

@section('content')
<div class="mb-6">
    <a href="{{ route('parent.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700">← Dashboard</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $child->user->name ?? '—' }}</h1>
    <p class="text-gray-500 text-sm">Profili i fëmijës — vetëm lexim</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Info + tabs --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-semibold text-gray-700 mb-4 pb-2 border-b">Të dhënat personale</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><div class="text-xs text-gray-400 uppercase">Pozicioni</div><div class="font-medium mt-0.5">{{ $child->position }}</div></div>
                <div><div class="text-xs text-gray-400 uppercase">Nr. Fanellës</div><div class="font-medium mt-0.5">{{ $child->jersey_number }}</div></div>
                <div><div class="text-xs text-gray-400 uppercase">Ekipi</div><div class="font-medium mt-0.5">{{ $child->team->name ?? '—' }}</div></div>
                <div><div class="text-xs text-gray-400 uppercase">Datëlindja</div><div class="font-medium mt-0.5">{{ $child->date_of_birth?->format('d.m.Y') ?? '—' }}</div></div>
                <div><div class="text-xs text-gray-400 uppercase">Kombësia</div><div class="font-medium mt-0.5">{{ $child->nationality ?? '—' }}</div></div>
                <div>
                    <div class="text-xs text-gray-400 uppercase">Statusi</div>
                    @php
                        $hc = ['active'=>'#1a9e5c','injured'=>'#e24b4a','suspended'=>'#f5a623','resting'=>'#185fa5'];
                        $hl = ['active'=>'Aktiv','injured'=>'I lënduar','suspended'=>'I pezulluar','resting'=>'Duke pushuar'];
                    @endphp
                    <span class="mt-0.5 inline-block px-2 py-0.5 rounded-full text-xs text-white font-semibold"
                          style="background:{{ $hc[$child->health_status] ?? '#6b6b6b' }};">
                        {{ $hl[$child->health_status] ?? $child->health_status }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Quick nav --}}
        <div class="grid grid-cols-3 gap-3">
            <a href="{{ route('parent.child.attendance', $child->id) }}"
               class="bg-white rounded-xl p-4 shadow-sm text-center hover:shadow-md transition-shadow">
                <div class="text-2xl mb-1">🏃</div>
                <div class="text-sm font-medium text-gray-700">Prezenca</div>
                <div class="text-xs text-gray-400">{{ $attendancePresent }}/{{ $attendanceTotal }}</div>
            </a>
            <a href="{{ route('parent.child.ratings', $child->id) }}"
               class="bg-white rounded-xl p-4 shadow-sm text-center hover:shadow-md transition-shadow">
                <div class="text-2xl mb-1">⭐</div>
                <div class="text-sm font-medium text-gray-700">Vlerësimet</div>
                <div class="text-xs text-gray-400">{{ $child->ratings->count() }} vlerësime</div>
            </a>
            <a href="{{ route('parent.child.fees', $child->id) }}"
               class="bg-white rounded-xl p-4 shadow-sm text-center hover:shadow-md transition-shadow">
                <div class="text-2xl mb-1">💳</div>
                <div class="text-sm font-medium text-gray-700">Kuotat</div>
                <div class="text-xs" style="color:#e24b4a;">{{ $child->fees->where('status','!=','paid')->count() }} pa paguar</div>
            </a>
        </div>

        {{-- Recent ratings --}}
        @if($child->ratings->count())
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-gray-700">Vlerësimet e fundit</h2>
                <a href="{{ route('parent.child.ratings', $child->id) }}" class="text-sm" style="color:#534ab7;">Të gjitha →</a>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2 text-gray-400 font-medium">Data</th>
                        <th class="text-center py-2 text-gray-400 font-medium">Teknikë</th>
                        <th class="text-center py-2 text-gray-400 font-medium">Fizik</th>
                        <th class="text-center py-2 text-gray-400 font-medium">Mesatare</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($child->ratings->take(3) as $r)
                    <tr class="border-b">
                        <td class="py-2 text-gray-600">{{ $r->rated_at ?? $r->created_at->format('d.m.Y') }}</td>
                        <td class="py-2 text-center">{{ $r->technique }}</td>
                        <td class="py-2 text-center">{{ $r->physical }}</td>
                        <td class="py-2 text-center font-bold" style="color:#534ab7;">{{ number_format($r->average, 1) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    {{-- Stats sidebar --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-semibold text-gray-700 mb-4">Statistikat</h2>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Prezenca</span>
                    <span class="font-bold" style="color:#1a9e5c;">{{ $attendanceRate }}%</span>
                </div>
                <div class="w-full rounded-full h-2" style="background:#e8f7f0;">
                    <div class="h-2 rounded-full" style="width:{{ $attendanceRate }}%;background:#1a9e5c;"></div>
                </div>
                <div class="pt-2 border-t space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Ndeshje</span><span class="font-semibold">{{ $totalMatches }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Gola</span><span class="font-semibold" style="color:#f5a623;">{{ $totalGoals }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Asiste</span><span class="font-semibold" style="color:#185fa5;">{{ $totalAssists }}</span></div>
                </div>
            </div>
        </div>

        @if($child->injuries->count())
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-semibold text-gray-700 mb-3">🏥 Lëndimet</h2>
            @foreach($child->injuries->take(3) as $inj)
            <div class="text-sm p-3 rounded-lg mb-2 {{ $inj->status !== 'recovered' ? 'bg-red-50 border border-red-200' : 'bg-gray-50' }}">
                <div class="font-medium">{{ $inj->injury_type }}</div>
                <div class="text-xs text-gray-400 mt-0.5">{{ $inj->injury_date }}</div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>
@endsection
