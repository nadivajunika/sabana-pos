<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function data(Request $request): array
    {
        $from = $request->from ?: now()->startOfMonth()->toDateString();
        $to = $request->to ?: now()->toDateString();
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $sales = Sale::with('cashier')
            ->withSum('items', 'quantity')
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->where('status', 'completed')
            ->when($request->search, fn ($q) => $q->where('invoice_number', 'like', '%' . $request->search . '%'))
            ->latest()
            ->get();

        $expenseList = Expense::with('user')
            ->whereBetween('expense_date', [$from, $to])
            ->latest('expense_date')
            ->get();

        $expenses = (float) $expenseList->sum('amount');

        $dailySales = Sale::selectRaw('DATE(created_at) as day, SUM(total) as total')
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->where('status', 'completed')
            ->groupBy('day')
            ->pluck('total', 'day');

        $dailyExpenses = Expense::selectRaw('expense_date as day, SUM(amount) as total')
            ->whereBetween('expense_date', [$from, $to])
            ->groupBy('day')
            ->pluck('total', 'day');

        $startCarbon = Carbon::parse($from);
        $endCarbon = Carbon::parse($to);
        if ($startCarbon->diffInDays($endCarbon) > 31) {
            $startCarbon = $endCarbon->copy()->subDays(30);
        }

        $chartSeries = collect();
        foreach (CarbonPeriod::create($startCarbon, $endCarbon) as $day) {
            $key = $day->toDateString();
            $chartSeries->push((object) [
                'day' => $key,
                'label' => $day->translatedFormat('d/m'),
                'income' => (float) ($dailySales[$key] ?? 0),
                'expense' => (float) ($dailyExpenses[$key] ?? 0),
            ]);
        }

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $monthRevenue = (float) Sale::whereBetween('created_at', [$monthStart, $monthEnd])
            ->where('status', 'completed')
            ->sum('total');
        $monthExpenses = (float) Expense::whereBetween('expense_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->sum('amount');
        $monthProfit = $monthRevenue - $monthExpenses;

        return compact(
            'from',
            'to',
            'sales',
            'expenseList',
            'expenses',
            'chartSeries',
            'monthRevenue',
            'monthExpenses',
            'monthProfit'
        );
    }

    public function index(Request $request)
    {
        $data = $this->data($request);
        $revenue = (float) $data['sales']->sum('total');
        $count = $data['sales']->count();
        $profit = $revenue - $data['expenses'];

        return view('reports.index', $data + compact('revenue', 'count', 'profit'));
    }

    public function csv(Request $request)
    {
        $data = $this->data($request);
        $name = 'laporan-sabana-' . $data['from'] . '-' . $data['to'] . '.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Invoice', 'Tanggal', 'Kasir', 'Metode', 'Total', 'Status']);
            foreach ($data['sales'] as $sale) {
                fputcsv($out, [
                    $sale->invoice_number,
                    $sale->created_at->format('d-m-Y H:i'),
                    $sale->cashier->name,
                    strtoupper($sale->payment_method),
                    $sale->total,
                    $sale->status,
                ]);
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $request)
    {
        $data = $this->data($request);
        $data['revenue'] = (float) $data['sales']->sum('total');
        $data['profit'] = $data['revenue'] - $data['expenses'];

        $pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download('laporan-sabana-' . $data['from'] . '-' . $data['to'] . '.pdf');
    }
}
