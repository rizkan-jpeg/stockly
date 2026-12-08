<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Gudang utama" title="Ringkasan persediaan" :subtitle="now()->translatedFormat('l, j F Y · H.i')">
        <x-slot:actions><a href="{{ route('admin.po.create') }}" class="btn btn-primary"><x-icon name="plus" /> Purchase order</a></x-slot:actions>
    </x-page-header>
    <div class="mb-6 grid grid-cols-2 gap-px overflow-hidden rounded-[var(--radius-panel)] border border-line bg-line lg:grid-cols-4">
        <x-stat class="bg-surface p-5" label="Nilai persediaan" :value="rupiah($stats['value'], true)" hint="stok × harga pokok" />
        <x-stat class="bg-surface p-5" label="Produk aktif" :value="$stats['skus']" />
        <div class="bg-brand p-5"><p class="eyebrow text-ink/70">Stok menipis</p><p class="mt-2 font-display text-[34px] font-bold leading-none">{{ $stats['low'] }}</p><a href="{{ route('products.index', ['level' => 'low']) }}" class="mt-2 inline-block text-xs font-semibold underline">Lihat produk</a></div>
        <x-stat class="bg-surface p-5" label="PO dalam perjalanan" :value="$stats['open_po']" />
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <section class="panel p-5">
            <div class="flex flex-wrap items-baseline justify-between gap-2"><p class="font-semibold">Arus barang 14 hari</p><p class="flex gap-4 text-xs text-muted"><span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-ink"></span>Masuk</span><span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-brand"></span>Keluar</span></p></div>
            @php $max = max(1, $flow->max('in'), $flow->max('out')); @endphp
            <div class="mt-6 flex h-72 items-end gap-2" role="img" aria-label="Unit masuk dan keluar per hari">
                @foreach ($flow as $d)
                    <div class="flex h-full flex-1 items-end gap-0.5" title="{{ $d['date']->translatedFormat('j M') }}: +{{ $d['in'] }} / −{{ $d['out'] }}">
                        <span class="flex-1 rounded-t-sm bg-ink" style="height: {{ max(1, round($d['in'] / $max * 100)) }}%"></span>
                        <span class="flex-1 rounded-t-sm bg-brand" style="height: {{ max(1, round($d['out'] / $max * 100)) }}%"></span>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between font-mono text-[11px] text-muted"><span>{{ $flow->first()['date']->translatedFormat('j M') }}</span><span>hari ini</span></div>
        </section>
        <section class="panel">
            <p class="border-b border-line px-5 py-4 font-semibold">Perlu dipesan ulang</p>
            @foreach ($low as $p)
                <a href="{{ route('products.show', $p) }}" class="flex items-center gap-3 border-b border-line px-5 py-3 last:border-0 hover:bg-paper/60">
                    <div class="min-w-0 flex-1"><p class="truncate text-sm font-medium">{{ $p->name }}</p><p class="truncate text-xs text-muted">{{ $p->supplier?->name }}</p></div>
                    <x-stock-level :product="$p" />
                </a>
            @endforeach
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <section class="panel overflow-x-auto">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Mutasi terbaru</p><a href="{{ route('movements.index') }}" class="text-xs font-semibold underline">Buku stok</a></div>
            <table class="table">
                <tbody>
                @foreach ($recent as $m)
                    <tr>
                        <td class="w-24 whitespace-nowrap text-xs text-muted">{{ $m->created_at->translatedFormat('j M, H.i') }}</td>
                        <td class="text-sm"><span class="font-medium">{{ $m->product->name }}</span> <span class="text-muted">· {{ Str::before($m->user->name, ' ') }}</span></td>
                        <td @class(['text-right font-mono text-sm', 'text-ok' => $m->qty > 0, 'text-danger' => $m->qty < 0])>{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
        <section class="space-y-6">
            <div class="panel p-5">
                <p class="mb-4 font-semibold">Nilai per kategori</p>
                @php $top = max(1, $byCategory->max('value')); @endphp
                @foreach ($byCategory as $c)
                    <div class="mb-3 last:mb-0"><div class="flex justify-between text-sm"><span>{{ $c->category }}</span><span class="font-mono text-xs">{{ rupiah($c->value, true) }}</span></div><div class="mt-1 h-1.5 rounded-full bg-ink/10"><div class="h-full rounded-full bg-ink" style="width: {{ round($c->value / $top * 100) }}%"></div></div></div>
                @endforeach
            </div>
            <div class="panel">
                <p class="border-b border-line px-5 py-4 font-semibold">Barang datang</p>
                @forelse ($incoming as $po)
                    <a href="{{ route('admin.po.show', $po) }}" class="flex items-center justify-between gap-3 border-b border-line px-5 py-3 text-sm last:border-0 hover:bg-paper/60"><span><span class="font-mono text-xs">{{ $po->code }}</span> · {{ $po->supplier->name }}</span><span class="text-xs text-muted">{{ $po->expected_at?->translatedFormat('j M') }}</span></a>
                @empty
                    <x-empty title="Tidak ada PO dalam perjalanan" icon="cart" />
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.app>
