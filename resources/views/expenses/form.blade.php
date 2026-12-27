@extends('layouts.app')
@section('title', 'Catat Pengeluaran')
@section('heading', 'Pengeluaran')

@section('content')
    <div class="form-panel">
        <h1>Catat Pengeluaran</h1>
        <p class="muted">Masukkan detail pengeluaran operasional gerai Sabana.</p>

        <form method="POST" action="{{ route('expenses.store') }}">
            @csrf

            <div class="form-grid">
                <div>
                    <label for="expDate">Tanggal *</label>
                    <input id="expDate" type="date" name="expense_date" value="{{ old('expense_date', now()->toDateString()) }}" required>
                </div>

                <div>
                    <label for="expCat">Kategori *</label>
                    <select id="expCat" name="category" required>
                        @foreach(['Bahan Baku', 'Operasional', 'Transportasi', 'Lainnya'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="expName">Nama Pengeluaran *</label>
                    <input id="expName" name="name" value="{{ old('name') }}" placeholder="Contoh: Pembelian minyak goreng" required>
                </div>

                <div>
                    <label for="expAmount">Nominal (Rp) *</label>
                    <input id="expAmount" type="number" min="1" name="amount" value="{{ old('amount') }}" required>
                </div>

                <div class="span-2">
                    <label for="expNotes">Keterangan</label>
                    <textarea id="expNotes" name="notes" placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <a class="btn secondary" href="{{ route('expenses.index') }}">Batal</a>
                <button class="btn primary" type="submit">Simpan Pengeluaran</button>
            </div>
        </form>
    </div>
@endsection
