@extends('layouts.player')
@section('title', __('Tavola Taktike'))
@section('content')

<div class="flex justify-between items-center mb-5">
    <div>
        <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Tavola Taktike') }}</h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ __('Skena taktike të ndara nga trajneri') }}</p>
    </div>
</div>

@if($scenes->isEmpty())
<div class="bg-white rounded-xl p-12 shadow-sm text-center" style="border:1.5px solid #1a9e5c;">
    <div class="text-5xl mb-4">🎬</div>
    <p class="font-semibold text-sm" style="color:#1a1a1a">{{ __('Nuk ka skena taktike.') }}</p>
    <p class="text-xs mt-1" style="color:#9b9b9b">{{ __('Trajneri nuk ka ndarë asnjë skenë taktike ende.') }}</p>
</div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($scenes as $scene)
    <div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col"
         style="border:1.5px solid #1a9e5c">

        {{-- Thumbnail --}}
        <a href="{{ route('player.tactical.show', $scene) }}" class="block"
           style="height:140px;background:#2d7a3a;overflow:hidden;position:relative">
            @if($scene->thumbnail)
            <img src="{{ $scene->thumbnail }}" alt="" style="width:100%;height:100%;object-fit:cover">
            @else
            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:rgba(255,255,255,.4);font-size:42px">⚽</div>
            @endif
            <span style="position:absolute;top:8px;right:8px;background:rgba(26,158,92,.9);color:#fff;font-size:10px;padding:2px 8px;border-radius:20px;font-weight:600">
                {{ __('Ndarë') }}
            </span>
        </a>

        <div class="p-4 flex-1">
            <h3 class="font-semibold text-sm mb-1" style="color:#1a1a1a">{{ $scene->title }}</h3>
            @if($scene->description)
            <p class="text-xs" style="color:#6b6b6b">{{ $scene->description }}</p>
            @endif
            <p class="text-xs mt-2" style="color:#c0c0c0">{{ $scene->created_at->format('d M Y') }}</p>
        </div>

        <div class="px-4 py-3 flex items-center gap-2" style="background:#f8f8f8;border-top:1px solid #f0f0f0">
            <a href="{{ route('player.tactical.show', $scene) }}"
               class="text-xs px-3 py-1.5 rounded-lg font-medium"
               style="background:#e8f7f0;color:#1a9e5c">▶ {{ __('Shiko') }}</a>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
