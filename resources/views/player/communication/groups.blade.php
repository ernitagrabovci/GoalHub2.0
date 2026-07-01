@extends('layouts.player')
@section('title', __('Grupet'))
@section('content')

<div class="mb-5">
    <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Grupet') }}</h1>
    <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ __('Grupet ku je anëtar') }}</p>
</div>

@if($groups->isEmpty())
<div class="bg-white rounded-xl p-10 shadow-sm text-center" style="border:1.5px solid #1a9e5c;">
    <div class="text-4xl mb-3">👥</div>
    <p class="text-sm font-medium" style="color:#1a1a1a">{{ __('Nuk je anëtar i asnjë grupi.') }}</p>
    <p class="text-xs mt-1" style="color:#9b9b9b">{{ __('Trajneri të shton në grupe kur i krijon.') }}</p>
</div>
@else
<div class="space-y-2">
    @foreach($groups as $g)
    <a href="{{ route('player.groups.show', $g) }}"
       class="bg-white rounded-xl shadow-sm flex items-center gap-4 px-5 py-4 hover:bg-gray-50"
       style="text-decoration:none;border:1.5px solid #1a9e5c;">
        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0"
             style="background:#1a9e5c">
            {{ strtoupper(substr($g->name, 0, 2)) }}
        </div>
        <div class="flex-1 min-w-0">
            <div class="font-semibold text-sm" style="color:#1a1a1a">{{ $g->name }}</div>
            <div class="text-xs mt-0.5" style="color:#9b9b9b">
                {{ $g->team->name }} · {{ $g->members->count() }} {{ __('anëtarë') }}
            </div>
            @if($g->lastMessage)
            <div class="text-xs truncate mt-0.5" style="color:#6b6b6b">{{ $g->lastMessage->body }}</div>
            @endif
        </div>
        @if($g->lastMessage)
        <div class="flex items-center gap-2 flex-shrink-0">
            @php $gUnread = $g->messages()->where('sender_id','!=',auth()->id())->where('is_read',false)->count(); @endphp
            @if($gUnread > 0)
            <span class="w-5 h-5 rounded-full text-xs flex items-center justify-center text-white font-bold" style="background:#e24b4a">{{ $gUnread }}</span>
            @endif
            <span class="text-xs" style="color:#c0c0c0">{{ $g->lastMessage->created_at->diffForHumans() }}</span>
        </div>
        @endif
    </a>
    @endforeach
</div>
@endif

@endsection
