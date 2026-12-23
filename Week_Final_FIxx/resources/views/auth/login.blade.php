@extends('layouts.app')

@section('title', 'Login Admin | BangunSewa')
@section('description', 'Masuk sebagai Admin BangunSewa untuk mengelola penyewaan dan katalog alat bangunan.')
@section('robots', 'noindex, follow')
@section('canonical', url('/login'))

@section('content')
    <div class="container-narrow page-head">
        <a href="{{ route('tools.index') }}" class="back-link">← Kembali ke katalog</a>
        <div style="margin-top:22px">
            <span class="eyebrow">Khusus pengelola</span>
            <h1>Login Admin BangunSewa</h1>
            <p>Masuk sebagai <strong>Admin</strong> untuk mengelola pengajuan sewa masuk, memperbarui status penyewaan, serta menambah atau mengedit alat bangunan. Pengunjung dapat menyewa dan melacak status tanpa login.</p>
        </div>
    </div>

    <div class="container-narrow" style="padding-bottom:80px">
        <form action="{{ route('login.submit') }}" method="POST" class="panel form">
            @csrf

            <div class="field">
                <label for="email">Email Admin</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input" placeholder="admin@example.com">
                @error('email') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required class="input" placeholder="Masukkan password">
                @error('password') <p role="alert" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="note-box">
                <strong>Akun Demo Admin:</strong><br>
                Email: <code>admin@example.com</code> · Password: <code>password</code>
            </div>

            <div class="form-actions">
                <a href="{{ route('tools.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Masuk sebagai Admin</button>
            </div>
        </form>
    </div>
@endsection
