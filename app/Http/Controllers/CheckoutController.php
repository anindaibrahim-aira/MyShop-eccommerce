<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('warning', 'Keranjang kosong.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['quantity']);
        }

        $user = Auth::user();
        return view('shop.checkout', compact('cart', 'total', 'user'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:10',
            'address' => 'required|string|min:10',
            'city' => 'required|string',
            'postal_code' => 'required|string',
        ]);

        // TODO: Process payment, create order in database, send email, etc.
        // For now, just clear cart and show success message
        session(['cart' => []]);

        return redirect()->route('shop.index')->with('success', 'Pesanan berhasil dibuat! Terima kasih telah berbelanja.');
    }
}
