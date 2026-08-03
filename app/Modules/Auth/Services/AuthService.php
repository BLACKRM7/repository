<?php

namespace App\Modules\Auth\Services;

use Illuminate\Http\Request;

interface AuthService
{
    public function register(array $data);
    public function login(Request $credentials);
    public function logout(Request $request);
    public function profile(array $data);
}