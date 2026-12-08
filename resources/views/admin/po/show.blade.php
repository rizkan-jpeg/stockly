<x-layouts.app :title="$po->code">
    <x-page-header :eyebrow="'Purchase order · '.$po->supplier->name" :title="$po->code" :subtitle="'Dibuat '.$po->created_at->translatedFormat('j M Y').' oleh '.$po->user->name">
        <x-slot:actions>
            <x-badge :tone="\App\Models\PurchaseOrder::TONES[$po->status]" class="px-3 py-1 text-sm">{{ \App\Models\PurchaseOrder::STATUSES[$po->status] }}</x-badge>
            @if ($po->status === 'draft')<form method="POST" action="{{ route('admin.po.update', $po) }}">@csrf @method('PATCH')<input type="hidden" name="action" value="order"><button class="btn btn-primary">Kirim ke supplier</button></form>@endif
            @if ($po->status === 'ordered')<form method="POST" action="{{ route('admin.po.update', $po) }}" data-confirm="Terima semua barang di {{ $po->code }}? Stok akan bertambah.">@csrf @method('PATCH')<input type="hidden" name="action" value="receive"><button class="btn btn-primary">Terima barang</button></form>@endif
            @if (in_array($po->status, ['draft', 'ordered']))<form method="POST" action="{{ route('admin.po.update', $po) }}" data-confirm="Batalkan {{ $po->code }}?">@csrf @method('PATCH')<input type="hidden" name="action" value="cancel"><button class="btn btn-danger">Batalkan</button></form>@endif
        </x-slot:actions>
    </x-page-header>
    <div class="grid gap-6 lg:grid-cols-[1fr_300px]">
        <section class="panel overflow-x-auto">
            <table class="table">
                <thead><tr><th>Produk</th><th class="text-right">Jumlah</th><th class="text-right">Harga</th><th class="text-right">Subtotal</th></tr></thead>
                <tbody>
                @foreach ($po->items as $i)
                    <tr><td><a href="{{ route('products.show', $i->product) }}" class="font-medium hover:underline">{{ $i->product->name }}</a><p class="font-mono text-[11px] text-muted">{{ $i->product->sku }}</p></td><td class="text-right font-mono">{{ $i->qty }} {{ $i->product->unit }}</td><td class="text-right tabular-nums text-sm">{{ rupiah($i->cost) }}</td><td class="text-right tabular-nums">{{ rupiah($i->qty * $i->cost) }}</td></tr>
                @endforeach
                <tr><td colspan="3" class="text-right font-semibold">Total</td><td class="text-right font-semibold tabular-nums">{{ rupiah($po->total()) }}</td></tr>
                </tbody>
            </table>
        </section>
        <aside class="panel h-fit space-y-3 p-5 text-sm">
            <div><p class="text-muted">Supplier</p><p class="font-medium">{{ $po->supplier->name }}</p><p class="text-xs text-muted">{{ $po->supplier->contact_name }} · {{ $po->supplier->phone }}</p></div>
            <div><p class="text-muted">Perkiraan tiba</p><p class="font-medium">{{ $po->expected_at?->translatedFormat('j F Y') ?? '—' }}</p></div>
            @if ($po->received_at)<div><p class="text-muted">Diterima</p><p class="font-medium">{{ $po->received_at->translatedFormat('j F Y, H.i') }}</p></div>@endif
            @if ($po->note)<div><p class="text-muted">Catatan</p><p>{{ $po->note }}</p></div>@endif
        </aside>
    </div>
</x-layouts.app>
