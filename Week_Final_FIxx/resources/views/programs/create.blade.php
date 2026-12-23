@extends('layouts.app')

@section('title', 'Tambah Promosi | BangunSewa')
@section('description', 'Tambahkan promosi alat elektronik baru di toko BangunSewa lengkap dengan deskripsi dan gambar.')
@section('robots', 'noindex, follow')
@section('canonical', url('/programs/create'))

@section('content')
    <div class="container-narrow page-head">
        <a href="{{ route('programs.index') }}" class="back-link">Kembali</a>
        <div style="margin-top:22px">
            <span class="eyebrow">Promosi baru</span>
            <h1>Tambah Promosi Alat Elektronik</h1>
            <p>Lengkapi detail promosi alat elektronik dan pilih gambar dari perangkatmu.</p>
        </div>
    </div>

    <div class="container-narrow" style="padding-bottom:80px">
        <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data" class="panel form">
            @csrf

            <div class="field">
                <label for="nama">Nama promosi / alat</label>
                <input id="nama" name="nama" value="{{ old('nama') }}" maxlength="100" required class="input" placeholder="Contoh: Promo Bor Listrik Cordless">
                @error('nama') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required class="textarea" placeholder="Ceritakan detail promosi alat elektronik...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <span class="label">Gambar program <span class="req">*</span></span>
                <label for="image" class="dropzone">
                    <span class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m0 0-4 4m4-4 4 4M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                    </span>
                    <strong>Klik untuk memilih gambar</strong>
                    <span class="sub">Format gambar · Maksimal 2048 KB</span>
                    <input id="image" name="image" type="file" accept="image/*" required class="sr-only">
                </label>
                <p id="image-name" class="file-name hidden"></p>
                <img id="image-preview" alt="Pratinjau gambar yang dipilih" width="400" height="288" class="preview hidden">
                @error('image') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('programs.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan program</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    @include('partials.image-preview')
@endpush
