<?php

namespace App\Http\Controllers\Comment;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comments = Comment::all();
        return response()->json([
            'message' => 'Get all comments success',
            'categories' => $comments
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|string|email',
            'message' => 'required|string'
        ]);

        $validate = $validator->validate();

        $createComment = Comment::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'message' => $validate['message']
        ]);

        return response()->json([
            'message' => 'Create comment success',
            'category' => $createComment
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $comment = Comment::where('id', $id)->first();
        if (!$comment) return response()->json([
            'message' => 'Comment not found'
        ], 404);

        $comment->delete();

        return response()->json([
            'message' => 'Delete comment success'
        ], 200);
    }
}
