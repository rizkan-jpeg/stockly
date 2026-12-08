<x-layouts.app :title="$product->exists ? 'Edit produk' : 'Produk baru'">
    <x-page-header eyebrow="Produk" :title="$product->exists ? $product->name : 'Produk baru'" :subtitle="$product->exists ? 'Stok tidak diubah di sini — gunakan mutasi.' : null" />
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="panel grid max-w-3xl gap-5 p-6 sm:grid-cols-3">@csrf
        @if ($product->exists) @method('PUT') @endif
        <x-field label="SKU" name="sku" :value="$product->sku" placeholder="MNM-010" class="[&_input]:font-mono [&_input]:uppercase" required />
        <x-field class="sm:col-span-2" label="Nama" name="name" :value="$product->name" required />
        <x-field label="Kategori" name="category" type="select" :options="array_combine(\App\Models\Product::CATEGORIES, \App\Models\Product::CATEGORIES)" :value="$product->category" />
        <x-field label="Satuan" name="unit" type="select" :options="array_combine(\App\Models\Product::UNITS, \App\Models\Product::UNITS)" :value="$product->unit" />
        <x-field label="Supplier" name="supplier_id" type="select" :options="$suppliers->prepend('— tanpa supplier —', '')->all()" :value="$product->supplier_id" />
        <x-field label="Harga pokok (Rp)" name="cost" type="number" min="0" :value="$product->cost" required />
        <x-field label="Harga jual (Rp)" name="price" type="number" min="0" :value="$product->price" required />
        <x-field label="Lokasi rak" name="location" :value="$product->location" placeholder="A-03-2" />
        <x-field label="Stok minimum" name="min_stock" type="number" min="0" :value="$product->min_stock" required />
        @unless ($product->exists)<x-field label="Stok awal" name="opening_stock" type="number" min="0" value="0" hint="Dicatat sebagai mutasi masuk." />@endunless
        <div class="flex gap-2 sm:col-span-3">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ $product->exists ? route('products.show', $product) : route('products.index') }}" class="btn btn-ghost">Batal</a>
            @if ($product->exists)<span class="flex-1"></span><button form="delete-product" class="btn btn-danger">Hapus</button>@endif
        </div>
    </form>
    @if ($product->exists)<form id="delete-product" method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Hapus {{ $product->name }}?">@csrf @method('DELETE')</form>@endif
</x-layouts.app>
