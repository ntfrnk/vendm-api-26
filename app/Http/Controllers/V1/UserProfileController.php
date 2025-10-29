<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Requests\User\UploadProfilePictureRequest;
use App\Services\UserProfileService;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function __construct(protected UserProfileService $service) {}

    public function show(Request $request)
    {
        $profile = $this->service->getProfile($request->user());

        return $this->success()
            ->message('Perfil obtenido correctamente')
            ->data($profile)
            ->get();
    }

    public function update(UpdateProfileRequest $request)
    {
        $profile = $this->service->updateProfile($request->user(), $request->validated());

        return $this->success()
            ->message('Perfil actualizado correctamente')
            ->data($profile)
            ->get();
    }

    public function uploadPicture(UploadProfilePictureRequest $request)
    {
        $result = $this->service->updateProfilePicture($request->user(), $request->file('picture'));

        return $this->success()
            ->message('Imagen de perfil actualizada correctamente')
            ->data($result)
            ->get();
    }

    public function showPublic($id)
    {
        $user = \App\Models\User::with('profile')->find($id);

        if (!$user) {
            return $this->error()
                ->code(404)
                ->message('Usuario no encontrado')
                ->get();
        }

        return $this->success()
            ->message('Perfil público obtenido')
            ->data($user)
            ->get();
    }
}
