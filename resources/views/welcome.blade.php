<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stockly — inventaris gudang tanpa spreadsheet</title>
    <meta name="description" content="Stockly: stok real-time, mutasi barang, purchase order, dan peringatan stok menipis. Proyek portofolio dengan data contoh.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('kit.fonts') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper">
<p class="bg-brand px-4 py-1.5 text-center font-mono text-[11px] text-ink">{{ config('kit.demo_notice') }}</p>
<header class="mx-auto flex max-w-[1200px] items-center justify-between px-6 py-5">
    <a href="/" class="flex items-center gap-2.5"><span class="grid size-8 place-items-center rounded bg-ink font-display text-sm font-bold text-brand">St</span><span class="font-display text-xl font-bold">Stockly</span></a>
    <nav class="flex items-center gap-6 text-sm">
        <a href="#fitur" class="hidden text-muted hover:text-ink sm:inline">Fitur</a>
        <a href="#alur" class="hidden text-muted hover:text-ink sm:inline">Alur PO</a>
        @auth<a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-primary">Dashboard</a>@else<a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>@endauth
    </nav>
</header>

<main>
    <section class="mx-auto max-w-[1200px] px-6 pt-10 pb-16">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_1fr] lg:items-end">
            <h1 class="font-display text-[52px] font-bold leading-[0.98] tracking-[-0.03em] sm:text-[84px]">Stok yang <span class="bg-brand px-2">cocok</span> dengan rak.</h1>
            <div class="lg:pb-3">
                <p class="text-lg leading-relaxed text-muted">Setiap barang masuk, keluar, dan hasil stock opname dicatat sebagai mutasi. Angka stok tidak pernah diedit manual, jadi selalu ada jejaknya.</p>
                <div class="mt-6 flex flex-wrap items-center gap-4">
                    <a href="{{ route('login') }}" class="btn btn-primary px-6 py-3">Masuk ke demo →</a>
                    <span class="font-mono text-xs text-muted">admin@demo.test / password</span>
                </div>
            </div>
        </div>
        <div class="relative mt-12">
            <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=2000&h=820&q=75" alt="Lorong gudang dengan rak tinggi berisi kardus" class="aspect-[2000/820] w-full rounded-md object-cover">
            {{-- Live ledger, drawn in HTML --}}
            <div class="absolute bottom-5 right-5 hidden w-[380px] rounded-md bg-ink p-4 font-mono text-[12px] text-side-ink shadow-2xl md:block">
                <p class="mb-2 text-side-ink/50">mutasi terakhir</p>
                @foreach ([['MNM-001', 'Air mineral 600ml', '+240', 'text-[#7ee2a8]'], ['SNK-014', 'Keripik singkong', '−36', 'text-brand'], ['KBR-003', 'Sabun cuci piring', '±0 opname', 'text-side-ink/60']] as [$s, $n, $q, $c])
                    <div class="grid grid-cols-[64px_1fr_auto] gap-3 border-t border-white/10 py-1.5"><span class="text-side-ink/50">{{ $s }}</span><span class="truncate">{{ $n }}</span><span class="{{ $c }}">{{ $q }}</span></div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="fitur" class="border-y border-line bg-surface">
        <div class="mx-auto grid max-w-[1200px] divide-y divide-line px-6 md:grid-cols-4 md:divide-x md:divide-y-0">
            @foreach ([['01', 'Mutasi', 'Masuk, keluar, atau penyesuaian. Stok tidak bisa minus; transaksi dikunci per produk.'], ['02', 'Batas minimum', 'Produk di bawah batas muncul di dashboard dan jadi saran purchase order.'], ['03', 'Purchase order', 'Draf → dipesan → diterima. Saat diterima, stok bertambah otomatis.'], ['04', 'Jejak lengkap', 'Siapa mencatat apa, kapan, dengan referensi dokumen mana.']] as [$n, $t, $d])
                <div class="py-8 md:px-6 md:first:pl-0"><p class="font-mono text-xs text-muted">{{ $n }}</p><h2 class="mt-3 font-display text-2xl font-bold">{{ $t }}</h2><p class="mt-2 text-sm leading-relaxed text-muted">{{ $d }}</p></div>
            @endforeach
        </div>
    </section>

    <section id="alur" class="mx-auto grid max-w-[1200px] gap-12 px-6 py-20 lg:grid-cols-[1fr_1.1fr] lg:items-center">
        <div>
            <h2 class="font-display text-4xl font-bold tracking-tight">Dua peran, satu buku stok.</h2>
            <dl class="mt-8 space-y-6">
                <div class="border-l-4 border-brand pl-4"><dt class="font-semibold">Staf gudang</dt><dd class="mt-1 text-muted">Lihat stok dan lokasi rak, catat barang keluar-masuk, lakukan stock opname.</dd></div>
                <div class="border-l-4 border-ink pl-4"><dt class="font-semibold">Admin</dt><dd class="mt-1 text-muted">Kelola produk dan supplier, buat purchase order dari saran stok menipis, terima barang, pantau nilai persediaan.</dd></div>
            </dl>
        </div>
        <img src="https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=1100&h=760&q=75" alt="Kardus cokelat tersusun di rak besi putih" class="aspect-[11/7.6] w-full rounded-md object-cover">
    </section>
</main>
<footer class="border-t border-line">
    <div class="mx-auto flex max-w-[1200px] flex-wrap justify-between gap-3 px-6 py-8 font-mono text-xs text-muted"><p>Stockly · proyek portofolio Laravel oleh Rizkan Aziz</p><p>Foto: Unsplash</p></div>
</footer>
</body>
</html>
