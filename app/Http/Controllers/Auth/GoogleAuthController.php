<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\JWK;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function signup(Request $request): JsonResponse
    {
        $payload = $this->verifyGoogleToken($request->input('credential'));
        if (!$payload) {
            return response()->json(['message' => 'Invalid Google token'], 401);
        }

        $googleId = $payload['sub'];
        $email = $payload['email'];
        $name = $payload['name'] ?? explode('@', $email)[0];

        $user = User::where('email', $email)->first();
        if ($user) {
            return response()->json(['shouldLogin' => true], 409);
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make(Str::random(32)),
            'role' => 'player',
            'google_id' => $googleId,
            'is_active' => true,
        ]);

        Auth::login($user);

        $token = $user->createToken('google-auth')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'avatar' => $user->avatar,
            ],
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $payload = $this->verifyGoogleToken($request->input('credential'));
        if (!$payload) {
            return response()->json(['message' => 'Invalid Google token'], 401);
        }

        $email = $payload['email'];
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json(['message' => 'No account found. Please sign up first.'], 404);
        }

        Auth::login($user);

        $token = $user->createToken('google-auth')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'avatar' => $user->avatar,
            ],
        ]);
    }

    private function verifyGoogleToken(?string $credential): ?array
    {
        if (!$credential) {
            return null;
        }

        try {
            $clientId = config('services.google.client_id');

            $keys = $this->fetchGoogleKeys();
            if (empty($keys)) {
                return null;
            }

            $payload = JWT::decode($credential, $keys);

            $payloadArr = (array) $payload;

            if (($payloadArr['aud'] ?? '') !== $clientId) {
                return null;
            }

            if (($payloadArr['exp'] ?? 0) < time()) {
                return null;
            }

            return $payloadArr;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function fetchGoogleKeys(): array
    {
        $context = stream_context_create([
            'http' => ['timeout' => 10],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);

        $response = @file_get_contents('https://www.googleapis.com/oauth2/v3/certs', false, $context);
        if (!$response) {
            throw new \RuntimeException('Failed to fetch Google certs');
        }

        $jwks = json_decode($response, true);

        $keys = JWK::parseKeySet($jwks);

        return $keys;
    }
}
