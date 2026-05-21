@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <section class="auth-layout">
        <div class="hero-panel auth-showcase">
            <div class="hero-copy">
                <span class="eyebrow">Buat Akun</span>
                <div class="auth-brand-lockup">
                    <span class="hero-logo-shell">
                        <img src="{{ asset('images/logo-web.png') }}" alt="Logo Galeri Foto" class="hero-logo">
                    </span>

                    <div>
                        <p class="hero-kicker">Mulai ruang koleksi Anda</p>
                        <h1>Daftar sekali, lalu bangun galeri dengan identitas visual yang lebih matang.</h1>
                    </div>
                </div>

                <p>Setelah register, Anda langsung masuk ke beranda foto dan bisa mulai menambahkan postingan pertama tanpa alur yang berbelit.</p>
            </div>

            <div class="chip-list">
                <span class="chip">Username unik</span>
                <span class="chip">Email tervalidasi</span>
                <span class="chip">Password terenkripsi</span>
            </div>

            <div class="showcase-grid">
                <article class="showcase-card">
                    <span class="section-label">Cepat</span>
                    <h3>Masuk otomatis setelah daftar</h3>
                    <p>Akun baru langsung aktif sehingga Anda bisa pindah dari register ke upload foto pertama dalam satu alur.</p>
                </article>

                <article class="showcase-card">
                    <span class="section-label">Rapi</span>
                    <h3>Setiap halaman punya arah visual</h3>
                    <p>Dari auth sampai galeri, tampilannya kini lebih kohesif dan terasa seperti satu produk yang utuh.</p>
                </article>
            </div>
        </div>

        <div class="form-card auth-card">
            <div class="card-heading">
                <span class="section-label">Registrasi</span>
                <h2>Register</h2>
                <p>Isi data berikut untuk membuat akun baru.</p>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="stack-form">
                @csrf

                <div class="input-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        class="input-field @error('username') is-invalid @enderror"
                        placeholder="mis. ayu_album"
                        required
                    >
                    @error('username')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="input-field @error('email') is-invalid @enderror"
                        placeholder="nama@email.com"
                        required
                    >
                    @error('email')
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
                        placeholder="Minimal 6 karakter, huruf dan angka"
                        required
                    >
                    @error('password')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="input-field"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <button type="submit" class="button">Buat Akun</button>

                <p class="form-footer">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"><strong>Masuk di sini</strong></a>
                </p>
            </form>
        </div>
    </section>
@endsection
