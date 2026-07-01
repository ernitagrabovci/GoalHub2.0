@extends('layouts.trainer')
@section('title', $group->name)
@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>

<div class="flex gap-5" style="height:calc(100vh - 120px)">

    {{-- Sidebar: lista e grupeve --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col flex-shrink-0" style="width:240px;border:1.5px solid #1a9e5c">
        <div class="px-4 py-3 flex items-center justify-between" style="border-bottom:1px solid #f0f0f0">
            <span class="text-sm font-semibold" style="color:#1a1a1a">{{ __('Grupet') }}</span>
            <a href="{{ route('trainer.groups.index') }}"
               class="text-xs px-2 py-1 rounded" style="background:#e8f7f0;color:#1a9e5c">+ {{ __('Grup') }}</a>
        </div>
        <div class="flex-1 overflow-y-auto">
            @foreach($groups as $g)
            <a href="{{ route('trainer.groups.show', $g) }}"
               class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50"
               style="border-bottom:1px solid #f8f8f8;text-decoration:none;background:{{ $g->id === $group->id ? '#f0faf5' : '' }}">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                     style="background:#1a9e5c">
                    {{ strtoupper(substr($g->name, 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-xs font-medium truncate" style="color:{{ $g->id === $group->id ? '#1a9e5c' : '#1a1a1a' }}">{{ $g->name }}</div>
                    <div class="text-xs truncate" style="color:#9b9b9b">{{ $g->members->count() }} {{ __('anëtarë') }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Chat --}}
    <div class="flex-1 bg-white rounded-xl shadow-sm overflow-hidden flex flex-col" style="border:1.5px solid #1a9e5c">

        {{-- Header --}}
        <div class="px-5 py-3 flex items-center justify-between" style="border-bottom:1px solid #f0f0f0">
            <div>
                <h2 class="font-semibold text-sm" style="color:#1a1a1a">{{ $group->name }}</h2>
                <p class="text-xs" style="color:#9b9b9b">
                    {{ $group->team->name }} ·
                    {{ $group->members->pluck('name')->join(', ') }}
                </p>
            </div>
            @if($group->trainer_id === auth()->id())
            <form method="POST" action="{{ route('trainer.groups.destroy', $group) }}"
                  onsubmit="return confirm('{{ __('A je i sigurt që dëshiron ta fshish këtë grup?') }}')">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs px-3 py-1 rounded-lg" style="background:#fff0f0;color:#e24b4a">
                    {{ __('Fshi grupin') }}
                </button>
            </form>
            @endif
        </div>

        {{-- Messages --}}
        <div class="flex-1 overflow-y-auto p-5 space-y-3" id="chat-messages">
            @forelse($messages as $msg)
            @php $isMe = $msg->sender_id === auth()->id(); @endphp
            <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }} gap-2">
                @if(!$isMe)
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                     style="background:#185fa5;margin-top:2px">
                    {{ strtoupper(substr($msg->sender->name, 0, 2)) }}
                </div>
                @endif
                <div>
                    @if(!$isMe)
                    <div class="text-xs mb-1 font-medium" style="color:#9b9b9b">{{ $msg->sender->name }}</div>
                    @endif
                    <div class="px-4 py-2 rounded-2xl text-sm max-w-sm"
                         style="background:{{ $isMe ? '#1a9e5c' : '#f0f0f0' }};color:{{ $isMe ? '#fff' : '#1a1a1a' }}">
                        {{ $msg->body }}
                    </div>
                    <div class="text-xs mt-1 {{ $isMe ? 'text-right' : '' }}" style="color:#c0c0c0">
                        {{ $msg->created_at->format('d M, H:i') }}
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <div class="text-3xl mb-2">👥</div>
                <p class="text-sm" style="color:#9b9b9b">{{ __('Filloni bisedën me grupin.') }}</p>
            </div>
            @endforelse
        </div>

        {{-- Input --}}
        <div class="px-5 py-3" style="border-top:1px solid #f0f0f0">
            <form method="POST" action="{{ route('trainer.groups.message', $group) }}" class="flex gap-3">
                @csrf
                <input type="text" name="body" required placeholder="{{ __('Shkruaj mesazhin...') }}"
                       class="flex-1 px-4 py-2 rounded-full border text-sm focus:outline-none"
                       style="border-color:#e0e0e0">
                <button type="submit" class="px-4 py-2 rounded-full text-white text-sm font-medium" style="background:#1a9e5c">
                    {{ __('Dërgo') }}
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const chatEl = document.getElementById('chat-messages');
    if (chatEl) chatEl.scrollTop = chatEl.scrollHeight;
</script>

@endsection
