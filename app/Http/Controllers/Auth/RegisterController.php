<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'unique:users,username',
                'regex:/^[A-Za-z][A-Za-z0-9_]*$/'
            ],
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();
        $user = User::create([
            'fullname' => $validate['fullname'],
            'username' => $validate['username'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
        ]);

        $token = $user->createToken('authToken')->plainTextToken;
        return response()->json([
            'message' => 'Register success',
            'user' => [
                'fullname' => $user->fullname,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role ?? 'author',
                'accessToken' => $token
            ]
        ], 201);
    }
}
