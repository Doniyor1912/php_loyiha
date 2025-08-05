<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserAuthService
{
    public function register(array $data)
    {
        $validator = Validator::make($data, [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:users',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return ['error' => $validator->errors()];
        }

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $token = JWTAuth::fromUser($user);

        return [
            'message' => 'User registered successfully',
            'user'    => $user,
            'token'   => $token
        ];
    }

    public function login(array $data)
    {
        $credentials = [
            'email'    => $data['email'],
            'password' => $data['password'],
        ];

        if (! $token = JWTAuth::attempt($credentials)) {
            return ['error' => 'Invalid credentials'];
        }

        return [
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => auth()->user()
        ];
    }
}
