<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Email atau password tidak valid.'], 401);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'Akun ini tidak aktif.'], 403);
        }

        if (! $user->isAdmin() && ! $user->isSuperadmin()) {
            return response()->json(['message' => 'Akses hanya untuk admin.'], 403);
        }

        $abilities = $user->isSuperadmin()
            ? ['rooms:manage', 'tenants:manage', 'bookings:manage', 'superadmin:manage']
            : ['rooms:manage', 'tenants:manage', 'bookings:manage'];
        $expiresAt = now()->addDays(30);
        $token = $user->createToken(
            $credentials['device_name'] ?? 'android-app',
            $abilities,
            $expiresAt
        )->plainTextToken;
        $kosList = $user->isSuperadmin()
            ? Kos::query()->orderBy('name')->get(['id', 'name'])
            : $user->kos()->orderBy('name')->get(['id', 'name']);

        return response()->json([
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_at' => $expiresAt->toISOString(),
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'kos' => $kosList,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken, 401, 'Token akses tidak valid.');
        $token->delete();

        return response()->json(['message' => 'Token berhasil dicabut.']);
    }
}
