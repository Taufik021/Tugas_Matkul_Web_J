@extends('layouts.app')

@section('title', 'BangunSewa - Promosi & Katalog Alat Elektronik')
@section('description', 'Promosi alat elektronik terbaru di toko BangunSewa. Lihat daftar barang yang diunggah oleh admin toko.')
@section('canonical', url('/'))

@php
    $heroImage = asset('images/hero-elektronik.jpg');
@endphp

@section('content')
    {{-- ============ HERO ============ --}}
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="pill"><i></i> Toko &amp; Promosi Alat Elektronik</span>
                <h1>Alat elektronik andalan, <em>siap pakai tanpa beli mahal.</em></h1>
                <p class="lead">Temukan promosi alat elektronik terbaru di toko BangunSewa yang diunggah langsung oleh pengelola toko.</p>
                <div class="hero-actions">
                    <a href="#katalog" class="btn btn-primary">Lihat katalog &amp; promo</a>
                    @if (auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('programs.index') }}" class="btn btn-outline">Kelola promosi</a>
                    @endif
                </div>
                <div class="hero-stats">
                    <div class="stat"><strong>{{ $programs->count() }}</strong><span>Produk &amp; promo aktif</span></div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-frame" style="background:#fff">
                    <img src="{{ $heroImage }}" alt="Koleksi alat elektronik toko BangunSewa" width="560" height="448" fetchpriority="high" style="object-fit:contain;padding:12px">
                </div>
            </div>
        </div>
    </section>

    {{-- ============ KATALOG & PROMOSI (UPLOAD ADMIN) ============ --}}
    <section id="katalog" class="section surface-band" aria-labelledby="katalog-heading">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Toko BangunSewa</span>
                    <h2 id="katalog-heading">Katalog &amp; Promosi Alat Elektronik</h2>
                    <p>Menampilkan semua barang dan promosi alat elektronik yang diunggah oleh Admin.</p>
                </div>
                @if (auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('programs.index') }}" class="btn btn-outline">Kelola promosi</a>
                @endif
            </div>

            <div class="toolbar">
                <form method="GET" action="{{ route('tools.index') }}#katalog" role="search" class="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <label class="sr-only" for="q">Cari barang atau promosi</label>
                    <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Cari nama barang elektronik atau deskripsi...">
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                </form>

                @if (request('q'))
                    <p class="result-note">
                        Menampilkan {{ $programs->count() }} hasil untuk “{{ request('q') }}”
                        · <a href="{{ route('tools.index') }}#katalog" style="text-decoration:underline">Reset pencarian</a>
                    </p>
                @endif
            </div>

            @if ($programs->isEmpty())
                <div class="empty">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M8.5 11h5"/></svg>
                    </div>
                    <h3>{{ request('q') ? 'Barang tidak ditemukan' : 'Belum ada barang yang diunggah' }}</h3>
                    <p>{{ request('q') ? 'Coba kata kunci lain.' : 'Admin belum mengunggah barang promosi alat elektronik.' }}</p>
                    @if (request('q'))
                        <a href="{{ route('tools.index') }}#katalog" class="btn btn-outline">Tampilkan semua</a>
                    @elseif (auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('programs.create') }}" class="btn btn-primary">+ Upload Barang Pertama</a>
                    @endif
                </div>
            @else
                <div class="grid">
                    @foreach ($programs as $program)
                        <article class="card">
                            <div class="card-media">
                                @if ($program->image)
                                    <img src="{{ asset('storage/' . $program->image) }}" alt="Promosi {{ $program->nama }} - BangunSewa" width="400" height="300" loading="lazy" decoding="async">
                                @else
                                    <div class="placeholder">
                                        <div>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="1.6"/><path d="m21 16-5-5-8 8"/></svg>
                                            Promosi Alat Elektronik
                                        </div>
                                    </div>
                                @endif
                                <span class="card-badge">Promosi</span>
                            </div>
                            <div class="card-body">
                                <h3>{{ $program->nama }}</h3>
                                <p class="desc">{{ $program->deskripsi }}</p>
                                @if (auth()->check() && auth()->user()->isAdmin())
                                    <div class="card-foot">
                                        <p class="price" style="font-size:0.9rem">Upload Admin</p>
                                        <a href="{{ route('programs.edit', $program) }}" class="source-link">Edit</a>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
