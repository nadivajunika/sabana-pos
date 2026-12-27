@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('heading', 'Riwayat Transaksi')

@section('content')
    <div class="page-head">
        <div>
            <h1>Riwayat Transaksi</h1>
            <p class="muted">Lihat semua transaksi penjualan gerai Sabana Fried Chicken.</p>
        </div>
        <a class="btn primary" href="{{ route('transactions.pos') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Transaksi Baru
        </a>
    </div>

    <div class="panel">
        <form class="filters filters-inline" method="GET" action="{{ route('transactions.index') }}">
            <input name="search" value="{{ request('search') }}" placeholder="Cari nomor transaksi...">
            <div class="filter-field">
                <label>Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}">
            </div>
            <div class="filter-field">
                <label>Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}">
            </div>
            <select name="payment_method">
                <option value="">Semua Metode</option>
                <option value="cash" @selected(request('payment_method') === 'cash')>Tunai</option>
                <option value="qris" @selected(request('payment_method') === 'qris')>QRIS</option>
            </select>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
            </select>
            <button class="btn secondary" type="submit">Filter</button>
            @if(request()->hasAny(['search', 'from', 'to', 'status', 'payment_method']))
                <a class="btn secondary" href="{{ route('transactions.index') }}">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal &amp; Waktu</th>
                        <th>Kasir</th>
                        <th>Jumlah Item</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $s)
                        <tr>
                            <td><b>{{ $s->invoice_number }}</b></td>
                            <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $s->cashier->name }}</td>
                            <td>{{ (int) ($s->items_sum_quantity ?? 0) }} item</td>
                            <td><b>Rp {{ number_format($s->total, 0, ',', '.') }}</b></td>
                            <td>{{ $s->payment_method === 'cash' ? 'Tunai' : 'QRIS' }}</td>
                            <td>
                                <span class="status {{ $s->status }}">
                                    {{ $s->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
                                </span>
                            </td>
                            <td>
                                <a class="btn primary sm" href="{{ route('transactions.show', $s) }}">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">Tidak ada transaksi ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $sales->links() }}
    </div>
@endsection
