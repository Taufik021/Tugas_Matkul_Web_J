@extends('layouts.app')

@section('title', 'Sewa ' . $tool->name . ' | BangunSewa')
@section('description', $tool->description)
@section('canonical', route('tools.show', $tool))

@php
    $minDate = now()->toDateString();
    $stock = (int) $tool->stock;
    $availableNow = $tool->available_now;
    $nextAvailable = $tool->available_again_date;
    $upcomingRentals = $tool->upcoming_rentals;
    $defaultStartDate = old('start_date', $nextAvailable ? $nextAvailable->toDateString() : $minDate);
@endphp

@section('content')
    <div class="container page-head" style="padding-bottom:24px">
        <a href="{{ route('tools.index') }}#katalog" class="back-link">← Kembali ke katalog alat</a>
    </div>

    <section class="container" style="padding-bottom:64px">
        <div class="detail-grid">
            <div class="stack" style="gap:20px">
                <div class="panel detail-media">
                    @if ($tool->resolved_image_url)
                        <img src="{{ $tool->resolved_image_url }}" alt="{{ $tool->name }} — BangunSewa" width="600" height="450">
                    @else
                        <div class="placeholder">Alat Bangunan</div>
                    @endif
                </div>

                <div class="panel" style="padding:24px">
                    <h2 style="font-size:1.15rem;margin-bottom:6px">Jadwal Penyewaan Aktif</h2>
                    <p class="muted" style="font-size:.88rem;margin-bottom:16px">Tanggal berikut sudah dibooking oleh penyewa lain (total stok: <strong>{{ $stock }} unit</strong>).</p>

                    @if ($upcomingRentals->isEmpty())
                        <div class="note-box" style="margin-bottom:0;background:var(--success-soft);color:var(--success)">
                            Belum ada jadwal sewa aktif. Seluruh <strong>{{ $stock }} unit</strong> tersedia untuk disewa hari ini.
                        </div>
                    @else
                        <ul class="schedule-list">
                            @foreach ($upcomingRentals as $booked)
                                <li>
                                    <div>
                                        <strong>{{ $booked->start_date?->format('d M Y') }} – {{ $booked->end_date?->format('d M Y') }}</strong>
                                        <span class="muted" style="display:block;font-size:.82rem">{{ $booked->days }} hari · 1 unit terpakai</span>
                                    </div>
                                    <span class="status-badge {{ $booked->status_badge_class }}">{{ $booked->status_label }}</span>
                                </li>
                            @endforeach
                        </ul>
                        @if ($availableNow === 0 && $nextAvailable)
                            <p class="wait-note" style="margin-top:14px">
                                Seluruh unit sedang disewa hari ini. Alat bisa disewa kembali mulai <strong>{{ $nextAvailable->format('d M Y') }}</strong>.
                            </p>
                        @endif
                    @endif
                </div>
            </div>

            <div class="detail-info">
                @if ($tool->category)
                    <span class="eyebrow">{{ $tool->category->name }}</span>
                @endif
                <h1>{{ $tool->name }}</h1>
                <p class="detail-price">{{ $tool->formatted_price }} <small>/hari</small></p>

                <div style="margin-bottom:16px">
                    @if ($stock <= 0)
                        <span class="status-badge status-rejected">Stok kosong (0 unit)</span>
                    @elseif ($availableNow > 0)
                        <span class="status-badge status-active">Tersedia hari ini · {{ $availableNow }}/{{ $stock }} unit</span>
                    @else
                        <span class="status-badge status-pending">Sedang disewa penuh · Tunggu s.d. {{ $nextAvailable?->copy()->subDay()->format('d M Y') }}</span>
                    @endif
                </div>

                <p class="lead" style="font-size:1rem">{{ $tool->description }}</p>

                <div class="detail-points">
                    <div>
                        <strong>Total stok alat</strong>
                        <span>{{ $stock }} unit ({{ $tool->booked_now }} sedang dipakai hari ini)</span>
                    </div>
                    <div>
                        <strong>Ketersediaan terdekat</strong>
                        <span>{{ $availableNow > 0 ? 'Bisa disewa hari ini' : ($nextAvailable ? 'Mulai ' . $nextAvailable->format('d M Y') : 'Menunggu unit kembali') }}</span>
                    </div>
                </div>

                <div id="form-sewa" class="panel" style="margin-top:24px">
                    @auth
                        <div class="account-strip">
                            <div>
                                <span class="muted" style="font-size:.76rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em">Akun Penyewa</span>
                                <strong style="display:block;color:var(--brand)">{{ auth()->user()->name }}</strong>
                            </div>
                            <span class="muted" style="font-size:.84rem">{{ auth()->user()->email }}</span>
                        </div>

                        <h2 style="font-size:1.3rem;margin-bottom:6px">Ajukan sewa alat ini</h2>
                        <p class="muted" style="font-size:.9rem;margin-bottom:18px">
                            @if ($availableNow === 0 && $nextAvailable)
                                Seluruh unit sedang disewa. Anda dapat memesan untuk tanggal mulai <strong>{{ $nextAvailable->format('d M Y') }}</strong> atau setelahnya.
                            @else
                                Isi tanggal mulai dan lama sewa untuk memesan <strong>{{ $tool->name }}</strong>.
                            @endif
                        </p>

                        @if ($errors->any())
                            <div role="alert" class="alert alert-error">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        @endif

                        <form action="{{ route('rentals.store') }}" method="POST" class="form js-rental-form">
                            @csrf
                            <input type="hidden" name="tool_id" value="{{ $tool->id }}" class="js-tool-select" data-price="{{ (int) $tool->price_per_day }}" data-name="{{ $tool->name }}">

                            <div class="row-2">
                                <div class="field">
                                    <label for="customer_name">Nama lengkap <span class="req">*</span></label>
                                    <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', auth()->user()->name) }}" maxlength="120" required class="input" placeholder="Contoh: Budi Santoso">
                                    @error('customer_name') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="field">
                                    <label for="phone">No. HP / WhatsApp <span class="req">*</span></label>
                                    <input id="phone" name="phone" type="tel" value="{{ old('phone', auth()->user()->phone) }}" maxlength="20" required class="input" placeholder="081234567890">
                                    @error('phone') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="row-2">
                                <div class="field">
                                    <label for="start_date">Tanggal mulai <span class="req">*</span></label>
                                    <input id="start_date" name="start_date" type="date" value="{{ $defaultStartDate }}" min="{{ $minDate }}" required class="input js-start-date">
                                    @error('start_date') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="field">
                                    <label for="days">Lama sewa (hari) <span class="req">*</span></label>
                                    <input id="days" name="days" type="number" value="{{ old('days', 1) }}" min="1" max="90" required class="input js-days-input">
                                    @error('days') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="estimator-inline" aria-live="polite">
                                <div>
                                    <span class="muted" style="font-size:.82rem;font-weight:600">Estimasi total</span>
                                    <strong id="est-total" style="display:block;font-size:1.5rem;color:var(--brand)">{{ $tool->formatted_price }}</strong>
                                </div>
                                <span id="est-period" class="count-pill">1 hari</span>
                            </div>
                            <span id="est-tool-name" class="sr-only">{{ $tool->name }}</span>
                            <span id="est-unit-price" class="sr-only">{{ $tool->formatted_price }}</span>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary btn-block" @disabled($stock <= 0)>
                                    {{ $stock <= 0 ? 'Stok Kosong' : ($availableNow > 0 ? 'Kirim Pengajuan Sewa' : 'Pesan untuk Jadwal Berikutnya') }}
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="auth-gate" style="padding:12px 6px">
                            <div class="empty-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 1 1 8 0v4"/></svg>
                            </div>
                            <h3>Login untuk Menyewa {{ $tool->name }}</h3>
                            <p>Masuk atau daftar akun penyewa terlebih dahulu agar pemesanan tercatat di akun Anda.</p>
                            <div class="hero-actions" style="justify-content:center;margin-top:18px">
                                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                                <a href="{{ route('register') }}" class="btn btn-outline">Daftar Akun</a>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    @if ($otherTools->isNotEmpty())
        <section class="section surface-band">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Alat lainnya</span>
                        <h2>Mungkin Anda juga membutuhkan</h2>
                    </div>
                    <a href="{{ route('tools.index') }}#katalog" class="btn btn-outline">Lihat semua alat</a>
                </div>
                <div class="grid">
                    @foreach ($otherTools as $item)
                        <article class="card">
                            <a href="{{ route('tools.show', $item) }}" class="card-media contain">
                                @if ($item->resolved_image_url)
                                    <img src="{{ $item->resolved_image_url }}" alt="{{ $item->name }}" width="400" height="300" loading="lazy">
                                @endif
                                @if ($item->category)
                                    <span class="card-badge">{{ $item->category->name }}</span>
                                @endif
                            </a>
                            <div class="card-body">
                                <div class="stock-row">
                                    <span class="status-badge {{ $item->available_now > 0 ? 'status-active' : 'status-pending' }}">{{ $item->availability_badge_text }}</span>
                                </div>
                                <h3><a href="{{ route('tools.show', $item) }}">{{ $item->name }}</a></h3>
                                <div class="card-foot">
                                    <p class="price">{{ $item->formatted_price }} <small>/hari</small></p>
                                    <a href="{{ route('tools.show', $item) }}" class="btn btn-primary btn-sm">Detail</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    @include('partials.rental-estimator-script')
@endpush
