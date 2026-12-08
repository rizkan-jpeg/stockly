<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Fictional distribution warehouse: suppliers, products and 30 days of stock movements. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(22);
        $admin = User::firstWhere('email', 'admin@demo.test');
        $staff = collect(['Bayu Saputro', 'Rina Marlina', 'Dedi Kurnia'])->map(fn ($n) => User::create(['name' => $n, 'email' => strtolower(str_replace(' ', '.', $n)).'@contoh.test', 'password' => 'password', 'role' => 'user']))
            ->push(User::firstWhere('email', 'user@demo.test'));

        $suppliers = collect([
            ['PT Sumber Air Jernih', 'Hendra Gunawan', '021-5550-1180', 'Bekasi', 3],
            ['CV Camilan Nusantara', 'Sri Wahyuni', '0274-555-2210', 'Yogyakarta', 5],
            ['PT Beras Makmur', 'Agus Salim', '0231-555-3302', 'Cirebon', 4],
            ['PT Bersih Sentosa', 'Lina Marpaung', '021-5550-4415', 'Tangerang', 3],
            ['CV Pena Jaya', 'Rudi Hartono', '022-555-5520', 'Bandung', 6],
        ])->map(fn ($s) => Supplier::create(['name' => $s[0], 'contact_name' => $s[1], 'phone' => $s[2], 'email' => 'order@'.str()->slug($s[0]).'.contoh.test', 'city' => $s[3], 'lead_days' => $s[4]]));

        // sku, name, category, unit, supplier, cost, price, min, opening, daily out (avg)
        $catalog = [
            ['MNM-001', 'Air mineral 600 ml (dus 24)', 'Minuman', 'dus', 0, 42000, 52000, 40, 220, 9],
            ['MNM-002', 'Air mineral 1500 ml (dus 12)', 'Minuman', 'dus', 0, 45000, 56000, 30, 150, 5],
            ['MNM-007', 'Teh melati botol 350 ml', 'Minuman', 'dus', 0, 58000, 72000, 20, 90, 4],
            ['MNM-011', 'Kopi susu kaleng', 'Minuman', 'dus', 0, 96000, 120000, 15, 60, 3],
            ['SNK-003', 'Keripik singkong balado 200 g', 'Makanan ringan', 'pak', 1, 9500, 14000, 60, 260, 11],
            ['SNK-008', 'Kacang mete panggang 250 g', 'Makanan ringan', 'pak', 1, 38000, 49000, 25, 80, 4],
            ['SNK-014', 'Rempeyek kacang 150 g', 'Makanan ringan', 'pak', 1, 11000, 16000, 40, 120, 6],
            ['SNK-020', 'Kerupuk udang mentah 500 g', 'Makanan ringan', 'pak', 1, 27000, 35000, 30, 70, 3],
            ['BPK-001', 'Beras premium 5 kg', 'Bahan pokok', 'pak', 2, 68000, 79000, 50, 240, 10],
            ['BPK-004', 'Minyak goreng 2 liter', 'Bahan pokok', 'botol', 2, 33000, 39000, 60, 200, 9],
            ['BPK-006', 'Gula pasir 1 kg', 'Bahan pokok', 'pak', 2, 15500, 18500, 80, 260, 12],
            ['BPK-009', 'Tepung terigu 1 kg', 'Bahan pokok', 'pak', 2, 11500, 14500, 40, 110, 4],
            ['BPK-012', 'Telur ayam (peti 15 kg)', 'Bahan pokok', 'kg', 2, 26000, 30000, 45, 90, 4],
            ['KBR-001', 'Sabun cuci piring 800 ml', 'Kebersihan', 'botol', 3, 14000, 19000, 40, 160, 6],
            ['KBR-003', 'Deterjen bubuk 1,8 kg', 'Kebersihan', 'pak', 3, 31000, 38000, 30, 100, 5],
            ['KBR-005', 'Pembersih lantai 1 liter', 'Kebersihan', 'botol', 3, 16000, 21000, 25, 50, 3],
            ['KBR-008', 'Tisu gulung isi 10', 'Kebersihan', 'pak', 3, 24000, 31000, 35, 140, 5],
            ['PRW-002', 'Sampo sachet (renteng 12)', 'Perawatan diri', 'pak', 3, 9000, 12500, 50, 180, 7],
            ['PRW-004', 'Pasta gigi 190 g', 'Perawatan diri', 'pcs', 3, 12500, 16500, 40, 70, 4],
            ['PRW-007', 'Sabun mandi batang (isi 4)', 'Perawatan diri', 'pak', 3, 13000, 17500, 30, 110, 3],
            ['ATK-001', 'Kertas A4 70 gsm (rim)', 'Alat tulis', 'pak', 4, 43000, 52000, 20, 70, 3],
            ['ATK-003', 'Pulpen gel hitam (lusin)', 'Alat tulis', 'pak', 4, 28000, 36000, 15, 40, 2],
            ['ATK-006', 'Map plastik kancing (lusin)', 'Alat tulis', 'pak', 4, 21000, 27000, 10, 25, 1],
            ['ATK-009', 'Lakban cokelat 2 inci', 'Alat tulis', 'pcs', 4, 9000, 12000, 30, 60, 2],
        ];
        $racks = ['A', 'B', 'C', 'D', 'E'];
        $products = collect($catalog)->map(function ($c, $i) use ($suppliers, $admin, $racks) {
            $p = Product::create(['sku' => $c[0], 'name' => $c[1], 'category' => $c[2], 'unit' => $c[3], 'supplier_id' => $suppliers[$c[4]]->id,
                'cost' => $c[5], 'price' => $c[6], 'min_stock' => $c[7], 'location' => $racks[$c[4]].'-'.sprintf('%02d', $i % 8 + 1).'-'.(($i % 3) + 1)]);
            // Most items start with enough cover; a handful are left to run low on purpose.
            $opening = in_array($i, [4, 6, 13, 16, 19, 22]) ? $c[8] : $c[9] * 24 + $c[7] * 2;
            $p->move('in', $opening, $admin, 'SALDO-AWAL', 'Stok awal', today()->subDays(30)->setTime(8, 0));

            return [$p, $c[9]];
        });

        $customers = ['TK-SUMBER', 'TK-BAROKAH', 'MM-SEJAHTERA', 'KOP-KARYAWAN', 'TK-MAJU'];
        for ($d = 29; $d >= 0; $d--) {
            $day = today()->subDays($d);
            if ($day->isSunday()) {
                continue;
            }
            foreach ($products as [$p, $rate]) {
                $qty = min($p->stock, max(0, $rate + mt_rand(-2, 3)));
                if ($qty > 0 && mt_rand(1, 10) <= 8) {
                    $at = $day->copy()->setTime(mt_rand(8, 16), mt_rand(0, 59));
                    if ($at->isFuture()) {
                        $at = now()->subMinutes(mt_rand(5, 120));
                    }
                    $p->move('out', $qty, $staff->random(), 'DO-'.$day->format('md').'-'.$customers[array_rand($customers)], null, $at);
                }
            }
        }
        // Two stock opname corrections.
        $products[6][0]->move('adjust', max(0, $products[6][0]->stock - 3), $staff[0], 'OPNAME-11', 'Hasil stock opname: 3 pak rusak', today()->subDays(4)->setTime(17, 10));
        $products[16][0]->move('adjust', $products[16][0]->stock + 2, $staff[1], 'OPNAME-11', 'Hasil stock opname: selisih lebih', today()->subDays(4)->setTime(17, 25));

        // Purchase orders: received last week, in transit, a draft.
        $this->po($suppliers[0], [0 => 120, 1 => 60], $admin, today()->subDays(12), 'received');
        $this->po($suppliers[2], [8 => 150, 10 => 200], $admin, today()->subDays(9), 'received');
        $this->po($suppliers[1], [4 => 240, 6 => 100], $admin, today()->subDays(2), 'ordered');
        $this->po($suppliers[3], [13 => 120, 16 => 80], $admin, today()->subDay(), 'ordered');
        $this->po($suppliers[4], [20 => 60], $admin, today(), 'draft');
    }

    private function po(Supplier $supplier, array $lines, User $admin, $at, string $status): void
    {
        $products = Product::orderBy('id')->get()->values();
        $po = PurchaseOrder::create(['supplier_id' => $supplier->id, 'user_id' => $admin->id, 'status' => $status === 'received' ? 'ordered' : $status,
            'expected_at' => $at->copy()->addDays($supplier->lead_days), 'created_at' => $at->copy()->setTime(9, 0)]);
        foreach ($lines as $i => $qty) {
            $po->items()->create(['product_id' => $products[$i]->id, 'qty' => $qty, 'cost' => $products[$i]->cost]);
        }
        if ($status === 'received') {
            $po->receive($admin, $at->copy()->addDays($supplier->lead_days)->setTime(10, 30));
        }
    }
}
