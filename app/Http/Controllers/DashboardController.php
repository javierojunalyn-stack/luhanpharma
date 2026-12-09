<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\StockIn;
use App\Models\Supplier;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ---- Mga card ----
        $salesMonth = Sale::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $lastMonth = now()->subMonthNoOverflow();
        $salesLastMonth = Sale::whereYear('created_at', $lastMonth->year)
            ->whereMonth('created_at', $lastMonth->month)
            ->sum('total');

        $salesChange = $salesLastMonth > 0
            ? round((($salesMonth - $salesLastMonth) / $salesLastMonth) * 100, 1)
            : null;

        // ---- Stock status ----
        $inStock = Medicine::where('stock', '>=', 10)->count();
        $lowStockCount = Medicine::whereBetween('stock', [1, 9])->count();
        $outOfStock = Medicine::where('stock', 0)->count();
        $totalMed = $inStock + $lowStockCount + $outOfStock;
        $inStockPct = $totalMed > 0 ? round($inStock / $totalMed * 100) : 0;

        // ---- Expiring soon ----
        $expiring = Medicine::where('expiry_date', '<=', now()->addDays(30))
            ->orderBy('expiry_date')
            ->take(3)
            ->get();

        // ---- Recent transactions (benta + stock-in) ----
        $sales = Sale::latest()->take(5)->get()->map(fn ($s) => (object) [
            'date' => $s->created_at,
            'code' => 'SALE-' . str_pad($s->id, 4, '0', STR_PAD_LEFT),
            'type' => 'Sale',
            'amount' => '₱' . number_format($s->total, 2),
            'url' => route('sales.show', $s),
        ]);

        $stocks = StockIn::latest()->take(5)->get()->map(fn ($s) => (object) [
            'date' => $s->created_at,
            'code' => 'STK-' . str_pad($s->id, 4, '0', STR_PAD_LEFT),
            'type' => 'Stock-In',
            'amount' => $s->quantity . ' pcs',
            'url' => route('stock-ins.index'),
        ]);

        $recent = $sales->concat($stocks)->sortByDesc('date')->take(5)->values();

        // ---- Chart: This Month (bawat linggo) ----
        $monthRows = Sale::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->get(['total', 'created_at']);

        $weekData = collect(range(1, 5))->map(fn ($w) => (float) $monthRows
            ->filter(fn ($s) => min((int) ceil($s->created_at->day / 7), 5) === $w)
            ->sum('total'))->all();

        // ---- Chart: Last 7 Days ----
        $weekRows = Sale::where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get(['total', 'created_at']);
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i));

        // ---- Chart: This Year (bawat buwan) ----
        $yearRows = Sale::whereYear('created_at', now()->year)->get(['total', 'created_at']);
        $months = collect(range(1, 12));

        $chart = [
            'month' => [
                'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5'],
                'data' => $weekData,
            ],
            'week' => [
                'labels' => $days->map(fn ($d) => $d->format('M d'))->all(),
                'data' => $days->map(fn ($d) => (float) $weekRows
                    ->filter(fn ($s) => $s->created_at->isSameDay($d))
                    ->sum('total'))->all(),
            ],
            'year' => [
                'labels' => $months->map(fn ($m) => Carbon::create(now()->year, $m, 1)->format('M'))->all(),
                'data' => $months->map(fn ($m) => (float) $yearRows
                    ->filter(fn ($s) => $s->created_at->month === $m)
                    ->sum('total'))->all(),
            ],
        ];

        return view('dashboard', [
            'medicineCount' => Medicine::count(),
            'inventoryTotal' => Medicine::sum('stock'),
            'salesMonth' => $salesMonth,
            'salesChange' => $salesChange,
            'supplierCount' => Supplier::count(),
            'inStock' => $inStock,
            'lowStockCount' => $lowStockCount,
            'outOfStock' => $outOfStock,
            'inStockPct' => $inStockPct,
            'expiring' => $expiring,
            'recent' => $recent,
            'chart' => $chart,
        ]);
    }
}