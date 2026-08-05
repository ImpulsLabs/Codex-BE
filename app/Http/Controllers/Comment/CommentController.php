<?php

namespace App\Http\Controllers\Comment;

use App\Http\Controllers\Controller;
use App\Models\Article;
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
        $comments = Comment::with(['article:id,title,slug'])->get();
        return response()->json([
            'message' => 'Get all comments success',
            'comments' => $comments,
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
            'message' => 'required|string',
            'article_id' => 'required|integer'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        if (!Article::whereKey($validate['article_id'])->exists()) return response()->json([
            'message' => 'Comment not found'
        ], 404);

        $createComment = Comment::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'message' => $validate['message'],
            'article_id' => $validate['article_id'],
            'is_approved' => false
        ]);

        return response()->json([
            'message' => 'Create comment success',
            'comment' => $createComment
        ], 201);
    }

    /**
     * Toggle the approved status of the specified comment.
     */
    public function approve(string $id)
    {
        $comment = Comment::find($id);
        if (!$comment) return response()->json([
            'message' => 'Comment not found'
        ], 404);

        $comment->update([
            'is_approved' => !$comment->is_approved
        ]);

        return response()->json([
            'message' => 'Comment approval status updated successfully',
            'comment' => $comment->fresh()
        ], 200);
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
