<x-layouts.app :title="$product->name">
    <x-page-header :eyebrow="$product->sku.' · '.$product->category" :title="$product->name" :subtitle="($product->supplier?->name ?? 'Tanpa supplier').' · rak '.($product->location ?? '—')">
        <x-slot:actions>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-ghost">Edit</a>
                @if ($product->isLow() && $product->supplier)<a href="{{ route('admin.po.create', ['supplier' => $product->supplier_id]) }}" class="btn btn-primary">Buat PO</a>@endif
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 grid grid-cols-2 gap-px overflow-hidden rounded-[var(--radius-panel)] border border-line bg-line lg:grid-cols-4">
        <div class="bg-surface p-5"><p class="eyebrow">Stok</p><p @class(['mt-2 font-display text-4xl font-bold', 'text-danger' => $product->stock === 0, 'text-warn' => $product->isLow() && $product->stock > 0])>{{ $product->stock }} <span class="text-base font-normal text-muted">{{ $product->unit }}</span></p><p class="mt-1 text-xs text-muted">minimum {{ $product->min_stock }}</p></div>
        <x-stat class="bg-surface p-5" label="Keluar 30 hari" :value="$out30" :hint="$product->unit" />
        <x-stat class="bg-surface p-5" label="Perkiraan habis" :value="$daysLeft === null ? '—' : $daysLeft.' hari'" hint="berdasarkan rata-rata keluar" />
        <x-stat class="bg-surface p-5" label="Nilai stok" :value="rupiah($product->stock * $product->cost, true)" :hint="'jual '.rupiah($product->price).' / '.$product->unit" />
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <section class="panel overflow-x-auto">
            <p class="border-b border-line px-5 py-4 font-semibold">Riwayat mutasi</p>
            <table class="table">
                <thead><tr><th>Waktu</th><th>Jenis</th><th class="text-right">Jumlah</th><th class="text-right">Saldo</th><th>Referensi</th><th>Oleh</th></tr></thead>
                <tbody>
                @forelse ($movements as $m)
                    <tr>
                        <td class="whitespace-nowrap text-xs text-muted">{{ $m->created_at->translatedFormat('j M, H.i') }}</td>
                        <td class="text-sm">{{ \App\Models\StockMovement::TYPES[$m->type] }}@if ($m->note)<p class="text-xs text-muted">{{ $m->note }}</p>@endif</td>
                        <td @class(['text-right font-mono text-sm', 'text-ok' => $m->qty > 0, 'text-danger' => $m->qty < 0])>{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</td>
                        <td class="text-right font-mono text-sm">{{ $m->stock_after }}</td>
                        <td class="font-mono text-xs text-muted">{{ $m->reference ?? '—' }}</td>
                        <td class="text-xs">{{ $m->user->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty title="Belum ada mutasi" icon="list" /></td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="p-4">{{ $movements->links() }}</div>
        </section>
        <aside class="panel h-fit p-5">
            <p class="mb-4 font-semibold">Catat mutasi</p>
            @error('qty')<p class="mb-3 rounded bg-danger/10 px-3 py-2 text-sm text-danger">{{ $message }}</p>@enderror
            <x-move-form :product="$product" />
            <p class="mt-3 text-xs text-muted">Penyesuaian: isi jumlah dengan hasil hitung fisik; sistem mencatat selisihnya.</p>
        </aside>
    </div>
</x-layouts.app>
