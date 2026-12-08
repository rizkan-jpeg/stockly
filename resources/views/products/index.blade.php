<x-layouts.app title="Produk">
    <x-page-header eyebrow="Persediaan" title="Produk" :subtitle="$products->total().' produk'">
        <x-slot:actions>@if (auth()->user()->isAdmin())<a href="{{ route('admin.products.create') }}" class="btn btn-primary"><x-icon name="plus" /> Produk baru</a>@endif</x-slot:actions>
    </x-page-header>
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-2">
        <input name="q" value="{{ $filters['q'] ?? '' }}" class="input max-w-xs" placeholder="Cari nama atau SKU" aria-label="Cari">
        <select name="category" class="input w-auto" data-autosubmit aria-label="Kategori"><option value="">Semua kategori</option>@foreach (\App\Models\Product::CATEGORIES as $c)<option @selected(($filters['category'] ?? null) === $c)>{{ $c }}</option>@endforeach</select>
        @if (! empty($filters['level']))<input type="hidden" name="level" value="{{ $filters['level'] }}">@endif
        <button class="btn btn-ghost">Cari</button>
        <span class="flex-1"></span>
        <a href="{{ route('products.index', array_filter(['q' => $filters['q'] ?? null, 'category' => $filters['category'] ?? null])) }}" @class(['rounded px-3 py-1.5 text-sm', 'bg-ink text-paper' => empty($filters['level']), 'hover:bg-ink/5' => ! empty($filters['level'])])>Semua</a>
        <a href="{{ route('products.index', array_filter(['q' => $filters['q'] ?? null, 'category' => $filters['category'] ?? null, 'level' => 'low'])) }}" @class(['rounded px-3 py-1.5 text-sm', 'bg-ink text-paper' => ($filters['level'] ?? null) === 'low', 'hover:bg-ink/5' => ($filters['level'] ?? null) !== 'low'])>Menipis <span class="font-mono">{{ $counts['low'] }}</span></a>
        <a href="{{ route('products.index', array_filter(['q' => $filters['q'] ?? null, 'category' => $filters['category'] ?? null, 'level' => 'empty'])) }}" @class(['rounded px-3 py-1.5 text-sm', 'bg-ink text-paper' => ($filters['level'] ?? null) === 'empty', 'hover:bg-ink/5' => ($filters['level'] ?? null) !== 'empty'])>Habis <span class="font-mono">{{ $counts['empty'] }}</span></a>
    </form>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>SKU</th><th>Produk</th><th>Lokasi</th><th>Stok</th><th class="text-right">Min.</th><th class="text-right">Harga pokok</th><th>Supplier</th></tr></thead>
            <tbody>
            @forelse ($products as $p)
                <tr>
                    <td class="font-mono text-xs"><a href="{{ route('products.show', $p) }}" class="hover:underline">{{ $p->sku }}</a></td>
                    <td><a href="{{ route('products.show', $p) }}" class="font-medium hover:underline">{{ $p->name }}</a><p class="text-xs text-muted">{{ $p->category }}</p></td>
                    <td class="font-mono text-xs text-muted">{{ $p->location ?? '—' }}</td>
                    <td><x-stock-level :product="$p" /></td>
                    <td class="text-right font-mono text-xs text-muted">{{ $p->min_stock }} {{ $p->unit }}</td>
                    <td class="text-right tabular-nums text-sm">{{ rupiah($p->cost) }}</td>
                    <td class="text-sm text-muted">{{ $p->supplier?->name ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="7"><x-empty title="Tidak ada produk yang cocok" icon="box" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</x-layouts.app>
