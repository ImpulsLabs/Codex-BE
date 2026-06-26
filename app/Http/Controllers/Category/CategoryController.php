<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with([
            'articles:id,user_id,category_id,title,slug,status,created_at',
            'articles.user:id,username,fullname,role'
        ])->get();
        return response()->json([
            'message' => 'Get all categories success',
            'categories' => $categories
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'slug' => 'required|string|unique:categories,slug|regex:/^[a-zA-Z0-9.-]+$/',
            'description' => 'nullable|string'
        ]);

        $validate = $validator->validate();
        $slug = Str::slug($validate['slug'], '-');

        $category = Category::where('slug', $slug)->first();
        if ($category) return response()->json([
            'message' => 'The slug has already been taken.'
        ], 422);

        $createCategory = Category::create([
            'name' => $validate['name'],
            'slug' => $slug,
            'description' => $validate['description'] ?? null
        ]);

        return response()->json([
            'message' => 'Create category success',
            'category' => $createCategory
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $category = Category::with([
            'articles:id,user_id,category_id,title,slug,status,created_at',
            'articles.user:id,username,fullname,role'
        ])->where('slug', $slug)->first();
        if (!$category) return response()->json([
            'message' => 'Category not found'
        ], 404);

        return response()->json([
            'message' => 'Get category success',
            'category' => $category
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        $category = Category::where('slug', $slug)->first();
        if (!$category) return response()->json([
            'message' => 'Category not found'
        ], 404);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'slug' => [
                'required',
                'regex:/^[a-zA-Z0-9.-]+$/',
                Rule::unique('categories', 'slug')->ignore($category->id)
            ],
            'description' => 'nullable|string'
        ]);

        $validate = $validator->validate();
        $slug = Str::slug($validate['slug'], '-');

        $category->update([
            'name' => $validate['name'],
            'slug' => $slug,
            'description' => $validate['description'] ?? null
        ]);

        return response()->json([
            'message' => 'Update category success',
            'category' => $category->fresh()
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $category = Category::where('slug', $slug)->first();
        if (!$category) return response()->json([
            'message' => 'Category not found'
        ], 404);

        $category->delete();

        return response()->json([
            'message' => 'Delete category success'
        ], 200);
    }
}
