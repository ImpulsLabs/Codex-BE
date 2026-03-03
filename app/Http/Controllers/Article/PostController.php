<?php

namespace App\Http\Controllers\Article;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Stevebauman\Purify\Facades\Purify;

class PostController extends Controller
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

        $query = Article::latest();

        if (Auth::user()->role === 'admin') {
            $query->all();
        } else if (Auth::user()->role === 'author') {
            $query->where('user_id', Auth::id())->all();
        }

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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:articles,slug|regex:/^[a-zA-Z0-9.-]+$/',
            'content' => 'required|string|min:10',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'nullable|in:draft,published'
        ]);

        $validate = $validator->validate();

        $article = Article::where('slug', $validate['slug'])->first();
        if ($article) return response()->json([
            'message' => 'The slug has already been taken.'
        ], 422);

        $createArticle = Article::create([
            'user_id' => Auth::id(),
            'category_id' => $validate['category_id'] ?? null,
            'title' => $validate['title'],
            'slug' => $validate['slug'] ?? null,
            'content' => Purify::clean($validate['content']),
            'status' => $validate['status'] ?? 'published'
        ]);

        return response()->json([
            'message' => 'Create article success',
            'article' => $createArticle
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $article = Article::where('id', $id)->first();

        if (!$article) return response()->json([
            'message' => 'Article not found'
        ], 404);


        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'regex:/^[a-zA-Z0-9.-]+$/',
                Rule::unique('articles', 'slug')->ignore($article->id)
            ],
            'content' => 'required|string|min:10',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'nullable|in:draft,published'
        ]);

        $validate = $validator->validate();
        $slug = Str::slug($validate['slug'], '-');

        $article->update([
            'title' => $validate['title'],
            'slug' => $slug,
            'content' => Purify::clean($validate['content']),
            'category_id' => $validate['category_id'] ?? null,
            'status' => $validate['status'] ?? $article->status
        ]);

         return response()->json([
            'message' => 'Update article success',
            'article' => $article->fresh()
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::where('id', $id)->first();
        if (!$article) return response()->json([
            'message' => 'Article not found'
        ], 404);

        if ($article->user_id !== Auth::id() && Auth::user()->role !== 'admin') return response()->json([
            'message' => 'Forbidden'
        ], 403);

        $article->delete();
        return response()->json([
            'message' => 'Delete article success'
        ], 200);
    }
}
