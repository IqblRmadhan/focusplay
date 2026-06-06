<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pilih Peran - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth-pilih-peran.css') }}">
</head>

<body>
    <main class="page">
        <picture class="role-bg-layer">
            <source media="(max-width: 900px)" srcset="{{ asset('images/hero-bg-mobile.webp') }}">
            <img src="{{ asset('images/hero-bg-desktop.webp') }}" alt="Background FocusPlay">
        </picture>

        <div class="mobile-menu" id="mobileMenu">
            <span class="close-btn" id="closeMenu">x</span>
            <a href="{{ route('home') }}#home" onclick="closeMenu()">Home</a>
            <a href="{{ route('home') }}#fitur" onclick="closeMenu()">Fitur</a>
            <a href="{{ route('home') }}#faq" onclick="closeMenu()">FAQ</a>
            <a href="{{ route('dashboard') }}" onclick="closeMenu()">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>

        <nav class="navbar">
            <div class="nav-left">
                <a href="{{ route('home') }}#home">Home</a>
                <a href="{{ route('home') }}#fitur">Fitur</a>
                <a href="{{ route('home') }}#faq">FAQ</a>
            </div>

            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
                <span>FocusPlay</span>
            </a>

            <div class="nav-right">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="btn-outline">Logout</button>
                </form>
            </div>

            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </nav>

        <section class="role-page">
            <div class="role-shell">
                <section class="greeting">
                    <h1>Halo, {{ Auth::user()->name ?? 'Teman' }}!</h1>
                    <p>Kamu ingin masuk sebagai siapa?</p>
                </section>

                <section class="role-card" aria-labelledby="role-title">
                    <h2 id="role-title">Pilih Peran</h2>
                    <p>Masuk sesuai kebutuhanmu hari ini</p>

                    <div class="role-list">
                        <a href="{{ route('dashboard') }}" class="role-option">
                            <div class="role-avatar">
                                <img src="{{ asset('images/karakter/karakter_orangtua.png') }}" alt="Orang Tua">
                            </div>
                            <div class="role-copy">
                                <h3>Orang Tua</h3>
                                <p>Pantau progres dan kelola aktivitas anak.</p>
                            </div>
                            <div class="arrow" aria-hidden="true"></div>
                        </a>

                        <a href="{{ route('anak.index') }}" class="role-option child">
                            <div class="role-avatar">
                                <img src="{{ asset('images/karakter/karakter_anak.png') }}" alt="Anak">
                            </div>
                            <div class="role-copy">
                                <h3>Anak</h3>
                                <p>Mulai bermain dan latihan fokus.</p>
                            </div>
                            <div class="arrow" aria-hidden="true"></div>
                        </a>
                    </div>

                    <div class="helper">
                        <div class="helper-mark">i</div>
                        <p>FocusPlay membantu anak belajar fokus dengan cara yang menyenangkan.</p>
                    </div>
                </section>
            </div>
        </section>
    </main>

    <script>
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMenuBtn = document.getElementById('closeMenu');

        if (hamburger && mobileMenu) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('open');
                mobileMenu.classList.toggle('open');
                document.body.style.overflow = '';
            });
        }

        if (closeMenuBtn) {
            closeMenuBtn.addEventListener('click', closeMenu);
        }

        function closeMenu() {
            if (hamburger) hamburger.classList.remove('open');
            if (mobileMenu) mobileMenu.classList.remove('open');
            document.body.style.overflow = '';
        }

        document.addEventListener('click', (event) => {
            if (!mobileMenu || !hamburger) return;

            if (!mobileMenu.contains(event.target) && !hamburger.contains(event.target)) {
                closeMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeMenu();
        });
    </script>
    @include('layout.footer')
</body>

</html>
