<?php

namespace App\Http\Middleware;

use App\Helpers\JwtHelper;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $authHeader = $request->header('Authorization');

            if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
                return response()->json(['error' => 'Token no proporcionado'], Response::HTTP_UNAUTHORIZED);
            }

            $token = trim(str_replace('Bearer', '', $authHeader));
            $decoded = JwtHelper::decodeToken($token);
            $user = User::find($decoded->sub ?? null);

            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], Response::HTTP_UNAUTHORIZED);
            }

            auth()->setUser($user);
        } catch (Exception $e) {
            return response()->json(['error' => 'Token inválido o expirado'], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
