@extends('layouts.trainer')
@section('title', __('Tavola Taktike'))
@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>

<div class="flex justify-between items-center mb-5">
    <div>
        <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Tavola Taktike') }}</h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ __('Krijo dhe animo skenat taktike të ekipit') }}</p>
    </div>
    <a href="{{ route('trainer.tactical.create') }}"
       class="px-4 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
        + {{ __('Skenë e re') }}
    </a>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

@if($scenes->isEmpty())
<div class="bg-white rounded-xl p-12 shadow-sm text-center">
    <div class="text-5xl mb-4">🎬</div>
    <p class="font-semibold text-sm" style="color:#1a1a1a">{{ __('Nuk ka skena taktike.') }}</p>
    <p class="text-xs mt-1 mb-5" style="color:#9b9b9b">{{ __('Krijo skenën e parë dhe animo lëvizjet e lojtarëve.') }}</p>
    <a href="{{ route('trainer.tactical.create') }}"
       class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
        + {{ __('Krijo skenën e parë') }}
    </a>
</div>
@else
<div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-2">
    @foreach($scenes as $scene)
    <div class="bg-white rounded-lg shadow-sm flex flex-col" style="border-top:2px solid #1a9e5c;">

        {{-- Thumbnail --}}
        <a href="{{ route('trainer.tactical.edit', $scene) }}"
           style="display:flex;align-items:center;justify-content:center;height:40px;background:#0d1a2a;position:relative;text-decoration:none;">
            @if($scene->thumbnail)
                <img src="{{ $scene->thumbnail }}" alt="" style="width:100%;height:100%;object-fit:cover;">
            @else
                <span style="font-size:17px;opacity:.4;">⚽</span>
            @endif
            @if($scene->is_shared)
                <span style="position:absolute;top:3px;right:3px;background:rgba(26,158,92,.9);color:#fff;font-size:8px;padding:1px 5px;border-radius:20px;font-weight:600;">{{ __('Ndarë') }}</span>
            @endif
        </a>

        {{-- Info --}}
        <div style="padding:6px 8px;flex:1;">
            <div style="font-size:10.5px;font-weight:600;color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $scene->title }}">
                {{ $scene->title }}
            </div>
            <div style="font-size:9px;color:#c0c0c0;margin-top:2px;">{{ $scene->created_at->format('d M Y') }}</div>
        </div>

        {{-- Actions --}}
        <div style="padding:4px 6px;border-top:1px solid #f0f0f0;display:flex;align-items:center;gap:3px;">
            <a href="{{ route('trainer.tactical.show', $scene) }}"
               style="font-size:9px;padding:2px 6px;border-radius:4px;background:#e8f7f0;color:#1a9e5c;font-weight:600;text-decoration:none;">▶</a>
            <a href="{{ route('trainer.tactical.edit', $scene) }}"
               style="font-size:9px;padding:2px 6px;border-radius:4px;background:#e6f0ff;color:#185fa5;font-weight:600;text-decoration:none;">✏</a>
            <form method="POST" action="{{ route('trainer.tactical.share', $scene) }}" class="inline">
                @csrf @method('PATCH')
                <button type="submit"
                        style="font-size:9px;padding:2px 6px;border-radius:4px;border:none;cursor:pointer;font-weight:600;background:{{ $scene->is_shared ? '#fff8e6' : '#f0f0f0' }};color:{{ $scene->is_shared ? '#f5a623' : '#6b6b6b' }};">
                    {{ $scene->is_shared ? __('👁') : __('↗') }}
                </button>
            </form>
            <form method="POST" action="{{ route('trainer.tactical.destroy', $scene) }}" style="margin-left:auto;" class="inline"
                  onsubmit="return confirm('{{ __('Fshi skenën') }} \'{{ $scene->title }}\'? {{ __('Ky veprim është i pakthyeshëm.') }}')">
                @csrf @method('DELETE')
                <button type="submit"
                        style="font-size:9px;padding:2px 5px;border-radius:4px;border:none;cursor:pointer;background:#fff0f0;color:#e24b4a;">🗑</button>
            </form>
        </div>

    </div>
    @endforeach
</div>
@endif

@endsection
