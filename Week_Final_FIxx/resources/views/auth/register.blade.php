@extends('layouts.app')

@section('title', 'Daftar Akun Penyewa | BangunSewa')
@section('description', 'Buat akun penyewa baru di BangunSewa untuk mengajukan sewa alat bangunan secara online.')
@section('robots', 'noindex, follow')
@section('canonical', url('/register'))

@section('content')
    <div class="container-narrow page-head">
        <a href="{{ route('tools.index') }}" class="back-link">← Kembali ke katalog</a>
        <div style="margin-top:22px">
            <span class="eyebrow">Akun penyewa</span>
            <h1>Daftar Akun Baru</h1>
            <p>Buat akun gratis agar setiap pengajuan sewa alat bangunan tercatat langsung pada akun Anda dan mudah dipantau.</p>
        </div>
    </div>

    <div class="container-narrow" style="padding-bottom:80px">
        <form action="{{ route('register.submit') }}" method="POST" class="panel form">
            @csrf

            <div class="field">
                <label for="name">Nama lengkap <span class="req">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="120" required autofocus class="input" placeholder="Contoh: Budi Santoso">
                @error('name') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="row-2">
                <div class="field">
                    <label for="email">Email <span class="req">*</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" required class="input" placeholder="nama@email.com">
                    @error('email') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="phone">No. HP / WhatsApp <span class="req">*</span></label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="20" required class="input" placeholder="081234567890">
                    @error('phone') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="row-2">
                <div class="field">
                    <label for="password">Password <span class="req">*</span></label>
                    <input id="password" name="password" type="password" required class="input" placeholder="Minimal 6 karakter">
                    @error('password') <p role="alert" class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Ulangi password <span class="req">*</span></label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="input" placeholder="Ketik ulang password">
                </div>
            </div>

            <div class="form-actions" style="justify-content:space-between;align-items:center">
                <p class="muted" style="font-size:.9rem">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" style="color:var(--brand);font-weight:700;text-decoration:underline">Login di sini</a>
                </p>
                <button type="submit" class="btn btn-primary">Buat Akun</button>
            </div>
        </form>
    </div>
@endsection
