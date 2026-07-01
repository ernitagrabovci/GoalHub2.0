@extends('layouts.player')
@section('title', $material->title)
@section('content')

@php
$levelMap = [
    'beginner'     => ['label' => __('Fillestar'), 'color' => '#1a9e5c', 'bg' => '#e8f7f0'],
    'intermediate' => ['label' => __('Mesëm'),      'color' => '#f5a623', 'bg' => '#fff8ee'],
    'advanced'     => ['label' => __('I avancuar'), 'color' => '#e24b4a', 'bg' => '#fdf0f0'],
];
$lv = $levelMap[$material->level] ?? ['label' => $material->level, 'color' => '#6b6b6b', 'bg' => '#f5f5f5'];
@endphp

<a href="javascript:history.back()" class="btn-back" style="margin-bottom:12px;">← {{ __('Kthehu') }}</a>

<div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
    <div style="width:44px;height:44px;border-radius:10px;background:{{ $lv['bg'] }};display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
        {{ $material->file_type === 'mp4' ? '▶' : ($material->file_type === 'pdf' ? '📄' : '🖼️') }}
    </div>
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ $material->title }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">
            <span style="font-weight:500;color:{{ $lv['color'] }};">{{ $lv['label'] }}</span>
            @if($material->category) · {{ $material->category }} @endif
            · {{ $material->created_at->format('d/m/Y') }}
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 260px;gap:12px;align-items:start;">

    {{-- Skedari --}}
    <div style="display:flex;flex-direction:column;gap:12px;">
        @if($material->file_path)
        <div class="card" style="padding:0;border:1.5px solid #1a9e5c;overflow:visible;">
            @if($material->file_type === 'mp4')
            <div id="video-wrap" style="position:relative;background:#000;border-radius:10px;overflow:hidden;">
                <video id="academy-video" src="{{ asset('storage/'.$material->file_path) }}" controls
                       style="width:100%;max-height:420px;display:block;background:#000;"></video>
                <button id="btn-fs" onclick="openFullscreen()"
                        title="Ekran i plotë"
                        style="position:absolute;bottom:12px;right:12px;width:34px;height:34px;border-radius:7px;
                               background:rgba(0,0,0,.55);border:1px solid rgba(255,255,255,.25);
                               color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;
                               justify-content:center;z-index:10;transition:background .15s;"
                        onmouseover="this.style.background='rgba(26,158,92,.75)'"
                        onmouseout="this.style.background='rgba(0,0,0,.55)'">⛶</button>
            </div>
            @elseif($material->file_type === 'gif')
            <div style="background:#f8f8f8;display:flex;align-items:center;justify-content:center;border-radius:10px;padding:12px;position:relative;">
                <img id="academy-gif" src="{{ asset('storage/'.$material->file_path) }}" alt="{{ $material->title }}"
                     style="max-width:100%;max-height:400px;object-fit:contain;display:block;border-radius:8px;cursor:zoom-in;"
                     onclick="openGifFullscreen(this.src)">
                <button onclick="openGifFullscreen('{{ asset('storage/'.$material->file_path) }}')"
                        title="Ekran i plotë"
                        style="position:absolute;bottom:20px;right:20px;width:34px;height:34px;border-radius:7px;
                               background:rgba(0,0,0,.45);border:1px solid rgba(255,255,255,.25);
                               color:#fff;font-size:15px;cursor:pointer;display:flex;align-items:center;
                               justify-content:center;transition:background .15s;"
                        onmouseover="this.style.background='rgba(26,158,92,.75)'"
                        onmouseout="this.style.background='rgba(0,0,0,.45)'">⛶</button>
            </div>
            @elseif($material->file_type === 'pdf')
            <div style="padding:32px 24px;text-align:center;background:#f8f8f8;border-radius:10px;">
                <div style="font-size:40px;margin-bottom:12px;">📄</div>
                <div style="font-size:13px;font-weight:500;color:#1a1a1a;margin-bottom:12px;">{{ $material->title }}.pdf</div>
                <a href="{{ asset('storage/'.$material->file_path) }}" target="_blank"
                   class="btn" style="display:inline-block;">{{ __('Shiko PDF-in') }}</a>
            </div>
            @endif
        </div>
        @endif

        @if($material->description)
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">{{ __('Përshkrimi') }}</span></div>
            <div style="padding:14px;font-size:12px;color:#1a1a1a;line-height:1.7;white-space:pre-wrap;">{{ $material->description }}</div>
        </div>
        @endif
    </div>

    {{-- Detajet --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Detajet') }}</span></div>
        <div style="padding:12px 14px;display:flex;flex-direction:column;gap:0;">
            @php
                $row = fn($l,$v) => "<div style='display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #f5f5f5;'>
                    <span style='font-size:11px;color:#9a9a9a;'>$l</span>
                    <span style='font-size:11px;font-weight:500;color:#1a1a1a;'>$v</span></div>";
            @endphp
            {!! $row(__('Niveli'), $lv['label']) !!}
            {!! $row(__('Kategoria'), $material->category ?? '—') !!}
            {!! $row(__('Lloji'), $material->file_type ? strtoupper($material->file_type) : '—') !!}
            <div style="display:flex;justify-content:space-between;padding:6px 0;">
                <span style="font-size:11px;color:#9a9a9a;">{{ __('Trajneri') }}</span>
                <span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $material->trainer->name }}</span>
            </div>
        </div>
    </div>

</div>

{{-- Lightbox për GIF --}}
<div id="gif-lightbox" onclick="closeGifFullscreen()"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:9999;
            align-items:center;justify-content:center;cursor:zoom-out;">
    <img id="gif-lightbox-img" src="" alt=""
         style="max-width:95vw;max-height:95vh;object-fit:contain;border-radius:8px;
                box-shadow:0 8px 40px rgba(0,0,0,.6);">
    <button onclick="closeGifFullscreen()"
            style="position:fixed;top:16px;right:16px;width:38px;height:38px;border-radius:8px;
                   background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);
                   color:#fff;font-size:18px;cursor:pointer;display:flex;align-items:center;
                   justify-content:center;">✕</button>
</div>

@push('scripts')
<script>
function openFullscreen() {
    const video = document.getElementById('academy-video');
    if (!video) return;
    if (video.requestFullscreen)          video.requestFullscreen();
    else if (video.webkitRequestFullscreen) video.webkitRequestFullscreen();
    else if (video.msRequestFullscreen)   video.msRequestFullscreen();
}

document.addEventListener('fullscreenchange', function () {
    const btn = document.getElementById('btn-fs');
    if (!btn) return;
    btn.textContent = document.fullscreenElement ? '✕' : '⛶';
    btn.title       = document.fullscreenElement ? 'Dil nga ekrani i plotë' : 'Ekran i plotë';
});

function openGifFullscreen(src) {
    const lb = document.getElementById('gif-lightbox');
    document.getElementById('gif-lightbox-img').src = src;
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeGifFullscreen() {
    document.getElementById('gif-lightbox').style.display = 'none';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeGifFullscreen();
});
</script>
@endpush

@endsection
