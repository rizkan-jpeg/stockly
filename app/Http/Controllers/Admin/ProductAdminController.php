<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductAdminController extends Controller
{
    public function create()
    {
        return view('admin.products.form', ['product' => new Product(['unit' => 'pcs', 'min_stock' => 10]), 'suppliers' => Supplier::orderBy('name')->pluck('name', 'id')]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $opening = (int) $request->validate(['opening_stock' => ['nullable', 'integer', 'min:0', 'max:100000']])['opening_stock'];
        $product = Product::create($data);
        if ($opening > 0) {
            $product->move('in', $opening, $request->user(), 'SALDO-AWAL', 'Stok awal');
        }

        return redirect()->route('products.show', $product)->with('ok', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['product' => $product, 'suppliers' => Supplier::orderBy('name')->pluck('name', 'id')]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('products.show', $product)->with('ok', 'Produk diperbarui. Stok hanya bisa berubah lewat mutasi.');
    }

    public function destroy(Product $product)
    {
        if ($product->stock > 0) {
            return back()->with('error', 'Kosongkan stok lewat mutasi sebelum menghapus produk.');
        }
        $product->delete();

        return redirect()->route('products.index')->with('ok', 'Produk dihapus.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $request->merge(['sku' => strtoupper((string) $request->input('sku'))]);

        return $request->validate([
            'sku' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9-]+$/', Rule::unique('products')->ignore($product)],
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(Product::CATEGORIES)],
            'unit' => ['required', Rule::in(Product::UNITS)],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'cost' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'gte:cost'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'location' => ['nullable', 'string', 'max:20'],
        ], ['price.gte' => 'Harga jual tidak boleh di bawah harga pokok.', 'sku.regex' => 'SKU hanya huruf, angka, dan tanda minus.']);
    }
}
