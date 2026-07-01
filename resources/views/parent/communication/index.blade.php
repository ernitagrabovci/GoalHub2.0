@extends('layouts.parent')

@section('title', 'Mesazhet')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ __('Mesazhet') }}</h1>
    <p class="text-gray-500 text-sm">{{ __('Komuniko me trajnerin dhe administratorin') }}</p>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($contacts->isEmpty())
        <div class="p-8 text-center text-gray-400">{{ __('Asnjë kontakt i disponueshëm.') }}</div>
    @else
        @foreach($contacts as $contact)
        <a href="{{ route('parent.communication.show', $contact) }}"
           class="flex items-center gap-4 px-6 py-4 border-b hover:bg-gray-50 transition-colors">
            <div class="w-11 h-11 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0"
                 style="background:{{ $contact->role === 'administrator' ? '#1a9e5c' : '#185fa5' }};">
                {{ strtoupper(substr($contact->name, 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <span class="font-medium text-gray-800">{{ $contact->name }}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full text-white"
                          style="background:{{ $contact->role === 'administrator' ? '#1a9e5c' : '#185fa5' }};">
                        {{ $contact->role === 'administrator' ? __('Admin') : __('Trajner') }}
                    </span>
                </div>
                @if($contact->last_message)
                    <div class="text-sm text-gray-500 truncate mt-0.5">{{ $contact->last_message->body }}</div>
                @else
                    <div class="text-sm text-gray-400 mt-0.5">{{ __('Asnjë mesazh akoma') }}</div>
                @endif
            </div>
            <div class="flex flex-col items-end gap-1 flex-shrink-0">
                @if($contact->last_message)
                    <div class="text-xs text-gray-400">{{ $contact->last_message->created_at->diffForHumans() }}</div>
                @endif
                @if($contact->unread > 0)
                    <span class="w-5 h-5 rounded-full text-xs flex items-center justify-center text-white font-bold"
                          style="background:#e24b4a;">{{ $contact->unread }}</span>
                @endif
            </div>
        </a>
        @endforeach
    @endif
</div>
@endsection
