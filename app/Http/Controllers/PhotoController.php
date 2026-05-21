<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PhotoController extends Controller
{
    public function index(): View
    {
        return view('photos.index', [
            'photos' => Photo::with(['user', 'likes', 'comments.user', 'savedBy'])
                ->latest('tanggal_upload')
                ->get(),
        ]);
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        // Handle Search History
        $history = session()->get('search_history', []);
        if ($query !== '' && !in_array($query, $history)) {
            array_unshift($history, $query);
            $history = array_slice($history, 0, 5); // Keep last 5 searches
            session()->put('search_history', $history);
        }

        // Search Recommendations (Static for now)
        $recommendations = ['Pemandangan', 'Potret', 'Arsitektur', 'Makanan', 'Senja', 'Minimalis'];

        $photos = collect();

        if ($query !== '') {
            $photos = Photo::with(['user', 'likes', 'comments.user', 'savedBy'])
                ->where(function ($photoQuery) use ($query) {
                    $likeQuery = '%'.$query.'%';
                    $photoQuery
                        ->where('judul_foto', 'like', $likeQuery)
                        ->orWhere('nama_file', 'like', $likeQuery)
                        ->orWhereHas('user', function ($userQuery) use ($likeQuery) {
                            $userQuery
                                ->where('username', 'like', $likeQuery)
                                ->orWhere('name', 'like', $likeQuery);
                        });
                })
                ->latest('tanggal_upload')
                ->get();
        }

        return view('photos.search', [
            'photos' => $photos,
            'query' => $query,
            'history' => $history,
            'recommendations' => $recommendations,
        ]);
    }

    public function explore(): View
    {
        return view('photos.explore', [
            'photos' => Photo::with(['user', 'likes', 'comments.user', 'savedBy'])
                ->latest('tanggal_upload')
                ->get(),
        ]);
    }

    public function notifications(): View
    {
        return view('photos.notifications', [
            'notifications' => Photo::with('user')
                ->where('user_id', '!=', Auth::id())
                ->latest('tanggal_upload')
                ->take(12)
                ->get(),
        ]);
    }

    public function profile(): View
    {
        $user = Auth::user();

        return view('photos.profile', [
            'user' => $user,
            'photos' => Photo::with(['user', 'likes', 'comments.user', 'savedBy'])
                ->where('user_id', $user->id)
                ->latest('tanggal_upload')
                ->get(),
        ]);
    }

    public function settings(): View
    {
        $user = Auth::user();

        return view('photos.settings', [
            'user' => $user,
            'myPhotosCount' => Photo::where('user_id', $user->id)->count(),
            'totalPhotosCount' => Photo::count(),
        ]);
    }

    public function show(Photo $photo): View
    {
        $photo->load(['user', 'likes', 'comments.user', 'savedBy']);
        
        // Fetch related photos (same user or random ones excluding the current photo)
        $relatedPhotos = Photo::with(['user', 'likes'])
            ->where('id', '!=', $photo->id)
            ->where(function($query) use ($photo) {
                $query->where('user_id', $photo->user_id)
                      ->orWhere('judul_foto', 'like', '%' . substr($photo->judul_foto, 0, 5) . '%');
            })
            ->latest('tanggal_upload')
            ->take(12)
            ->get();

        // If not enough related photos, fill with recent ones
        if ($relatedPhotos->count() < 6) {
            $extraPhotos = Photo::with(['user', 'likes'])
                ->where('id', '!=', $photo->id)
                ->whereNotIn('id', $relatedPhotos->pluck('id'))
                ->latest('tanggal_upload')
                ->take(12 - $relatedPhotos->count())
                ->get();
            $relatedPhotos = $relatedPhotos->merge($extraPhotos);
        }

        return view('photos.show', compact('photo', 'relatedPhotos'));
    }

    public function create(): View
    {
        return view('photos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul_foto' => ['required', 'string', 'max:100'],
            'deskripsi_foto' => ['nullable', 'string', 'max:1000'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:20480', 'dimensions:min_width=200,min_height=300'],
        ], [
            'foto.dimensions' => 'Hmm ... gambar ini terlalu kecil. Pastikan gambar Anda minimal 200 x 300 piksel.',
            'foto.max' => 'Ukuran file terlalu besar. Pastikan ukuran file kurang dari 20 MB.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus .jpg, .jpeg, .png, .webp, atau .gif.',
        ]);

        File::ensureDirectoryExists(public_path('uploads'));

        $extension = $request->file('foto')->getClientOriginalExtension();
        $fileName = now()->format('YmdHis').'_'.Str::lower(Str::random(12)).'.'.$extension;

        $request->file('foto')->move(public_path('uploads'), $fileName);

        Photo::create([
            'judul_foto' => $validated['judul_foto'],
            'deskripsi_foto' => $validated['deskripsi_foto'] ?? null,
            'nama_file' => $fileName,
            'tanggal_upload' => now(),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil diunggah ke galeri.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        if ($photo->user_id !== Auth::id()) {
            return redirect()
                ->route('galeri.index')
                ->with('error', 'Anda tidak dapat menghapus foto milik user lain.');
        }

        $filePath = public_path('uploads/'.$photo->nama_file);

        if (File::exists($filePath)) {
            File::delete($filePath);

            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function edit(Photo $photo): View|RedirectResponse
    {
        if ($photo->user_id !== Auth::id()) {
            return redirect()->route('galeri.index')->with('error', 'Akses ditolak.');
        }

        return view('photos.edit', compact('photo'));
    }

    public function update(Request $request, Photo $photo): RedirectResponse
    {
        if ($photo->user_id !== Auth::id()) {
            return redirect()->route('galeri.index')->with('error', 'Akses ditolak.');
        }

        $validated = $request->validate([
            'judul_foto' => ['required', 'string', 'max:100'],
            'deskripsi_foto' => ['nullable', 'string', 'max:1000'],
        ]);

        $photo->update($validated);

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil diperbarui.');
    }

    public function toggleLike(Photo $photo)
    {
        $user = Auth::user();
        $like = $photo->likes()->where('user_id', $user->id)->first();

        if ($like) {
            $like->delete();
            $status = 'unliked';
        } else {
            $photo->likes()->create(['user_id' => $user->id]);
            $status = 'liked';
        }

        if (request()->wantsJson()) {
            return response()->json(['status' => $status, 'likes_count' => $photo->likes()->count()]);
        }

        return back();
    }

    public function toggleSave(Photo $photo)
    {
        $user = Auth::user();
        $saved = $photo->savedBy()->where('user_id', $user->id)->first();

        if ($saved) {
            $saved->delete();
            $status = 'unsaved';
        } else {
            $photo->savedBy()->create(['user_id' => $user->id]);
            $status = 'saved';
        }

        if (request()->wantsJson()) {
            return response()->json(['status' => $status]);
        }

        return back();
    }

    public function getComments(Photo $photo)
    {
        $user = Auth::user();
        
        $payload = [
            'photo_url' => asset('uploads/' . $photo->nama_file),
            'owner_username' => $photo->user->username ?? $photo->user->name,
            'owner_initial' => strtoupper(substr($photo->user->username ?? $photo->user->name, 0, 1)),
            'photo_title' => $photo->judul_foto,
            'photo_desc' => $photo->deskripsi_foto ?? '',
            'photo_time' => strtoupper($photo->tanggal_upload->diffForHumans()),
            'likes_count' => $photo->likes()->count(),
            'is_liked' => $photo->likes()->where('user_id', $user->id)->exists(),
            'comments' => $photo->comments()->with('user')->oldest()->get()->map(function($comment) {
                return [
                    'username' => $comment->user->username ?? $comment->user->name,
                    'content' => $comment->isi_komentar,
                    'initial' => strtoupper(substr($comment->user->username ?? $comment->user->name, 0, 1)),
                    'created_at' => $comment->created_at->diffForHumans()
                ];
            })
        ];

        return response()->json($payload);
    }

    public function storeComment(Request $request, Photo $photo)
    {
        $validated = $request->validate([
            'isi_komentar' => ['required', 'string', 'max:500'],
        ]);

        $comment = $photo->comments()->create([
            'user_id' => Auth::id(),
            'isi_komentar' => $validated['isi_komentar'],
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'comment' => [
                    'username' => auth()->user()->username ?? auth()->user()->name,
                    'content' => $comment->isi_komentar,
                    'initial' => strtoupper(substr(auth()->user()->username ?? auth()->user()->name, 0, 1)),
                    'created_at' => $comment->created_at->diffForHumans()
                ]
            ]);
        }

        return back()->with('success', 'Komentar ditambahkan.');
    }
}
