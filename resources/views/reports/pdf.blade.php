<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { color: #cf2028; margin: 0 0 4px; font-size: 20px; }
        h2 { margin: 0 0 6px; font-size: 14px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e2e5ea; padding: 8px; text-align: left; }
        th { background: #fdecec; color: #8c161b; font-size: 10px; text-transform: uppercase; }
        .summary { margin: 14px 0; padding: 12px; background: #fafbfc; border: 1px solid #e2e5ea; line-height: 1.8; }
    </style>
</head>
<body>
    <h1>SABANA POS – Management System</h1>
    <h2>Laporan Penjualan &amp; Keuangan</h2>
    <p>Periode: <b>{{ $from }}</b> sampai <b>{{ $to }}</b></p>

    <div class="summary">
        Total Penjualan: <b>Rp {{ number_format($revenue, 0, ',', '.') }}</b><br>
        Total Pengeluaran: <b>Rp {{ number_format($expenses, 0, ',', '.') }}</b><br>
        Estimasi Keuntungan: <b>Rp {{ number_format($profit, 0, ',', '.') }}</b>
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Transaksi</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Metode</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $s)
                <tr>
                    <td>{{ $s->invoice_number }}</td>
                    <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $s->cashier->name }}</td>
                    <td>{{ $s->payment_method === 'cash' ? 'Tunai' : 'QRIS' }}</td>
                    <td>Rp {{ number_format($s->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Tidak ada data penjualan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
