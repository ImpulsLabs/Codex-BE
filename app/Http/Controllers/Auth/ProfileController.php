<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function me() {
        $user = User::with([
            'articles:id,user_id,category_id,title,slug,status,created_at',
            'articles.category:id,name,slug'
        ])->where('id', Auth::id())->first();
        if (!$user) return response()->json([
            'message' => 'Forbidden'
        ], 403);

        return response()->json([
            'message' => 'Get user success',
            'user' => $user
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
        ])->where('username', $username)->select(['id', 'fullname', 'username', 'role', 'created_at', 'updated_at'])->first();
        if (!$user) return response()->json([
            'message' => 'User not found'
        ], 404);

        return response()->json([
            'message' => 'Get user success',
            'user' => $user
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user = User::where('id', Auth::id())->first();
        if (!$user) return response()->json([
            'message' => 'Forbidden'
        ], 403);

        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id)
            ]
        ]);

        $validate = $validator->validate();

        $user->update([
            'fullname' => $validate['fullname'],
            'email' => $validate['email']
        ]);

        return response()->json([
            'message' => 'Update user success',
            'user' => $user->fresh()
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $user = User::where('id', Auth::id())->first();
        if (!$user) return response()->json([
            'message' => 'Forbidden'
        ], 403);

        $user->delete();

        return response()->json([
            'message' => 'Delete user success'
        ], 200);
    }
}
