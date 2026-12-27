@extends('layouts.app')
@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')
@section('heading', 'Manajemen Kategori')

@section('content')
    <div class="form-panel">
        <h1>{{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>
        <p class="muted">Atur kategori untuk pengelompokan menu kasir Sabana.</p>

        <form method="POST" action="{{ isset($category) ? route('categories.update', $category) : route('categories.store') }}">
            @csrf
            @if(isset($category))
                @method('PUT')
            @endif

            <label for="catName">Nama Kategori *</label>
            <input id="catName" name="name" value="{{ old('name', $category->name ?? '') }}" placeholder="Contoh: Ayam Goreng" required>

            <label for="catDesc">Deskripsi</label>
            <textarea id="catDesc" name="description" placeholder="Keterangan kategori...">{{ old('description', $category->description ?? '') }}</textarea>

            <label for="catStatus">Status</label>
            <select id="catStatus" name="is_active">
                <option value="1" @selected(old('is_active', $category->is_active ?? 1) == 1)>Aktif</option>
                <option value="0" @selected(old('is_active', $category->is_active ?? 1) == 0)>Nonaktif</option>
            </select>

            <div class="form-actions">
                <a class="btn secondary" href="{{ route('categories.index') }}">Batal</a>
                <button class="btn primary" type="submit">Simpan Kategori</button>
            </div>
        </form>
    </div>
@endsection
