<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.form', ['product' => new Product(), 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        Product::create($this->validatedData($request));

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validatedData($request));

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->transactions()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah tercatat pada transaksi.');
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function searchUnsplash(Request $request)
    {
        $query = $request->validate(['q' => ['required', 'string', 'max:80']])['q'];
        $accessKey = config('services.unsplash.access_key');

        if (! $accessKey) {
            return response()->json(['message' => 'UNSPLASH_ACCESS_KEY belum diatur. Silakan isi URL gambar secara manual.'], 422);
        }

        $response = Http::withHeaders(['Authorization' => 'Client-ID '.$accessKey])
            ->timeout(10)
            ->get('https://api.unsplash.com/search/photos', [
                'query' => $query.' flower',
                'per_page' => 8,
                'orientation' => 'portrait',
            ]);

        if ($response->failed()) {
            return response()->json(['message' => 'Pencarian Unsplash gagal. Coba lagi atau masukkan URL gambar manual.'], 502);
        }

        return response()->json([
            'images' => collect($response->json('results', []))->map(fn (array $photo) => [
                'url' => $photo['urls']['regular'] ?? '',
                'description' => $photo['alt_description'] ?? 'Bunga dari Unsplash',
                'credit' => $photo['user']['name'] ?? 'Unsplash',
            ])->filter(fn (array $photo) => $photo['url'] !== '')->values(),
        ]);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'image_url' => ['nullable', 'url', 'max:2048'],
        ]);
    }
}
