@extends('layouts.app')

@section('title', 'Tambah Alat Sewa | Admin BangunSewa')
@section('robots', 'noindex, follow')

@section('content')
    <div class="container-narrow page-head">
        <a href="{{ route('admin.tools.index') }}" class="back-link">← Kembali ke daftar alat</a>
        <div style="margin-top:22px">
            <span class="eyebrow">Alat baru</span>
            <h1>Tambah Alat Bangunan</h1>
            <p>Masukkan detail alat, kategori, harga sewa harian, dan unggah foto alat.</p>
        </div>
    </div>

    <div class="container-narrow" style="padding-bottom:80px">
        <form action="{{ route('admin.tools.store') }}" method="POST" enctype="multipart/form-data" class="panel form">
            @csrf

            <div class="field">
                <label for="name">Nama alat bangunan <span class="req">*</span></label>
                <input id="name" name="name" value="{{ old('name') }}" maxlength="120" required class="input" placeholder="Contoh: Bor Beton Rotary Hammer">
                @error('name') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="row-2">
                <div class="field">
                    <label for="price_per_day">Harga sewa per hari (Rp) <span class="req">*</span></label>
                    <input id="price_per_day" name="price_per_day" type="number" value="{{ old('price_per_day') }}" min="1000" step="1000" required class="input" placeholder="Contoh: 75000">
                    @error('price_per_day') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="stock">Jumlah stok unit <span class="req">*</span></label>
                    <input id="stock" name="stock" type="number" value="{{ old('stock', 1) }}" min="0" max="1000" required class="input" placeholder="Contoh: 2">
                    <p class="hint">Banyaknya unit alat ini yang tersedia untuk disewa bersamaan.</p>
                    @error('stock') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="field">
                <label for="category_id">Kategori <span class="req">*</span></label>
                <select id="category_id" name="category_id" required class="select">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi &amp; kegunaan <span class="req">*</span></label>
                <textarea id="description" name="description" rows="4" required class="textarea" placeholder="Jelaskan kegunaan dan kelengkapan alat...">{{ old('description') }}</textarea>
                @error('description') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <span class="label">Foto alat <span class="req">*</span></span>
                <label for="image" class="dropzone">
                    <span class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m0 0-4 4m4-4 4 4M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                    </span>
                    <strong>Klik untuk memilih foto alat</strong>
                    <span class="sub">Format gambar · Maksimal 2048 KB</span>
                    <input id="image" name="image" type="file" accept="image/*" required class="sr-only">
                </label>
                <p id="image-name" class="file-name hidden"></p>
                <img id="image-preview" alt="Pratinjau foto alat" width="400" height="288" class="preview hidden">
                @error('image') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.tools.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Alat</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    @include('partials.image-preview')
@endpush
