<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f4ee">
    <meta name="description" content="@yield('description', 'BangunSewa — promosi dan sewa alat elektronik terpercaya di toko BangunSewa, lengkap dengan harga sewa harian.')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <title>@yield('title', 'BangunSewa')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @stack('head')
</head>
<body>
    <a href="#konten" class="skip-link">Lewati ke konten</a>

    <header class="site-header">
        <div class="container bar">
            <a href="{{ route('tools.index') }}" class="brand" aria-label="BangunSewa — beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.1L3 17.7V21h3.3l6.3-6.3a4 4 0 0 0 5.1-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg>
                </span>
                <span>Bangun<b>Sewa.</b></span>
            </a>
            <nav class="nav-menu-wrap" aria-label="Navigasi utama">
                <button
                    id="nav-menu-btn"
                    type="button"
                    class="menu-toggle"
                    aria-label="Buka menu"
                    aria-expanded="false"
                    aria-controls="nav-menu-dropdown"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" y1="6" x2="20" y2="6"/>
                        <line x1="4" y1="12" x2="20" y2="12"/>
                        <line x1="4" y1="18" x2="20" y2="18"/>
                    </svg>
                    <span>Menu</span>
                </button>

                <div id="nav-menu-dropdown" class="menu-dropdown hidden">
                    @if (auth()->check() && auth()->user()->isAdmin())
                        <div class="admin-badge"><i></i> Admin</div>
                        <a href="{{ route('tools.index') }}#katalog" class="menu-item">Katalog &amp; Promosi</a>
                        <a href="{{ route('programs.index') }}" class="menu-item" @if (request()->routeIs('programs.index')) aria-current="page" @endif>Kelola promosi</a>
                        <a href="{{ route('programs.create') }}" class="menu-item menu-item-primary">+ Tambah</a>
                        <div class="menu-divider" role="separator"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="menu-item menu-item-danger">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('tools.index') }}#katalog" class="menu-item">Katalog &amp; Promosi</a>
                        <a href="{{ route('login') }}" class="menu-item menu-item-primary">Login Admin</a>
                    @endif
                </div>
            </nav>
        </div>
    </header>

    <main id="konten">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="inner">
                <div>
                    <a href="{{ route('tools.index') }}" class="brand">
                        <span class="brand-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.1L3 17.7V21h3.3l6.3-6.3a4 4 0 0 0 5.1-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg>
                        </span>
                        <span>BangunSewa.</span>
                    </a>
                    <p style="margin-top:10px">Promosi dan sewa alat elektronik terpercaya di toko BangunSewa.</p>
                </div>
                <nav aria-label="Navigasi footer">
                    <a href="{{ route('tools.index') }}#katalog">Katalog &amp; Promo</a>
                    @if (auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('programs.index') }}">Kelola promosi</a>
                    @else
                        <a href="{{ route('login') }}">Login Admin</a>
                    @endif
                </nav>
            </div>
            <p class="copy">&copy; {{ date('Y') }} BangunSewa. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('nav-menu-btn');
            const dropdown = document.getElementById('nav-menu-dropdown');
            if (!btn || !dropdown) return;

            function closeMenu() {
                dropdown.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
            }

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = !dropdown.classList.contains('hidden');
                dropdown.classList.toggle('hidden', isOpen);
                btn.setAttribute('aria-expanded', String(!isOpen));
            });

            document.addEventListener('click', function (e) {
                if (!dropdown.contains(e.target) && e.target !== btn) {
                    closeMenu();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeMenu();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
