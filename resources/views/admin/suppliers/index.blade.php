<x-layouts.app title="Supplier">
    <x-page-header eyebrow="Pembelian" title="Supplier">
        <x-slot:actions><a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary"><x-icon name="plus" /> Supplier baru</a></x-slot:actions>
    </x-page-header>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Supplier</th><th>Kontak</th><th class="text-right">Lead time</th><th class="text-right">Produk</th><th class="text-right">PO berjalan</th><th></th></tr></thead>
            <tbody>
            @foreach ($suppliers as $s)
                <tr>
                    <td><p class="font-medium">{{ $s->name }}</p><p class="text-xs text-muted">{{ $s->city }}</p></td>
                    <td class="text-sm">{{ $s->contact_name }}<p class="text-xs text-muted">{{ $s->phone }} · {{ $s->email }}</p></td>
                    <td class="text-right font-mono text-sm">{{ $s->lead_days }} hari</td>
                    <td class="text-right tabular-nums">{{ $s->products_count }}</td>
                    <td class="text-right tabular-nums">{{ $s->open_po }}</td>
                    <td class="whitespace-nowrap text-right">
                        <a href="{{ route('admin.po.create', ['supplier' => $s->id]) }}" class="btn btn-ghost btn-sm">Buat PO</a>
                        <a href="{{ route('admin.suppliers.edit', $s) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.suppliers.destroy', $s) }}" class="inline" data-confirm="Hapus {{ $s->name }}?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>
