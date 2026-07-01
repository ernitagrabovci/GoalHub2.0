@extends('layouts.player')

@section('title', __('Cilësimet'))

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">{{ __('Cilësimet') }}</h1>
</div>

<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold text-gray-700 mb-4">🔒 {{ __('Ndrysho fjalëkalimin') }}</h2>
        <form method="POST" action="{{ route('player.settings.password') }}">
            @csrf
            @method('PATCH')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Fjalëkalimi aktual') }}</label>
                    <input type="password" name="current_password"
                           class="w-full border @error('current_password') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none">
                    @error('current_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Fjalëkalimi i ri') }}</label>
                    <input type="password" name="new_password"
                           class="w-full border @error('new_password') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none">
                    @error('new_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Konfirmo fjalëkalimin e ri') }}</label>
                    <input type="password" name="new_password_confirmation"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none">
                </div>
            </div>
            <div class="mt-5">
                <button type="submit"
                        class="px-5 py-2 rounded-lg text-white text-sm font-semibold"
                        style="background:#f5a623;">
                    {{ __('Ruaj fjalëkalimin') }}
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 mt-4" style="border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold text-gray-700 mb-2">👤 {{ __('Informacioni i llogarisë') }}</h2>
        <p class="text-sm text-gray-500">{{ __('Ndryshimet e profilit bëhen nga administratori i klubit.') }}</p>
        <dl class="mt-3 space-y-2 text-sm">
            <div class="flex justify-between">
                <dt class="text-gray-400">{{ __('Emri') }}</dt>
                <dd class="font-medium text-gray-800">{{ auth()->user()->name }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-400">{{ __('Email') }}</dt>
                <dd class="font-medium text-gray-800">{{ auth()->user()->email }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-400">{{ __('Roli') }}</dt>
                <dd class="font-medium" style="color:#f5a623;">{{ __('Lojtar') }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
