@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <section class="page-shell">
        <header class="page-hero">
            <div>
                <span class="eyebrow">Notifikasi</span>
                <h1>Aktivitas terbaru dari galeri.</h1>
                <p>Lihat upload terbaru dari akun lain di galeri.</p>
            </div>
        </header>

        @if ($notifications->isEmpty())
            <section class="empty-state">
                <h3>Belum ada aktivitas dari akun lain</h3>
                <p class="muted-text">Saat user lain mulai upload foto, aktivitasnya akan muncul di sini.</p>
            </section>
        @else
            <section class="activity-list">
                @foreach ($notifications as $notification)
                    <a href="{{ route('galeri.index') }}#photo-{{ $notification->id }}" class="activity-card">
                        <div class="activity-avatar">{{ strtoupper(substr($notification->user->username ?? $notification->user->name, 0, 1)) }}</div>

                        <div class="activity-copy">
                            <strong>{{ $notification->user->username ?? $notification->user->name }}</strong>
                            <p>mengunggah foto <span>{{ $notification->judul_foto }}</span></p>
                            <small>{{ $notification->tanggal_upload->format('d M Y, H:i') }}</small>
                        </div>
                    </a>
                @endforeach
            </section>
        @endif
    </section>
@endsection
