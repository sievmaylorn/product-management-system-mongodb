<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProductController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', Product::class);
        return response()->json(Product::all());
    }

    public function store(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Access denied. Admin only.'], 403);
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'image'       => 'nullable|url',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'category_id' => ['nullable', 'string', $this->categoryExistsRule()],
        ]);

        $product = Product::create([
            ...$validated,
            'user_id' => (string) $request->user()->_id,
        ]);

        return response()->json($product, 201);
    }

    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $this->authorize('view', $product);

        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        if (!$request->user
        ()->isAdmin()) {
            return response()->json(['message' => 'Access denied. Admin only.'], 403);
        }

        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'image'       => 'nullable|url',
            'description' => 'nullable|string',
            'price'       => 'sometimes|numeric',
            'stock'       => 'sometimes|integer',
            'category_id' => ['nullable', 'string', $this->categoryExistsRule()],
        ]);

        $product->update($validated);

        return response()->json($product);
    }

    public function destroy(Request $request, $id)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Access denied. Admin only.'], 403);
        }

        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }

    /**
     * Checks the category exists using Eloquent, which is reliable with MongoDB
     * (unlike the built-in `exists:` rule).
     */
    private function categoryExistsRule(): \Closure
    {
        return function ($attribute, $value, $fail) {
            if ($value !== null && $value !== '' && !Category::find($value)) {
                $fail('The selected category does not exist.');
            }
        };
    }
}
