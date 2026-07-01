@extends('layouts.trainer')
@section('title', __('Stërvitjet'))
@section('content')

<div class="flex justify-between items-center mb-5">
    <div>
        <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Stërvitjet') }}</h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ __('Krijo dhe menaxho ushtrime stërvitore') }}</p>
    </div>
    <a href="{{ route('trainer.drills.create') }}" class="px-4 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">+ {{ __('Stërvitje e re') }}</a>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

@if($drills->isEmpty())
<div class="card" style="text-align:center;padding:32px;">
    <div style="font-size:48px;margin-bottom:12px;">🏋️</div>
    <div style="font-size:14px;font-weight:600;color:#1a1a1a;margin-bottom:6px;">{{ __('Nuk ka stërvitje ende') }}</div>
    <div style="font-size:12px;color:#9b9b9b;margin-bottom:16px;">{{ __('Krijo stërvitjen e parë për të filluar') }}</div>
    <a href="{{ route('trainer.drills.create') }}" class="btn">+ {{ __('Krijo stërvitje') }}</a>
</div>
@else
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px;">
    @foreach($drills as $drill)
    @php
        $catLabels = ['passing'=>__('Pasim'),'shooting'=>__('Goditje'),'dribbling'=>__('Dribling'),'defense'=>__('Mbrojtje'),'fitness'=>__('Fizik'),'possession'=>__('Topmbajtje'),'coordination'=>__('Koordinim'),'other'=>__('Tjetër')];
        $catColors = ['passing'=>'#1a9e5c','shooting'=>'#e24b4a','dribbling'=>'#f5a623','defense'=>'#185fa5','fitness'=>'#534ab7','possession'=>'#0ea5e9','coordination'=>'#e879a0','other'=>'#6b7280'];
    @endphp
    <div style="background:#fff;border-radius:10px;border:1.5px solid #e5e7eb;overflow:hidden;transition:border-color .2s;" onmouseenter="this.style.borderColor='#1a9e5c'" onmouseleave="this.style.borderColor='#e5e7eb'">
        <div style="padding:14px 16px;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:6px;">
                <div style="font-size:14px;font-weight:600;color:#1a1a1a;flex:1;">{{ $drill->title }}</div>
                @if($drill->category)
                <span style="font-size:9px;padding:2px 7px;border-radius:20px;background:{{ ($catColors[$drill->category]??'#6b7280') }}18;color:{{ $catColors[$drill->category]??'#6b7280' }};font-weight:600;white-space:nowrap;">{{ $catLabels[$drill->category] ?? $drill->category }}</span>
                @endif
            </div>
            @if($drill->description)
            <div style="font-size:11px;color:#6b6b6b;margin-bottom:8px;line-height:1.4;">{{ Str::limit($drill->description, 80) }}</div>
            @endif
            <div style="display:flex;gap:10px;font-size:10px;color:#9b9b9b;">
                @if($drill->duration_minutes)<span>⏱ {{ $drill->duration_minutes }} {{ __('min') }}</span>@endif
                @if($drill->repetitions)<span>🔄 ×{{ $drill->repetitions }}</span>@endif
                <span style="margin-left:auto;">{{ $drill->created_at->format('d M Y') }}</span>
            </div>
        </div>
        <div style="border-top:1px solid #f5f5f5;padding:8px 16px;display:flex;gap:6px;justify-content:flex-end;">
            <a href="{{ route('trainer.drills.show', $drill) }}" class="pill pill-g" style="font-size:10px;">{{ __('Hape') }}</a>
            <form method="POST" action="{{ route('trainer.drills.destroy', $drill) }}"
                  onsubmit="return confirm('{{ __('Fshi stërvitjen') }} \'{{ $drill->title }}\'?')" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="pill" style="background:#fff0f0;color:#e24b4a;font-size:10px;border:none;cursor:pointer;">{{ __('Fshi') }}</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
<div style="margin-top:16px;">{{ $drills->links() }}</div>
@endif

@endsection
