@extends('layouts.app')

@section('title', 'Buat Foto')

@section('content')

    <section class="upload-layout">
        <div class="form-card form-wide upload-form-card">
            <div class="card-heading">
                <span class="section-label">Form Upload</span>
                <h2>Upload Foto</h2>
                <p>Format yang didukung: JPG, JPEG, PNG, WEBP, dan GIF. Minimal 200x300px, maksimal 20 MB.</p>
            </div>

            <form action="{{ route('foto.store') }}" method="POST" enctype="multipart/form-data" class="stack-form">
                @csrf

                <div class="input-group">
                    <label for="judul_foto">Judul Foto</label>
                    <input
                        type="text"
                        id="judul_foto"
                        name="judul_foto"
                        value="{{ old('judul_foto') }}"
                        class="input-field @error('judul_foto') is-invalid @enderror"
                        placeholder="Contoh: Sunset di Pantai"
                        required
                    >
                    @error('judul_foto')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="deskripsi_foto">Deskripsi (Opsional)</label>
                    <textarea
                        id="deskripsi_foto"
                        name="deskripsi_foto"
                        class="input-field @error('deskripsi_foto') is-invalid @enderror"
                        placeholder="Tuliskan cerita tentang foto ini..."
                        rows="3"
                    >{{ old('deskripsi_foto') }}</textarea>
                    @error('deskripsi_foto')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="foto">File Foto</label>
                    <input
                        type="file"
                        id="foto"
                        name="foto"
                        class="input-field @error('foto') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp,.gif,image/*"
                        required
                    >
                    @error('foto')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                    <p class="helper-text">Pilih satu gambar terbaik Anda (min. 200x300px, maks. 20 MB) agar tampil rapi dan mencolok di galeri.</p>
                </div>

                <div class="action-row">
                    <button type="submit" class="button">Simpan Foto</button>
                    <a href="{{ route('galeri.index') }}" class="button button-secondary">Batal</a>
                </div>
            </form>
        </div>

        <aside class="side-stack">
            <article class="info-card">
                <span class="section-label">Tips Judul</span>
                <h3>Buat judul yang cepat dipahami.</h3>
                <p>Gunakan nama singkat namun jelas supaya foto lebih mudah dikenali saat koleksinya mulai banyak.</p>
            </article>

            <article class="info-card">
                <span class="section-label">Tips Visual</span>
                <h3>Pilih file yang paling siap tampil.</h3>
                <p>Karena gambar akan langsung masuk ke grid galeri, pilih file dengan orientasi dan kualitas yang paling enak dilihat.</p>
            </article>
        </aside>
    </section>
@endsection
