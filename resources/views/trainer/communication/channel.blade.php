@extends('layouts.trainer')
@section('title', __('Kanali i ekipit'))

@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Kanali i ekipit') }}</h1>
        <p class="text-sm mt-1" style="color:#6b6b6b">{{ $team?->name ?? __('Nuk ke ekip të caktuar') }}</p>
    </div>
    <a href="{{ route('trainer.communication.index') }}"
       class="text-sm px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-50">← {{ __('Mesazhet') }}</a>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36;">{{ session('success') }}</div>
@endif

@if(!$team)
<div class="bg-white rounded-xl p-8 text-center text-gray-400" style="border:1.5px solid #1a9e5c">
    {{ __('Nuk ke ekip të caktuar akoma.') }}
</div>
@else
<div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col" style="min-height:420px;border:1.5px solid #1a9e5c;">
    <div class="p-4 border-b flex items-center gap-3" style="background:#f8fffe;">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold"
             style="background:{{ $team->color_hex ?? '#1a9e5c' }};">
            {{ strtoupper(substr($team->name, 0, 2)) }}
        </div>
        <span class="font-semibold text-sm" style="color:#1a1a1a;">{{ $team->name }}</span>
        <span class="text-xs ml-auto" style="color:#9a9a9a;">{{ $posts->count() }} {{ __('mesazhe') }}</span>
    </div>

    <div class="flex-1 p-4 space-y-3 overflow-y-auto" id="channel-body">
        @forelse($posts as $post)
        <div class="flex gap-3 {{ $post->sender_id === auth()->id() ? 'flex-row-reverse' : '' }}">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                 style="background:{{ $post->sender?->role === 'administrator' ? '#1a9e5c' : '#185fa5' }};">
                {{ strtoupper(substr($post->sender?->name ?? '?', 0, 2)) }}
            </div>
            <div class="flex-1 {{ $post->sender_id === auth()->id() ? 'text-right' : '' }}">
                <div class="flex items-center gap-2 mb-1 {{ $post->sender_id === auth()->id() ? 'justify-end' : '' }}">
                    <span class="text-xs font-semibold" style="color:#1a1a1a;">
                        {{ $post->sender_id === auth()->id() ? __('Ti') : ($post->sender?->name ?? __('I panjohur')) }}
                    </span>
                    <span class="text-xs" style="color:#9a9a9a;">{{ $post->created_at->format('d/m H:i') }}</span>
                </div>
                <div class="text-sm rounded-xl px-4 py-2 inline-block max-w-sm"
                     style="background:{{ $post->sender_id === auth()->id() ? '#1a9e5c' : '#f0f0f0' }};
                            color:{{ $post->sender_id === auth()->id() ? '#fff' : '#1a1a1a' }};">
                    {{ $post->body }}
                </div>
            </div>
        </div>
        @empty
        <div class="text-center text-gray-400 text-sm py-12">{{ __('Asnjë mesazh akoma. Fillo bisedën me ekipin.') }}</div>
        @endforelse
    </div>

    <div class="p-4 border-t" style="background:#fafafa;">
        <form method="POST" action="{{ route('trainer.communication.channel.send') }}" class="flex gap-3">
            @csrf
            <input type="text" name="body" required placeholder="{{ __('Shkruaj mesazhin për ekipin...') }}"
                   class="flex-1 rounded-lg border border-gray-200 px-4 py-2 text-sm focus:outline-none focus:border-green-400"
                   style="font-family:inherit;">
            <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-semibold"
                    style="background:#1a9e5c;">{{ __('Dërgo') }}</button>
        </form>
    </div>
</div>
@endif

<script>
    const cb = document.getElementById('channel-body');
    if (cb) cb.scrollTop = cb.scrollHeight;
</script>
@endsection
