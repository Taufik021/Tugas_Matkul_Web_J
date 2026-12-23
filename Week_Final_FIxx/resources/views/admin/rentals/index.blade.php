@extends('layouts.app')

@section('title', 'Kelola Penyewaan Alat | Admin BangunSewa')
@section('robots', 'noindex, follow')

@section('content')
    <div class="container page-head">
        <div class="row">
            <div>
                <span class="eyebrow">Panel Admin</span>
                <h1>Kelola Penyewaan Alat</h1>
                <p>Verifikasi pengajuan sewa masuk, perbarui status peminjaman, dan hubungi penyewa melalui WhatsApp.</p>
            </div>
            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                <a href="{{ route('admin.tools.index') }}" class="btn btn-outline btn-sm">Kelola Alat Sewa</a>
                <a href="{{ route('programs.index') }}" class="btn btn-outline btn-sm">Kelola Promosi</a>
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

        <div class="kpi-grid">
            <div class="kpi-card">
                <span>Total Pengajuan</span>
                <strong>{{ $counts['all'] }}</strong>
            </div>
            <div class="kpi-card kpi-pending">
                <span>Menunggu</span>
                <strong>{{ $counts['pending'] }}</strong>
            </div>
            <div class="kpi-card kpi-active">
                <span>Disetujui / Disewa</span>
                <strong>{{ $counts['approved'] + $counts['active'] }}</strong>
            </div>
            <div class="kpi-card">
                <span>Estimasi Pendapatan</span>
                <strong>Rp{{ number_format((int) $totalEstimatedRevenue, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="toolbar" style="margin-top:28px;margin-bottom:24px">
            <form method="GET" action="{{ route('admin.rentals.index') }}" class="search" style="background:#fff">
                @if ($statusFilter)
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                @endif
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <label class="sr-only" for="q">Cari penyewaan</label>
                <input id="q" name="q" type="search" value="{{ $keyword }}" placeholder="Cari kode booking, nama penyewa, no. HP, atau nama alat...">
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            </form>

            <div class="chips" role="navigation" aria-label="Filter status sewa">
                <a href="{{ route('admin.rentals.index', array_filter(['q' => $keyword])) }}" class="chip" @if ($statusFilter === '') aria-current="true" @endif>
                    Semua ({{ $counts['all'] }})
                </a>
                @foreach (\App\Models\RentalRequest::STATUSES as $key => $label)
                    <a
                        href="{{ route('admin.rentals.index', array_filter(['status' => $key, 'q' => $keyword])) }}"
                        class="chip"
                        @if ($statusFilter === $key) aria-current="true" @endif
                    >
                        {{ $label }} ({{ $counts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>
        </div>

        @if ($rentals->isEmpty())
            <div class="empty">
                <div class="icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 10h8M8 14h5"/></svg>
                </div>
                <h2>Belum ada pengajuan sewa</h2>
                <p>{{ $statusFilter || $keyword ? 'Tidak ada data yang sesuai dengan filter.' : 'Permintaan sewa dari pengunjung akan muncul di halaman ini.' }}</p>
            </div>
        @else
            <div class="panel table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Penyewa</th>
                            <th>Alat Disewa</th>
                            <th>Jadwal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rentals as $rental)
                            <tr>
                                <td>
                                    <span class="booking-code-inline">{{ $rental->booking_code }}</span>
                                    <div class="muted" style="font-size:.76rem;margin-top:4px">{{ $rental->created_at?->format('d/m/Y H:i') }}</div>
                                </td>
                                <td>
                                    <strong>{{ $rental->customer_name }}</strong>
                                    @if ($rental->user)
                                        <div class="muted" style="font-size:.78rem">Akun: {{ $rental->user->email }}</div>
                                    @endif
                                    <div style="font-size:.86rem">
                                        @if ($rental->whatsapp_number)
                                            <a
                                                href="https://wa.me/{{ $rental->whatsapp_number }}?text={{ rawurlencode('Halo ' . $rental->customer_name . ', kami dari BangunSewa terkait pengajuan sewa ' . $rental->booking_code . ' (' . ($rental->tool?->name ?? '') . ').') }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="source-link"
                                            >
                                                {{ $rental->phone }} (WA)
                                            </a>
                                        @else
                                            {{ $rental->phone }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $rental->tool?->name ?? '-' }}</strong>
                                    <div class="muted" style="font-size:.82rem">{{ $rental->tool?->formatted_price ?? '-' }}/hari</div>
                                </td>
                                <td>
                                    <div>{{ $rental->start_date?->format('d M Y') }}</div>
                                    <div class="muted" style="font-size:.82rem">s.d. {{ $rental->end_date?->format('d M Y') }} ({{ $rental->days }} hari)</div>
                                </td>
                                <td>
                                    <strong style="color:var(--brand)">{{ $rental->formatted_total }}</strong>
                                </td>
                                <td>
                                    <span class="status-badge {{ $rental->status_badge_class }}">{{ $rental->status_label }}</span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <form action="{{ route('admin.rentals.updateStatus', $rental) }}" method="POST" class="status-form">
                                            @csrf
                                            @method('PATCH')
                                            <label class="sr-only" for="status-{{ $rental->id }}">Ubah status {{ $rental->booking_code }}</label>
                                            <select id="status-{{ $rental->id }}" name="status" class="select select-sm">
                                                @foreach (\App\Models\RentalRequest::STATUSES as $key => $label)
                                                    <option value="{{ $key }}" @selected($rental->status === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                        </form>
                                        <form action="{{ route('admin.rentals.destroy', $rental) }}" method="POST" onsubmit="return confirm('Hapus pengajuan {{ $rental->booking_code }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-ghost btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
