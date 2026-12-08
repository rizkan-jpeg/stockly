<x-layouts.app title="Mutasi stok">
    <x-page-header eyebrow="Buku stok" title="Mutasi stok" subtitle="Semua barang masuk, keluar, dan penyesuaian. Tidak bisa diedit atau dihapus." />
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('movements.index', array_filter(['mine' => $mine ?: null])) }}" @class(['rounded px-3 py-1.5', 'bg-ink text-paper' => ! $type, 'border border-line bg-surface' => $type])>Semua</a>
        @foreach (\App\Models\StockMovement::TYPES as $k => $l)<a href="{{ route('movements.index', array_filter(['type' => $k, 'mine' => $mine ?: null])) }}" @class(['rounded px-3 py-1.5', 'bg-ink text-paper' => $type === $k, 'border border-line bg-surface' => $type !== $k])>{{ $l }}</a>@endforeach
        <span class="flex-1"></span>
        <a href="{{ route('movements.index', array_filter(['type' => $type, 'mine' => $mine ? null : 1])) }}" @class(['rounded px-3 py-1.5', 'bg-brand font-semibold' => $mine, 'border border-line bg-surface' => ! $mine])>Catatan saya</a>
    </div>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th class="text-right">Jumlah</th><th class="text-right">Saldo</th><th>Referensi</th><th>Oleh</th></tr></thead>
            <tbody>
            @forelse ($movements as $m)
                <tr>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $m->created_at->translatedFormat('j M, H.i') }}</td>
                    <td><a href="{{ route('products.show', $m->product) }}" class="font-medium hover:underline">{{ $m->product->name }}</a><p class="font-mono text-[11px] text-muted">{{ $m->product->sku }}</p></td>
                    <td class="text-sm">{{ \App\Models\StockMovement::TYPES[$m->type] }}</td>
                    <td @class(['text-right font-mono text-sm', 'text-ok' => $m->qty > 0, 'text-danger' => $m->qty < 0])>{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</td>
                    <td class="text-right font-mono text-sm">{{ $m->stock_after }}</td>
                    <td class="font-mono text-xs text-muted">{{ $m->reference ?? '—' }}</td>
                    <td class="text-xs">{{ $m->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="7"><x-empty title="Belum ada mutasi" icon="list" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $movements->links() }}</div>
</x-layouts.app>
