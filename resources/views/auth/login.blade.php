<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Hyrje') }} — GoalHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #0d5c36 0%, #1a9e5c 100%);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-10">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold" style="color: #1a9e5c;">GoalHub</h1>
            <p class="text-gray-500 mt-2">{{ __('Platforma e Menaxhimit të Klubit') }}</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg" style="background: #fff0f0; border: 1px solid #e24b4a;">
                @foreach ($errors->all() as $error)
                    <p class="text-sm" style="color: #e24b4a;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/login" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:border-transparent"
                    style="--tw-ring-color: #1a9e5c;"
                    placeholder="email@example.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Fjalëkalimi') }}</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2"
                    placeholder="••••••••">
                <div class="text-right mt-1">
                    <a href="{{ route('password.request') }}" class="text-xs hover:underline" style="color:#1a9e5c;">{{ __('Keni harruar fjalëkalimin?') }}</a>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded">
                <label for="remember" class="text-sm text-gray-600">{{ __('Mbaj mend') }}</label>
            </div>
            <button type="submit"
                class="w-full py-3 rounded-lg text-white font-semibold text-base transition hover:opacity-90"
                style="background: #1a9e5c;">
                {{ __('Hyr') }}
            </button>
        </form>

        <div class="mt-8 p-4 rounded-lg text-xs text-gray-500" style="background: #f0f9f5;">
            <p class="font-medium text-gray-600 mb-2">{{ __('Llogaritë demo:') }}</p>
            <p>admin@goalhub.com — Administrator</p>
            <p>trainer@goalhub.com — Trajner</p>
            <p>ardit@goalhub.com — Lojtar</p>
            <p>parent@goalhub.com — Prind</p>
            <p>finance@goalhub.com — Financier</p>
            <p class="mt-1 italic">{{ __('Fjalëkalimi') }}: password</p>
        </div>
    </div>
</body>
</html>
