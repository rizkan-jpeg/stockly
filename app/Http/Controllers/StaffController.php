<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function __invoke(Request $request)
    {
        $low = Product::low()->orderByRaw('stock * 1.0 / max(min_stock, 1)')->take(8)->get();
        $mine = StockMovement::with('product')->where('user_id', $request->user()->id)->latest()->take(8)->get();
        $today = StockMovement::whereDate('created_at', today())->where('user_id', $request->user()->id)->count();
        $products = Product::orderBy('name')->get(['id', 'sku', 'name', 'unit', 'stock']);

        return view('dashboard.user', compact('low', 'mine', 'today', 'products'));
    }
}
