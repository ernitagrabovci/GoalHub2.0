@extends('layouts.parent')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ __('Dashboard') }}</h1>
    <p class="text-gray-500 text-sm">{{ __('Mirë se vini, :name', ['name' => auth()->user()->name]) }}</p>
</div>

{{-- Summary cards --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid #534ab7;">
        <div class="text-2xl font-bold" style="color:#534ab7;">{{ $children->count() }}</div>
        <div class="text-gray-500 text-xs mt-1">{{ __('Fëmijë të regjistruar') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid {{ $stats['overdueFees'] > 0 ? '#e24b4a' : ($stats['unpaidFees'] > 0 ? '#f5a623' : '#1a9e5c') }};">
        <div class="text-2xl font-bold" style="color:{{ $stats['overdueFees'] > 0 ? '#e24b4a' : ($stats['unpaidFees'] > 0 ? '#f5a623' : '#1a9e5c') }};">
            {{ $stats['overdueFees'] > 0 ? $stats['overdueFees'] : $stats['unpaidFees'] }}
        </div>
        <div class="text-gray-500 text-xs mt-1">{{ $stats['overdueFees'] > 0 ? __('Kuota të skaduara') : __('Kuota pa paguar') }}</div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border-left:2px solid {{ $stats['activeInjuries'] > 0 ? '#e24b4a' : '#1a9e5c' }};">
        <div class="text-2xl font-bold" style="color:{{ $stats['activeInjuries'] > 0 ? '#e24b4a' : '#1a9e5c' }};">
            {{ $stats['activeInjuries'] }}
        </div>
        <div class="text-gray-500 text-xs mt-1">{{ __('Lëndimet aktive') }}</div>
    </div>
</div>

@if($children->isEmpty())
    <div class="bg-white rounded-xl p-8 shadow-sm text-center text-gray-400" style="border:1.5px solid #1a9e5c;">
        {{ __('Asnjë fëmijë i regjistruar. Kontaktoni administratorin e klubit.') }}
    </div>
@else
    <h2 class="font-semibold text-gray-700 mb-4">{{ __('Fëmijët tuaj') }}</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($children as $child)
        <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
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
                    $hl = ['active'=>__('Aktiv'),'injured'=>__('I lënduar'),'suspended'=>__('I pezulluar'),'resting'=>__('Duke pushuar')];
                    $hcolor = $hc[$child->health_status] ?? '#6b6b6b';
                    $hlabel = $hl[$child->health_status] ?? $child->health_status;
                @endphp
                <span class="text-xs px-2 py-0.5 rounded-full text-white font-semibold"
                      style="background:{{ $hcolor }};">{{ $hlabel }}</span>
            </div>

            @php
                $childOverdue = $child->fees->where('status', 'overdue')->count();
                $childUnpaid  = $child->fees->where('status', 'unpaid')->count();
            @endphp
            @if($childOverdue > 0)
            <div class="p-3 rounded-lg mb-3" style="background:#fff0f0;border:1px solid #f5c0c0;">
                <div class="text-xs font-semibold" style="color:#e24b4a;">
                    ⚠ {{ __(':count kuotë e skaduar — kontaktoni klubin', ['count' => $childOverdue]) }}
                </div>
            </div>
            @elseif($childUnpaid > 0)
            <div class="p-3 rounded-lg mb-3" style="background:#fff8e6;border:1px solid #f5d88a;">
                <div class="text-xs font-semibold" style="color:#c27a00;">
                    {{ __(':count kuotë pa paguar', ['count' => $childUnpaid]) }}
                </div>
            </div>
            @endif

            @if($child->injuries->count())
            <div class="p-3 rounded-lg mb-3" style="background:#fde8e8;">
                <div class="text-xs font-semibold" style="color:#e24b4a;">
                    🏥 {{ __('Lëndim aktiv: :type', ['type' => $child->injuries->first()->injury_type]) }}
                </div>
            </div>
            @endif

            <a href="{{ route('parent.child.show', $child->id) }}"
               class="block w-full text-center py-2 rounded-lg text-white text-sm font-semibold mt-2"
               style="background:#534ab7;">
                {{ __('Shiko profilin') }}
            </a>
        </div>
        @endforeach
    </div>
@endif
@endsection
