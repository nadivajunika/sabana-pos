@extends('layouts.app')
@section('title', 'Manajemen Kategori')
@section('heading', 'Manajemen Kategori')

@section('content')
    <div class="page-head">
        <div>
            <h1>Manajemen Kategori</h1>
            <p class="muted">Kelola kategori produk menu Sabana Fried Chicken.</p>
        </div>
        <a class="btn primary" href="{{ route('categories.create') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Kategori
        </a>
    </div>

    <div class="panel">
        <form class="filters filters-inline" method="GET" action="{{ route('categories.index') }}">
            <input name="search" value="{{ request('search') }}" placeholder="Cari kategori...">
            <button class="btn secondary" type="submit">Cari</button>
            @if(request('search'))
                <a class="btn secondary" href="{{ route('categories.index') }}">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Produk</th>
                        <th>Status</th>
                        <th style="width:110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $c)
                        <tr>
                            <td><b>{{ $c->name }}</b></td>
                            <td>{{ $c->description ?: '-' }}</td>
                            <td>{{ $c->products_count }} produk</td>
                            <td>
                                <span class="status {{ $c->is_active ? 'completed' : 'cancelled' }}">
                                    {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="action-icon-btn" href="{{ route('categories.edit', $c) }}" title="Edit kategori" aria-label="Edit {{ $c->name }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirmDelete()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-icon-btn danger" title="Hapus kategori" aria-label="Hapus {{ $c->name }}">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links() }}
    </div>
@endsection
