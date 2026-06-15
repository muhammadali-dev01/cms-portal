<?php

namespace App\Services\Installer;

use App\Models\User;

class AdminUserCreator
{
    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): User
    {
        return User::updateOrCreate(
            ['email' => $data['admin_email']],
            [
                'name' => $data['admin_name'],
                'password' => $data['admin_password'],
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}
