<?php

namespace App\Services;

use App\Models\UserProfile;
use Illuminate\Support\Facades\Storage;

class UserProfileService
{
    public function getProfile($user)
    {
        return $user->load('profile');
    }

    public function updateProfile($user, array $data)
    {
        $profile = $user->profile ?: new UserProfile(['user_id' => $user->id]);
        $profile->fill($data);
        $profile->save();

        return $profile;
    }

    public function updateProfilePicture($user, $file)
    {
        $path = $file->store('profile_pictures', 'public');

        $profile = $user->profile;
        $profile->profile_picture = $path;
        $profile->save();

        return [
            'url' => Storage::disk('public')->url($path),
            'path' => $path,
        ];
    }
}
