<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@local.test'],
            [
                'password' => 'password123',
                'status' => 1,
                'email_verified_at' => now(),
            ]
        );

        UserProfile::updateOrCreate(
            ['user_id' => $admin->id],
            [
                'name' => 'Admin',
                'lastname' => 'Principal',
            ]
        );

        $role = Role::where('slug', 'admin')->first();
        if ($role && !$admin->hasRole('admin')) {
            $admin->roles()->attach($role->id);
        }
    }
}
