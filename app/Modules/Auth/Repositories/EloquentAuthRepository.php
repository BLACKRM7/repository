<?php

namespace Modules\Auth\Repositories;

use App\Models\User;

class EloquentAuthRepository
{
    public function findByEmail(string $email) : ?User 
    {
        return User::where('email', $email)->first();
    }

    public function create(array $data) : User 
    {
        return User::create($data);
    }

    public function FindById(int $id) : ?User 
    {
        return User::find($id);
    }
}