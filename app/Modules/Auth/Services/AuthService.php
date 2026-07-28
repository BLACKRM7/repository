<?php

namespace Modules\Auth\Services;

use Modules\Auth\Repositories\AuthRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Exception;

class AuthService
{
    protected AuthRepositoryInterface $authRepository;

    protected function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function login(string $email, string $password) : array {
        $user = $this->authRepository->findByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            throw new Exception('Email atau Password salah!');
        }

        $token = $user->createToken('AuthToken')->accessToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }
}