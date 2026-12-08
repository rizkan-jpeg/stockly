<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('products')->withCount(['purchaseOrders as open_po' => fn ($q) => $q->where('status', 'ordered')])->orderBy('name')->get();

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.form', ['supplier' => new Supplier(['lead_days' => 3])]);
    }

    public function store(Request $request)
    {
        Supplier::create($this->validated($request));

        return redirect()->route('admin.suppliers.index')->with('ok', 'Supplier ditambahkan.');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validated($request));

        return redirect()->route('admin.suppliers.index')->with('ok', 'Supplier diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->purchaseOrders()->exists()) {
            return back()->with('error', 'Supplier punya riwayat purchase order dan tidak bisa dihapus.');
        }
        $supplier->delete();

        return redirect()->route('admin.suppliers.index')->with('ok', 'Supplier dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'contact_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'email' => ['required', 'email', 'max:120'],
            'city' => ['required', 'string', 'max:60'],
            'lead_days' => ['required', 'integer', 'between:1,60'],
        ], ['phone.regex' => 'Nomor telepon tidak valid.']);
    }
}
