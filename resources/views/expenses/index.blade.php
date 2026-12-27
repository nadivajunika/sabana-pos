@extends('layouts.app')
@section('title', 'Pengeluaran')
@section('heading', 'Pengeluaran')

@section('content')
    <div class="page-head">
        <div>
            <h1>Pengeluaran Operasional</h1>
            <p class="muted">Catat biaya operasional dan pembelian bahan baku Sabana.</p>
        </div>
        @if(auth()->user()->isOwner())
            <a class="btn primary" href="{{ route('expenses.create') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Catat Pengeluaran
            </a>
        @endif
    </div>

    <div class="panel">
        <form class="filters filters-inline" method="GET" action="{{ route('expenses.index') }}">
            <input name="search" value="{{ request('search') }}" placeholder="Cari nama pengeluaran...">
            <select name="category">
                <option value="">Semua Kategori</option>
                @foreach(['Bahan Baku', 'Operasional', 'Transportasi', 'Lainnya'] as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <div class="filter-field">
                <label>Dari</label>
                <input type="date" name="from" value="{{ request('from') }}">
            </div>
            <div class="filter-field">
                <label>Sampai</label>
                <input type="date" name="to" value="{{ request('to') }}">
            </div>
            <button class="btn secondary" type="submit">Filter</button>
            @if(request()->hasAny(['search', 'category', 'from', 'to']))
                <a class="btn secondary" href="{{ route('expenses.index') }}">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Pengeluaran</th>
                        <th>Kategori</th>
                        <th>Dicatat Oleh</th>
                        <th>Nominal</th>
                        @if(auth()->user()->isOwner())
                            <th style="width:90px;">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $e)
                        <tr>
                            <td>{{ $e->expense_date->format('d/m/Y') }}</td>
                            <td>
                                <b>{{ $e->name }}</b>
                                @if($e->notes)
                                    <small>{{ $e->notes }}</small>
                                @endif
                            </td>
                            <td><span class="tag">{{ $e->category }}</span></td>
                            <td>{{ $e->user->name }}</td>
                            <td><b class="text-danger">Rp {{ number_format($e->amount, 0, ',', '.') }}</b></td>
                            @if(auth()->user()->isOwner())
                                <td>
                                    <form method="POST" action="{{ route('expenses.destroy', $e) }}" onsubmit="return confirmDelete()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-icon-btn danger" title="Hapus pengeluaran" aria-label="Hapus {{ $e->name }}">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isOwner() ? 6 : 5 }}" class="empty">Belum ada catatan pengeluaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $expenses->links() }}
    </div>
@endsection
