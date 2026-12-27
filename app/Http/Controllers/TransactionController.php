<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function pos()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END')
            ->orderBy('name')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('transactions.pos', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,qris',
            'paid_amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        try {
            $sale = DB::transaction(function () use ($data) {
                $subtotal = 0;
                $lines = [];

                foreach ($data['items'] as $line) {
                    $product = Product::whereKey($line['id'])->lockForUpdate()->firstOrFail();

                    if (! $product->is_active || $product->stock < $line['quantity']) {
                        throw new \RuntimeException('Stok ' . $product->name . ' tidak mencukupi. Tersedia ' . $product->stock . '.');
                    }

                    $sum = (float) $product->price * (int) $line['quantity'];
                    $subtotal += $sum;
                    $lines[] = [$product, (int) $line['quantity'], $sum];
                }

                $discount = min((float) ($data['discount'] ?? 0), $subtotal);
                $total = max(0, $subtotal - $discount);

                $paid = (float) $data['paid_amount'];
                if ($data['payment_method'] === 'qris') {
                    $paid = $total;
                }

                if ($paid < $total) {
                    throw new \RuntimeException('Nominal pembayaran kurang dari total belanja.');
                }

                $sale = Sale::create([
                    'invoice_number' => 'TRX-' . now()->format('ymd') . '-' . strtoupper(Str::random(4)),
                    'cashier_id' => auth()->id(),
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => $total,
                    'payment_method' => $data['payment_method'],
                    'paid_amount' => $paid,
                    'change_amount' => $paid - $total,
                    'status' => 'completed',
                    'notes' => $data['notes'] ?? null,
                ]);

                foreach ($lines as [$product, $qty, $sum]) {
                    $sale->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $qty,
                        'subtotal' => $sum,
                    ]);
                    $product->decrement('stock', $qty);
                }

                return $sale;
            });

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Transaksi berhasil disimpan.',
                    'sale' => [
                        'id' => $sale->id,
                        'invoice_number' => $sale->invoice_number,
                        'total' => (float) $sale->total,
                        'paid_amount' => (float) $sale->paid_amount,
                        'change_amount' => (float) $sale->change_amount,
                        'payment_method' => $sale->payment_method,
                        'receipt_url' => route('transactions.show', $sale),
                    ],
                ]);
            }

            return redirect()
                ->route('transactions.show', $sale)
                ->with('success', 'Transaksi berhasil disimpan.');
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        $sales = Sale::with('cashier')
            ->withSum('items', 'quantity')
            ->when($request->search, fn ($q) => $q->where('invoice_number', 'like', '%' . $request->search . '%'))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->payment_method, fn ($q) => $q->where('payment_method', $request->payment_method))
            ->when($request->from, fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->to, fn ($q) => $q->whereDate('created_at', '<=', $request->to))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('transactions.index', compact('sales'));
    }

    public function show(Sale $transaction)
    {
        $transaction->load('items', 'cashier');

        return view('transactions.show', compact('transaction'));
    }

    public function cancel(Sale $transaction)
    {
        if ($transaction->status !== 'completed') {
            return back()->with('error', 'Transaksi tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($transaction) {
            foreach ($transaction->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }
            $transaction->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Transaksi dibatalkan dan stok dikembalikan.');
    }
}
