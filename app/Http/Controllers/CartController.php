<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller {
    // show cart
    public function index(Request $request) {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(function($item){ return $item['price'] * $item['quantity']; });
        return view('cart.index', compact('cart','total'));
    }

    // add to cart
    public function add(Request $request, $id) {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += (int)$request->input('quantity', 1);
        } else {
            $cart[$id] = [
                "id" => $product->id,
                "name" => $product->name,
                "quantity" => (int)$request->input('quantity', 1),
                "price" => $product->price,
                "image" => $product->image,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success','Product added to cart');
    }

    public function update(Request $request, $id) {
        $cart = session()->get('cart', []);
        if (!isset($cart[$id])) return back();
        $qty = (int)$request->input('quantity', 1);
        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['quantity'] = $qty;
        }
        session()->put('cart', $cart);
        return back()->with('success','Cart updated');
    }

    public function remove($id) {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return back()->with('success','Item removed');
    }
}
