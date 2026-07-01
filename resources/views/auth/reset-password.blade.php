<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Vendos fjalëkalimin e ri') }} — GoalHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #0d5c36 0%, #1a9e5c 100%);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-10">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold" style="color: #1a9e5c;">GoalHub</h1>
            <p class="text-gray-500 mt-2">{{ __('Vendos fjalëkalimin e ri') }}</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg" style="background: #fff0f0; border: 1px solid #e24b4a;">
                @foreach ($errors->all() as $error)
                    <p class="text-sm" style="color: #e24b4a;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email') }}</label>
                <input type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:border-transparent bg-gray-50"
                    style="--tw-ring-color: #1a9e5c;">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Fjalëkalimi i ri') }}</label>
                <input type="password" name="password" required autocomplete="new-password"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2"
                    placeholder="{{ __('Minimum 8 karaktere') }}">
            </div>
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Konfirmo fjalëkalimin') }}</label>
                <input type="password" name="password_confirmation" required autocomplete="new-password"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2"
                    placeholder="{{ __('Përsërit fjalëkalimin') }}">
            </div>
            <button type="submit"
                class="w-full py-3 rounded-lg text-white font-semibold text-base transition hover:opacity-90"
                style="background: #1a9e5c;">
                {{ __('Rivendos fjalëkalimin') }}
            </button>
        </form>
    </div>
</body>
</html>
