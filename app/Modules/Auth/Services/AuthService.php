<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Repositories\AuthRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Exception;

class AuthService
{
    protected AuthRepositoryInterface $authRepository;

    protected function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function register(array $data): array 
    {
        $data['password'] = Hash::make($data['password']);
        $user = $this->authRepository->create($data);
        
        $token = $user->createToken('AuthToken')->accessToken;

        return [
            'user' => $user,
            'token' => $token
        ];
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

    public function logout($user) : bool 
    {
        return $user->token()->revoke();    
    }
}