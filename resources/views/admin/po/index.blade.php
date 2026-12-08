<x-layouts.app title="Purchase order">
    <x-page-header eyebrow="Pembelian" title="Purchase order">
        <x-slot:actions><a href="{{ route('admin.po.create') }}" class="btn btn-primary"><x-icon name="plus" /> PO baru</a></x-slot:actions>
    </x-page-header>
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.po.index') }}" @class(['rounded px-3 py-1.5', 'bg-ink text-paper' => ! $status, 'border border-line bg-surface' => $status])>Semua</a>
        @foreach (\App\Models\PurchaseOrder::STATUSES as $k => $l)<a href="{{ route('admin.po.index', ['status' => $k]) }}" @class(['rounded px-3 py-1.5', 'bg-ink text-paper' => $status === $k, 'border border-line bg-surface' => $status !== $k])>{{ $l }}</a>@endforeach
    </div>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Kode</th><th>Supplier</th><th class="text-right">Baris</th><th class="text-right">Total</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
            @forelse ($orders as $po)
                <tr>
                    <td><a href="{{ route('admin.po.show', $po) }}" class="font-mono text-sm font-bold hover:underline">{{ $po->code }}</a></td>
                    <td class="text-sm">{{ $po->supplier->name }}</td>
                    <td class="text-right tabular-nums">{{ $po->items->count() }}</td>
                    <td class="text-right tabular-nums">{{ rupiah($po->total()) }}</td>
                    <td><x-badge :tone="\App\Models\PurchaseOrder::TONES[$po->status]">{{ \App\Models\PurchaseOrder::STATUSES[$po->status] }}</x-badge></td>
                    <td class="text-xs text-muted">{{ $po->received_at ? 'diterima '.$po->received_at->translatedFormat('j M') : ($po->expected_at ? 'tiba '.$po->expected_at->translatedFormat('j M') : 'dibuat '.$po->created_at->translatedFormat('j M')) }}</td>
                </tr>
            @empty
                <tr><td colspan="6"><x-empty title="Belum ada purchase order" icon="cart" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
