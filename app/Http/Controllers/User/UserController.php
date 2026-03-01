<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return response()->json([
            'message' => 'Get all users success',
            'categories' => $users
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $username)
    {
        $user = User::where('username', $username)->select('id', 'username', 'name', 'created_at', 'updated_at')->first();
        if (!$user) return response()->json([
            'message' => 'User not found'
        ], 404);

        return response()->json([
            'message' => 'Get user success',
            'category' => $user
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
}
