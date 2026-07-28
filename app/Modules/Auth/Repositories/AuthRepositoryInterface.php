<?php

namespace Modules\Auth\Repositories;

use App\Models\User;

class AuthRepositoryInterface
{
    public function create(array $data): User
    {
        return User::create($data);
    }
}