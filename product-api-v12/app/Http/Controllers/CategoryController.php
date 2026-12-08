<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of all categories.
     * GET /api/categories
     */
    public function index()
    {
        // Retrieves all categories along with their associated product count
        $categories = Category::withCount('products')->get();

        return response()->json([
            'success' => true,
            'data'    => $categories
        ], 200);
    }

    /**
     * Store a newly created category.
     * POST /api/categories
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        // Auto-generate slug from the category name
        $slug = Str::slug($request->name);

        // Ensure unique slug in MongoDB
        $originalSlug = $slug;
        $count = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        $category = Category::create([
            'name'        => $request->name,
            'slug'        => $slug,
            'description' => $request->description ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'data'    => $category
        ], 201);
    }

    /**
     * Display a single category (by ID or Slug).
     * GET /api/categories/{idOrSlug}
     */
    public function show($idOrSlug)
    {
        // Tries finding by _id first; falls back to slug search
        $category = Category::where('_id', $idOrSlug)
            ->orWhere('slug', $idOrSlug)
            ->with('products')
            ->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $category
        ], 200);
    }

    /**
     * Update an existing category.
     * PUT /api/categories/{id}
     */
    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string'
        ]);

        if ($request->has('name') && $request->name !== $category->name) {
            $category->name = $request->name;
            $category->slug = Str::slug($request->name);
        }

        if ($request->has('description')) {
            $category->description = $request->description;
        }

        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'data'    => $category
        ], 200);
    }

    /**
     * Remove a category from storage.
     * DELETE /api/categories/{id}
     */
    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        // Prevent deletion if category still has products attached
        if ($category->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with associated products. Reassign or delete products first.'
            ], 400);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully'
        ], 200);
    }
}