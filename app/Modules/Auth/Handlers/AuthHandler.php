<?php

namespace App\Modules\Auth\Handlers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class AuthHandler extends Controller
{
    protected AuthService $AuthService;

    public function __construct(AuthService $authService) 
    {
        $this->AuthService = $authService;    
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $result = $this->AuthService->login($request->email, $request->password);

            return response()->json([
            'status'  => true,
            'message' => 'Login berhasil!',
            'data'    => $result['user'],
            'token'   => $result['token'],
        ], 200);
        
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public function logout(Request $request)
    {
        $this->AuthService->logout($request->user());
        
        return response()->json([
            'status' => true,
            'message' => 'Logout Berhasil!'
        ], 200);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $result = $this->AuthService->register($request->all());

            return response()->json([
                'status' => true,
                'message' => 'Register berhasil!',
                'data' => $result['user'],
                'token' => $result['token'],
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function profile(Request $request)
    {
        return response()->json([
            'status' => true,
            'data' => $request->user()
        ], 200);
    }
}