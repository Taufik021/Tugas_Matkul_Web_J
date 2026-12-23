@extends('layouts.app')

@section('title', 'BangunSewa — Penyewaan Alat Bangunan')
@section('description', 'Sewa alat bangunan harian untuk proyek dan renovasi. Pilih alat, hitung estimasi biaya otomatis, dan ajukan sewa langsung secara online.')
@section('canonical', url('/'))

@php
    $heroImage = asset('images/hero-bangunan.jpg');
    $minDate = now()->toDateString();
@endphp

@section('content')
    {{-- ============ HERO ============ --}}
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="pill"><i></i> Penyewaan Alat Bangunan Harian</span>
                <h1>Kerja lebih siap, <em>sewa tanpa beli mahal.</em></h1>
                <p class="lead">Pilih alat bangunan sesuai kebutuhan proyek, cek harga harian, hitung estimasi biaya sewa otomatis, dan ajukan pemesanan langsung dari website ini.</p>
                <div class="hero-actions">
                    <a href="#katalog" class="btn btn-primary">Jelajahi Katalog</a>
                    <a href="#sewa" class="btn btn-accent">Ajukan Sewa Sekarang</a>
                    <a href="{{ route('rentals.track') }}" class="btn btn-outline">Cek Status Sewa</a>
                </div>
                <div class="hero-stats">
                    <div class="stat"><strong>{{ $allTools->count() }}</strong><span>Alat siap sewa</span></div>
                    <div class="stat"><strong>{{ $categories->count() }}</strong><span>Kategori alat</span></div>
                    <div class="stat"><strong>Rp{{ number_format((int) $minPrice, 0, ',', '.') }}</strong><span>Tarif mulai /hari</span></div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-frame" style="background:#fff">
                    <img src="{{ $heroImage }}" alt="Koleksi alat bangunan siap sewa BangunSewa" width="560" height="448" fetchpriority="high" style="object-fit:contain;padding:12px">
                </div>
                <div class="hero-tag">
                    <div class="dot" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                    </div>
                    <div>
                        <small>Pemesanan online</small>
                        <strong>{{ $activeRentalsCount }} sewa aktif diproses</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ KATALOG ALAT BANGUNAN ============ --}}
    <section id="katalog" class="section surface-band" aria-labelledby="katalog-heading">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Katalog sewa</span>
                    <h2 id="katalog-heading">Katalog alat bangunan</h2>
                    <p>Pilih alat yang Anda butuhkan untuk proyek konstruksi atau renovasi, lalu klik <strong>Sewa Alat</strong> untuk langsung memesan.</p>
                </div>
                @if (auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.tools.index') }}" class="btn btn-outline">Kelola Alat Sewa</a>
                @endif
            </div>

            <div class="toolbar">
                <form method="GET" action="{{ route('tools.index') }}#katalog" role="search" class="search">
                    @if ($categorySlug)
                        <input type="hidden" name="category" value="{{ $categorySlug }}">
                    @endif
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <label class="sr-only" for="q">Cari alat bangunan</label>
                    <input id="q" name="q" type="search" value="{{ $keyword }}" placeholder="Cari nama alat, kategori, atau kegunaan (mis. bor, beton)...">
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                </form>

                <div class="chips" role="navigation" aria-label="Filter kategori alat">
                    <a href="{{ route('tools.index', array_filter(['q' => $keyword])) }}#katalog" class="chip" @if (! $categorySlug) aria-current="true" @endif>
                        Semua ({{ $allTools->count() }})
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('tools.index', array_filter(['category' => $category->slug, 'q' => $keyword])) }}#katalog"
                            class="chip"
                            @if ($categorySlug === $category->slug) aria-current="true" @endif
                        >
                            {{ $category->name }} ({{ $category->tools_count }})
                        </a>
                    @endforeach
                </div>

                @if ($keyword || $categorySlug)
                    <p class="result-note">
                        Menampilkan {{ $tools->count() }} alat
                        @if ($keyword) untuk “{{ $keyword }}” @endif
                        · <a href="{{ route('tools.index') }}#katalog" style="text-decoration:underline">Reset filter</a>
                    </p>
                @endif
            </div>

            @if ($tools->isEmpty())
                <div class="empty">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M8.5 11h5"/></svg>
                    </div>
                    <h3>{{ $keyword || $categorySlug ? 'Alat tidak ditemukan' : 'Belum ada alat yang tersedia' }}</h3>
                    <p>{{ $keyword || $categorySlug ? 'Coba ubah kata kunci atau pilih kategori lain.' : 'Admin belum menambahkan alat bangunan ke katalog sewa.' }}</p>
                    @if ($keyword || $categorySlug)
                        <a href="{{ route('tools.index') }}#katalog" class="btn btn-outline">Tampilkan semua alat</a>
                    @elseif (auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('admin.tools.create') }}" class="btn btn-primary">+ Tambah Alat Pertama</a>
                    @endif
                </div>
            @else
                <div class="grid">
                    @foreach ($tools as $tool)
                        <article class="card">
                            <a href="{{ route('tools.show', $tool) }}" class="card-media contain" aria-label="Lihat detail {{ $tool->name }}">
                                @if ($tool->resolved_image_url)
                                    <img src="{{ $tool->resolved_image_url }}" alt="{{ $tool->name }} — BangunSewa" width="400" height="300" loading="lazy" decoding="async">
                                @else
                                    <div class="placeholder">
                                        <div>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="1.6"/><path d="m21 16-5-5-8 8"/></svg>
                                            Alat Bangunan
                                        </div>
                                    </div>
                                @endif
                                @if ($tool->category)
                                    <span class="card-badge">{{ $tool->category->name }}</span>
                                @endif
                            </a>
                            <div class="card-body">
                                <h3><a href="{{ route('tools.show', $tool) }}">{{ $tool->name }}</a></h3>
                                <p class="desc">{{ $tool->description }}</p>
                                <div class="card-foot">
                                    <p class="price">{{ $tool->formatted_price }} <small>/hari</small></p>
                                </div>
                                <div class="card-actions card-actions-rent">
                                    <a href="{{ route('tools.show', $tool) }}" class="btn btn-outline btn-sm">Detail</a>
                                    <button
                                        type="button"
                                        class="btn btn-primary btn-sm js-select-tool"
                                        data-tool-id="{{ $tool->id }}"
                                    >
                                        Sewa Alat
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ============ CARA SEWA ============ --}}
    <section id="cara-sewa" class="section" aria-labelledby="cara-sewa-heading">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Alur mudah</span>
                    <h2 id="cara-sewa-heading">Cara menyewa alat di BangunSewa</h2>
                    <p>Cukup 3 langkah singkat untuk mengajukan penyewaan alat bangunan Anda.</p>
                </div>
            </div>

            <div class="steps-grid">
                <article class="step-card">
                    <span class="step-num">01</span>
                    <h3>Pilih alat bangunan</h3>
                    <p>Telusuri katalog berdasarkan kategori atau pencarian, cek spesifikasi dan tarif harian alat.</p>
                </article>
                <article class="step-card">
                    <span class="step-num">02</span>
                    <h3>Isi formulir &amp; jadwal</h3>
                    <p>Masukkan nama, nomor WhatsApp, tanggal mulai, serta lama sewa. Estimasi biaya dihitung otomatis.</p>
                </article>
                <article class="step-card">
                    <span class="step-num">03</span>
                    <h3>Dapatkan kode &amp; konfirmasi</h3>
                    <p>Simpan kode booking (mis. BS-0001) untuk melacak status persetujuan admin hingga pengambilan alat.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- ============ FORM PENGAJUAN SEWA ============ --}}
    <section id="sewa" class="section surface-band" aria-labelledby="sewa-heading">
        <div class="container">
            <div class="rental-split">
                <div class="rental-intro">
                    <span class="eyebrow">Pesan online</span>
                    <h2 id="sewa-heading">Formulir pengajuan sewa alat</h2>
                    <p class="lead">Ajukan penyewaan langsung tanpa perlu login. Admin akan memproses permintaan Anda dan memperbarui statusnya.</p>

                    <div class="estimator-card" aria-live="polite">
                        <p class="estimator-label">Estimasi biaya sewa</p>
                        <p class="estimator-total" id="est-total">Rp0</p>
                        <div class="estimator-meta">
                            <div>
                                <span>Alat dipilih</span>
                                <strong id="est-tool-name">Belum dipilih</strong>
                            </div>
                            <div>
                                <span>Tarif per hari</span>
                                <strong id="est-unit-price">Rp0</strong>
                            </div>
                            <div>
                                <span>Durasi &amp; selesai</span>
                                <strong id="est-period">-</strong>
                            </div>
                        </div>
                        <p class="estimator-note">Total akhir dikonfirmasi kembali oleh admin saat penyerahan alat. Pembayaran dilakukan di toko / saat pengambilan.</p>
                    </div>
                </div>

                <div class="panel">
                    @if ($errors->any())
                        <div role="alert" class="alert alert-error">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg>
                            <span>Periksa kembali data formulir penyewaan yang Anda masukkan.</span>
                        </div>
                    @endif

                    <form action="{{ route('rentals.store') }}" method="POST" class="form js-rental-form">
                        @csrf

                        <div class="field">
                            <label for="tool_id">Pilih alat bangunan <span class="req">*</span></label>
                            <select id="tool_id" name="tool_id" required class="select js-tool-select">
                                <option value="" data-price="0" data-name="">— Pilih alat yang ingin disewa —</option>
                                @foreach ($allTools as $tool)
                                    <option
                                        value="{{ $tool->id }}"
                                        data-price="{{ (int) $tool->price_per_day }}"
                                        data-name="{{ $tool->name }}"
                                        @selected((string) $selectedToolId === (string) $tool->id)
                                    >
                                        {{ $tool->name }} ({{ $tool->formatted_price }}/hari)
                                    </option>
                                @endforeach
                            </select>
                            @error('tool_id') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="row-2">
                            <div class="field">
                                <label for="customer_name">Nama lengkap penyewa <span class="req">*</span></label>
                                <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" maxlength="120" required class="input" placeholder="Contoh: Budi Santoso">
                                @error('customer_name') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="phone">No. HP / WhatsApp <span class="req">*</span></label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="20" required class="input" placeholder="Contoh: 081234567890">
                                @error('phone') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="row-2">
                            <div class="field">
                                <label for="start_date">Tanggal mulai sewa <span class="req">*</span></label>
                                <input id="start_date" name="start_date" type="date" value="{{ old('start_date', $minDate) }}" min="{{ $minDate }}" required class="input js-start-date">
                                @error('start_date') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="days">Lama sewa (hari) <span class="req">*</span></label>
                                <input id="days" name="days" type="number" value="{{ old('days', 1) }}" min="1" max="90" required class="input js-days-input">
                                <p class="hint">Minimal 1 hari, maksimal 90 hari.</p>
                                @error('days') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('rentals.track') }}" class="btn btn-outline">Cek Status Sewa</a>
                            <button type="submit" class="btn btn-primary" @disabled($allTools->isEmpty())>Kirim Pengajuan Sewa</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @include('partials.rental-estimator-script')
@endpush
