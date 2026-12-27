@extends('layouts.app')
@section('title', 'Manajemen Produk')
@section('heading', 'Manajemen Produk')

@section('content')
    <div class="page-head">
        <div>
            <h1>Manajemen Produk</h1>
            <p class="muted">Kelola data produk menu dan persediaan Sabana Fried Chicken.</p>
        </div>
        <a class="btn primary" href="{{ route('products.create') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Produk
        </a>
    </div>

    <div class="panel">
        <form class="filters filters-inline" method="GET" action="{{ route('products.index') }}">
            <input name="search" value="{{ request('search') }}" placeholder="Cari nama produk...">
            <select name="category_id">
                <option value="">Semua Kategori</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="stock">
                <option value="">Semua Stok</option>
                <option value="low" @selected(request('stock') === 'low')>Stok Menipis (&le; 10)</option>
                <option value="out" @selected(request('stock') === 'out')>Stok Habis (0)</option>
            </select>
            <select name="sort">
                <option value="">Terbaru</option>
                <option value="price" @selected(request('sort') === 'price')>Harga Terendah</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
                <option value="stock" @selected(request('sort') === 'stock')>Stok Paling Sedikit</option>
            </select>
            <button class="btn secondary" type="submit">Terapkan</button>
            @if(request()->hasAny(['search', 'category_id', 'stock', 'sort']))
                <a class="btn secondary" href="{{ route('products.index') }}">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:74px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="width:110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                        <tr>
                            <td>
                                @include('partials.product-thumb', ['product' => $p, 'size' => 'md'])
                            </td>
                            <td>
                                <b>{{ $p->name }}</b>
                                @if($p->description)
                                    <small>{{ $p->description }}</small>
                                @endif
                            </td>
                            <td>{{ $p->category->name ?? '-' }}</td>
                            <td><b>Rp {{ number_format($p->price, 0, ',', '.') }}</b></td>
                            <td>
                                @if($p->stock <= 5)
                                    <span class="stock-badge">{{ $p->stock }} pcs</span>
                                @elseif($p->stock <= 10)
                                    <span class="stock-badge warn">{{ $p->stock }} pcs</span>
                                @else
                                    <span>{{ $p->stock }} pcs</span>
                                @endif
                            </td>
                            <td>
                                <span class="status {{ $p->is_active ? 'completed' : 'cancelled' }}">
                                    {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="action-icon-btn" href="{{ route('products.edit', $p) }}" title="Edit produk" aria-label="Edit {{ $p->name }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirmDelete()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-icon-btn danger" title="Hapus produk" aria-label="Hapus {{ $p->name }}">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">Produk belum tersedia atau tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links() }}
    </div>
@endsection
