@props(['product' => null, 'products' => null])
<form method="POST" action="{{ $product ? route('movements.store', $product) : '' }}" {{ $attributes->class(['grid gap-3']) }}>@csrf
    @if ($products)
        <div>
            <label class="label" for="mv-product">Produk</label>
            <select id="mv-product" class="input" required onchange="this.form.action = this.value">
                <option value="">Pilih produk…</option>
                @foreach ($products as $p)<option value="{{ route('movements.store', $p) }}">{{ $p->sku }} · {{ $p->name }} (stok {{ $p->stock }})</option>@endforeach
            </select>
        </div>
    @endif
    <div class="grid grid-cols-3 gap-1 rounded-[var(--radius-ui)] bg-ink/5 p-1 text-sm">
        @foreach (\App\Models\StockMovement::TYPES as $k => $l)
            <label class="cursor-pointer rounded-[3px] py-1.5 text-center has-[:checked]:bg-surface has-[:checked]:font-semibold has-[:checked]:shadow-sm"><input type="radio" name="type" value="{{ $k }}" class="sr-only" @checked(old('type', 'out') === $k)>{{ $l }}</label>
        @endforeach
    </div>
    <div class="grid grid-cols-2 gap-3">
        <x-field label="Jumlah / hasil hitung" name="qty" type="number" min="0" required />
        <x-field label="Referensi" name="reference" placeholder="mis. DO-1182" />
    </div>
    <x-field label="Catatan" name="note" placeholder="Wajib untuk penyesuaian" />
    <button class="btn btn-primary">Catat mutasi</button>
</form>
