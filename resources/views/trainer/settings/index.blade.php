@extends('layouts.trainer')
@section('title', __('Cilësimet'))
@section('content')
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div class="mb-6">
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Cilësimet e Llogarisë') }}</h1>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('trainer.settings.update') }}" class="bg-white rounded-xl p-6 shadow-sm max-w-lg" style="border:1.5px solid #1a9e5c">
    @csrf @method('PUT')
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Emri') }} *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Email') }}</label>
            <input type="text" value="{{ $user->email }}" disabled class="w-full px-3 py-2 border border-gray-100 rounded-lg text-sm bg-gray-50" style="color:#6b6b6b">
        </div>
        <hr>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Fjalëkalimi i Ri (lëre bosh)') }}</label>
            <input type="password" name="password" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">{{ __('Konfirmo Fjalëkalimin') }}</label>
            <input type="password" name="password_confirmation" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
    </div>
    <div class="mt-6">
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">{{ __('Ruaj Cilësimet') }}</button>
    </div>
</form>
@endsection
