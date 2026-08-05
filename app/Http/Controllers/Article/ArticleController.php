<?php

namespace App\Http\Controllers\Article;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'limit'  => 'nullable|integer|min:1|max:50',
        ]);

        $limit = $request->limit ?? 10;
        $search = $request->search;

        $query = Article::with(['user:id,username,fullname,role', 'category'])->where('status', 'published')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate($limit);
        return response()->json([
            'message' => 'Get article success',
            'articles' => $articles
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $article = Article::where('slug', $slug)->where('status', 'published')->with([
            'comments' => fn($q) => $q->where('is_approved', true),
            'category',
            'user:id,username,fullname,role'
        ])->first();
        $latestArticles = Article::where('status', 'published')->with(['user:id,username,fullname,role'])->orderByDesc('created_at')->take(3)->get(['id', 'user_id', 'title', 'slug', 'created_at', 'updated_at']);
        if (!$article) return response()->json([
            'message' => 'Article not found'
        ], 404);

        return response()->json([
            'message' => 'Get article success',
            'article' => $article,
            'latest_articles' => $latestArticles
        ], 200);
    }
}
