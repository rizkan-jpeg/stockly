# Stockly

**Inventaris & stok gudang** — setiap barang masuk, keluar, dan hasil stock opname dicatat sebagai mutasi, jadi angka stok selalu punya jejak. Admin mengelola produk, supplier, dan purchase order; staf gudang mencatat mutasi harian.

![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat-square&logo=sqlite&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-14_passing-2ea44f?style=flat-square)

> Proyek portofolio. Gudang, produk, dan supplier adalah **data contoh fiktif**.

![Landing page](docs/desktop-01-landing.png)
![Dashboard admin](docs/desktop-02-admin-dashboard.png)

## Fitur

| Peran | Fitur |
|---|---|
| **Admin & staf** | Daftar produk dengan pencarian SKU/nama, filter kategori, filter stok menipis/habis, indikator level stok |
| | Detail produk: riwayat mutasi dengan saldo berjalan, keluar 30 hari, perkiraan hari sampai habis |
| | Catat mutasi masuk / keluar / penyesuaian (stock opname). Stok **tidak bisa minus**, dikunci per produk dalam transaksi; penyesuaian wajib beralasan |
| | Buku stok: semua mutasi, filter jenis, "catatan saya" |
| **Admin** | CRUD produk (SKU unik, harga jual ≥ harga pokok, stok awal dicatat sebagai mutasi, stok tidak bisa diedit langsung) |
| | CRUD supplier dengan lead time |
| | Purchase order: draf → dipesan → diterima / dibatalkan; jumlah disarankan dari produk yang menipis; saat diterima stok bertambah otomatis dan harga pokok diperbarui |
| | Dashboard: nilai persediaan, arus barang 14 hari, produk yang perlu dipesan ulang, nilai per kategori, PO dalam perjalanan |

Keamanan dasar: password di-hash, CSRF di semua form, rate limit login, role dicek di server, validasi semua input, mutasi tidak bisa diubah/dihapus.

## Instalasi

```bash
git clone https://github.com/rizkan-jpeg/stockly.git && cd stockly
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
```

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@demo.test` | `password` |
| User (staf gudang) | `user@demo.test` | `password` |

## Tes

```bash
php artisan test   # 14 tes: login, role, mutasi & saldo, stok tidak minus, penyesuaian, alur PO, CRUD produk, supplier
```

## Struktur

Dibangun di atas starter kit Laravel milik saya sendiri (auth admin/user, middleware role, layout, komponen Blade). File khusus Stockly: `app/Models/{Product,StockMovement,Supplier,PurchaseOrder,PurchaseOrderItem}.php` (logika mutasi ada di `Product::move()`), `app/Http/Controllers/{ProductController,MovementController,StaffController,Admin/*}.php`, `routes/project.php`, `resources/views`, `resources/css/theme.css`.

## Kredit

Foto dari [Unsplash](https://unsplash.com) (lisensi Unsplash): Ruchindra Gunasekara, CHUTTERSNAP, Adrian Sulyok. Font: Space Grotesk, Public Sans & Space Mono (Bunny Fonts).

Dikembangkan dengan bantuan AI (Claude): saya menentukan scope, arah desain, dan meninjau serta menguji hasilnya.
