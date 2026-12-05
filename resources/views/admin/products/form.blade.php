@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('heading', $product->exists ? 'Edit produk' : 'Tambah produk')

@section('content')
<section class="admin-panel form-panel">
    <div class="panel-heading"><div><p class="panel-eyebrow">Katalog Bloomora</p><h2>{{ $product->exists ? 'Perbarui detail bunga' : 'Isi detail bunga baru' }}</h2></div><a href="{{ route('admin.products.index') }}" class="text-link">← Kembali</a></div>
    <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label" for="name">Nama produk</label><input id="name" name="name" class="form-control" value="{{ old('name', $product->name) }}" maxlength="150" required></div>
            <div class="col-md-4"><label class="form-label" for="category_id">Kategori</label><select id="category_id" name="category_id" class="form-select" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label" for="price">Harga (Rp)</label><input id="price" type="number" name="price" class="form-control" min="0" step="1000" value="{{ old('price', $product->price) }}" required></div>
            <div class="col-12"><label class="form-label" for="description">Deskripsi</label><textarea id="description" name="description" rows="4" maxlength="2000" class="form-control" required>{{ old('description', $product->description) }}</textarea></div>
            <div class="col-12">
                <label class="form-label" for="image_url">URL gambar</label>
                <div class="input-group"><input id="image_url" type="url" name="image_url" class="form-control" value="{{ old('image_url', $product->image_url) }}" maxlength="2048" placeholder="https://images.unsplash.com/..."><button class="btn btn-outline-secondary" type="button" id="searchUnsplash">Cari di Unsplash</button></div>
                <div id="unsplashResults" class="unsplash-results mt-3" aria-live="polite"></div>
                <div class="form-text">Opsional. Jika kosong atau gambar gagal dimuat, gambar fallback akan digunakan.</div>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4"><button class="btn btn-rose" type="submit">{{ $product->exists ? 'Simpan perubahan' : 'Simpan produk' }}</button><a href="{{ route('admin.products.index') }}" class="btn btn-light">Batal</a></div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    document.getElementById('searchUnsplash').addEventListener('click', async function () {
        const query = document.getElementById('name').value.trim();
        const results = document.getElementById('unsplashResults');
        if (!query) {
            results.textContent = 'Isi nama produk terlebih dahulu untuk mencari gambar.';
            return;
        }
        this.disabled = true;
        results.textContent = 'Mencari gambar...';
        try {
            const response = await fetch('{{ route('admin.unsplash.search') }}?q=' + encodeURIComponent(query), {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Pencarian gambar gagal.');
            results.replaceChildren();
            data.images.forEach(function (image) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'unsplash-choice';
                button.title = 'Foto oleh ' + image.credit;
                const img = document.createElement('img');
                img.src = image.url;
                img.alt = image.description;
                button.append(img);
                button.addEventListener('click', function () {
                    document.getElementById('image_url').value = image.url;
                });
                results.append(button);
            });
            if (!data.images.length) results.textContent = 'Tidak ada gambar ditemukan. Coba kata kunci lain.';
        } catch (error) {
            results.textContent = error.message;
        } finally {
            this.disabled = false;
        }
    });
</script>
@endpush
