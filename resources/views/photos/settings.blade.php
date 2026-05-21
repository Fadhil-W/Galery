@extends('layouts.app')

@section('title', 'Lainnya')

@section('content')
    <section class="page-shell">
        <header class="page-hero">
            <div>
                <span class="eyebrow">Lainnya</span>
                <h1>Pengaturan dan info akun.</h1>
                <p>Akses ringkasan akun dan aksi cepat dari satu halaman.</p>
            </div>
        </header>

        <section class="settings-grid">
            <article class="account-card">
                <span class="section-label">Akun</span>
                <h2>{{ $user->username ?? $user->name }}</h2>
                <dl class="detail-list">
                    <div>
                        <dt>Email</dt>
                        <dd>{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt>Foto saya</dt>
                        <dd>{{ $myPhotosCount }}</dd>
                    </div>
                    <div>
                        <dt>Total foto</dt>
                        <dd>{{ $totalPhotosCount }}</dd>
                    </div>
                </dl>
            </article>

            <article class="account-card">
                <span class="section-label">Aksi Cepat</span>
                <h2>Navigasi cepat</h2>
                <div class="action-stack">
                    <a href="{{ route('foto.create') }}" class="button">Upload Foto</a>
                    <a href="{{ route('profile.index') }}" class="button button-secondary">Buka Profile</a>

                    <form action="{{ route('logout') }}" method="POST" class="inline-form button-form">
                        @csrf
                        <button type="submit" class="button button-ghost button-block">Logout</button>
                    </form>
                </div>
            </article>
        </section>
    </section>
@endsection
