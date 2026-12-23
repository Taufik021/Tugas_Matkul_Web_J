@extends('layouts.app')

@section('title', 'Sewa ' . $tool->name . ' | BangunSewa')
@section('description', $tool->description)
@section('canonical', route('tools.show', $tool))

@php
    $minDate = now()->toDateString();
@endphp

@section('content')
    <div class="container page-head" style="padding-bottom:24px">
        <a href="{{ route('tools.index') }}#katalog" class="back-link">← Kembali ke katalog alat</a>
    </div>

    <section class="container" style="padding-bottom:64px">
        <div class="detail-grid">
            <div class="panel detail-media">
                @if ($tool->resolved_image_url)
                    <img src="{{ $tool->resolved_image_url }}" alt="{{ $tool->name }} — BangunSewa" width="600" height="450">
                @else
                    <div class="placeholder">Alat Bangunan</div>
                @endif
            </div>

            <div class="detail-info">
                @if ($tool->category)
                    <span class="eyebrow">{{ $tool->category->name }}</span>
                @endif
                <h1>{{ $tool->name }}</h1>
                <p class="detail-price">{{ $tool->formatted_price }} <small>/hari</small></p>
                <p class="lead" style="font-size:1rem">{{ $tool->description }}</p>

                <div class="detail-points">
                    <div>
                        <strong>Siap pakai</strong>
                        <span>Alat dicek sebelum diserahkan</span>
                    </div>
                    <div>
                        <strong>Sewa fleksibel</strong>
                        <span>Durasi 1 hingga 90 hari</span>
                    </div>
                </div>

                <div id="form-sewa" class="panel" style="margin-top:24px">
                    <h2 style="font-size:1.35rem;margin-bottom:6px">Ajukan sewa alat ini</h2>
                    <p class="muted" style="font-size:.92rem;margin-bottom:20px">Isi data di bawah untuk memesan <strong>{{ $tool->name }}</strong>.</p>

                    <form action="{{ route('rentals.store') }}" method="POST" class="form js-rental-form">
                        @csrf
                        <input type="hidden" name="tool_id" value="{{ $tool->id }}" class="js-tool-select" data-price="{{ (int) $tool->price_per_day }}" data-name="{{ $tool->name }}">

                        <div class="row-2">
                            <div class="field">
                                <label for="customer_name">Nama lengkap <span class="req">*</span></label>
                                <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" maxlength="120" required class="input" placeholder="Contoh: Budi Santoso">
                                @error('customer_name') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field">
                                <label for="phone">No. HP / WhatsApp <span class="req">*</span></label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="20" required class="input" placeholder="081234567890">
                                @error('phone') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="row-2">
                            <div class="field">
                                <label for="start_date">Tanggal mulai <span class="req">*</span></label>
                                <input id="start_date" name="start_date" type="date" value="{{ old('start_date', $minDate) }}" min="{{ $minDate }}" required class="input js-start-date">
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
                            <button type="submit" class="btn btn-primary btn-block">Kirim Pengajuan Sewa</button>
                        </div>
                    </form>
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
                                <h3><a href="{{ route('tools.show', $item) }}">{{ $item->name }}</a></h3>
                                <div class="card-foot">
                                    <p class="price">{{ $item->formatted_price }} <small>/hari</small></p>
                                    <a href="{{ route('tools.show', $item) }}" class="btn btn-primary btn-sm">Sewa</a>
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
