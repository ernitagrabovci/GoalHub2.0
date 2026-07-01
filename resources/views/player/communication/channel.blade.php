@extends('layouts.player')
@section('title', __('Kanali i ekipit'))
@section('content')

@php
$roleColor = fn($role) => match($role) {
    'administrator'     => '#1a9e5c',
    'trainer'           => '#185fa5',
    'assistant_trainer' => '#534ab7',
    'technical_staff'   => '#c97d0a',
    default             => '#f5a623',
};
$roleLabel = fn($role) => match($role) {
    'administrator'     => __('Admin'),
    'trainer'           => __('Trajner'),
    'assistant_trainer' => __('Asistent'),
    'technical_staff'   => __('Staf'),
    default             => __('Lojtar'),
};
@endphp

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Kanali i ekipit') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ $team?->name ?? __('Nuk je i caktuar në asnjë ekip') }}</div>
    </div>
</div>

@if(!$team)
<div class="card" style="padding:48px;text-align:center;color:#9a9a9a;font-size:13px;border:1.5px solid #1a9e5c;">
    {{ __('Nuk je i caktuar në asnjë ekip ende.') }}
</div>
@else
<div style="display:flex;flex-direction:column;gap:10px;height:calc(100vh - 160px);">

    {{-- Header ekipit --}}
    <div class="card" style="padding:12px 16px;display:flex;align-items:center;gap:10px;flex-shrink:0;border:1.5px solid #1a9e5c;">
        <div style="width:36px;height:36px;border-radius:8px;background:{{ $team->color_hex ?? '#1a9e5c' }}22;border:1px solid {{ $team->color_hex ?? '#1a9e5c' }}44;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:{{ $team->color_hex ?? '#1a9e5c' }};">
            {{ strtoupper(substr($team->name, 0, 2)) }}
        </div>
        <div style="flex:1;">
            <div style="font-size:13px;font-weight:600;color:#1a1a1a;">{{ $team->name }}</div>
            <div style="font-size:10px;color:#9a9a9a;">{{ $posts->count() }} {{ __('mesazhe në kanal') }}</div>
        </div>
    </div>

    {{-- Thread --}}
    <div class="card" style="flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:10px;border:1.5px solid #1a9e5c;" id="channel-thread">
        @forelse($posts as $post)
        @php
            $isMe   = $post->sender_id === auth()->id();
            $role   = $post->sender?->role ?? 'player';
            $color  = $roleColor($role);
            $label  = $roleLabel($role);
        @endphp

        @if($isMe)
        {{-- Mesazhi im -- djathtas --}}
        <div style="display:flex;justify-content:flex-end;gap:8px;align-items:flex-end;">
            <div style="max-width:68%;">
                <div style="font-size:10px;color:#9a9a9a;text-align:right;margin-bottom:3px;">
                    {{ $post->created_at->format('d/m H:i') }}
                </div>
                <div style="padding:9px 13px;border-radius:14px 14px 4px 14px;font-size:12px;line-height:1.5;background:#f5a623;color:#fff;">
                    {{ $post->body }}
                </div>
            </div>
            <div style="width:30px;height:30px;border-radius:50%;background:#f5a62322;border:1px solid #f5a62344;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#f5a623;flex-shrink:0;">
                {{ strtoupper(substr($post->sender?->name ?? '?', 0, 2)) }}
            </div>
        </div>
        @else
        {{-- Mesazhi i tjetrit -- majtas --}}
        <div style="display:flex;gap:8px;align-items:flex-end;">
            <div style="width:30px;height:30px;border-radius:50%;background:{{ $color }}22;border:1px solid {{ $color }}44;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:{{ $color }};flex-shrink:0;">
                {{ strtoupper(substr($post->sender?->name ?? '?', 0, 2)) }}
            </div>
            <div style="max-width:68%;">
                <div style="font-size:10px;color:#9a9a9a;margin-bottom:3px;display:flex;align-items:center;gap:5px;">
                    <span style="font-weight:600;color:#1a1a1a;">{{ $post->sender?->name ?? __('I panjohur') }}</span>
                    <span style="background:{{ $color }}22;color:{{ $color }};padding:1px 5px;border-radius:4px;font-size:9px;font-weight:600;">{{ $label }}</span>
                    <span>{{ $post->created_at->format('d/m H:i') }}</span>
                </div>
                <div style="padding:9px 13px;border-radius:14px 14px 14px 4px;font-size:12px;line-height:1.5;background:#f0f0f0;color:#1a1a1a;">
                    {{ $post->body }}
                </div>
            </div>
        </div>
        @endif

        @empty
        <div style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px;color:#9a9a9a;">
            <div style="font-size:28px;">📢</div>
            <div style="font-size:12px;">{{ __('Asnjë mesazh në kanal akoma.') }}</div>
        </div>
        @endforelse
    </div>

    {{-- Forma e dërgimit --}}
    <form method="POST" action="{{ route('player.communication.channel.send') }}"
          class="card" style="padding:10px 14px;display:flex;gap:8px;align-items:center;flex-shrink:0;border:1.5px solid #1a9e5c;">
        @csrf
        <input type="text" name="body" required placeholder="{{ __('Shkruaj në kanal...') }}" class="input" style="flex:1;">
        <button type="submit" class="btn" style="flex-shrink:0;background:#f5a623;border-color:#f5a623;">{{ __('Dërgo') }}</button>
    </form>

</div>
@endif

<script>
var thread = document.getElementById('channel-thread');
if (thread) thread.scrollTop = thread.scrollHeight;
</script>

@endsection
