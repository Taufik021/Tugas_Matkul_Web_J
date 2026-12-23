@extends('layouts.app')

@section('title', 'Kelola Promosi Alat Elektronik | BangunSewa')
@section('description', 'Kelola daftar promosi alat elektronik yang tampil di katalog toko BangunSewa.')
@section('canonical', url('/programs'))

@section('content')
    <div class="container page-head">
        <div class="row">
            <div>
                <span class="eyebrow">Toko BangunSewa</span>
                <h1>Kelola Promosi Alat Elektronik</h1>
                <p>Tambah dan kelola promosi alat elektronik. Data yang ditambahkan akan langsung tampil di katalog utama.</p>
            </div>
            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
                <span class="count-pill">{{ $programs->count() }} promosi</span>
                <a href="{{ route('programs.create') }}" class="btn btn-primary">+ Tambah promosi</a>
            </div>
        </div>
    </div>

    <div class="container" style="padding-bottom:80px">
        @if (session('success'))
            <div role="status" class="alert alert-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($programs->isEmpty())
            <div class="empty">
                <div class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                </div>
                <h2>Belum ada program</h2>
                <p>Tambahkan program pertama dan pilih gambar langsung dari perangkatmu.</p>
                <a href="{{ route('programs.create') }}" class="btn btn-primary">Tambah program pertama</a>
            </div>
        @else
            <div class="grid">
                @foreach ($programs as $program)
                    <article class="card">
                        <div class="card-media">
                            @if ($program->image)
                                <img src="{{ asset('storage/' . $program->image) }}" alt="Program {{ $program->nama }} - BangunSewa" width="400" height="300" loading="lazy" decoding="async">
                            @else
                                <div class="placeholder">
                                    <div>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="1.6"/><path d="m21 16-5-5-8 8"/></svg>
                                        Belum ada gambar
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="card-body">
                            <h2 style="font-size:1.25rem">{{ $program->nama }}</h2>
                            <p class="desc">{{ $program->deskripsi }}</p>
                            <div class="card-actions">
                                <a href="{{ route('programs.edit', $program) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form action="{{ route('programs.destroy', $program) }}" method="POST" onsubmit="return confirm('Hapus program ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-ghost btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
