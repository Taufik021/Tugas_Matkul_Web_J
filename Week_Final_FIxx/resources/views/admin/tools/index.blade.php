@extends('layouts.app')

@section('title', 'Kelola Alat Sewa | Admin BangunSewa')
@section('robots', 'noindex, follow')

@section('content')
    <div class="container page-head">
        <div class="row">
            <div>
                <span class="eyebrow">Panel Admin</span>
                <h1>Kelola Alat Bangunan</h1>
                <p>Tambah, edit tarif sewa, kategori, foto, atau hapus alat bangunan yang tampil pada katalog penyewaan.</p>
            </div>
            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
                <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline btn-sm">Kelola Penyewaan</a>
                <a href="{{ route('admin.tools.create') }}" class="btn btn-primary">+ Tambah Alat</a>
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

        @if (session('error'))
            <div role="alert" class="alert alert-error">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($tools->isEmpty())
            <div class="empty">
                <h2>Belum ada alat sewa</h2>
                <p>Tambahkan alat bangunan pertama untuk mulai menerima penyewaan.</p>
                <a href="{{ route('admin.tools.create') }}" class="btn btn-primary">+ Tambah Alat Pertama</a>
            </div>
        @else
            <div class="grid">
                @foreach ($tools as $tool)
                    <article class="card">
                        <div class="card-media contain">
                            @if ($tool->resolved_image_url)
                                <img src="{{ $tool->resolved_image_url }}" alt="{{ $tool->name }}" width="400" height="300" loading="lazy">
                            @else
                                <div class="placeholder">Belum ada gambar</div>
                            @endif
                            @if ($tool->category)
                                <span class="card-badge">{{ $tool->category->name }}</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="stock-row">
                                <span class="status-badge {{ $tool->available_now > 0 ? 'status-active' : ($tool->stock > 0 ? 'status-pending' : 'status-rejected') }}">
                                    {{ $tool->availability_badge_text }}
                                </span>
                            </div>
                            <h2 style="font-size:1.25rem">{{ $tool->name }}</h2>
                            <p class="desc">{{ $tool->description }}</p>
                            <div class="card-foot">
                                <p class="price">{{ $tool->formatted_price }} <small>/hari</small></p>
                                <span class="muted" style="font-size:.82rem;font-weight:700">Stok: {{ $tool->stock }} · {{ $tool->rental_requests_count }} sewa</span>
                            </div>
                            <div class="card-actions">
                                <a href="{{ route('admin.tools.edit', $tool) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form action="{{ route('admin.tools.destroy', $tool) }}" method="POST" onsubmit="return confirm('Hapus alat {{ $tool->name }}?');">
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
