@extends('layouts.player')

@section('title', __('Biseda me') . ' ' . $contact->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('player.communication.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← {{ __('Kthehu') }}</a>
</div>

<div class="bg-white rounded-xl shadow-sm flex flex-col" style="height: calc(100vh - 200px);border:1.5px solid #1a9e5c;">
    {{-- Header --}}
    <div class="flex items-center gap-4 px-6 py-4 border-b">
        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm"
             style="background:{{ $contact->role === 'administrator' ? '#1a9e5c' : '#185fa5' }};">
            {{ strtoupper(substr($contact->name, 0, 2)) }}
        </div>
        <div>
            <div class="font-semibold text-gray-800">{{ $contact->name }}</div>
            <div class="text-xs text-gray-500">{{ $contact->role === 'administrator' ? __('Administrator') : __('Trajner') }}</div>
        </div>
    </div>

    {{-- Messages --}}
    <div class="flex-1 overflow-y-auto p-6 space-y-3" id="messages">
        @forelse($messages as $msg)
        @php $isMine = $msg->sender_id === auth()->id(); @endphp
        <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
            <div class="max-w-sm px-4 py-2.5 rounded-2xl text-sm leading-relaxed"
                 style="{{ $isMine
                    ? 'background:#f5a623;color:#fff;border-bottom-right-radius:4px;'
                    : 'background:#f3f4f6;color:#1a1a1a;border-bottom-left-radius:4px;' }}">
                {{ $msg->body }}
                <div class="text-xs mt-1 opacity-70">{{ $msg->created_at->format('d.m H:i') }}</div>
            </div>
        </div>
        @empty
            <div class="text-center text-gray-400 py-10">{{ __('Filloni bisedën.') }}</div>
        @endforelse
    </div>

    {{-- Input --}}
    <div class="border-t p-4">
        <form method="POST" action="{{ route('player.communication.send', $contact) }}" class="flex gap-3">
            @csrf
            <input type="text" name="body" placeholder="{{ __('Shkruaj mesazhin...') }}" required
                   class="flex-1 border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none"
                   style="focus:border:#f5a623;">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold"
                    style="background:#f5a623;">
                {{ __('Dërgo') }} ↗
            </button>
        </form>
        @error('body')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<script>
    document.getElementById('messages').scrollTop = document.getElementById('messages').scrollHeight;
</script>
@endsection
