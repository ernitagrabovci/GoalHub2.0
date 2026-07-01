@extends('layouts.trainer')
@section('title', __('Shto Ndeshje'))
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.matches.index') }}" class="btn-back" style="margin-bottom:12px;">← {{ __('Kthehu') }}</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Shto Ndeshje të Re') }}</h1>
</div>

@if($errors->any())
<div class="mb-4 p-4 rounded-lg" style="background:#fff0f0"><p class="text-sm" style="color:#e24b4a">{{ $errors->first() }}</p></div>
@endif

<form method="POST" action="{{ route('trainer.matches.store') }}" class="bg-white rounded-xl p-6 shadow-sm max-w-xl" style="border:1.5px solid #1a9e5c">
    @csrf
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Kundërshtari') }} *</label>
            <input type="text" name="opponent" value="{{ old('opponent') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Gara/Kompetizioni') }}</label>
            <select name="competition" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                <option value="">— {{ __('Zgjidh garën') }} —</option>
                @foreach($competitions as $c)
                <option value="{{ $c->name }}" @selected(old('competition') === $c->name)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Vendndodhja') }} *</label>
                <select name="venue" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="home" @selected(old('venue')=='home')>{{ __('Shtëpi') }}</option>
                    <option value="away" @selected(old('venue')=='away')>{{ __('Mysafir') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Data & Ora') }} *</label>
                <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Transporti (nisja)') }}</label>
            <input type="datetime-local" name="transport_at" value="{{ old('transport_at') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Shënime') }}</label>
            <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none">{{ old('notes') }}</textarea>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.matches.index') }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">{{ __('Anulo') }}</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">{{ __('Shto Ndeshjen') }}</button>
    </div>
</form>
@endsection
