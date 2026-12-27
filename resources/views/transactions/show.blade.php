@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('heading', 'Detail Transaksi')

@section('content')
    <div class="form-panel receipt">
        <div class="receipt-head">
            @include('partials.sabana-logo', ['size' => 'lg', 'centered' => true, 'showSubtext' => false])
            <h1>Struk Pembayaran</h1>
            <p class="muted">SABANA FRIED CHICKEN</p>
        </div>

        <div class="receipt-meta">
            <span>No. Transaksi</span><b>{{ $transaction->invoice_number }}</b>
            <span>Tanggal &amp; Waktu</span><b>{{ $transaction->created_at->format('d/m/Y H:i') }}</b>
            <span>Kasir</span><b>{{ $transaction->cashier->name }}</b>
            <span>Status</span>
            <b>
                <span class="status {{ $transaction->status }}">
                    {{ $transaction->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
                </span>
            </b>
        </div>

        <hr>

        @foreach($transaction->items as $item)
            <div class="receipt-line">
                <span>
                    {{ $item->product_name }}
                    <small style="color:var(--muted);">({{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }})</small>
                </span>
                <b>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</b>
            </div>
        @endforeach

        <hr>

        <div class="receipt-line">
            <span>Subtotal</span>
            <b>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</b>
        </div>
        @if((float) $transaction->discount > 0)
            <div class="receipt-line">
                <span>Diskon</span>
                <b class="text-danger">- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</b>
            </div>
        @endif
        <div class="receipt-line" style="font-size:15px;">
            <span><strong>Total Pembayaran</strong></span>
            <strong style="color:var(--red);">Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong>
        </div>
        <div class="receipt-line">
            <span>Metode Pembayaran</span>
            <b>{{ $transaction->payment_method === 'cash' ? 'Tunai' : 'QRIS' }}</b>
        </div>
        <div class="receipt-line">
            <span>Uang Dibayar</span>
            <b>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</b>
        </div>
        <div class="receipt-line">
            <span>Kembalian</span>
            <b class="text-success">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</b>
        </div>

        <div class="form-actions">
            <a class="btn secondary" href="{{ route('transactions.index') }}">Kembali</a>
            <button class="btn primary" type="button" onclick="window.print()">Cetak Struk</button>
            @if(auth()->user()->isOwner() && $transaction->status === 'completed')
                <form method="POST" action="{{ route('transactions.cancel', $transaction) }}" onsubmit="return confirm('Batalkan transaksi ini dan kembalikan stok produk?')">
                    @csrf
                    <button class="btn danger" type="submit">Batalkan</button>
                </form>
            @endif
        </div>
    </div>
@endsection
