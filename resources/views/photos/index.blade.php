@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $stories = $photos->unique('user_id')->take(8);
    @endphp

    <section class="feed-shell">
        <section class="stories-strip">
            <div class="stories-heading">
                <div>
                    <span class="eyebrow">Beranda</span>
                    <h1>Feed foto tampil lebih bersih dan fokus.</h1>
                    <p>Lihat postingan terbaru dari seluruh koleksi foto di satu feed utama.</p>
                </div>

                <div class="feed-toolbar">
                    <form action="{{ route('pencarian.index') }}" method="GET" class="search-bar">
                        <span class="search-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="6"></circle>
                                <path d="M20 20l-4.2-4.2"></path>
                            </svg>
                        </span>
                        <input type="search" name="q" placeholder="Cari foto atau username">
                    </form>

                    <a href="{{ route('foto.create') }}" class="button">Buat Foto</a>
                </div>
            </div>

            @if ($stories->isNotEmpty())
                <div class="stories-list">
                    @foreach ($stories as $story)
                        @php
                            $storyName = $story->user->username ?? $story->user->name;
                        @endphp

                        <a href="{{ route('pencarian.index', ['q' => $storyName]) }}" class="story-bubble">
                            <span class="story-ring">
                                <img src="{{ asset('uploads/'.$story->nama_file) }}" alt="{{ $story->judul_foto }}" loading="lazy">
                            </span>
                            <span>{{ $storyName }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        @if ($photos->isEmpty())
            <section class="empty-state feed-empty">
                <h3>Feed masih kosong</h3>
                <p class="muted-text">Belum ada foto yang masuk. Upload foto pertama agar beranda langsung terisi.</p>
                <div class="action-row action-row-centered">
                    <a href="{{ route('foto.create') }}" class="button">Upload Foto Pertama</a>
                </div>
            </section>
        @else
            <div class="feed-column">
                @foreach ($photos as $photo)
                    <x-photo-card :photo="$photo" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
