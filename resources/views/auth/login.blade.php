@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <section class="auth-layout">
        <div class="hero-panel auth-showcase">
            <div class="hero-copy">
                <span class="eyebrow">Portal Login</span>
                <div class="auth-brand-lockup">
                    <span class="hero-logo-shell">
                        <img src="{{ asset('images/logo-web.png') }}" alt="Logo Galeri Foto" class="hero-logo">
                    </span>

                    <div>
                        <p class="hero-kicker">Studio visual Anda</p>
                        <h1>Masuk untuk mengelola galeri dengan tampilan yang lebih bersih dan fokus.</h1>
                    </div>
                </div>

                <p>Semua alur utama sekarang terasa lebih rapi: login cepat, upload foto tertata, dan galeri tampil seperti feed sosial yang nyaman dipindai.</p>
            </div>

            <div class="chip-list">
                <span class="chip">Akses akun aman</span>
                <span class="chip">Beranda ala feed</span>
                <span class="chip">Galeri responsif</span>
            </div>

            <div class="showcase-grid">
                <article class="showcase-card">
                    <span class="section-label">Flow</span>
                    <h3>Login lalu langsung kerja</h3>
                    <p>Tidak perlu banyak langkah. Setelah masuk, Anda langsung diarahkan ke beranda foto dan bisa mulai menjelajah atau upload.</p>
                </article>

                <article class="showcase-card">
                    <span class="section-label">Visual</span>
                    <h3>Branding sekarang lebih kuat</h3>
                    <p>Logo web Anda tampil di area penting agar identitas situs terasa konsisten di seluruh halaman.</p>
                </article>
            </div>
        </div>

        <div class="form-card auth-card">
            <div class="card-heading">
                <span class="section-label">Akses Akun</span>
                <h2>Login</h2>
                <p>Gunakan username atau email yang sudah terdaftar untuk masuk ke beranda foto Anda.</p>
            </div>

            <form action="{{ route('login.attempt') }}" method="POST" class="stack-form">
                @csrf

                <div class="input-group">
                    <label for="login">Username atau Email</label>
                    <input
                        type="text"
                        id="login"
                        name="login"
                        value="{{ old('login') }}"
                        class="input-field @error('login') is-invalid @enderror"
                        placeholder="mis. budi_foto atau budi@mail.com"
                        required
                    >
                    @error('login')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="input-field @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                        required
                    >
                    @error('password')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya di browser ini
                </label>

                <button type="submit" class="button">Masuk</button>

                <p class="form-footer">
                    Belum punya akun?
                    <a href="{{ route('register') }}"><strong>Buat akun sekarang</strong></a>
                </p>
            </form>
        </div>
    </section>
@endsection
