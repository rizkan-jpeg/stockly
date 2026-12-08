<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists($request->query('status'), PurchaseOrder::STATUSES) ? $request->query('status') : null;
        $orders = PurchaseOrder::with(['supplier', 'items'])->when($status, fn ($q) => $q->where('status', $status))->latest()->get();

        return view('admin.po.index', compact('orders', 'status'));
    }

    public function create(Request $request)
    {
        $supplier = Supplier::find($request->query('supplier')) ?? Supplier::orderBy('name')->first();
        // Suggest every low-stock product from this supplier, topped up to 3x its minimum.
        $products = Product::where('supplier_id', $supplier?->id)->orderBy('name')->get();
        $suggest = $products->filter->isLow()->mapWithKeys(fn ($p) => [$p->id => max(1, $p->min_stock * 3 - $p->stock)]);

        return view('admin.po.create', ['suppliers' => Supplier::orderBy('name')->get(), 'supplier' => $supplier, 'products' => $products, 'suggest' => $suggest]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'expected_at' => ['nullable', 'date', 'after_or_equal:today'],
            'note' => ['nullable', 'string', 'max:200'],
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);
        $lines = collect($data['qty'])->filter(fn ($q) => (int) $q > 0);
        $products = Product::where('supplier_id', $data['supplier_id'])->whereIn('id', $lines->keys())->get()->keyBy('id');
        if ($lines->isEmpty() || $products->count() !== $lines->count()) {
            return back()->withInput()->withErrors(['qty' => 'Isi jumlah minimal satu produk dari supplier ini.']);
        }

        $po = DB::transaction(function () use ($request, $data, $lines, $products) {
            $po = PurchaseOrder::create(['supplier_id' => $data['supplier_id'], 'user_id' => $request->user()->id, 'expected_at' => $data['expected_at'] ?? null, 'note' => $data['note'] ?? null]);
            foreach ($lines as $id => $qty) {
                $po->items()->create(['product_id' => $id, 'qty' => (int) $qty, 'cost' => $products[$id]->cost]);
            }

            return $po;
        });

        return redirect()->route('admin.po.show', $po)->with('ok', "{$po->code} dibuat sebagai draf.");
    }

    public function show(PurchaseOrder $po)
    {
        $po->load(['supplier', 'user', 'items.product']);

        return view('admin.po.show', compact('po'));
    }

    public function update(Request $request, PurchaseOrder $po)
    {
        $action = $request->validate(['action' => ['required', Rule::in(['order', 'receive', 'cancel'])]])['action'];
        $allowed = ['order' => ['draft'], 'receive' => ['ordered'], 'cancel' => ['draft', 'ordered']];
        abort_unless(in_array($po->status, $allowed[$action]), 422, 'Status purchase order tidak bisa diubah ke sana.');

        match ($action) {
            'order' => $po->update(['status' => 'ordered', 'expected_at' => $po->expected_at ?? today()->addDays($po->supplier->lead_days)]),
            'receive' => $po->receive($request->user()),
            'cancel' => $po->update(['status' => 'cancelled']),
        };

        return back()->with('ok', "{$po->code}: ".PurchaseOrder::STATUSES[$po->fresh()->status].'.');
    }
}
