<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        foreach (array_keys($cart) as $productId) {
            if (!$products->has($productId)) {
                unset($cart[$productId]);
            }
        }

        $request->session()->put('cart', $cart);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);
            $subtotal = round((float) $product->price * (int) $quantity, 2);
            $cartItems[] = compact('product', 'quantity', 'subtotal');
            $total += $subtotal;
        }

        return view('public.cart', compact('cartItems', 'total'));
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
        $cart = $request->session()->get('cart', []);
        $quantity = (int) ($cart[$product->id] ?? 0) + $data['quantity'];

        if ($quantity > 20) {
            return back()->withErrors(['quantity' => 'Maksimal 20 bunga untuk setiap produk.']);
        }

        $cart[$product->id] = $quantity;
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
        $cart = $request->session()->get('cart', []);

        if (!array_key_exists($product->id, $cart)) {
            return redirect()->route('cart.index')->with('error', 'Produk tersebut tidak ada di keranjang.');
        }

        $cart[$product->id] = $data['quantity'];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Jumlah produk diperbarui.');
    }

    public function destroy(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
