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
        $comments = Comment::with(['article'])->get();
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

        $article = Article::where('id', $validate['article_id'])->first();
        if (!$article) return response()->json([
            'message' => 'Comment not found'
        ], 404);

        $createComment = Comment::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'message' => $validate['message'],
            'article_id' => $validate['article_id']
        ]);

        return response()->json([
            'message' => 'Create comment success',
            'comment' => $createComment,
            'category' => $createComment
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $comment = Comment::with(['article'])->where('id', $id)->first();
        if (!$comment) return response()->json([
            'message' => 'Comment not found'
        ], 404);

        $comment->delete();

        return response()->json([
            'message' => 'Delete comment success'
        ], 200);
    }
}
