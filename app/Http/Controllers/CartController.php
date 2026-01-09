<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $sessionKey = 'cart';

    public function index()
    {
        $cart = session($this->sessionKey, []);
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['quantity']);
        }

        return view('shop.cart', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $product = Product::findOrFail($request->input('product_id'));
        $qty = max(1, (int) $request->input('quantity', 1));

        $cart = session($this->sessionKey, []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $qty,
                'image' => $product->image,
            ];
        }

        session([$this->sessionKey => $cart]);

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:0'
        ]);

        $cart = session($this->sessionKey, []);
        $pid = (int) $request->input('product_id');
        $qty = (int) $request->input('quantity');

        if (isset($cart[$pid])) {
            if ($qty <= 0) {
                unset($cart[$pid]);
            } else {
                $cart[$pid]['quantity'] = $qty;
            }
            session([$this->sessionKey => $cart]);
        }

        return redirect()->route('cart.index');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id'
        ]);

        $cart = session($this->sessionKey, []);
        $pid = (int) $request->input('product_id');
        if (isset($cart[$pid])) {
            unset($cart[$pid]);
            session([$this->sessionKey => $cart]);
        }

        return redirect()->route('cart.index');
    }
}
