@extends('layouts.player')
@section('title', 'Kanali i ekipit')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Kanali i ekipit</h1>
        <p class="text-gray-500 text-sm mt-1">{{ $team?->name ?? 'Nuk je i caktuar në asnjë ekip' }}</p>
    </div>
    <a href="{{ route('player.communication.index') }}"
       class="text-sm px-4 py-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50">← Mesazhet</a>
</div>

@if(!$team)
<div class="bg-white rounded-xl p-8 text-center text-gray-400">
    Nuk je i caktuar në asnjë ekip ende.
</div>
@else
<div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col" style="min-height:400px;">
    <div class="p-4 border-b flex items-center gap-3" style="background:#f8fffe;">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold"
             style="background:{{ $team->color_hex ?? '#1a9e5c' }};">
            {{ strtoupper(substr($team->name, 0, 2)) }}
        </div>
        <span class="font-semibold text-sm" style="color:#1a1a1a;">{{ $team->name }}</span>
        <span class="text-xs text-gray-400 ml-auto">{{ $posts->count() }} mesazhe</span>
    </div>

    <div class="flex-1 p-4 space-y-3 overflow-y-auto">
        @forelse($posts as $post)
        <div class="flex gap-3">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                 style="background:{{ $post->sender?->role === 'administrator' ? '#1a9e5c' : '#185fa5' }};">
                {{ strtoupper(substr($post->sender?->name ?? '?', 0, 2)) }}
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-semibold" style="color:#1a1a1a;">
                        {{ $post->sender?->name ?? 'I panjohur' }}
                    </span>
                    <span class="text-xs px-1.5 py-0.5 rounded text-white"
                          style="background:{{ $post->sender?->role === 'administrator' ? '#1a9e5c' : '#185fa5' }}; font-size:10px;">
                        {{ $post->sender?->role === 'administrator' ? 'Admin' : 'Trajner' }}
                    </span>
                    <span class="text-xs text-gray-400">{{ $post->created_at->format('d/m H:i') }}</span>
                </div>
                <div class="text-sm text-gray-700 bg-gray-50 rounded-xl px-4 py-2 inline-block">
                    {{ $post->body }}
                </div>
            </div>
        </div>
        @empty
        <div class="text-center text-gray-400 text-sm py-12">Asnjë mesazh në kanal akoma.</div>
        @endforelse
    </div>
</div>
@endif
@endsection
