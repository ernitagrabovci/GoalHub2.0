@extends('layouts.admin')
@section('title', __('Kanalet e ekipit'))
@section('module-label', __('Komunikimet'))

@section('sidebar-nav')
@include('admin.communication._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Kanalet e ekipit') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Komunikimi i brendshëm i secilit ekip') }}</div>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

@php
    $teamColors = ['Ekipi i Parë'=>'#1a9e5c','U21'=>'#185fa5','U17'=>'#ba7517','U15'=>'#993556','U13'=>'#534ab7'];
    function teamColor($name, $hex) {
        foreach (['Ekipi i Parë'=>'#1a9e5c','U21'=>'#185fa5','U17'=>'#ba7517','U15'=>'#993556','U13'=>'#534ab7'] as $k=>$v) {
            if (str_contains($name, $k)) return $v;
        }
        return $hex ?? '#1a9e5c';
    }
@endphp

<div style="display:grid;grid-template-columns:240px 1fr;gap:12px;align-items:start;">

    {{-- Active channels --}}
    <div class="card">
        <div class="card-head"><span class="card-title">{{ __('Kanalet aktive') }}</span></div>
        <div style="padding:8px;">
            @forelse($teams as $team)
            @php
                $col      = teamColor($team->name, $team->color_hex ?? '#1a9e5c');
                $isActive = $activeTeam && $activeTeam->id === $team->id;
            @endphp
            <a href="{{ route('admin.communication.channels', ['team' => $team->id]) }}"
               style="display:flex;align-items:center;gap:10px;padding:8px;border-radius:8px;text-decoration:none;margin-bottom:2px;
                      border:0.5px solid {{ $isActive ? $col.'66' : 'transparent' }};
                      background:{{ $isActive ? $col.'0d' : 'transparent' }};">
                <div style="width:8px;height:8px;border-radius:50%;background:{{ $col }};flex-shrink:0;"></div>
                <div style="flex:1;">
                    <div style="font-size:12px;font-weight:{{ $isActive ? '500' : '400' }};color:{{ $isActive ? '#1a1a1a' : '#6b6b6b' }};">{{ $team->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $team->players_count }} {{ __('lojtarë') }}</div>
                </div>
                @if($isActive)
                <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M3 5h4M5 3l2 2-2 2" stroke="#1a9e5c" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @endif
            </a>
            @empty
            <div style="padding:20px;text-align:center;font-size:12px;color:#9a9a9a;">{{ __('Nuk ka ekipe.') }}</div>
            @endforelse
        </div>
    </div>

    {{-- Channel area --}}
    <div class="card">
        @if($activeTeam)
        @php $col = teamColor($activeTeam->name, $activeTeam->color_hex ?? '#1a9e5c'); @endphp
        <div class="card-head">
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:10px;height:10px;border-radius:50%;background:{{ $col }};"></div>
                <span class="card-title">{{ $activeTeam->name }}</span>
                <span style="font-size:11px;color:#9a9a9a;">· {{ $activeTeam->players->count() }} {{ __('anëtarë') }}</span>
            </div>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                @foreach($activeTeam->players->take(5) as $pl)
                <div style="width:22px;height:22px;border-radius:50%;background:{{ $col }}22;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:500;color:{{ $col }};" title="{{ $pl->user->name }}">
                    {{ strtoupper(substr($pl->user->name,0,2)) }}
                </div>
                @endforeach
                @if($activeTeam->players->count() > 5)
                <div style="width:22px;height:22px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:9px;color:#6b6b6b;">
                    +{{ $activeTeam->players->count() - 5 }}
                </div>
                @endif
            </div>
        </div>
        <div style="padding:14px;min-height:300px;max-height:460px;overflow-y:auto;display:flex;flex-direction:column;gap:6px;" id="channel-area">
            @forelse($posts as $post)
            @php $isMe = $post->sender_id === auth()->id(); @endphp
            <div style="display:flex;{{ $isMe ? 'justify-content:flex-end;' : '' }}">
                <div style="max-width:75%;padding:9px 12px;border-radius:10px;font-size:12px;line-height:1.5;
                    background:{{ $isMe ? $col.'18' : '#f5f5f5' }};
                    color:{{ $isMe ? '#0d5c36' : '#1a1a1a' }};">
                    @if(!$isMe)<div style="font-size:10px;font-weight:500;color:{{ $col }};margin-bottom:2px;">{{ $post->sender->name }}</div>@endif
                    {{ $post->body }}
                    <div style="font-size:9.5px;color:#9a9a9a;margin-top:3px;text-align:right;">{{ $post->created_at->format('d/m H:i') }}</div>
                </div>
            </div>
            @empty
            <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:60px 20px;flex-direction:column;gap:8px;">
                <div style="font-size:12px;color:#9a9a9a;">{{ __('Nuk ka mesazhe në këtë kanal.') }}</div>
                <div style="font-size:11px;color:#b0b0b0;">{{ __('Dërgo mesazhin e parë tek ekipi.') }}</div>
            </div>
            @endforelse
        </div>
        <div style="padding:10px 14px;border-top:1px solid #f5f5f5;">
            <form method="POST" action="{{ route('admin.communication.channel.send', $activeTeam) }}" style="display:flex;gap:8px;">
                @csrf
                <input type="text" name="body" class="input" style="flex:1;" placeholder="{{ __('Shkruaj tek ekipi') }} {{ $activeTeam->name }}..." required>
                <button type="submit" class="btn" style="padding:6px 14px;">{{ __('Dërgo') }}</button>
            </form>
        </div>
        @else
        <div style="display:flex;align-items:center;justify-content:center;min-height:360px;flex-direction:column;gap:10px;">
            <div style="width:48px;height:48px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><circle cx="11" cy="11" r="9" stroke="#9a9a9a" stroke-width="1.5"/><path d="M7 11h8M11 7v8" stroke="#9a9a9a" stroke-width="1.5" stroke-linecap="round"/></svg>
            </div>
            <div style="font-size:13px;color:#6b6b6b;">{{ __('Zgjidh kanalin nga lista') }}</div>
        </div>
        @endif
    </div>

</div>

<script>
var ca = document.getElementById('channel-area');
if (ca) ca.scrollTop = ca.scrollHeight;
</script>

@endsection
