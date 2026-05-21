@props(['photo'])

@php
    $ownerName = $photo->user->username ?? $photo->user->name;
    $ownerInitial = strtoupper(substr($ownerName, 0, 1));
    $isOwner = $photo->user_id === auth()->id();
    $isLiked = $photo->isLikedBy(auth()->user());
    $isSaved = $photo->isSavedBy(auth()->user());
@endphp

<article class="feed-card" id="photo-{{ $photo->id }}" data-photo-id="{{ $photo->id }}">
    <header class="feed-card-head">
        <div class="feed-user">
            <span class="profile-avatar profile-avatar-lg">{{ $ownerInitial }}</span>

            <div style="display: flex; flex-direction: column; justify-content: center;">
                <strong style="font-size: 0.95rem; line-height: 1.2;">{{ $ownerName }}</strong>
            </div>
        </div>

        <div class="feed-head-actions" style="display: flex; gap: 0.5rem; align-items: center;">
            @if ($isOwner)
                <a href="{{ route('foto.edit', $photo) }}" class="button button-secondary button-pill" style="min-height: 32px; padding: 0.3rem 0.8rem; font-size: 0.85rem;">Edit</a>
                <form action="{{ route('foto.destroy', $photo) }}" method="POST" class="inline-form" onsubmit="return confirm('Hapus foto ini dari feed?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button button-danger button-pill" style="min-height: 32px; padding: 0.3rem 0.8rem; font-size: 0.85rem;">Hapus</button>
                </form>
            @else
                <span class="feed-chip">Publik</span>
            @endif
        </div>
    </header>

    <div class="feed-media" ondblclick="toggleLike({{ $photo->id }})">
        <a href="{{ route('foto.show', $photo) }}">
            <img src="{{ asset('uploads/'.$photo->nama_file) }}" alt="{{ $photo->judul_foto }}" loading="lazy">
        </a>
    </div>

    <div class="feed-actions">
        <div class="feed-icons">
            <button type="button" class="feed-icon like-btn {{ $isLiked ? 'is-active' : '' }}" onclick="toggleLike({{ $photo->id }})" aria-label="Like">
                <svg viewBox="0 0 24 24" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="heart-icon {{ $isLiked ? 'icon-filled' : '' }}">
                    <path d="M12 20.5s-7-4.3-7-10.1A4.3 4.3 0 0 1 9.4 6c1.1 0 2.2.4 2.6 1.5.4-1.1 1.5-1.5 2.6-1.5A4.3 4.3 0 0 1 19 10.4c0 5.8-7 10.1-7 10.1z"></path>
                </svg>
            </button>

            <button type="button" class="feed-icon comment-btn" onclick="openCommentModal({{ $photo->id }})" aria-label="Comment">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 14a4 4 0 0 1-4 4H9l-5 3V8a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4z"></path>
                </svg>
            </button>

            <button type="button" class="feed-icon share-btn" onclick="sharePhoto('{{ url('/galeri#photo-' . $photo->id) }}')" aria-label="Share">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 3L10 14"></path>
                    <path d="M21 3l-7 18-4-7-7-4 18-7z"></path>
                </svg>
            </button>
        </div>

        <button type="button" class="feed-icon save-btn {{ $isSaved ? 'is-active' : '' }}" onclick="toggleSave({{ $photo->id }})" aria-label="Save">
            <svg viewBox="0 0 24 24" fill="{{ $isSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="bookmark-icon {{ $isSaved ? 'icon-filled' : '' }}">
                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
            </svg>
        </button>
    </div>

    <div class="feed-copy">
        <div class="ig-comment-section">
            {{-- Likes Count --}}
            <div class="ig-likes-block">
                <span id="likes-count-{{ $photo->id }}">{{ $photo->likes->count() }} suka</span>
            </div>

            {{-- Caption --}}
            <div class="ig-caption-block">
                <span class="ig-caption-username">{{ $ownerName }}</span>
                <span class="ig-caption-title">{{ $photo->judul_foto }}</span>
                @if($photo->deskripsi_foto)
                    <span class="ig-caption-desc">- {{ $photo->deskripsi_foto }}</span>
                @endif
            </div>

            {{-- View all comments link (above the listed comments) --}}
            @if($photo->comments->count() > 0)
                @if($photo->comments->count() > 3)
                    <div>
                        <span class="ig-view-all-link view-all-comments" onclick="openCommentModal({{ $photo->id }})">
                            Lihat semua {{ $photo->comments->count() }} komentar
                        </span>
                    </div>
                @endif

                {{-- Comments list --}}
                <div class="ig-comments-list" id="comments-list-{{ $photo->id }}">
                    @foreach($photo->comments->take(3) as $comment)
                        <div class="ig-comment-item">
                            <span class="ig-comment-username">{{ $comment->user->username ?? $comment->user->name }}</span>
                            <span class="ig-comment-text">{{ $comment->isi_komentar }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="ig-comments-list" id="comments-list-{{ $photo->id }}"></div>
            @endif

            {{-- Post Timestamp --}}
            <div class="ig-timestamp">{{ $photo->tanggal_upload->diffForHumans() }}</div>
        </div>
    </div>
</article>
