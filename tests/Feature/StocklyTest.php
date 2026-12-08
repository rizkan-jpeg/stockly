<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StocklyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User { return User::firstWhere('email', 'admin@demo.test'); }
    private function staff(): User { return User::firstWhere('email', 'user@demo.test'); }
    private function product(string $sku): Product { return Product::firstWhere('sku', $sku); }

    public function test_pages_render_for_each_role(): void
    {
        $this->get('/')->assertOk()->assertSee('cocok');
        $this->actingAs($this->staff())->get('/dashboard')->assertOk()->assertSee('Catat cepat');
        $this->get('/produk')->assertOk()->assertSee('MNM-001');
        $this->get('/produk/MNM-001')->assertOk()->assertSee('Riwayat mutasi');
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Nilai persediaan');
    }

    public function test_staff_cannot_reach_admin_areas(): void
    {
        $this->get('/produk')->assertRedirect('/login');
        $this->actingAs($this->staff());
        $this->get('/admin/purchase-orders')->assertForbidden();
        $this->get('/admin/products/create')->assertForbidden();
        $this->post('/admin/suppliers', [])->assertForbidden();
    }

    public function test_movements_update_stock_and_ledger(): void
    {
        $p = $this->product('MNM-002');
        $start = $p->stock;
        $this->actingAs($this->staff());

        $this->post('/produk/MNM-002/mutasi', ['type' => 'in', 'qty' => 10, 'reference' => 'SJ-1'])->assertSessionHas('ok');
        $this->post('/produk/MNM-002/mutasi', ['type' => 'out', 'qty' => 4])->assertSessionHas('ok');
        $this->assertSame($start + 6, $p->fresh()->stock);

        $last = $p->movements()->first();
        $this->assertSame(-4, $last->qty);
        $this->assertSame($start + 6, $last->stock_after);
        $this->assertSame($this->staff()->id, $last->user_id);
    }

    public function test_stock_can_never_go_negative(): void
    {
        $p = $this->product('MNM-002');
        $this->actingAs($this->staff())->post('/produk/MNM-002/mutasi', ['type' => 'out', 'qty' => $p->stock + 1])->assertSessionHasErrors('qty');
        $this->post('/produk/MNM-002/mutasi', ['type' => 'out', 'qty' => 0])->assertSessionHasErrors('qty');
        $this->assertSame($p->stock, $p->fresh()->stock);
    }

    public function test_adjustment_records_difference_and_requires_reason(): void
    {
        $p = $this->product('ATK-001');
        $this->actingAs($this->staff());
        $this->post('/produk/ATK-001/mutasi', ['type' => 'adjust', 'qty' => 5])->assertSessionHasErrors('note');
        $this->post('/produk/ATK-001/mutasi', ['type' => 'adjust', 'qty' => 5, 'note' => 'Opname'])->assertSessionHas('ok');
        $this->assertSame(5, $p->fresh()->stock);
        $this->assertSame(5 - $p->stock, $p->movements()->first()->qty);
    }

    public function test_purchase_order_flow_adds_stock_on_receive(): void
    {
        $supplier = Supplier::firstWhere('name', 'CV Pena Jaya');
        $p = $this->product('ATK-003');
        $start = $p->stock;
        $this->actingAs($this->admin());

        $this->post('/admin/purchase-orders', ['supplier_id' => $supplier->id, 'qty' => [$this->product('MNM-001')->id => 5]])->assertSessionHasErrors('qty');
        $this->post('/admin/purchase-orders', ['supplier_id' => $supplier->id, 'qty' => [$p->id => 30]])->assertRedirect();
        $po = PurchaseOrder::latest('id')->first();
        $this->assertSame('draft', $po->status);

        $this->patch("/admin/purchase-orders/{$po->id}", ['action' => 'receive'])->assertStatus(422);
        $this->patch("/admin/purchase-orders/{$po->id}", ['action' => 'order']);
        $this->assertNotNull($po->fresh()->expected_at);
        $this->patch("/admin/purchase-orders/{$po->id}", ['action' => 'receive'])->assertRedirect();

        $this->assertSame('received', $po->fresh()->status);
        $this->assertSame($start + 30, $p->fresh()->stock);
        $this->assertSame($po->code, $p->movements()->first()->reference);
        $this->patch("/admin/purchase-orders/{$po->id}", ['action' => 'cancel'])->assertStatus(422);
    }

    public function test_admin_product_crud_never_edits_stock_directly(): void
    {
        $this->actingAs($this->admin());
        $data = ['sku' => 'snk-099', 'name' => 'Emping melinjo', 'category' => 'Makanan ringan', 'unit' => 'pak', 'cost' => 20000, 'price' => 18000, 'min_stock' => 10];
        $this->post('/admin/products', $data)->assertSessionHasErrors('price');
        $this->post('/admin/products', ['price' => 26000, 'opening_stock' => 40] + $data)->assertRedirect('/produk/SNK-099');
        $p = $this->product('SNK-099');
        $this->assertSame(40, $p->stock);
        $this->assertSame(1, $p->movements()->count());

        $this->post('/admin/products', ['price' => 26000] + $data)->assertSessionHasErrors('sku');
        $this->put('/admin/products/SNK-099', ['price' => 27000, 'stock' => 999] + $data)->assertRedirect();
        $this->assertSame(40, $p->fresh()->stock);
        $this->assertSame(27000, $p->fresh()->price);

        $this->delete('/admin/products/SNK-099')->assertSessionHas('error');
        $p->move('out', 40, $this->admin());
        $this->delete('/admin/products/SNK-099')->assertRedirect('/produk');
        $this->assertModelMissing($p);
    }

    public function test_supplier_with_history_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin());
        $this->delete('/admin/suppliers/'.Supplier::firstWhere('name', 'PT Beras Makmur')->id)->assertSessionHas('error');
        $this->post('/admin/suppliers', ['name' => 'CV Baru', 'contact_name' => 'A', 'phone' => 'abc', 'email' => 'x', 'city' => 'Solo', 'lead_days' => 2])->assertSessionHasErrors(['phone', 'email']);
    }
}
