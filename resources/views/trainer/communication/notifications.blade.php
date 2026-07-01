@extends('layouts.trainer')
@section('title', __('Njoftimet'))

@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div class="mb-5 flex items-center justify-between">
    <div>
        <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Njoftimet') }}</h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ __('Të gjitha njoftimet e marra') }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    @if($notifications->isEmpty())
    <div class="p-10 text-center">
        <div style="font-size:32px;margin-bottom:10px;">🔔</div>
        <p class="text-sm" style="color:#9b9b9b">{{ __('Nuk ka njoftime.') }}</p>
    </div>
    @else
    <div>
        @foreach($notifications as $n)
        @php
            $srcLabel = ['admin'=>__('Admin'),'trainer'=>__('Trajner'),'platform'=>__('Sistem')][$n->source] ?? $n->source;
            $srcColor = ['admin'=>'#185fa5','trainer'=>'#1a9e5c','platform'=>'#6b6b6b'][$n->source] ?? '#6b6b6b';
        @endphp
        @if($n->link)
        <a href="{{ $n->link }}" style="display:flex;gap:12px;align-items:flex-start;padding:14px 18px;border-bottom:1px solid #f5f5f5;text-decoration:none;transition:background .15s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background=''">
        @else
        <div style="display:flex;gap:12px;align-items:flex-start;padding:14px 18px;border-bottom:1px solid #f5f5f5;">
        @endif
            <span style="width:8px;height:8px;border-radius:50%;flex-shrink:0;margin-top:5px;background:#d0d0d0;"></span>
            <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:500;color:#1a1a1a;line-height:1.4;">{{ $n->title }}@if($n->link)<span style="font-size:11px;color:#1a9e5c;margin-left:6px;">→</span>@endif</div>
                @if($n->body)
                <div style="font-size:12px;color:#6b6b6b;margin-top:3px;line-height:1.5;">{{ $n->body }}</div>
                @endif
                <div style="display:flex;align-items:center;gap:10px;margin-top:6px;">
                    <span style="font-size:10px;color:{{ $srcColor }};background:{{ $srcColor }}18;padding:1px 8px;border-radius:20px;font-weight:500;">{{ $srcLabel }}</span>
                    <span style="font-size:10px;color:#9b9b9b;">{{ $n->created_at?->format('d/m/Y H:i') ?? '—' }}</span>
                </div>
            </div>
        @if($n->link)
        </a>
        @else
        </div>
        @endif
        @endforeach
    </div>
    <div class="p-4">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
