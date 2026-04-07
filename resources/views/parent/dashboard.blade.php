@extends('layouts.parent')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-500 text-sm">Mirë se vini, {{ auth()->user()->name }}</p>
</div>

{{-- Summary cards --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm border-l-4" style="border-color:#534ab7;">
        <div class="text-2xl font-bold" style="color:#534ab7;">{{ $children->count() }}</div>
        <div class="text-gray-500 text-xs mt-1">Fëmijë të regjistruar</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border-l-4" style="border-color:{{ $stats['unpaidFees'] > 0 ? '#e24b4a' : '#1a9e5c' }};">
        <div class="text-2xl font-bold" style="color:{{ $stats['unpaidFees'] > 0 ? '#e24b4a' : '#1a9e5c' }};">
            {{ $stats['unpaidFees'] }}
        </div>
        <div class="text-gray-500 text-xs mt-1">Kuota pa paguar</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border-l-4" style="border-color:{{ $stats['activeInjuries'] > 0 ? '#e24b4a' : '#1a9e5c' }};">
        <div class="text-2xl font-bold" style="color:{{ $stats['activeInjuries'] > 0 ? '#e24b4a' : '#1a9e5c' }};">
            {{ $stats['activeInjuries'] }}
        </div>
        <div class="text-gray-500 text-xs mt-1">Lëndimet aktive</div>
    </div>
</div>

@if($children->isEmpty())
    <div class="bg-white rounded-xl p-8 shadow-sm text-center text-gray-400">
        Asnjë fëmijë i regjistruar. Kontaktoni administratorin e klubit.
    </div>
@else
    <h2 class="font-semibold text-gray-700 mb-4">Fëmijët tuaj</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($children as $child)
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold" style="background:#534ab7;">
                        {{ strtoupper(substr($child->user->name ?? 'F', 0, 2)) }}
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">{{ $child->user->name ?? '—' }}</div>
                        <div class="text-sm text-gray-500">{{ $child->team->name ?? '—' }} • Nr.{{ $child->jersey_number }}</div>
                    </div>
                </div>
                @php
                    $hc = ['active'=>'#1a9e5c','injured'=>'#e24b4a','suspended'=>'#f5a623','resting'=>'#185fa5'];
                    $hl = ['active'=>'Aktiv','injured'=>'I lënduar','suspended'=>'I pezulluar','resting'=>'Duke pushuar'];
                    $hcolor = $hc[$child->health_status] ?? '#6b6b6b';
                    $hlabel = $hl[$child->health_status] ?? $child->health_status;
                @endphp
                <span class="text-xs px-2 py-0.5 rounded-full text-white font-semibold"
                      style="background:{{ $hcolor }};">{{ $hlabel }}</span>
            </div>

            @if($child->fees->count())
            <div class="p-3 rounded-lg mb-3" style="background:#fde8e8;">
                <div class="text-xs font-semibold" style="color:#e24b4a;">
                    ⚠ {{ $child->fees->count() }} kuotë pa paguar
                </div>
            </div>
            @endif

            @if($child->injuries->count())
            <div class="p-3 rounded-lg mb-3" style="background:#fde8e8;">
                <div class="text-xs font-semibold" style="color:#e24b4a;">
                    🏥 Lëndim aktiv: {{ $child->injuries->first()->injury_type }}
                </div>
            </div>
            @endif

            <a href="{{ route('parent.child.show', $child->id) }}"
               class="block w-full text-center py-2 rounded-lg text-white text-sm font-semibold mt-2"
               style="background:#534ab7;">
                Shiko profilin
            </a>
        </div>
        @endforeach
    </div>
@endif
@endsection
