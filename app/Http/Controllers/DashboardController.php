<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $todaySales = Sale::whereDate('created_at', $today)->where('status', 'completed');
        $total = (float) (clone $todaySales)->sum('total');
        $count = (clone $todaySales)->count();
        $items = (int) (clone $todaySales)->withSum('items', 'quantity')->get()->sum('items_sum_quantity');
        $expenses = (float) Expense::whereDate('expense_date', $today)->sum('amount');
        $profit = $total - $expenses;

        $yesterdaySales = Sale::whereDate('created_at', $yesterday)->where('status', 'completed');
        $yesterdayTotal = (float) (clone $yesterdaySales)->sum('total');
        $yesterdayCount = (clone $yesterdaySales)->count();
        $yesterdayItems = (int) (clone $yesterdaySales)->withSum('items', 'quantity')->get()->sum('items_sum_quantity');
        $yesterdayExpenses = (float) Expense::whereDate('expense_date', $yesterday)->sum('amount');
        $yesterdayProfit = $yesterdayTotal - $yesterdayExpenses;

        $range = in_array((int) $request->input('range', 7), [7, 14, 30], true)
            ? (int) $request->input('range', 7)
            : 7;

        $startDate = now()->subDays($range - 1)->startOfDay();
        $rawChart = Sale::selectRaw('DATE(created_at) as day, SUM(total) as total, COUNT(*) as trx_count')
            ->where('status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $chart = collect();
        for ($i = $range - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->toDateString();
            $row = $rawChart->get($key);
            $chart->push((object) [
                'day' => $key,
                'label' => $date->translatedFormat('D d/m'),
                'short_label' => $date->translatedFormat('d/m'),
                'total' => $row ? (float) $row->total : 0.0,
                'trx_count' => $row ? (int) $row->trx_count : 0,
            ]);
        }

        $low = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(5)
            ->get();

        $recent = Sale::with('cashier')
            ->withSum('items', 'quantity')
            ->latest()
            ->take(6)
            ->get();

        $topItemsRaw = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.status', 'completed')
            ->select(
                'sale_items.product_id',
                'sale_items.product_name',
                DB::raw('SUM(sale_items.quantity) as total_qty'),
                DB::raw('SUM(sale_items.subtotal) as total_revenue')
            )
            ->groupBy('sale_items.product_id', 'sale_items.product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $topProductIds = $topItemsRaw->pluck('product_id')->filter()->all();
        $productMap = Product::whereIn('id', $topProductIds)->get()->keyBy('id');

        $topProducts = $topItemsRaw->map(function ($row) use ($productMap) {
            $product = $row->product_id ? $productMap->get($row->product_id) : null;

            return (object) [
                'name' => $row->product_name,
                'total_qty' => (int) $row->total_qty,
                'total_revenue' => (float) $row->total_revenue,
                'image_url' => $product?->image_url,
            ];
        });

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $monthRevenue = (float) Sale::whereBetween('created_at', [$monthStart, $monthEnd])
            ->where('status', 'completed')
            ->sum('total');
        $monthExpenses = (float) Expense::whereBetween('expense_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->sum('amount');
        $monthProfit = $monthRevenue - $monthExpenses;

        return view('dashboard.index', compact(
            'total',
            'count',
            'items',
            'expenses',
            'profit',
            'yesterdayTotal',
            'yesterdayCount',
            'yesterdayItems',
            'yesterdayProfit',
            'range',
            'chart',
            'low',
            'recent',
            'topProducts',
            'monthRevenue',
            'monthExpenses',
            'monthProfit'
        ));
    }
}
