<x-layouts.app :title="$supplier->exists ? 'Edit supplier' : 'Supplier baru'">
    <x-page-header eyebrow="Supplier" :title="$supplier->exists ? $supplier->name : 'Supplier baru'" />
    <form method="POST" action="{{ $supplier->exists ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store') }}" class="panel grid max-w-2xl gap-5 p-6 sm:grid-cols-2">@csrf
        @if ($supplier->exists) @method('PUT') @endif
        <x-field class="sm:col-span-2" label="Nama perusahaan" name="name" :value="$supplier->name" required />
        <x-field label="Nama kontak" name="contact_name" :value="$supplier->contact_name" required />
        <x-field label="Telepon" name="phone" :value="$supplier->phone" required />
        <x-field label="Email" name="email" type="email" :value="$supplier->email" required />
        <x-field label="Kota" name="city" :value="$supplier->city" required />
        <x-field label="Lead time (hari)" name="lead_days" type="number" min="1" max="60" :value="$supplier->lead_days" hint="Dipakai untuk perkiraan tanggal datang PO." />
        <div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.suppliers.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</x-layouts.app>
