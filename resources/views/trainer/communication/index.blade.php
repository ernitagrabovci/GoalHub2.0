@extends('layouts.trainer')
@section('title', 'Mesazhet')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">Mesazhet</h1>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    {{-- Contacts --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b">
            <h2 class="font-semibold text-sm" style="color:#1a1a1a">Kontaktet</h2>
        </div>
        <div class="divide-y">
            @foreach($contacts as $contact)
            <a href="{{ route('trainer.communication.conversation', $contact) }}"
               class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 {{ isset($user) && $user->id === $contact->id ? 'bg-green-50' : '' }}">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0" style="background:#1a9e5c">
                    {{ strtoupper(substr($contact->name, 0, 2)) }}
                </div>
                <div>
                    <div class="text-sm font-medium" style="color:#1a1a1a">{{ $contact->name }}</div>
                    <div class="text-xs" style="color:#6b6b6b">{{ ucfirst($contact->role) }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Conversation / Send --}}
    <div class="md:col-span-2 flex flex-col gap-4">
        @if(isset($user))
        <div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col" style="max-height:400px">
            <div class="p-4 border-b flex items-center gap-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold" style="background:#1a9e5c">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <span class="font-medium" style="color:#1a1a1a">{{ $user->name }}</span>
            </div>
            <div class="flex-1 overflow-y-auto p-4 space-y-3">
                @forelse($messages as $msg)
                <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-xs px-4 py-2 rounded-2xl text-sm"
                         style="background:{{ $msg->sender_id === auth()->id() ? '#1a9e5c' : '#f0f0f0' }};color:{{ $msg->sender_id === auth()->id() ? '#fff' : '#1a1a1a' }}">
                        {{ $msg->body }}
                        <div class="text-xs mt-1 opacity-70">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
                @empty
                <p class="text-center text-sm" style="color:#6b6b6b">Filloni bisedën...</p>
                @endforelse
            </div>
        </div>
        <form method="POST" action="{{ route('trainer.communication.message') }}" class="bg-white rounded-xl p-4 shadow-sm flex gap-3">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $user->id }}">
            <input type="text" name="body" required placeholder="Shkruaj mesazhin..." class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            <button type="submit" class="px-4 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">Dërgo</button>
        </form>
        @else
        <div class="bg-white rounded-xl p-12 shadow-sm text-center">
            <div class="text-4xl mb-3">💬</div>
            <p class="text-sm" style="color:#6b6b6b">Zgjedh një kontakt për të filluar bisedën.</p>
        </div>
        @endif
    </div>
</div>
@endsection
