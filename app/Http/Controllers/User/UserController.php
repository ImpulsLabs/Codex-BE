<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with([
            'articles:id,user_id,category_id,title,slug,status,created_at',
            'articles.category:id,name,slug'
        ])->get();
        return response()->json([
            'message' => 'Get all users success',
            'users' => $users,
            'categories' => $users
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $username)
    {
        $user = User::with([
            'articles:id,user_id,category_id,title,slug,status,created_at',
            'articles.category:id,name,slug'
        ])->where('username', $username)->first();
        if (!$user) return response()->json([
            'message' => 'User not found'
        ], 404);

        return response()->json([
            'message' => 'Get user success',
            'user' => $user
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $username)
    {
        $user = User::where('username', $username)->first();
        if (!$user) return response()->json([
            'message' => 'User not found'
        ], 404);

        $user->delete();

        return response()->json([
            'message' => 'Delete user success'
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $username)
    {
        $user = User::where('username', $username)->first();
        if (!$user) return response()->json([
            'message' => 'User not found'
        ], 404);

        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'role' => 'required|in:admin,author'
        ]);

        $validate = $validator->validate();

        $user->update([
            'fullname' => $validate['fullname'],
            'email' => $validate['email'],
            'role' => $validate['role']
        ]);

        return response()->json([
            'message' => 'Update user success',
            'user' => $user->fresh()
        ], 200);
    }
}
