<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    /** ------------------------
     *  REGISTRO
     * ------------------------ */
    public function register(RegisterRequest $request)
    {
        $result = $this->authService->register($request->validated());

        return $this->success()
            ->code(201)
            ->message('Usuario registrado correctamente')
            ->data($result)
            ->get();
    }

    /** ------------------------
     *  LOGIN
     * ------------------------ */
    public function login(LoginRequest $request)
    {
        $result = $this->authService->login($request->validated());

        if (!$result) {
            return $this->error()
                ->code(401)
                ->message('Credenciales inválidas')
                ->get();
        }

        return $this->success()
            ->message('Inicio de sesión exitoso')
            ->data($result)
            ->get();
    }

    /** ------------------------
     *  REFRESH TOKEN
     * ------------------------ */
    public function refresh(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return $this->error()
                ->code(401)
                ->message('Token inválido o expirado')
                ->get();
        }

        $newToken = $this->authService->refreshToken($user);

        return $this->success()
            ->message('Token renovado correctamente')
            ->data($newToken)
            ->get();
    }

    /** ------------------------
     *  USUARIO AUTENTICADO
     * ------------------------ */
    public function me(Request $request)
    {
        return $this->success()
            ->message('Usuario autenticado')
            ->data($request->user()->load('profile'))
            ->get();
    }

    /** ------------------------
     *  LOGOUT
     * ------------------------ */
    public function logout()
    {
        return $this->success()
            ->message('Sesión cerrada correctamente (descartar token en el cliente)')
            ->get();
    }

    /** ------------------------
     *  RECUPERAR CONTRASEÑA
     * ------------------------ */
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return $this->success()
                ->message('Correo de recuperación enviado')
                ->get();
        }

        return $this->error()
            ->code(400)
            ->message('No se pudo enviar el enlace de recuperación')
            ->get();
    }

    /** ------------------------
     *  RESETEAR CONTRASEÑA
     * ------------------------ */
    public function resetPassword(ResetPasswordRequest $request)
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill(['password' => $password])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return $this->success()
                ->message('Contraseña restablecida correctamente')
                ->get();
        }

        return $this->error()
            ->code(400)
            ->message('Error al restablecer la contraseña')
            ->get();
    }
}
