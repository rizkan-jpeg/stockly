<x-layouts.app title="PO baru">
    <x-page-header eyebrow="Purchase order" title="PO baru" subtitle="Jumlah sudah diisi otomatis untuk produk yang menipis (target 3× stok minimum)." />
    <form method="GET" class="mb-4 flex items-center gap-2">
        <label for="supplier" class="text-sm text-muted">Supplier</label>
        <select id="supplier" name="supplier" class="input w-auto" data-autosubmit>@foreach ($suppliers as $s)<option value="{{ $s->id }}" @selected($supplier?->id === $s->id)>{{ $s->name }}</option>@endforeach</select>
    </form>
    <form method="POST" action="{{ route('admin.po.store') }}" class="grid gap-6 lg:grid-cols-[1fr_300px]">@csrf
        <input type="hidden" name="supplier_id" value="{{ $supplier?->id }}">
        <div class="panel overflow-x-auto">
            @error('qty')<p class="m-4 rounded bg-danger/10 px-3 py-2 text-sm text-danger">{{ $message }}</p>@enderror
            <table class="table">
                <thead><tr><th>Produk</th><th>Stok / min.</th><th class="text-right">Harga pokok</th><th class="w-32">Jumlah pesan</th></tr></thead>
                <tbody>
                @forelse ($products as $p)
                    <tr @class(['bg-brand/10' => $p->isLow()])>
                        <td><p class="font-medium">{{ $p->name }}</p><p class="font-mono text-[11px] text-muted">{{ $p->sku }}</p></td>
                        <td class="font-mono text-sm">{{ $p->stock }} / {{ $p->min_stock }}</td>
                        <td class="text-right tabular-nums text-sm">{{ rupiah($p->cost) }}</td>
                        <td><input type="number" min="0" name="qty[{{ $p->id }}]" value="{{ old('qty.'.$p->id, $suggest[$p->id] ?? '') }}" class="input py-1.5 font-mono" aria-label="Jumlah {{ $p->name }}"></td>
                    </tr>
                @empty
                    <tr><td colspan="4"><x-empty title="Supplier ini belum punya produk" icon="box" /></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <aside class="panel h-fit space-y-4 p-5">
            <p class="text-sm"><span class="text-muted">Lead time</span> <span class="font-mono">{{ $supplier?->lead_days }} hari</span></p>
            <x-field label="Perkiraan tiba" name="expected_at" type="date" :value="today()->addDays($supplier?->lead_days ?? 3)->toDateString()" />
            <x-field label="Catatan" name="note" type="textarea" rows="3" />
            <button class="btn btn-primary w-full">Simpan sebagai draf</button>
        </aside>
    </form>
</x-layouts.app>
