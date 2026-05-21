@extends('layouts.app')

@section('title', $photo->judul_foto)

@section('content')
    <section class="photo-detail-shell">
        {{-- Tombol Kembali --}}
        <div class="detail-navigation">
            <a href="{{ url()->previous() == url()->current() ? route('jelajahi.index') : url()->previous() }}" class="detail-back-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7"></path>
                </svg>
                Kembali
            </a>
        </div>

        {{-- Kartu Detail Utama --}}
        <div class="photo-detail-card">
            <div class="detail-main-split">
                {{-- Area Gambar --}}
                <div class="detail-media-container">
                    <img src="{{ asset('uploads/'.$photo->nama_file) }}" alt="{{ $photo->judul_foto }}" class="detail-main-image">
                </div>

                {{-- Area Informasi --}}
                <div class="detail-sidebar">
                    <div class="detail-sticky-info">
                        <header class="detail-header">
                            <div class="detail-actions-top">
                                <div class="action-group">
                                    <button type="button" class="icon-btn-circle share-btn" title="Bagikan">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path><polyline points="16 6 12 2 8 6"></polyline><line x1="12" y1="2" x2="12" y2="15"></line></svg>
                                    </button>
                                    <button type="button" class="icon-btn-circle more-btn" title="Lainnya">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                    </button>
                                </div>
                                <div class="save-group">
                                    @php $isSaved = $photo->isSavedBy(auth()->user()); @endphp
                                    <form action="{{ route('foto.save', $photo) }}" method="POST" class="inline-form">
                                        @csrf
                                        <button type="submit" class="button {{ $isSaved ? 'button-secondary' : '' }} button-pill">
                                            {{ $isSaved ? 'Tersimpan' : 'Simpan' }}
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="detail-user-block">
                                <a href="{{ route('pencarian.index', ['q' => $photo->user->username ?? $photo->user->name]) }}" class="profile-pill">
                                    <span class="profile-avatar">{{ strtoupper(substr($photo->user->username ?? $photo->user->name, 0, 1)) }}</span>
                                    <div class="profile-pill-copy">
                                        <strong>{{ $photo->user->username ?? $photo->user->name }}</strong>
                                        <span>{{ $photo->user->photos()->count() }} foto diunggah</span>
                                    </div>
                                </a>
                                <button type="button" class="button button-secondary button-pill">Ikuti</button>
                            </div>
                        </header>

                        <div class="detail-body">
                            <h1 class="detail-title">{{ $photo->judul_foto }}</h1>
                            @if($photo->deskripsi_foto)
                                <p class="detail-desc">{{ $photo->deskripsi_foto }}</p>
                            @endif
                        </div>

                        <div class="detail-engagement">
                            <div class="engagement-stats">
                                <div class="stat-item">
                                    @php $isLiked = $photo->isLikedBy(auth()->user()); @endphp
                                    <form action="{{ route('foto.like', $photo) }}" method="POST" class="inline-form">
                                        @csrf
                                        <button type="submit" class="like-trigger {{ $isLiked ? 'is-active' : '' }}">
                                            <svg viewBox="0 0 24 24" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                            </svg>
                                        </button>
                                    </form>
                                    <strong>{{ $photo->likes->count() }} suka</strong>
                                </div>
                            </div>

                            <div class="detail-comments-section">
                                <div class="comments-header-toggle">
                                    <h3>{{ $photo->comments->count() }} Komentar</h3>
                                    <button type="button" class="icon-btn-small" aria-label="Toggle Comments">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                </div>

                                <div class="comments-scroll-area" id="comments-scroll-area-{{ $photo->id }}">
                                    @forelse($photo->comments as $comment)
                                        <div class="comment-row">
                                            <span class="comment-avatar">{{ strtoupper(substr($comment->user->username ?? $comment->user->name, 0, 1)) }}</span>
                                            <div class="comment-content">
                                                <strong>{{ $comment->user->username ?? $comment->user->name }}</strong>
                                                <p>{{ $comment->isi_komentar }}</p>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="comments-empty">
                                            <p>Belum ada komentar. Berikan pendapat Anda!</p>
                                        </div>
                                    @endforelse
                                </div>

                                <form action="{{ route('foto.comment', $photo) }}" method="POST" class="detail-comment-form-v2 ajax-comment-form" data-photo-id="{{ $photo->id }}" data-detail="true">
                                    @csrf
                                    <div class="comment-avatar-current">{{ strtoupper(substr(auth()->user()->username ?? auth()->user()->name, 0, 1)) }}</div>
                                    <div class="comment-input-pill">
                                        <input type="text" name="isi_komentar" id="comment-input-{{ $photo->id }}" placeholder="Tambahkan komentar" required>
                                        <div class="comment-input-actions">
                                            <button type="button" title="Emoji">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><line x1="9" y1="9" x2="9.01" y2="9"></line><line x1="15" y1="9" x2="15.01" y2="9"></line></svg>
                                            </button>
                                            <button type="submit" title="Kirim">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section Foto Terkait --}}
        <section class="related-section">
            <div class="related-heading">
                <h2>Lainnya untuk dijelajahi</h2>
                <p>Foto-foto ini mungkin juga Anda sukai.</p>
            </div>

            <div class="masonry-grid">
                @foreach($relatedPhotos as $related)
                    @php
                        $ownerName = $related->user->username ?? $related->user->name;
                    @endphp
                    <article class="masonry-card" onclick="window.location.href='{{ route('foto.show', $related) }}'">
                        <img src="{{ asset('uploads/'.$related->nama_file) }}" alt="{{ $related->judul_foto }}" loading="lazy">
                        <div class="masonry-overlay">
                            <div class="masonry-meta">
                                <h3 class="masonry-title">{{ $related->judul_foto }}</h3>
                                <span class="masonry-author">oleh {{ $ownerName }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </section>
@endsection
