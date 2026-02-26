<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function login(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|string',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();
        $user = User::where('email', $validate['email'])->first();
        if (!$user || !Hash::check($validate['password'], $user->password)) return response()->json([
            'message' => 'Email or password incorrect'
        ], 401);

        $token = $user->createToken('authToken')->plainTextToken;
        return response()->json([
            'message' => 'Login success',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'accessToken' => $token
            ]
        ], 200);
    }
}
