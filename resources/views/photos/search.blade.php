@extends('layouts.app')

@section('title', 'Pencarian')

@section('content')
    <section class="page-shell">
        <header class="page-hero">
            <div>
                <span class="eyebrow">Pencarian</span>
                <h1>Temukan momen favorit Anda.</h1>
                <p>Cari foto berdasarkan judul, nama file, atau pemilik foto.</p>
            </div>

            <form action="{{ route('pencarian.index') }}" method="GET" class="search-page-form">
                <input type="search" name="q" class="input-field" value="{{ $query }}" placeholder="Ketik sesuatu untuk mulai mencari..." autofocus>
                <button type="submit" class="button">Cari Sekarang</button>
            </form>
        </header>

        @if($query === '')
            <div class="search-suggestions-layout" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                {{-- Riwayat Pencarian --}}
                <div class="rail-card" style="padding: 1.5rem;">
                    <div class="card-heading" style="margin-bottom: 1.5rem;">
                        <span class="section-label" style="margin-bottom: 0.5rem;">Terbaru</span>
                        <h3 style="margin: 0; font-family: Georgia, serif; font-size: 1.5rem;">Riwayat Pencarian</h3>
                    </div>
                    
                    @if(count($history) > 0)
                        <div class="history-list" style="display: grid; gap: 0.8rem;">
                            @foreach($history as $item)
                                <a href="{{ route('pencarian.index', ['q' => $item]) }}" class="sidebar-link" style="min-height: 48px; background: rgba(255,255,255,0.4);">
                                    <span class="sidebar-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    </span>
                                    <span>{{ $item }}</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="muted-text">Belum ada riwayat pencarian.</p>
                    @endif
                </div>

                {{-- Rekomendasi Pencarian --}}
                <div class="rail-card" style="padding: 1.5rem;">
                    <div class="card-heading" style="margin-bottom: 1.5rem;">
                        <span class="section-label" style="margin-bottom: 0.5rem;">Inspirasi</span>
                        <h3 style="margin: 0; font-family: Georgia, serif; font-size: 1.5rem;">Rekomendasi</h3>
                    </div>
                    
                    <div class="chip-list">
                        @foreach($recommendations as $rec)
                            <a href="{{ route('pencarian.index', ['q' => $rec]) }}" class="chip" style="transition: all 0.2s ease; cursor: pointer; hover: background: var(--accent-soft);">
                                #{{ $rec }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <section class="section-banner page-summary">
                <div>
                    <span class="section-label">Hasil</span>
                    <h2>Hasil untuk "{{ $query }}"</h2>
                    <p>{{ $photos->count() }} foto ditemukan yang cocok dengan kata kunci Anda.</p>
                </div>
            </section>

            @if($photos->isEmpty())
                <section class="empty-state collection-empty">
                    <h3>Tidak ada hasil yang cocok</h3>
                    <p class="muted-text">Coba kata kunci lain atau periksa kembali ejaan Anda.</p>
                    <div class="action-row action-row-centered" style="margin-top: 1.5rem;">
                        <a href="{{ route('pencarian.index') }}" class="button button-secondary">Kembali ke Pencarian</a>
                    </div>
                </section>
            @else
                <div class="feed-column">
                    @foreach ($photos as $photo)
                        <x-photo-card :photo="$photo" />
                    @endforeach
                </div>
            @endif
        @endif
    </section>
@endsection
