<?php

return [
    'name' => env('APP_NAME', 'Stockly'),
    'tagline' => 'Inventaris & stok gudang',
    'logo' => 'St',
    'fonts' => 'https://fonts.bunny.net/css?family=space-grotesk:500,600,700|public-sans:400,500,600,700|space-mono:400,700&display=swap',

    'auth_image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1100&h=1400&q=78',
    'auth_quote' => 'Angka di layar sama dengan isi rak.',

    'admin_nav' => [
        ['Dashboard', 'admin.dashboard', 'grid'],
        ['Produk', 'products.index', 'box', 'products.*|admin.products.*'],
        ['Mutasi stok', 'movements.index', 'list', 'movements.*'],
        ['Purchase order', 'admin.po.index', 'cart', 'admin.po.*'],
        ['Supplier', 'admin.suppliers.index', 'briefcase', 'admin.suppliers.*'],
        ['Pengguna', 'admin.users.index', 'users', 'admin.users.*'],
    ],

    'user_nav' => [
        ['Dashboard', 'dashboard', 'grid'],
        ['Produk', 'products.index', 'box', 'products.*'],
        ['Mutasi stok', 'movements.index', 'list', 'movements.*'],
    ],

    'demo_notice' => 'Proyek portofolio — gudang, produk, dan supplier adalah data contoh.',
];
