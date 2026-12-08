<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * READ: Get the current authenticated user's cart.
     * GET /api/cart
     */
    public function show(Request $request)
    {
        $userId = $request->user()->id;

        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            return response()->json([
                'user_id'     => $userId,
                'items'       => [],
                'total_price' => 0.00
            ], 200);
        }

        return response()->json([
            'success' => true,
            'data'    => $cart
        ], 200);
    }

    /**
     * CREATE / UPDATE: Add item to cart or increment quantity if it exists.
     * POST /api/cart/add
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|string',
            'quantity'   => 'required|integer|min:1'
        ]);

        $userId = $request->user()->id;

        // Find product in MongoDB
        $product = Product::find($request->product_id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        // Stock check
        if ($product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => "Only {$product->stock} items available in stock."
            ], 400);
        }

        // Fetch user cart or instantiate a new document
        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            $cart = new Cart();
            $cart->user_id = $userId;
            $items = [];
        } else {
            $items = $cart->items ?? [];
        }

        // Check if product already exists in cart items array
        $existingIndex = -1;
        foreach ($items as $index => $item) {
            if ($item['product_id'] === $request->product_id) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex > -1) {
            // Update existing quantity
            $newQuantity = $items[$existingIndex]['quantity'] + $request->quantity;

            if ($product->stock < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot add more. Total in cart would exceed stock ({$product->stock})."
                ], 400);
            }

            $items[$existingIndex]['quantity'] = $newQuantity;
        } else {
            // Add new item object to embedded array
            $items[] = [
                'product_id'  => (string) $product->_id,
                'name'        => $product->name,
                'image'       => $product->image ?? null,
                'price'       => (float) $product->price,
                'category_id' => (string) ($product->category_id ?? ''),
                'quantity'    => (int) $request->quantity
            ];
        }

        // Recalculate total price
        $totalPrice = $this->calculateTotal($items);

        $cart->items = $items;
        $cart->total_price = $totalPrice;
        $cart->save();

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart successfully',
            'data'    => $cart
        ], 200);
    }

    /**
     * UPDATE: Set specific item quantity directly (e.g. from Cart UI input).
     * PUT /api/cart/update
     */
    public function updateQuantity(Request $request)
    {
        $request->validate([
            'product_id' => 'required|string',
            'quantity'   => 'required|integer|min:0'
        ]);

        $userId = $request->user()->id;
        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Cart not found'], 404);
        }

        $items = $cart->items ?? [];
        $updatedItems = [];

        foreach ($items as $item) {
            if ($item['product_id'] === $request->product_id) {
                // Check product stock before setting new quantity
                $product = Product::find($request->product_id);
                if ($product && $product->stock < $request->quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => "Only {$product->stock} items available in stock."
                    ], 400);
                }

                // If quantity set to > 0, update it; otherwise skip to remove
                if ($request->quantity > 0) {
                    $item['quantity'] = (int) $request->quantity;
                    $updatedItems[] = $item;
                }
            } else {
                $updatedItems[] = $item;
            }
        }

        $cart->items = $updatedItems;
        $cart->total_price = $this->calculateTotal($updatedItems);
        $cart->save();

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully',
            'data'    => $cart
        ], 200);
    }

    /**
     * DELETE: Remove a single item from the cart array.
     * DELETE /api/cart/item/{productId}
     */
    public function removeItem(Request $request, $productId)
    {
        $userId = $request->user()->id;
        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Cart not found'], 404);
        }

        // Filter out item by product_id
        $filteredItems = array_filter($cart->items ?? [], function ($item) use ($productId) {
            return $item['product_id'] !== $productId;
        });

        // Re-index array indices
        $items = array_values($filteredItems);

        $cart->items = $items;
        $cart->total_price = $this->calculateTotal($items);
        $cart->save();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'data'    => $cart
        ], 200);
    }

    /**
     * DELETE: Clear entire cart for user.
     * DELETE /api/cart/clear
     */
    public function clearCart(Request $request)
    {
        $userId = $request->user()->id;
        $cart = Cart::where('user_id', $userId)->first();

        if ($cart) {
            $cart->items = [];
            $cart->total_price = 0.00;
            $cart->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully'
        ], 200);
    }

    /**
     * Private helper function to calculate sum total.
     */
    private function calculateTotal(array $items): float
    {
        $total = array_reduce($items, function ($sum, $item) {
            return $sum + ($item['price'] * $item['quantity']);
        }, 0);

        return round($total, 2);
    }
}