<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Repositories\AuthRepositoryInterface;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthServiceImpl implements AuthService
{
    private AuthRepositoryInterface $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    //register function
    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $user = $this->authRepository->create($data);
        $token = $user->createToken('auth-token')->accessToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    //login function
    public function login(Request $credentials)
    {
        $validator = Validator::make($credentials->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        /** @var \App\Models\User $user */
        $token = $user->createToken('auth-token')->accessToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    //logout function
    public function logout(Request $request)
    {
        $token = $request->user()->token();
        $token->revoke();
        
        return response()->json([
            'status'  => true,
            'message' => 'Logout berhasil!',
        ], 200);
    }

    //profile function
    public function profile(array $data)
    {
        return Auth::user();
    }
    
}