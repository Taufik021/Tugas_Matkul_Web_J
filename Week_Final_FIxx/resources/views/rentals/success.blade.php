@extends('layouts.app')

@section('title', 'Pengajuan Sewa Berhasil ' . $rental->booking_code . ' | BangunSewa')
@section('robots', 'noindex, follow')

@section('content')
    <div class="container-narrow" style="padding:56px 0 80px">
        <div class="panel receipt-card">
            <div class="receipt-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
            </div>

            <span class="eyebrow">Pengajuan diterima</span>
            <h1 style="margin-top:10px;font-size:clamp(1.8rem,4vw,2.4rem)">Terima kasih, {{ $rental->customer_name }}!</h1>
            <p class="lead" style="margin-top:10px">Permintaan sewa alat bangunan Anda sudah tersimpan. Simpan kode booking di bawah ini untuk melacak status persetujuan.</p>

            <div class="booking-code-box">
                <span>Kode Booking Anda</span>
                <strong>{{ $rental->booking_code }}</strong>
                <span class="status-badge {{ $rental->status_badge_class }}">{{ $rental->status_label }}</span>
            </div>

            <dl class="receipt-grid">
                <div>
                    <dt>Alat yang disewa</dt>
                    <dd>{{ $rental->tool?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt>Tarif harian</dt>
                    <dd>{{ $rental->tool?->formatted_price ?? '-' }} /hari</dd>
                </div>
                <div>
                    <dt>Tanggal mulai</dt>
                    <dd>{{ $rental->start_date?->translatedFormat('d M Y') ?? $rental->start_date?->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt>Tanggal selesai</dt>
                    <dd>{{ $rental->end_date?->translatedFormat('d M Y') ?? $rental->end_date?->format('d/m/Y') }} ({{ $rental->days }} hari)</dd>
                </div>
                <div>
                    <dt>No. HP / WhatsApp</dt>
                    <dd>{{ $rental->phone }}</dd>
                </div>
                <div>
                    <dt>Estimasi total biaya</dt>
                    <dd style="color:var(--brand);font-size:1.15rem;font-weight:800">{{ $rental->formatted_total }}</dd>
                </div>
            </dl>

            <div class="note-box" style="text-align:left;margin-top:20px">
                Admin BangunSewa akan memverifikasi ketersediaan alat dan menghubungi Anda melalui nomor <strong>{{ $rental->phone }}</strong>.
            </div>

            <div class="form-actions" style="justify-content:center">
                <a href="{{ route('rentals.track', ['q' => $rental->booking_code]) }}" class="btn btn-primary">Cek Status Sewa</a>
                <a href="{{ route('tools.index') }}#katalog" class="btn btn-outline">Kembali ke Katalog</a>
            </div>
        </div>
    </div>
@endsection
