<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Staf gudang" :title="'Halo, '.Str::before(auth()->user()->name, ' ')" :subtitle="$today.' mutasi kamu catat hari ini'" />
    <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
        <section class="panel h-fit p-5">
            <p class="mb-4 font-semibold">Catat cepat</p>
            @error('qty')<p class="mb-3 rounded bg-danger/10 px-3 py-2 text-sm text-danger">{{ $message }}</p>@enderror
            <x-move-form :products="$products" />
        </section>
        <div class="space-y-6">
            <section class="panel">
                <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Stok menipis</p><a href="{{ route('products.index', ['level' => 'low']) }}" class="text-xs font-semibold underline">Semua</a></div>
                @forelse ($low as $p)
                    <a href="{{ route('products.show', $p) }}" class="flex items-center gap-4 border-b border-line px-5 py-3 last:border-0 hover:bg-paper/60">
                        <span class="w-20 font-mono text-xs text-muted">{{ $p->sku }}</span>
                        <span class="min-w-0 flex-1 truncate text-sm font-medium">{{ $p->name }}</span>
                        <span class="font-mono text-xs text-muted">rak {{ $p->location }}</span>
                        <x-stock-level :product="$p" />
                    </a>
                @empty
                    <x-empty title="Semua stok aman" icon="check" />
                @endforelse
            </section>
            <section class="panel">
                <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Catatan terakhirmu</p><a href="{{ route('movements.index', ['mine' => 1]) }}" class="text-xs font-semibold underline">Semua</a></div>
                @forelse ($mine as $m)
                    <div class="flex items-center gap-4 border-b border-line px-5 py-3 text-sm last:border-0">
                        <span class="w-24 text-xs text-muted">{{ $m->created_at->translatedFormat('j M, H.i') }}</span>
                        <span class="min-w-0 flex-1 truncate">{{ $m->product->name }}</span>
                        <span @class(['font-mono', 'text-ok' => $m->qty > 0, 'text-danger' => $m->qty < 0])>{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</span>
                    </div>
                @empty
                    <x-empty title="Belum ada catatan" icon="list" />
                @endforelse
            </section>
        </div>
    </div>
</x-layouts.app>
