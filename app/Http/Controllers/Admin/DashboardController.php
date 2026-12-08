<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'value' => (int) Product::sum(\DB::raw('stock * cost')),
            'skus' => Product::count(),
            'low' => Product::low()->count(),
            'open_po' => PurchaseOrder::where('status', 'ordered')->count(),
        ];
        $days = collect(range(13, 0))->map(fn ($d) => today()->subDays($d));
        $raw = StockMovement::where('created_at', '>=', today()->subDays(13))->whereIn('type', ['in', 'out'])->get(['type', 'qty', 'created_at'])
            ->groupBy(fn ($m) => $m->created_at->toDateString());
        $flow = $days->map(fn ($d) => [
            'date' => $d,
            'in' => ($raw[$d->toDateString()] ?? collect())->where('type', 'in')->sum('qty'),
            'out' => -($raw[$d->toDateString()] ?? collect())->where('type', 'out')->sum('qty'),
        ]);
        $low = Product::with('supplier')->low()->orderByRaw('stock * 1.0 / max(min_stock, 1)')->take(6)->get();
        $recent = StockMovement::with(['product', 'user'])->latest()->latest('id')->take(7)->get();
        $byCategory = Product::selectRaw('category, sum(stock * cost) as value')->groupBy('category')->orderByDesc('value')->get();
        $incoming = PurchaseOrder::with(['supplier', 'items'])->where('status', 'ordered')->orderBy('expected_at')->take(4)->get();

        return view('dashboard.admin', compact('stats', 'flow', 'low', 'recent', 'byCategory', 'incoming'));
    }
}
