<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;



class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $orders]);
    }

    public function show(Request $request, $id)
    {
        $order = Order::where('_id', $id)->where('user_id', $request->user()->id)->first();
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $order]);
    }
    /**
     * Checkout: Convert Cart into Order
     * POST /api/orders/checkout
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_address.street' => 'required|string',
            'shipping_address.city'   => 'required|string',
            'shipping_address.phone'  => 'required|string',
            'payment_method'          => 'required|string|in:cash_on_delivery,card,khqr',
        ]);

        $userId = $request->user()->id;

        // 1. Fetch user's cart from MongoDB
        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart || empty($cart->items)) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty. Add items before checking out.'
            ], 400);
        }

        // 2. Validate stock availability
        foreach ($cart->items as $item) {
            $product = Product::find($item['product_id']);

            if (!$product || $product->stock < $item['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient stock for '{$item['name']}'."
                ], 400);
            }
        }

        // 3. Create Order document
        $order = Order::create([
            'user_id'          => $userId,
            'items'            => $cart->items,
            'total_price'      => $cart->total_price,
            'shipping_address' => $request->shipping_address,
            'payment_method'   => $request->payment_method,
            'payment_status'   => $request->payment_method === 'cash_on_delivery' ? 'pending' : 'paid',
            'order_status'     => 'pending'
        ]);

        // 4. Decrement inventory stock
        foreach ($cart->items as $item) {
            Product::where('_id', $item['product_id'])->decrement('stock', $item['quantity']);
        }

        // 5. Empty user cart
        $cart->items = [];
        $cart->total_price = 0.00;
        $cart->save();

        // 6. Send Telegram Notification to Admin/Group
        $this->sendTelegramNotification($order, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully!',
            'data'    => $order
        ], 201);
    }

    private function sendTelegramNotification(Order $order, $user): void
    {
        try {
            $botToken = config('services.telegram.bot_token');
            $chatId   = config('services.telegram.chat_id');

            if (!$botToken || !$chatId) {
                Log::warning('Telegram not configured: missing bot_token or chat_id');
                return;
            }

            $message  = "🛒 <b>NEW ORDER</b>\n";
            $message .= "🆔 Order ID: <code>{$order->_id}</code>\n";
            $message .= "👤 Customer: {$user->name}\n";
            $message .= "💰 Total: \${$order->total_price}";

            $response = Http::timeout(5)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id'    => $chatId,
                'text'       => $message,
                'parse_mode' => 'HTML',
            ]);

            if ($response->failed()) {
                Log::error('Telegram send failed', [
                    'status' => $response->status(),
                    'body'   => $response->json(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Telegram exception: ' . $e->getMessage());
        }
    }

    // ១. ទាញយក Order ទាំងអស់មកបង្ហាញលើ Admin Dashboard
    public function adminIndex()
    {
        // ទាញយក Order ទាំងអស់ តម្រៀបពីថ្មីទៅចាស់ ព្រមទាំងព័ត៌មាន User
        $orders = Order::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data'    => $orders
        ]);
    }

    // ២. អនុញ្ញាតឲ្យ Admin ប្តូរ Status (ឧទាហរណ៍៖ Pending -> Processing -> Shipped -> Completed)
    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'រកមិនឃើញ Order នេះទេ'], 404);
        }

        $order->order_status = $request->order_status; // e.g., 'completed', 'cancelled'
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែស្ថានភាព Order រួចរាល់!',
            'data'    => $order
        ]);
    }

    public function summary()
    {
        $totalOrders = \App\Models\Order::count();
        $totalUsers = \App\Models\User::count();
        $totalProducts = \App\Models\Product::count();
        $totalCategories = \App\Models\Category::count();
        $totalRevenue = \App\Models\Order::where('payment_status', 'paid')->sum('total_price');

        // Recent 5 orders for summary table
        $recentOrders = \App\Models\Order::orderBy('created_at', 'desc')->take(5)->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'total_orders'     => $totalOrders,
                'total_users'      => $totalUsers,
                'total_products'   => $totalProducts,
                'total_categories' => $totalCategories,
                'total_revenue'    => $totalRevenue,
                'recent_orders'    => $recentOrders,
            ]
        ]);
    }
}
