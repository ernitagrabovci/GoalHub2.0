<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-200 dark:border-gray-600"></div>
        </div>
        <div class="relative flex justify-center">
            <span class="bg-white dark:bg-gray-800 px-3 text-xs text-gray-400">ose</span>
        </div>
    </div>

    <div class="flex justify-center" id="register-google-button"></div>

    <div id="register-google-error" class="mt-3 text-sm text-red-500 text-center hidden"></div>

    <meta name="google-client-id" content="{{ config('services.google.client_id') }}">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
        const REG_GOOGLE_CLIENT_ID = document.querySelector('meta[name="google-client-id"]')?.getAttribute('content') || '';

        function showRegError(msg) {
            const el = document.getElementById('register-google-error');
            el.textContent = msg;
            el.classList.remove('hidden');
        }

        function handleRegGoogleResponse(response) {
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
            .catch(err => showRegError(err.message || 'Google regjistrimi dështoi'));
        }

        window.addEventListener('load', function() {
            if (typeof google !== 'undefined' && google.accounts) {
                google.accounts.id.initialize({
                    client_id: REG_GOOGLE_CLIENT_ID,
                    callback: handleRegGoogleResponse,
                });
                google.accounts.id.renderButton(
                    document.getElementById('register-google-button'),
                    { theme: 'outline', size: 'large', type: 'standard', shape: 'rectangular', width: 320 }
                );
            }
        });
    </script>
</x-guest-layout>
