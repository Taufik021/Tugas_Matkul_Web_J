@extends('layouts.app')

@section('title', 'Edit Promosi ' . $program->nama . ' | BangunSewa')
@section('description', 'Perbarui informasi dan gambar promosi ' . $program->nama . ' di toko BangunSewa.')
@section('robots', 'noindex, follow')
@section('canonical', url('/programs/' . $program->id . '/edit'))

@section('content')
    <div class="container-narrow page-head">
        <a href="{{ route('programs.index') }}" class="back-link">Kembali</a>
        <div style="margin-top:22px">
            <span class="eyebrow">Perbarui promosi</span>
            <h1>Edit Promosi</h1>
            <p>Ubah detail promosi alat elektronik atau pilih gambar baru. Gambar lama tetap digunakan jika tidak diganti.</p>
        </div>
    </div>

    <div class="container-narrow" style="padding-bottom:80px">
        <form action="{{ route('programs.update', $program) }}" method="POST" enctype="multipart/form-data" class="panel form">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="nama">Nama promosi / alat</label>
                <input id="nama" name="nama" value="{{ old('nama', $program->nama) }}" maxlength="100" required class="input">
                @error('nama') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" required class="textarea">{{ old('deskripsi', $program->deskripsi) }}</textarea>
                @error('deskripsi') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <span class="label">Gambar saat ini</span>
                @if ($program->image)
                    <img src="{{ asset('storage/' . $program->image) }}" alt="Program {{ $program->nama }} - BangunSewa" width="400" height="288" loading="lazy" decoding="async" class="current-image">
                @else
                    <p class="note-box">Belum ada gambar untuk program ini.</p>
                @endif

                <span class="label" style="margin-top:6px">Ganti gambar <span class="muted" style="font-weight:500">(opsional)</span></span>
                <label for="image" class="dropzone">
                    <span class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m0 0-4 4m4-4 4 4M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                    </span>
                    <strong>Klik untuk memilih gambar pengganti</strong>
                    <span class="sub">Format gambar · Maksimal 2048 KB</span>
                    <input id="image" name="image" type="file" accept="image/*" class="sr-only">
                </label>
                <p id="image-name" class="file-name hidden"></p>
                <img id="image-preview" alt="Pratinjau gambar pengganti" width="400" height="288" class="preview hidden">
                @error('image') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('programs.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    @include('partials.image-preview')
@endpush
