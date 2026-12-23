@extends('layouts.app')

@section('title', 'Login | BangunSewa')
@section('description', 'Masuk ke akun BangunSewa untuk mengajukan penyewaan alat bangunan atau mengelola transaksi sebagai Admin.')
@section('robots', 'noindex, follow')
@section('canonical', url('/login'))

@section('content')
    <div class="container-narrow page-head">
        <a href="{{ route('tools.index') }}" class="back-link">← Kembali ke katalog</a>
        <div style="margin-top:22px">
            <span class="eyebrow">Masuk akun</span>
            <h1>Login BangunSewa</h1>
            <p>Masuk dengan akun <strong>Penyewa (User)</strong> untuk menyewa alat bangunan &amp; melihat riwayat sewa Anda, atau sebagai <strong>Admin</strong> untuk mengelola penyewaan dan stok alat.</p>
        </div>
    </div>

    <div class="container-narrow" style="padding-bottom:80px">
        <form action="{{ route('login.submit') }}" method="POST" class="panel form">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input" placeholder="contoh@email.com">
                @error('email') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required class="input" placeholder="Masukkan password">
                @error('password') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <label class="checkbox-row" for="remember">
                <input id="remember" name="remember" type="checkbox" value="1">
                <span>Ingat saya di perangkat ini</span>
            </label>

            <div class="form-actions" style="justify-content:space-between;align-items:center">
                <p class="muted" style="font-size:.9rem">
                    Belum punya akun?
                    <a href="{{ route('register') }}" style="color:var(--brand);font-weight:700;text-decoration:underline">Daftar sekarang</a>
                </p>
                <button type="submit" class="btn btn-primary">Masuk</button>
            </div>
        </form>
    </div>
@endsection
