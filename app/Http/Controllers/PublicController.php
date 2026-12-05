<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home(Request $request)
    {
        $filters = $request->validate([
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc'],
        ]);

        $categories = Category::with(['products' => function ($query) {
            $query->latest()->limit(1);
        }])->orderBy('name')->get();

        $products = Product::with('category')
            ->when(isset($filters['category']), function ($query) use ($filters) {
                $query->where('category_id', $filters['category']);
            })
            ->when(($filters['sort'] ?? 'latest') === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when(($filters['sort'] ?? 'latest') === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when(($filters['sort'] ?? 'latest') === 'latest', fn ($query) => $query->latest())
            ->paginate(10)
            ->withQueryString();

        return view('public.home', compact('categories', 'products'));
    }

    public function catalog(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::with('category')
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->input('category'));
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.catalog', compact('categories', 'products'));
    }

    public function show(Product $product)
    {
        $product->load('category');
        $whatsappNumber = preg_replace('/\D+/', '', (string) config('services.bloomora.whatsapp'));

        return view('public.product', compact('product', 'whatsappNumber'));
    }
}
