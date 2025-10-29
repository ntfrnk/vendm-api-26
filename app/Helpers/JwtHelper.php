<?php

namespace App\Helpers;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Config;

class JwtHelper
{
    public static function issueToken(array $payload, int $ttlMinutes = 60): string
    {
        $now = time();
        $key = Config::get('app.key');
        $payload = array_merge([
            'iss' => Config::get('app.url'),
            'iat' => $now,
            'exp' => $now + ($ttlMinutes * 60),
        ], $payload);

        return JWT::encode($payload, $key, 'HS256');
    }

    public static function decodeToken(string $token)
    {
        $key = Config::get('app.key');
        return JWT::decode($token, new Key($key, 'HS256'));
    }
}
