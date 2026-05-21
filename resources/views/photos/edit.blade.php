@extends('layouts.app')

@section('title', 'Edit Foto')

@section('content')
    <section class="section-banner create-banner">
        <div>
            <span class="eyebrow">Edit</span>
            <h1>Perbarui informasi foto Anda.</h1>
            <p>Ubah judul atau tambahkan deskripsi baru untuk foto Anda.</p>
        </div>
    </section>

    <section class="upload-layout">
        <div class="form-card form-wide upload-form-card">
            <form action="{{ route('foto.update', $photo) }}" method="POST" class="stack-form">
                @csrf
                @method('PUT')

                <div class="input-group">
                    <label for="judul_foto">Judul Foto</label>
                    <input
                        type="text"
                        id="judul_foto"
                        name="judul_foto"
                        value="{{ old('judul_foto', $photo->judul_foto) }}"
                        class="input-field @error('judul_foto') is-invalid @enderror"
                        required
                    >
                    @error('judul_foto')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="deskripsi_foto">Deskripsi</label>
                    <textarea
                        id="deskripsi_foto"
                        name="deskripsi_foto"
                        class="input-field @error('deskripsi_foto') is-invalid @enderror"
                        rows="4"
                    >{{ old('deskripsi_foto', $photo->deskripsi_foto) }}</textarea>
                    @error('deskripsi_foto')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="action-row">
                    <button type="submit" class="button">Simpan Perubahan</button>
                    <a href="{{ route('galeri.index') }}" class="button button-secondary">Batal</a>
                </div>
            </form>
        </div>

        <aside class="side-stack">
            <div class="feed-media" style="border-radius: var(--radius-lg); overflow: hidden;">
                <img src="{{ asset('uploads/'.$photo->nama_file) }}" alt="{{ $photo->judul_foto }}">
            </div>
        </aside>
    </section>
@endsection
