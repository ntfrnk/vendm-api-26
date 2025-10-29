<?php

namespace App\Services;

use App\Helpers\JwtHelper;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(array $data): array
    {
        $user = User::create([
            'email' => $data['email'],
            'password' => $data['password'], // mutator en modelo User
            'status' => 1,
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'name' => $data['name'] ?? null,
            'lastname' => $data['lastname'] ?? null,
        ]);

        $token = JwtHelper::issueToken(['sub' => $user->id]);

        return [
            'user' => $user->load('profile'),
            'access_token' => $token['token'] ?? $token,
            'token_type' => 'bearer',
        ];
    }

    public function login(array $data): ?array
    {
        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return null;
        }

        $token = JwtHelper::issueToken(['sub' => $user->id]);

        return [
            'user' => $user->load('profile'),
            'access_token' => $token['token'] ?? $token,
            'token_type' => 'bearer',
        ];
    }

    public function refreshToken(User $user): array
    {
        $token = JwtHelper::issueToken(['sub' => $user->id]);

        return [
            'access_token' => $token['token'] ?? $token,
            'token_type' => 'bearer',
            'expires_in' => $token['expires_in'] ?? 3600,
            'expires_at' => $token['expires_at'] ?? null,
        ];
    }
}
