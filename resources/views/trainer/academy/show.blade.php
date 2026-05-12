@extends('layouts.trainer')
@section('title', $academy->title)
@section('module-label', 'Akademia')

@section('sidebar-nav')
@include('trainer.academy._sidebar')
@endsection

@section('content')

@php
$levelMap = [
    'beginner'     => ['label' => 'Fillestar', 'color' => '#1a9e5c', 'bg' => '#e8f7f0'],
    'intermediate' => ['label' => 'Mesëm',      'color' => '#185fa5', 'bg' => '#e8f0fb'],
    'advanced'     => ['label' => 'Avancuar',   'color' => '#534ab7', 'bg' => '#eeedfb'],
];
$lv = $levelMap[$academy->level] ?? ['label' => $academy->level, 'color' => '#6b6b6b', 'bg' => '#f5f5f5'];
@endphp

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:44px;height:44px;border-radius:10px;background:{{ $lv['bg'] }};display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
            {{ $academy->file_type === 'mp4' ? '▶' : ($academy->file_type === 'pdf' ? '📄' : '📋') }}
        </div>
        <div>
            <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ $academy->title }}</div>
            <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">
                <span style="font-weight:500;color:{{ $lv['color'] }};">{{ $lv['label'] }}</span>
                @if($academy->category) · {{ $academy->category }} @endif
                · Shtuar nga {{ $academy->trainer->name }}
                · {{ $academy->created_at->format('d/m/Y') }}
            </div>
        </div>
    </div>
    <div style="display:flex;gap:8px;">
        @if($academy->trainer_id === auth()->id())
        <a href="{{ route('trainer.academy.edit', $academy) }}" class="btn">Edito</a>
        @endif
        <a href="{{ route('trainer.academy.index') }}" class="btn-o">← Libraria</a>
    </div>
</div>

@if(session('success'))
<div class="flash-ok" style="margin-bottom:14px;">{{ session('success') }}</div>
@endif

<div style="display:grid;grid-template-columns:1fr 280px;gap:12px;align-items:start;">

    {{-- Content --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        @if($academy->file_path)
        <div class="card" style="overflow:hidden;padding:0;border:1.5px solid #1a9e5c;">
            @if($academy->file_type === 'mp4')
            <video src="{{ asset('storage/'.$academy->file_path) }}" controls
                   style="width:100%;display:block;border-radius:10px;"></video>
            @elseif($academy->file_type === 'gif')
            <img src="{{ asset('storage/'.$academy->file_path) }}" alt="{{ $academy->title }}"
                 style="width:100%;display:block;border-radius:10px;">
            @elseif($academy->file_type === 'pdf')
            <div style="padding:32px 24px;text-align:center;background:#f8f8f8;">
                <div style="font-size:40px;margin-bottom:12px;">📄</div>
                <div style="font-size:13px;font-weight:500;color:#1a1a1a;margin-bottom:12px;">{{ $academy->title }}.pdf</div>
                <a href="{{ asset('storage/'.$academy->file_path) }}" target="_blank"
                   class="btn" style="display:inline-block;">Hap PDF-in</a>
            </div>
            @endif
        </div>
        @endif

        @if($academy->description)
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">Përshkrimi</span></div>
            <div style="padding:14px;font-size:12px;color:#1a1a1a;line-height:1.7;white-space:pre-wrap;">{{ $academy->description }}</div>
        </div>
        @endif

        @if($academy->trainer_id === auth()->id())
        <div class="card" style="border-color:#fde8e8;">
            <div class="card-head" style="border-color:#fde8e8;"><span class="card-title" style="color:#a32d2d;">Veprime të rrezikshme</span></div>
            <div style="padding:12px 14px;">
                <form method="POST" action="{{ route('trainer.academy.destroy', $academy) }}"
                      onsubmit="return confirm('Fshi materialin? Kjo nuk mund të kthehet.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-o"
                            style="font-size:11px;color:#a32d2d;border-color:#e24b4a44;">
                        Fshi materialin
                    </button>
                </form>
            </div>
        </div>
        @endif

    </div>

    {{-- Right panel --}}
    <div style="display:flex;flex-direction:column;gap:12px;">

        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">Detajet</span></div>
            <div style="padding:12px 14px;display:flex;flex-direction:column;gap:0;">
                @php
                    $row = fn($l,$v) => "<div style='display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f5f5f5;'>
                        <span style='font-size:11px;color:#9a9a9a;'>$l</span>
                        <span style='font-size:11px;font-weight:500;color:#1a1a1a;'>$v</span></div>";
                @endphp
                {!! $row('Niveli', $lv['label']) !!}
                {!! $row('Kategoria', $academy->category ?? '—') !!}
                {!! $row('Lloji', $academy->file_type ? strtoupper($academy->file_type) : '—') !!}
                {!! $row('Trajneri', $academy->trainer->name) !!}
                <div style="display:flex;justify-content:space-between;padding:6px 0;">
                    <span style="font-size:11px;color:#9a9a9a;">Shpërndarë</span>
                    <span style="font-size:11px;font-weight:500;color:{{ $academy->is_shared ? '#1a9e5c' : '#9a9a9a' }};">
                        {{ $academy->is_shared ? 'Po' : 'Jo' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="card" style="background:{{ $lv['bg'] }};border-color:{{ $lv['color'] }}22;">
            <div style="padding:14px;text-align:center;">
                <div style="font-size:28px;margin-bottom:4px;">
                    {{ $academy->level === 'beginner' ? '🌱' : ($academy->level === 'intermediate' ? '⚡' : '🔥') }}
                </div>
                <div style="font-size:13px;font-weight:600;color:{{ $lv['color'] }};">{{ $lv['label'] }}</div>
                <div style="font-size:10px;color:{{ $lv['color'] }};opacity:.7;margin-top:2px;">Nivel i materialit</div>
            </div>
        </div>

    </div>
</div>

@endsection
