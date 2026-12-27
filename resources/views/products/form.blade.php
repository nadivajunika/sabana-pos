@extends('layouts.app')
@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')
@section('heading', 'Manajemen Produk')

@section('content')
    <div class="form-panel">
        <h1>{{ isset($product) ? 'Edit Produk' : 'Tambah Produk' }}</h1>
        <p class="muted">Lengkapi informasi menu dan foto produk Sabana di bawah ini.</p>

        <form method="POST" enctype="multipart/form-data" action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}">
            @csrf
            @if(isset($product))
                @method('PUT')
            @endif

            <div class="form-grid">
                <div>
                    <label for="nameInput">Nama Produk *</label>
                    <input id="nameInput" name="name" value="{{ old('name', $product->name ?? '') }}" placeholder="Contoh: Ayam Original" required>
                </div>

                <div>
                    <label for="categoryInput">Kategori *</label>
                    <select id="categoryInput" name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? '') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="priceInput">Harga Jual (Rp) *</label>
                    <input id="priceInput" type="number" min="1" name="price" value="{{ old('price', isset($product) ? (int) $product->price : '') }}" required>
                </div>

                <div>
                    <label for="stockInput">Stok *</label>
                    <input id="stockInput" type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required>
                </div>

                <div class="span-2">
                    <label for="descInput">Deskripsi</label>
                    <textarea id="descInput" name="description" placeholder="Deskripsi singkat menu...">{{ old('description', $product->description ?? '') }}</textarea>
                </div>

                <div>
                    <label for="statusInput">Status</label>
                    <select id="statusInput" name="is_active">
                        <option value="1" @selected(old('is_active', $product->is_active ?? 1) == 1)>Aktif</option>
                        <option value="0" @selected(old('is_active', $product->is_active ?? 1) == 0)>Nonaktif</option>
                    </select>
                </div>

                <div class="span-2">
                    <label>Foto Produk</label>
                    <div class="image-picker-box">
                        <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                            <div class="product-visual md {{ isset($product) && $product->image_url ? 'has-photo' : 'is-placeholder' }}" id="previewBox" style="width:68px;height:68px;">
                                @if(isset($product) && $product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" id="previewImg">
                                @else
                                    <span class="muted" id="previewPlaceholder" style="font-size:10px;text-align:center;padding:4px;">Belum ada foto</span>
                                @endif
                            </div>

                            <div style="flex:1;min-width:220px;">
                                <input type="file" name="image_file" id="imageFileInput" accept="image/jpeg,image/png,image/webp" style="padding:7px;">
                                <small class="muted">Upload JPG/PNG/WEBP (maks. 2MB), atau pilih foto menu Sabana di bawah.</small>
                                @if(isset($product) && $product->image)
                                    <label style="display:inline-flex;align-items:center;gap:6px;margin-top:8px;font-weight:500;cursor:pointer;">
                                        <input type="checkbox" name="remove_image" value="1" style="width:auto;min-height:auto;">
                                        Gunakan placeholder rapi (hapus foto saat ini)
                                    </label>
                                @endif
                            </div>
                        </div>

                        <div style="margin-top:12px;">
                            <small style="font-weight:700;color:var(--ink-soft);">Galeri Foto Menu Sabana:</small>
                            <div class="preset-grid">
                                @foreach($presetImages as $path => $label)
                                    <label class="preset-option">
                                        <input
                                            type="radio"
                                            name="image_preset"
                                            value="{{ $path }}"
                                            @checked(old('image_preset', $product->image ?? '') === $path)
                                            onchange="previewPreset('{{ asset($path) }}', '{{ $label }}')"
                                        >
                                        <span class="preset-card">
                                            <img src="{{ asset($path) }}" alt="{{ $label }}">
                                            <span>{{ $label }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a class="btn secondary" href="{{ route('products.index') }}">Batal</a>
                <button class="btn primary" type="submit">Simpan Produk</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
const previewBox = document.getElementById('previewBox');
const fileInput = document.getElementById('imageFileInput');

function showPreviewSrc(src, alt) {
    previewBox.classList.remove('is-placeholder');
    previewBox.classList.add('has-photo');
    previewBox.innerHTML = `<img src="${src}" alt="${alt || 'Preview'}">`;
}

function previewPreset(src, label) {
    if (fileInput) fileInput.value = '';
    showPreviewSrc(src, label);
}

if (fileInput) {
    fileInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        document.querySelectorAll('input[name="image_preset"]').forEach(r => r.checked = false);
        const reader = new FileReader();
        reader.onload = e => showPreviewSrc(e.target.result, file.name);
        reader.readAsDataURL(file);
    });
}
</script>
@endpush
