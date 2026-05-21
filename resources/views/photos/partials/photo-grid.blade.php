@if ($photos->isEmpty())
    <section class="empty-state collection-empty">
        <h3>{{ $emptyTitle ?? 'Belum ada foto' }}</h3>
        <p class="muted-text">{{ $emptyText ?? 'Belum ada foto yang bisa ditampilkan sekarang.' }}</p>
    </section>
@else
    <section class="photo-grid">
        @foreach ($photos as $photo)
            <article class="photo-tile">
                <a href="{{ route('foto.show', $photo) }}" class="photo-tile-media">
                    <img src="{{ asset('uploads/'.$photo->nama_file) }}" alt="{{ $photo->judul_foto }}" loading="lazy">
                </a>

                <div class="photo-tile-body">
                    <div class="photo-tile-meta">
                        @if (($showOwner ?? true) && $photo->relationLoaded('user') && $photo->user)
                            <span>{{ $photo->user->username ?? $photo->user->name }}</span>
                        @endif

                        <span>{{ $photo->tanggal_upload->format('d M Y') }}</span>
                    </div>

                    <h3>{{ $photo->judul_foto }}</h3>
                    <p class="photo-subtitle">{{ $photo->nama_file }}</p>

                    <div class="action-row">
                        <a href="{{ route('foto.show', $photo) }}" class="button button-secondary button-small">Lihat</a>

                        @if (($allowDelete ?? true) && $photo->user_id === auth()->id())
                            <form action="{{ route('foto.destroy', $photo) }}" method="POST" class="inline-form" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button button-danger button-small">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </section>
@endif
