@extends('layouts.admin')
@section('title', __('Kompeticionet'))
@section('content')

<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div class="flex justify-between items-center mb-5">
    <div>
        <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Kompeticionet') }}</h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ __('Lista e garave dhe kompeticioneve') }}</p>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-5">

    {{-- Forma e shtimit --}}
    <div class="bg-white rounded-xl p-5 shadow-sm" style="border:1.5px solid #1a9e5c;">
        <h2 class="text-sm font-semibold mb-4" style="color:#1a1a1a">{{ __('Shto Kompeticion të Ri') }}</h2>
        <form method="POST" action="{{ route('admin.competitions.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium mb-1" style="color:#6b6b6b">{{ __('Emri') }} *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="p.sh. Superliga e Kosovës"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none"
                       style="border-color:#e5e5e5">
                @error('name')
                <p class="text-xs mt-1" style="color:#e24b4a">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-xs font-medium mb-1" style="color:#6b6b6b">{{ __('Lloji') }} *</label>
                <select name="type" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none" style="border-color:#e5e5e5">
                    <option value="league" @selected(old('type')=='league')>{{ __('Ligë') }}</option>
                    <option value="cup"    @selected(old('type')=='cup')>{{ __('Kupë') }}</option>
                    <option value="friendly" @selected(old('type')=='friendly')>{{ __('Miqësore') }}</option>
                </select>
            </div>
            <button type="submit" class="w-full py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
                {{ __('+ Shto') }}
            </button>
        </form>
    </div>

    {{-- Lista --}}
    <div class="md:col-span-2 bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
        <div class="px-5 py-3 border-b" style="border-color:#f0f0f0">
            <span class="text-sm font-medium" style="color:#1a1a1a">{{ $competitions->count() }} {{ __('kompeticioneve') }}</span>
        </div>
        @php
            $typeLabels = ['league'=>__('Ligë'),'cup'=>__('Kupë'),'friendly'=>__('Miqësore')];
            $typeColors = ['league'=>'#185fa5','cup'=>'#f5a623','friendly'=>'#1a9e5c'];
        @endphp
        @forelse($competitions as $c)
        <div class="flex items-center justify-between px-5 py-3 border-b last:border-0" style="border-color:#f5f5f5">
            <div class="flex items-center gap-3">
                <span class="text-xs px-2 py-0.5 rounded-full font-medium"
                      style="background:{{ ($typeColors[$c->type] ?? '#6b6b6b') }}18;color:{{ $typeColors[$c->type] ?? '#6b6b6b' }}">
                    {{ $typeLabels[$c->type] ?? $c->type }}
                </span>
                <span class="text-sm font-medium" style="color:{{ $c->is_active ? '#1a1a1a' : '#9b9b9b' }}">
                    {{ $c->name }}
                </span>
                @if(!$c->is_active)
                <span class="text-xs" style="color:#9b9b9b">{{ __('(joaktiv)') }}</span>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('admin.competitions.toggle', $c) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="text-xs px-3 py-1 rounded-lg border"
                            style="border-color:#e5e5e5;color:{{ $c->is_active ? '#f5a623' : '#1a9e5c' }}">
                        {{ $c->is_active ? __('Çaktivo') : __('Aktivo') }}
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.competitions.destroy', $c) }}"
                      onsubmit="return confirm('{{ __('Fshi kompeticionin?') }}')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs px-3 py-1 rounded-lg border"
                            style="border-color:#e5e5e5;color:#e24b4a">
                        {{ __('Fshi') }}
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="px-5 py-8 text-center text-sm" style="color:#9b9b9b">
            {{ __('Nuk ka kompeticioneve. Shto të parin nga forma.') }}
        </div>
        @endforelse
    </div>
</div>

@endsection
