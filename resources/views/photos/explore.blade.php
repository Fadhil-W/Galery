@extends('layouts.app')

@section('title', 'Jelajahi')

@section('content')
    @php
        $stories = $photos->unique('user_id')->take(8);
    @endphp

    <section class="feed-shell">
        <section class="stories-strip" style="padding: 1rem 1.5rem; border-radius: var(--radius-xl); margin-bottom: 0.5rem;">
            <form action="{{ route('pencarian.index') }}" method="GET" class="search-bar" style="width: 100%; max-width: none; min-height: 54px; background: rgba(255,255,255,0.92); border: 1px solid rgba(0,0,0,0.06); box-shadow: var(--shadow-soft);">
                <span class="search-icon" aria-hidden="true" style="width: 20px; height: 20px; margin-left: 0.5rem; color: var(--text-faint);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="6"></circle>
                        <path d="M20 20l-4.2-4.2"></path>
                    </svg>
                </span>
                <input type="search" name="q" placeholder="Cari inspirasi, foto, atau kreator..." style="font-size: 1.05rem; padding-left: 0.5rem; font-weight: 500;">
                <button type="submit" class="button button-secondary" style="min-height: 38px; padding: 0 1.25rem; margin-right: 0.25rem; font-size: 0.9rem;">Cari</button>
            </form>
        </section>

        @if ($photos->isEmpty())
            <section class="empty-state feed-empty">
                <h3>Belum ada foto untuk dijelajahi</h3>
                <p class="muted-text">Upload foto dulu supaya halaman jelajahi punya isi.</p>
                <div class="action-row action-row-centered">
                    <a href="{{ route('foto.create') }}" class="button">Upload Foto Pertama</a>
                </div>
            </section>
        @else
            <div class="masonry-grid">
                @foreach ($photos as $photo)
                    @php
                        $ownerName = $photo->user->username ?? $photo->user->name;
                    @endphp
                    <article class="masonry-card" onclick="window.location.href='{{ route('foto.show', $photo) }}'">
                        <img src="{{ asset('uploads/'.$photo->nama_file) }}" alt="{{ $photo->judul_foto }}" loading="lazy">
                        
                        <div class="masonry-overlay">
                            <div class="masonry-meta">
                                <h3 class="masonry-title">{{ $photo->judul_foto }}</h3>
                                <span class="masonry-author">oleh {{ $ownerName }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection


