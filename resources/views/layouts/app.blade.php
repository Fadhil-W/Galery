<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Galeri Foto')</title>
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="@auth is-auth-shell @else is-guest-shell @endauth @yield('body_class')">
    <div class="site-backdrop" aria-hidden="true"></div>
    <div class="site-noise" aria-hidden="true"></div>

    @auth
        @php
            $username = auth()->user()->username ?? auth()->user()->name;
            $profileInitial = strtoupper(substr($username, 0, 1));
        @endphp

        <div class="app-shell">
            <aside class="sidebar" id="app-sidebar" data-sidebar>
                <div class="sidebar-inner">
                    <a href="{{ route('galeri.index') }}" class="sidebar-brand">
                        <span class="sidebar-brand-mark">
                            <img src="{{ asset('images/logo-web.png') }}" alt="Logo Galeri Foto" class="brand-logo">
                        </span>

                        <span class="sidebar-brand-copy">
                            <strong>Galeri Foto</strong>
                            <small>Feed visual ala Instagram</small>
                        </span>
                    </a>

                    <nav class="sidebar-menu" aria-label="Navigasi utama">
                        <a href="{{ route('galeri.index') }}" class="sidebar-link {{ request()->routeIs('galeri.index') ? 'is-active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 10.5L12 3l9 7.5"></path>
                                    <path d="M5 9.5V21h14V9.5"></path>
                                </svg>
                            </span>
                            <span>Beranda</span>
                        </a>

                        <a href="{{ route('pencarian.index') }}" class="sidebar-link {{ request()->routeIs('pencarian.index') ? 'is-active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="6"></circle>
                                    <path d="M20 20l-4.2-4.2"></path>
                                </svg>
                            </span>
                            <span>Pencarian</span>
                        </a>

                        <a href="{{ route('jelajahi.index') }}" class="sidebar-link {{ request()->routeIs('jelajahi.index') ? 'is-active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="13.2 2.8 4.8 10.2 7.1 21.2 16.9 21.2 19.2 10.2 10.8 2.8"></polygon>
                                    <path d="M9.7 11.5h4.6"></path>
                                </svg>
                            </span>
                            <span>Jelajahi</span>
                        </a>

                        <a href="{{ route('notifikasi.index') }}" class="sidebar-link {{ request()->routeIs('notifikasi.index') ? 'is-active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 17H5.8c-.9 0-1.4-1.1-.7-1.8l1.2-1.2V10a5.7 5.7 0 0 1 11.4 0v4l1.2 1.2c.7.7.2 1.8-.7 1.8H15"></path>
                                    <path d="M10 19a2 2 0 0 0 4 0"></path>
                                </svg>
                            </span>
                            <span>Notifikasi</span>
                        </a>

                        <a href="{{ route('foto.create') }}" class="sidebar-link {{ request()->routeIs('foto.create') ? 'is-active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 5v14"></path>
                                    <path d="M5 12h14"></path>
                                </svg>
                            </span>
                            <span>Buat</span>
                        </a>

                        <a href="{{ route('profile.index') }}" class="sidebar-link {{ request()->routeIs('profile.index') ? 'is-active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="3.2"></circle>
                                    <path d="M5.5 20a6.5 6.5 0 0 1 13 0"></path>
                                </svg>
                            </span>
                            <span>Profile</span>
                        </a>

                        <a href="{{ route('pengaturan.index') }}" class="sidebar-link {{ request()->routeIs('pengaturan.index') ? 'is-active' : '' }}">
                            <span class="sidebar-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="6" cy="12" r="1.4"></circle>
                                    <circle cx="12" cy="12" r="1.4"></circle>
                                    <circle cx="18" cy="12" r="1.4"></circle>
                                </svg>
                            </span>
                            <span>Lainnya</span>
                        </a>
                    </nav>

                    <div class="sidebar-footer">
                        <div class="profile-pill">
                            <span class="profile-avatar">{{ $profileInitial }}</span>

                            <div class="profile-pill-copy">
                                <strong>{{ $username }}</strong>
                                <span>{{ auth()->user()->email }}</span>
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="inline-form">
                            @csrf
                            <button type="submit" class="button button-ghost button-block">Logout</button>
                        </form>
                    </div>
                </div>
            </aside>

            <button type="button" class="shell-overlay" data-shell-overlay aria-label="Tutup menu atau panel"></button>

            <div class="app-main">
                <header class="mobile-topbar">
                    <button type="button" class="icon-button" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M4 7h16"></path>
                            <path d="M4 12h16"></path>
                            <path d="M4 17h16"></path>
                        </svg>
                    </button>

                    <a href="{{ route('galeri.index') }}" class="mobile-brand">
                        <img src="{{ asset('images/logo-web.png') }}" alt="Logo Galeri Foto" class="mobile-brand-logo">
                        <span>Galeri Foto</span>
                    </a>

                    <a href="{{ route('pencarian.index') }}" class="icon-button" aria-label="Buka pencarian">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="6"></circle>
                            <path d="M20 20l-4.2-4.2"></path>
                        </svg>
                    </a>
                </header>

                <main class="main-content app-content">
                    <div class="content-stack">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-error">{{ session('error') }}</div>
                        @endif

                        @yield('content')
                    </div>
                </main>
            </div>

            <nav class="mobile-dock" data-mobile-nav aria-label="Menu cepat">
                <a href="{{ route('galeri.index') }}" class="dock-link {{ request()->routeIs('galeri.index') ? 'is-active' : '' }}">
                    <span class="sidebar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 10.5L12 3l9 7.5"></path>
                            <path d="M5 9.5V21h14V9.5"></path>
                        </svg>
                    </span>
                    <span>Beranda</span>
                </a>

                <a href="{{ route('pencarian.index') }}" class="dock-link {{ request()->routeIs('pencarian.index') ? 'is-active' : '' }}">
                    <span class="sidebar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="6"></circle>
                            <path d="M20 20l-4.2-4.2"></path>
                        </svg>
                    </span>
                    <span>Cari</span>
                </a>

                <a href="{{ route('jelajahi.index') }}" class="dock-link {{ request()->routeIs('jelajahi.index') ? 'is-active' : '' }}">
                    <span class="sidebar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13.2 2.8 4.8 10.2 7.1 21.2 16.9 21.2 19.2 10.2 10.8 2.8"></polygon>
                            <path d="M9.7 11.5h4.6"></path>
                        </svg>
                    </span>
                    <span>Jelajahi</span>
                </a>

                <a href="{{ route('foto.create') }}" class="dock-link {{ request()->routeIs('foto.create') ? 'is-active' : '' }}">
                    <span class="sidebar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14"></path>
                            <path d="M5 12h14"></path>
                        </svg>
                    </span>
                    <span>Buat</span>
                </a>

                <a href="{{ route('notifikasi.index') }}" class="dock-link {{ request()->routeIs('notifikasi.index') ? 'is-active' : '' }}">
                    <span class="sidebar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 17H5.8c-.9 0-1.4-1.1-.7-1.8l1.2-1.2V10a5.7 5.7 0 0 1 11.4 0v4l1.2 1.2c.7.7.2 1.8-.7 1.8H15"></path>
                            <path d="M10 19a2 2 0 0 0 4 0"></path>
                        </svg>
                    </span>
                    <span>Info</span>
                </a>

                <a href="{{ route('profile.index') }}" class="dock-link {{ request()->routeIs('profile.index') ? 'is-active' : '' }}">
                    <span class="sidebar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="3.2"></circle>
                            <path d="M5.5 20a6.5 6.5 0 0 1 13 0"></path>
                        </svg>
                    </span>
                    <span>Profile</span>
                </a>
                <a href="{{ route('pengaturan.index') }}" class="dock-link {{ request()->routeIs('pengaturan.index') ? 'is-active' : '' }}">
                    <span class="sidebar-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="6" cy="12" r="1.4"></circle>
                            <circle cx="12" cy="12" r="1.4"></circle>
                            <circle cx="18" cy="12" r="1.4"></circle>
                        </svg>
                    </span>
                    <span>Lainnya</span>
                </a>
            </nav>
        </div>

        {{-- Global Instagram-Style Comment Modal --}}
        <div id="ig-comment-modal" class="ig-modal" aria-hidden="true">
            <div class="ig-modal-backdrop" onclick="closeCommentModal()"></div>
            <div class="ig-modal-content">
                <!-- Left Side: Image Container -->
                <div class="ig-modal-left">
                    <img id="ig-modal-photo" src="" alt="Photo Detail">
                </div>
                
                <!-- Right Side: Sidebar containing header, body, footer -->
                <div class="ig-modal-right">
                    <header class="ig-modal-header">
                        <div class="ig-modal-user-info">
                            <span class="ig-user-avatar" id="ig-modal-avatar-header">U</span>
                            <div class="ig-modal-user-details">
                                <strong id="ig-modal-username-header">username</strong>
                                <span id="ig-modal-title-header">judul foto</span>
                            </div>
                        </div>
                        <button type="button" class="ig-modal-close" onclick="closeCommentModal()" aria-label="Tutup">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </header>
                    
                    <div class="ig-modal-body">
                        <!-- Original post caption at the top of comments -->
                        <div class="ig-modal-comment-row ig-modal-caption-row">
                            <span class="ig-user-avatar" id="ig-modal-avatar-caption">U</span>
                            <div class="ig-comment-content">
                                <div class="ig-comment-bubble">
                                    <strong class="ig-comment-username" id="ig-modal-username-caption">username</strong>
                                    <span class="ig-comment-text" id="ig-modal-desc-caption">deskripsi foto</span>
                                </div>
                                <span class="ig-comment-time" id="ig-modal-time-caption">timestamp</span>
                            </div>
                        </div>
                        <hr class="ig-modal-separator">
                        
                        <div id="ig-modal-comments-list" class="ig-modal-comments-list"></div>
                    </div>

                    <div class="ig-modal-footer">
                        <!-- Action section like Heart, speech bubble, etc. -->
                        <div class="ig-modal-actions">
                            <button type="button" id="ig-modal-like-btn" class="feed-icon like-btn" onclick="toggleModalLike()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="heart-icon">
                                    <path d="M12 20.5s-7-4.3-7-10.1A4.3 4.3 0 0 1 9.4 6c1.1 0 2.2.4 2.6 1.5.4-1.1 1.5-1.5 2.6-1.5A4.3 4.3 0 0 1 19 10.4c0 5.8-7 10.1-7 10.1z"></path>
                                </svg>
                            </button>
                            <span id="ig-modal-likes-count" class="ig-modal-likes-count">0 suka</span>
                        </div>
                        <div class="ig-modal-time-under" id="ig-modal-time-under">4 DAYS AGO</div>
                        
                        <hr class="ig-modal-separator">
                        
                        <div class="ig-emoji-bar">
                            <button type="button" class="ig-emoji-btn" onclick="addModalEmoji('❤️')">❤️</button>
                            <button type="button" class="ig-emoji-btn" onclick="addModalEmoji('🙌')">🙌</button>
                            <button type="button" class="ig-emoji-btn" onclick="addModalEmoji('🔥')">🔥</button>
                            <button type="button" class="ig-emoji-btn" onclick="addModalEmoji('👏')">👏</button>
                            <button type="button" class="ig-emoji-btn" onclick="addModalEmoji('😂')">😂</button>
                            <button type="button" class="ig-emoji-btn" onclick="addModalEmoji('😍')">😍</button>
                            <button type="button" class="ig-emoji-btn" onclick="addModalEmoji('✨')">✨</button>
                            <button type="button" class="ig-emoji-btn" onclick="addModalEmoji('😮')">😮</button>
                        </div>
                        
                        <form id="ig-modal-comment-form" onsubmit="submitModalComment(event)">
                            @csrf
                            <div class="ig-input-group">
                                <span class="ig-user-avatar">{{ $profileInitial }}</span>
                                <input type="text" name="isi_komentar" id="ig-modal-comment-input" placeholder="Tambahkan komentar..." class="ig-input-field" oninput="checkModalInput()" autocomplete="off" required>
                                <button type="submit" id="ig-modal-comment-submit" class="ig-submit-btn">Kirim</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <main class="main-content guest-content">
            <div class="container guest-shell">
                <div class="content-stack">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-error">{{ session('error') }}</div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </main>

        <footer class="site-footer">
            <div class="container">
                <div class="footer-inner">
                    <div>
                        <p class="footer-title">Galeri Foto</p>
                        <p class="footer-copy">Ruang visual yang kini lebih bersih, fokus, dan siap dipakai untuk login, upload, lalu langsung masuk ke feed.</p>
                    </div>

                    <div class="footer-badge">
                        <img src="{{ asset('images/logo-web.png') }}" alt="Logo Galeri Foto" class="footer-logo">
                        <span>{{ now()->format('Y') }} Social Gallery Layout</span>
                    </div>
                </div>
            </div>
        </footer>
    @endauth
</body>
</html>
