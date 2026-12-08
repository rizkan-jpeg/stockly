<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:60'],
            'category' => ['nullable', 'in:'.implode(',', Product::CATEGORIES)],
            'level' => ['nullable', 'in:low,empty'],
        ]);
        $products = Product::with('supplier')
            ->when($filters['q'] ?? null, fn ($q, $s) => $q->where(fn ($q) => $q->where('name', 'like', "%$s%")->orWhere('sku', 'like', "%$s%")))
            ->when($filters['category'] ?? null, fn ($q, $c) => $q->where('category', $c))
            ->when(($filters['level'] ?? null) === 'low', fn ($q) => $q->low())
            ->when(($filters['level'] ?? null) === 'empty', fn ($q) => $q->where('stock', 0))
            ->orderBy('name')->paginate(20)->withQueryString();
        $counts = ['low' => Product::low()->count(), 'empty' => Product::where('stock', 0)->count()];

        return view('products.index', compact('products', 'filters', 'counts'));
    }

    public function show(Product $product)
    {
        $product->load('supplier');
        $movements = $product->movements()->with('user')->paginate(15);
        $out30 = -$product->movements()->where('type', 'out')->where('created_at', '>=', now()->subDays(30))->sum('qty');
        $daysLeft = $out30 > 0 ? (int) floor($product->stock / ($out30 / 30)) : null;

        return view('products.show', compact('product', 'movements', 'out30', 'daysLeft'));
    }
}
