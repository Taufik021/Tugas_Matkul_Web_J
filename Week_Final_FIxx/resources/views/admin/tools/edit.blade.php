@extends('layouts.app')

@section('title', 'Edit ' . $tool->name . ' | Admin BangunSewa')
@section('robots', 'noindex, follow')

@section('content')
    <div class="container-narrow page-head">
        <a href="{{ route('admin.tools.index') }}" class="back-link">← Kembali ke daftar alat</a>
        <div style="margin-top:22px">
            <span class="eyebrow">Perbarui alat</span>
            <h1>Edit {{ $tool->name }}</h1>
            <p>Ubah kategori, harga sewa harian, deskripsi, atau ganti foto alat.</p>
        </div>
    </div>

    <div class="container-narrow" style="padding-bottom:80px">
        <form action="{{ route('admin.tools.update', $tool) }}" method="POST" enctype="multipart/form-data" class="panel form">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Nama alat bangunan <span class="req">*</span></label>
                <input id="name" name="name" value="{{ old('name', $tool->name) }}" maxlength="120" required class="input">
                @error('name') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="row-2">
                <div class="field">
                    <label for="price_per_day">Harga sewa per hari (Rp) <span class="req">*</span></label>
                    <input id="price_per_day" name="price_per_day" type="number" value="{{ old('price_per_day', $tool->price_per_day) }}" min="1000" step="1000" required class="input">
                    @error('price_per_day') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="stock">Jumlah stok unit <span class="req">*</span></label>
                    <input id="stock" name="stock" type="number" value="{{ old('stock', $tool->stock) }}" min="0" max="1000" required class="input">
                    <p class="hint">Banyaknya unit alat ini yang tersedia untuk disewa bersamaan.</p>
                    @error('stock') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="field">
                <label for="category_id">Kategori <span class="req">*</span></label>
                <select id="category_id" name="category_id" required class="select">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $tool->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi &amp; kegunaan <span class="req">*</span></label>
                <textarea id="description" name="description" rows="4" required class="textarea">{{ old('description', $tool->description) }}</textarea>
                @error('description') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <span class="label">Foto saat ini</span>
                @if ($tool->resolved_image_url)
                    <img src="{{ $tool->resolved_image_url }}" alt="{{ $tool->name }}" width="400" height="288" loading="lazy" class="current-image">
                @else
                    <p class="note-box">Belum ada foto untuk alat ini.</p>
                @endif

                <span class="label" style="margin-top:6px">Ganti foto <span class="muted" style="font-weight:500">(opsional)</span></span>
                <label for="image" class="dropzone">
                    <span class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m0 0-4 4m4-4 4 4M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                    </span>
                    <strong>Klik untuk memilih foto pengganti</strong>
                    <span class="sub">Format gambar · Maksimal 2048 KB</span>
                    <input id="image" name="image" type="file" accept="image/*" class="sr-only">
                </label>
                <p id="image-name" class="file-name hidden"></p>
                <img id="image-preview" alt="Pratinjau foto pengganti" width="400" height="288" class="preview hidden">
                @error('image') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.tools.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    @include('partials.image-preview')
@endpush
