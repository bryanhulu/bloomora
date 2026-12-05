<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tambahkan produk sebelum melanjutkan checkout.');
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        foreach (array_keys($cart) as $productId) {
            if (!$products->has($productId)) {
                unset($cart[$productId]);
            }
        }

        $request->session()->put('cart', $cart);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Produk di keranjang sudah tidak tersedia.');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);
            $subtotal = round((float) $product->price * (int) $quantity, 2);
            $cartItems[] = compact('product', 'quantity', 'subtotal');
            $total += $subtotal;
        }

        return view('public.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'delivery_address' => ['required', 'string', 'max:1500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong. Tambahkan produk sebelum checkout.');
        }

        $order = DB::transaction(function () use ($cart, $data) {
            $products = Product::whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'Ada produk di keranjang yang sudah tidak tersedia. Periksa kembali keranjangmu.',
                ]);
            }

            $total = 0;
            $items = [];

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                $subtotal = round((float) $product->price * (int) $quantity, 2);
                $total += $subtotal;
                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'image_url' => $product->image_url,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'order_number' => (string) Str::ulid(),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'delivery_address' => $data['delivery_address'],
                'notes' => $data['notes'] ?? null,
                'status' => 'pending',
                'total' => $total,
            ]);
            $order->items()->createMany($items);

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order->order_number)
            ->with('success', 'Pesanan berhasil dibuat. Ini simulasi demo dan tidak memproses pembayaran sungguhan.');
    }

    public function show(string $orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('public.order-confirmation', compact('order'));
    }
}
