<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller {
    public function index() {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        return view('checkout.index', compact('cart','total'));
    }

    public function store(Request $request) {
        $request->validate([
            'shipping_address' => 'required|string|max:500',
            'phone' => 'nullable|string|max:50',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('products.index')->with('error','Cart empty');

        DB::beginTransaction();
        try {
            $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
            $order = Order::create([
                'user_id' => $request->user()?->id,
                'status' => 'pending',
                'total' => $total,
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
            ]);

            foreach ($cart as $item) {
                $product = Product::find($item['id']);
                $subtotal = $item['price'] * $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ]);

                // decrease stock if available
                if ($product) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            DB::commit();
            // clear cart
            session()->forget('cart');

            return redirect()->route('products.index')->with('success', 'Order placed. ID: '.$order->id);

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error','Checkout failed: '.$e->getMessage());
        }
    }
}
