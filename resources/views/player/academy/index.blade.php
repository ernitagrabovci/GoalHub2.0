@extends('layouts.player')
@section('title', __('Akademia'))
@section('content')

<div class="mb-5">
    <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Akademia e Trajnimeve') }}</h1>
    <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ __('Materiale dhe ushtrime të ndara nga trajneri') }}</p>
</div>

@if($materials->isEmpty())
<div class="bg-white rounded-xl p-10 shadow-sm text-center" style="border:1.5px solid #1a9e5c;">
    <div class="text-4xl mb-3">📚</div>
    <p class="text-sm font-medium" style="color:#1a1a1a">{{ __('Nuk ka materiale të disponueshme.') }}</p>
    <p class="text-xs mt-1" style="color:#9b9b9b">{{ __('Trajneri nuk ka ndarë asnjë material ende.') }}</p>
</div>
@else

@php
    $typeIcon  = ['mp4'=>'🎬','gif'=>'🖼️','pdf'=>'📄'];
    $lvlColor  = ['beginner'=>'#1a9e5c','intermediate'=>'#f5a623','advanced'=>'#e24b4a'];
    $lvlLabel  = ['beginner'=>__('Fillestar'),'intermediate'=>__('Mesatar'),'advanced'=>__('I avancuar')];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($materials as $m)
    <div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col"
         style="border:1.5px solid #1a9e5c">
        <div class="p-5 flex-1">
            {{-- Header --}}
            <div class="flex items-start justify-between mb-3">
                <span class="text-2xl">{{ $typeIcon[$m->file_type] ?? '📚' }}</span>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium"
                      style="background:{{ ($lvlColor[$m->level] ?? '#6b6b6b') }}18;color:{{ $lvlColor[$m->level] ?? '#6b6b6b' }}">
                    {{ $lvlLabel[$m->level] ?? $m->level }}
                </span>
            </div>

            {{-- Titulli --}}
            <h3 class="font-semibold text-sm mb-1" style="color:#1a1a1a">{{ $m->title }}</h3>

            {{-- Kategoria --}}
            @if($m->category)
            <div class="text-xs mb-2" style="color:#9b9b9b">{{ $m->category }}</div>
            @endif

            {{-- Përshkrimi --}}
            @if($m->description)
            <p class="text-xs leading-relaxed" style="color:#6b6b6b">
                {{ Str::limit($m->description, 100) }}
            </p>
            @endif
        </div>

        {{-- Footer --}}
        <div class="px-5 py-3 flex items-center justify-between" style="background:#f8f8f8;border-top:1px solid #f0f0f0">
            <span class="text-xs" style="color:#9b9b9b">
                {{ $m->created_at->format('d M Y') }}
            </span>
            @if($m->file_path)
            <a href="{{ route('player.academy.show', $m) }}"
               class="text-xs px-3 py-1.5 rounded-lg font-medium text-white"
               style="background:#185fa5">
                {{ __('Shiko') }}
            </a>
            @endif
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">{{ $materials->links() }}</div>
@endif

@endsection
