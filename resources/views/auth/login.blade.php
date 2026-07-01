<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hyrje — GoalHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <meta name="google-client-id" content="{{ config('services.google.client_id') }}">
</head>
<body class="min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #0d5c36 0%, #1a9e5c 100%);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-10">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold" style="color: #1a9e5c;">GoalHub</h1>
            <p class="text-gray-500 mt-2">Platforma e Menaxhimit të Klubit</p>
        </div>

        <div id="google-error" class="mb-6 p-4 rounded-lg hidden" style="background: #fff0f0; border: 1px solid #e24b4a;"></div>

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
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:border-transparent"
                    style="--tw-ring-color: #1a9e5c;"
                    placeholder="email@example.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fjalëkalimi</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2"
                    placeholder="••••••••">
                <div class="text-right mt-1">
                    <a href="{{ route('password.request') }}" class="text-xs hover:underline" style="color:#1a9e5c;">Keni harruar fjalëkalimin?</a>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded">
                <label for="remember" class="text-sm text-gray-600">Mbaj mend</label>
            </div>
            <button type="submit"
                class="w-full py-3 rounded-lg text-white font-semibold text-base transition hover:opacity-90"
                style="background: #1a9e5c;">
                Hyr
            </button>
        </form>

        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-200"></div>
            </div>
            <div class="relative flex justify-center">
                <span class="bg-white px-3 text-xs text-gray-400">ose</span>
            </div>
        </div>

        <div class="flex justify-center" id="google-button-container"></div>

        <div class="mt-8 p-4 rounded-lg text-xs text-gray-500" style="background: #f0f9f5;">
            <p class="font-medium text-gray-600 mb-2">Llogaritë demo:</p>
            <p>admin@goalhub.com — Administrator</p>
            <p>trainer@goalhub.com — Trajner</p>
            <p>ardit@goalhub.com — Lojtar</p>
            <p>parent@goalhub.com — Prind</p>
            <p>finance@goalhub.com — Financier</p>
            <p class="mt-1 italic">Fjalëkalimi: password</p>
        </div>
    </div>

    <script>
        const GOOGLE_CLIENT_ID = document.querySelector('meta[name="google-client-id"]').getAttribute('content');

        function showGoogleError(msg) {
            const el = document.getElementById('google-error');
            el.textContent = msg;
            el.classList.remove('hidden');
        }

        function handleGoogleResponse(response) {
            fetch('/auth/google/signup', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ credential: response.credential })
            })
            .then(r => {
                if (r.status === 409) {
                    return r.json().then(data => {
                        if (data.shouldLogin) {
                            return fetch('/auth/google/login', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                                body: JSON.stringify({ credential: response.credential })
                            });
                        }
                        throw new Error(data.message || 'Regjistrimi dështoi');
                    });
                }
                if (!r.ok) return r.json().then(d => { throw new Error(d.message || 'Gabim'); });
                return r.json();
            })
            .then(r => r.json ? r : r)
            .then(data => {
                if (data.token) {
                    window.location.href = '/';
                }
            })
            .catch(err => showGoogleError(err.message || 'Google hyrja dështoi'));
        }

        window.onload = function() {
            if (typeof google !== 'undefined' && google.accounts) {
                google.accounts.id.initialize({
                    client_id: GOOGLE_CLIENT_ID,
                    callback: handleGoogleResponse,
                });
                google.accounts.id.renderButton(
                    document.getElementById('google-button-container'),
                    { theme: 'outline', size: 'large', type: 'standard', shape: 'rectangular', width: 350 }
                );
            }
        };
    </script>
</body>
</html>
