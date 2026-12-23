@extends('layouts.app')

@section('title', 'Cek Status Sewa | BangunSewa')
@section('description', 'Lacak status pengajuan sewa alat bangunan BangunSewa menggunakan kode booking atau nomor HP Anda.')
@section('canonical', route('rentals.track'))

@section('content')
    <div class="container-narrow page-head">
        <a href="{{ route('tools.index') }}" class="back-link">← Kembali ke katalog</a>
        <div style="margin-top:22px">
            <span class="eyebrow">Pelacakan pesanan</span>
            <h1>Cek Status Penyewaan</h1>
            <p>Masukkan <strong>kode booking</strong> (contoh: <code class="inline">BS-0001</code>) atau <strong>nomor HP / WhatsApp</strong> yang digunakan saat mengajukan sewa.</p>
        </div>
    </div>

    <div class="container-narrow" style="padding-bottom:80px">
        <form method="GET" action="{{ route('rentals.track') }}" role="search" class="search" style="margin-bottom:28px;background:#fff">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <label class="sr-only" for="q">Kode booking atau nomor HP</label>
            <input id="q" name="q" type="search" value="{{ $query }}" placeholder="Contoh: BS-0001 atau 081234567890" required>
            <button type="submit" class="btn btn-primary btn-sm">Cek Status</button>
        </form>

        @if ($query !== '')
            @if ($rentals->isEmpty())
                <div class="empty">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M8.5 11h5"/></svg>
                    </div>
                    <h2>Data penyewaan tidak ditemukan</h2>
                    <p>Tidak ditemukan pengajuan sewa untuk “{{ $query }}”. Pastikan kode booking atau nomor HP sudah benar.</p>
                    <a href="{{ route('tools.index') }}#sewa" class="btn btn-primary">Ajukan Sewa Baru</a>
                </div>
            @else
                <div class="stack" style="gap:18px">
                    @foreach ($rentals as $rental)
                        <article class="panel track-card">
                            <div class="track-head">
                                <div>
                                    <span class="booking-code-inline">{{ $rental->booking_code }}</span>
                                    <h2 style="font-size:1.25rem;margin-top:6px">{{ $rental->tool?->name ?? 'Alat tidak tersedia' }}</h2>
                                    <p class="muted" style="font-size:.9rem">Penyewa: {{ $rental->customer_name }} · {{ $rental->phone }}</p>
                                </div>
                                <span class="status-badge {{ $rental->status_badge_class }}">{{ $rental->status_label }}</span>
                            </div>

                            <div class="track-meta">
                                <div>
                                    <span>Mulai sewa</span>
                                    <strong>{{ $rental->start_date?->format('d M Y') }}</strong>
                                </div>
                                <div>
                                    <span>Selesai</span>
                                    <strong>{{ $rental->end_date?->format('d M Y') }}</strong>
                                </div>
                                <div>
                                    <span>Durasi</span>
                                    <strong>{{ $rental->days }} hari</strong>
                                </div>
                                <div>
                                    <span>Estimasi total</span>
                                    <strong style="color:var(--brand)">{{ $rental->formatted_total }}</strong>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        @else
            <div class="panel" style="text-align:center;color:var(--muted)">
                <p>Belum ada kata kunci pencarian. Masukkan kode booking atau nomor HP di atas untuk melihat status sewa Anda.</p>
            </div>
        @endif
    </div>
@endsection
