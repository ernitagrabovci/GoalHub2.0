@extends('layouts.trainer')
@section('title', __('Video Strategjia'))
@section('module-label', __('Akademia'))

@section('sidebar-nav')
@include('trainer.academy._sidebar')
@endsection

@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Video Strategjia') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Analiza video dhe skenarë taktikë') }}</div>
    </div>
    <a href="{{ route('trainer.academy.create') }}" class="btn">+ {{ __('Ngarko video') }}</a>
</div>

{{-- Scenario boards --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px;">
    @foreach([
        [__('Sulmi i shpejtë'), '⚡', '#1a9e5c', __('Kontratakë 4v2 · Formacioni 4-3-3')],
        [__('Presioni i lartë'), '🔥', '#e24b4a', __('Presing zonal · Rikuperim i shpejtë')],
        [__('Mbrojtja me zonë'), '🛡', '#185fa5', __('Bllokim 4-4-2 · Pozicionim statik')],
    ] as [$title, $icon, $col, $desc])
    <div class="card" style="border:1.5px solid #1a9e5c;cursor:pointer;"
         onmouseenter="this.style.transform='translateY(-2px)'" onmouseleave="this.style.transform=''">
        <div style="height:100px;background:{{ $col }}11;display:flex;align-items:center;justify-content:center;font-size:36px;">
            {{ $icon }}
        </div>
        <div style="padding:10px 12px;">
            <div style="font-size:12px;font-weight:600;color:#1a1a1a;margin-bottom:4px;">{{ $title }}</div>
            <div style="font-size:10px;color:#9a9a9a;">{{ $desc }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Video library (mp4 only) --}}
@php
$videos = \App\Models\TrainingLibrary::with('trainer')
    ->where(fn($q) => $q->where('trainer_id', auth()->id())->orWhere('is_shared', true))
    ->where('file_type', 'mp4')
    ->orderByDesc('created_at')
    ->get();
@endphp

<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Videot e ngarkuara') }}</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $videos->count() }} {{ __('video') }}</span>
    </div>

    @if($videos->isEmpty())
    <div style="padding:40px 24px;text-align:center;">
        <div style="font-size:28px;margin-bottom:8px;">🎬</div>
        <div style="font-size:12px;font-weight:500;color:#1a1a1a;margin-bottom:4px;">{{ __('Asnjë video ende') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-bottom:14px;">{{ __('Ngarko videon e parë taktike.') }}</div>
        <a href="{{ route('trainer.academy.create') }}" class="btn" style="display:inline-block;">+ {{ __('Ngarko video') }}</a>
    </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:0;border-top:1px solid #f5f5f5;">
        @foreach($videos as $vid)
        @php
            $lv = match($vid->level) {
                'beginner'     => ['label'=>__('Fillestar'),'color'=>'#1a9e5c','bg'=>'#e8f7f0'],
                'intermediate' => ['label'=>__('Mesëm'),'color'=>'#185fa5','bg'=>'#e8f0fb'],
                'advanced'     => ['label'=>__('Avancuar'),'color'=>'#534ab7','bg'=>'#eeedfb'],
                default        => ['label'=>$vid->level,'color'=>'#6b6b6b','bg'=>'#f5f5f5'],
            };
        @endphp
        <div style="border-bottom:1px solid #f5f5f5;border-right:1px solid #f5f5f5;padding:12px 14px;">
            <div style="height:70px;background:{{ $lv['bg'] }};border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:8px;position:relative;overflow:hidden;">
                ▶
                <a href="{{ route('trainer.academy.show', $vid) }}"
                   style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;
                          background:rgba(0,0,0,.25);opacity:0;transition:opacity .18s;color:#fff;font-size:20px;text-decoration:none;"
                   onmouseenter="this.style.opacity=1" onmouseleave="this.style.opacity=0">▶</a>
            </div>
            <a href="{{ route('trainer.academy.show', $vid) }}"
               style="font-size:12px;font-weight:600;color:#1a1a1a;text-decoration:none;display:block;margin-bottom:4px;line-height:1.3;">
                {{ $vid->title }}
            </a>
            <div style="display:flex;gap:5px;align-items:center;flex-wrap:wrap;">
                <span style="font-size:10px;font-weight:500;background:{{ $lv['bg'] }};color:{{ $lv['color'] }};border-radius:10px;padding:2px 7px;">{{ $lv['label'] }}</span>
                @if($vid->category)
                <span style="font-size:10px;color:#9a9a9a;">{{ $vid->category }}</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@endsection
