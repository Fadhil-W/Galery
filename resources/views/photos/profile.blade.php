@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <section class="page-shell">
        <header class="page-hero">
            <div>
                <span class="eyebrow">Profile</span>
                <h1>Info akun dan koleksi foto Anda.</h1>
                <p>Lihat data akun dan semua foto yang Anda unggah.</p>
            </div>

            <div class="account-card account-card-hero">
                <div class="profile-summary">
                    <span class="profile-avatar profile-avatar-xl">{{ strtoupper(substr($user->username ?? $user->name, 0, 1)) }}</span>

                    <div>
                        <strong>{{ $user->username ?? $user->name }}</strong>
                        <p>{{ $user->email }}</p>
                    </div>
                </div>

                <div class="profile-stats">
                    <article>
                        <span>Foto saya</span>
                        <strong>{{ $photos->count() }}</strong>
                    </article>

                    <article>
                        <span>Status</span>
                        <strong>Aktif</strong>
                    </article>
                </div>
            </div>
        </header>

        @include('photos.partials.photo-grid', [
            'photos' => $photos,
            'showOwner' => false,
            'emptyTitle' => 'Anda belum punya foto',
            'emptyText' => 'Upload foto pertama dari menu Buat untuk mengisi profile.',
        ])
    </section>
@endsection
