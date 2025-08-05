<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class CompanyAuthService
{
    public function register(array $data)
    {
        $validator = Validator::make($data, [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:companies',
            'password' => 'required|string|min:6',
            'phone'    => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return ['error' => $validator->errors()];
        }

        $company = Company::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
        ]);

        // Auth guard: 'company'
        $token = auth('company')->login($company);

        return [
            'message' => 'Company registered successfully',
            'company' => $company,
            'token'   => $token
        ];
    }

    public function login(array $data)
    {
        $credentials = [
            'email'    => $data['email'],
            'password' => $data['password'],
        ];

        if (! $token = auth('company')->attempt($credentials)) {
            return ['error' => 'Invalid credentials'];
        }

        return [
            'message' => 'Login successful',
            'token'   => $token,
            'company' => auth('company')->user()
        ];
    }
}
