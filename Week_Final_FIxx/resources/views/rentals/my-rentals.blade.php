@extends('layouts.app')

@section('title', 'Penyewaan Saya | BangunSewa')
@section('robots', 'noindex, follow')

@section('content')
    <div class="container page-head">
        <div class="row">
            <div>
                <span class="eyebrow">Akun saya</span>
                <h1>Penyewaan Saya</h1>
                <p>Riwayat dan status seluruh pengajuan sewa alat bangunan yang dibuat oleh akun <strong>{{ auth()->user()->email }}</strong>.</p>
            </div>
            <a href="{{ route('tools.index') }}#katalog" class="btn btn-primary">+ Sewa Alat Lain</a>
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

        <div class="kpi-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:28px">
            <div class="kpi-card">
                <span>Total Pengajuan</span>
                <strong>{{ $summary['total'] }}</strong>
            </div>
            <div class="kpi-card kpi-active">
                <span>Aktif / Diproses</span>
                <strong>{{ $summary['active'] }}</strong>
            </div>
            <div class="kpi-card">
                <span>Selesai</span>
                <strong>{{ $summary['completed'] }}</strong>
            </div>
        </div>

        @if ($rentals->isEmpty())
            <div class="empty">
                <div class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 10h8M8 14h5"/></svg>
                </div>
                <h2>Belum ada penyewaan</h2>
                <p>Anda belum pernah mengajukan sewa alat bangunan menggunakan akun ini.</p>
                <a href="{{ route('tools.index') }}#katalog" class="btn btn-primary">Jelajahi Katalog Alat</a>
            </div>
        @else
            <div class="stack" style="gap:18px">
                @foreach ($rentals as $rental)
                    <article class="panel track-card">
                        <div class="track-head">
                            <div>
                                <span class="booking-code-inline">{{ $rental->booking_code }}</span>
                                <h2 style="font-size:1.25rem;margin-top:6px">
                                    @if ($rental->tool)
                                        <a href="{{ route('tools.show', $rental->tool) }}">{{ $rental->tool->name }}</a>
                                    @else
                                        Alat tidak tersedia
                                    @endif
                                </h2>
                                <p class="muted" style="font-size:.9rem">Atas nama: {{ $rental->customer_name }} · {{ $rental->phone }}</p>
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

                        <div class="card-actions" style="justify-content:flex-end;margin-top:18px;padding-top:14px">
                            <a href="{{ route('rentals.success', $rental) }}" class="btn btn-outline btn-sm">Lihat Bukti</a>
                            @if ($rental->canBeCancelledByUser())
                                <form action="{{ route('rentals.cancel', $rental) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan sewa {{ $rental->booking_code }}?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger-ghost btn-sm">Batalkan Pengajuan</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
