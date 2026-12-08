<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MovementController extends Controller
{
    public function index(Request $request)
    {
        $type = array_key_exists($request->query('type'), StockMovement::TYPES) ? $request->query('type') : null;
        $mine = $request->boolean('mine');
        $movements = StockMovement::with(['product', 'user'])
            ->when($type, fn ($q) => $q->where('type', $type))
            ->when($mine, fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()->latest('id')->paginate(25)->withQueryString();

        return view('movements.index', compact('movements', 'type', 'mine'));
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(StockMovement::TYPES))],
            'qty' => ['required', 'integer', $request->input('type') === 'adjust' ? 'min:0' : 'min:1', 'max:100000'],
            'reference' => ['nullable', 'string', 'max:40'],
            'note' => ['nullable', 'string', 'max:160', Rule::requiredIf($request->input('type') === 'adjust')],
        ], ['note.required' => 'Tulis alasan penyesuaian (mis. hasil stock opname, barang rusak).']);

        $m = $product->move($data['type'], (int) $data['qty'], $request->user(), $data['reference'] ?? null, $data['note'] ?? null);
        $sign = $m->qty > 0 ? '+' : '';

        return back()->with('ok', "{$product->name}: {$sign}{$m->qty} {$product->unit}, stok sekarang {$m->stock_after}.");
    }
}
