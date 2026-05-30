<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pilih Anak - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #25313c;
            --cream: #fff7e8;
            --yellow: #ffdd00;
            --peach: #ff9658;
            --accent-green: #4b7f52;
            --accent-blue: #2157d8;
            --accent-purple: #7b2cff;
            --text: #25313c;
            --muted: #667085;
            --white: #ffffff;
            --success: #6fae75;
            --brown: #7a4c22;
            --soft-brown: #fff1dd;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            font-family: 'Nunito', 'Segoe UI', Arial, sans-serif;
            color: var(--text);
            background: #f7d6a8;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .page-bg {
            position: fixed;
            inset: 0;
            z-index: -3;
            background-color: #f7d6a8;
            background-image: url("{{ asset('images/hero-bg-desktop.webp') }}");
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
        }

        .page-bg::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(to bottom,
                    rgba(255, 248, 232, 0.12) 0%,
                    rgba(255, 248, 232, 0.22) 45%,
                    rgba(255, 236, 195, 0.50) 100%);
            pointer-events: none;
        }

        .page {
            width: 100%;
            min-height: 100vh;
            padding: 132px 24px 0;
            position: relative;
            z-index: 1;
        }

        /* NAVBAR */
        .navbar {
            width: 82%;
            max-width: 1180px;
            padding: 14px 24px;
            background: rgba(255, 255, 255, 0.74);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(37, 49, 60, 0.13);
            position: fixed;
            top: 28px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
        }

        .nav-left,
        .nav-right {
            display: flex;
            gap: 24px;
            align-items: center;
            font-size: 13px;
            font-weight: 900;
        }

        .nav-left a,
        .nav-right a {
            transition: 0.25s ease;
            letter-spacing: 0.2px;
        }

        .nav-left a:hover,
        .nav-right a:hover {
            color: var(--accent-blue);
            transform: translateY(-2px);
        }

        .brand {
            width: auto;
            min-width: 150px;
            height: 64px;
            background: rgba(255, 255, 255, 0.82);
            border: 2px solid rgba(33, 87, 216, 0.12);
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            padding: 8px 18px 8px 10px;
            transition: 0.25s ease;
            box-shadow: 0 8px 20px rgba(37, 49, 60, 0.08);
        }

        .brand:hover {
            transform: translate(-50%, -50%) scale(1.04);
        }

        .brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand span {
            font-size: 17px;
            font-weight: 900;
            color: var(--dark);
            white-space: nowrap;
            font-family: 'Baloo 2', cursive;
            letter-spacing: -0.3px;
        }

        .btn,
        .btn-outline,
        .btn-dark,
        .btn-green,
        .btn-peach {
            border: none;
            text-decoration: none;
            border-radius: 999px;
            padding: 12px 20px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.25s ease;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: 'Nunito', sans-serif;
            white-space: nowrap;
        }

        .btn-outline {
            border: 2px solid var(--accent-blue);
            color: var(--accent-blue);
            background: rgba(255, 255, 255, 0.7);
        }

        .btn-outline:hover {
            background: var(--accent-blue);
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(33, 87, 216, 0.25);
        }

        .btn-dark {
            background: linear-gradient(135deg, var(--dark), #17212c);
            color: white;
            box-shadow: 0 7px 0 rgba(37, 49, 60, 0.16);
        }

        .btn-dark:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 0 rgba(37, 49, 60, 0.14), 0 16px 28px rgba(37, 49, 60, 0.14);
        }

        .btn-green {
            background: linear-gradient(135deg, var(--accent-green), #315f39);
            color: white;
            box-shadow: 0 7px 0 rgba(47, 92, 52, 0.22);
        }

        .btn-green:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 0 rgba(47, 92, 52, 0.20), 0 16px 28px rgba(47, 92, 52, 0.16);
        }

        .btn-peach {
            background: linear-gradient(135deg, var(--yellow), var(--peach));
            color: var(--dark);
            box-shadow: 0 7px 0 rgba(255, 150, 88, 0.24);
        }

        .btn-peach:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 0 rgba(255, 150, 88, 0.20), 0 16px 28px rgba(255, 150, 88, 0.14);
        }

        .logout-form {
            display: inline-flex;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
            border-radius: 12px;
            transition: 0.2s ease;
            background: none;
            border: none;
        }

        .hamburger span {
            display: block;
            width: 24px;
            height: 2.5px;
            background: var(--dark);
            border-radius: 4px;
            transition: 0.3s ease;
        }

        .hamburger.open span:nth-child(1) {
            transform: translateY(7.5px) rotate(45deg);
        }

        .hamburger.open span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        .hamburger.open span:nth-child(3) {
            transform: translateY(-7.5px) rotate(-45deg);
        }

        .mobile-menu {
            display: none;
            position: fixed;
            top: 92px;
            right: 5%;
            width: min(310px, 90vw);
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 2px solid rgba(33, 87, 216, 0.12);
            box-shadow: 0 18px 40px rgba(37, 49, 60, 0.18);
            border-radius: 28px;
            padding: 16px;
            z-index: 9998;
            opacity: 0;
            transform: translateY(-10px);
            transition: 0.25s ease;
        }

        .mobile-menu.open {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .mobile-menu a,
        .mobile-menu button {
            display: flex;
            width: 100%;
            padding: 14px 16px;
            border-radius: 18px;
            font-weight: 900;
            color: var(--dark);
            background: transparent;
            border: none;
            font-family: 'Nunito', sans-serif;
            font-size: 15px;
            cursor: pointer;
            text-align: left;
        }

        .mobile-menu a:hover,
        .mobile-menu button:hover {
            background: #edf6ff;
            color: var(--accent-blue);
        }

        .mobile-menu .mobile-highlight {
            margin-top: 8px;
            background: linear-gradient(135deg, var(--yellow), var(--peach));
            color: var(--dark);
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto 78px;
        }

        .hero {
            text-align: center;
            margin-bottom: 34px;
            position: relative;
        }

        .badge {
            display: inline-block;
            padding: 9px 22px;
            border: 2px solid rgba(201, 123, 42, 0.18);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.86);
            font-size: 13px;
            margin-bottom: 18px;
            font-weight: 900;
            color: #c97b2a;
            box-shadow: 0 8px 22px rgba(113, 73, 38, 0.10);
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 58px);
            line-height: 1.1;
            font-weight: 700;
            font-family: 'Baloo 2', cursive;
            letter-spacing: -1px;
            margin-bottom: 14px;
            color: #7a4c22;
            text-shadow: 0 2px 12px rgba(255, 255, 255, 0.58);
        }

        .hero h1 span {
            color: #ff8a3d;
            font-weight: 900;
        }

        .hero p {
            max-width: 690px;
            margin: 0 auto;
            color: #7b5b42;
            line-height: 1.8;
            font-weight: 800;
            text-shadow: 0 2px 10px rgba(255, 255, 255, 0.38);
        }

        .success-alert {
            max-width: 760px;
            margin: 0 auto 26px;
            background: rgba(227, 243, 228, 0.95);
            color: #3d7443;
            border-left: 7px solid var(--success);
            padding: 16px 20px;
            border-radius: 22px;
            font-weight: 900;
            box-shadow: 0 10px 24px rgba(47, 92, 52, 0.10);
        }

        .page-back {
            display: inline-flex;
            align-items: center;
            width: max-content;
            margin-bottom: 20px;
            padding: 11px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            border: 2px solid rgba(201, 123, 42, 0.16);
            color: #7a4c22;
            font-size: 13px;
            font-weight: 900;
            box-shadow: 0 8px 22px rgba(113, 73, 38, 0.10);
            transition: 0.25s ease;
        }

        .page-back:hover {
            transform: translateY(-2px);
            color: var(--accent-blue);
            border-color: rgba(33, 87, 216, 0.20);
        }

        .child-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 36px;
        }

        .child-card {
            background: rgba(255, 255, 255, 0.94);
            border-radius: 34px;
            padding: 22px;
            text-decoration: none;
            color: var(--dark);
            box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.18), 0 16px 30px rgba(121, 80, 42, 0.12);
            border: 2px solid rgba(255, 255, 255, 0.85);
            transition: 0.25s ease;
            min-height: 230px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            overflow: hidden;
            position: relative;
        }

        .child-card::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            right: -40px;
            top: -40px;
            border-radius: 50%;
            background: rgba(255, 221, 0, 0.20);
            pointer-events: none;
        }

        .child-card:nth-child(2n) {
            background: linear-gradient(180deg, #f8fff3 0%, #eaf9df 100%);
            box-shadow: 8px 10px 0 rgba(96, 182, 89, 0.20), 0 16px 30px rgba(121, 80, 42, 0.10);
        }

        .child-card:nth-child(3n) {
            background: linear-gradient(180deg, #fffaf0 0%, #ffeec9 100%);
            box-shadow: 8px 10px 0 rgba(255, 187, 62, 0.22), 0 16px 30px rgba(121, 80, 42, 0.10);
        }

        .child-card:nth-child(4n) {
            background: linear-gradient(180deg, #f3fbff 0%, #dff3ff 100%);
            box-shadow: 8px 10px 0 rgba(66, 169, 232, 0.20), 0 16px 30px rgba(121, 80, 42, 0.10);
        }

        .child-card:nth-child(5n) {
            background: linear-gradient(180deg, #fff6fd 0%, #ffe0f1 100%);
            box-shadow: 8px 10px 0 rgba(237, 110, 182, 0.22), 0 16px 30px rgba(121, 80, 42, 0.10);
        }

        .child-card:hover {
            transform: translateY(-8px);
            box-shadow: 10px 14px 0 rgba(255, 150, 88, 0.16), 0 22px 38px rgba(121, 80, 42, 0.18);
        }

        .avatar {
            width: 76px;
            height: 76px;
            border-radius: 26px;
            background-color: #ffe8e1;
            background-image: var(--avatar-url, linear-gradient(135deg, #ffe8e1, #ffb6a6));
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            display: grid;
            place-items: center;
            font-size: 0;
            margin-bottom: 18px;
            box-shadow: inset 0 -5px 0 rgba(122, 76, 34, 0.08);
            position: relative;
            z-index: 2;
        }

        .child-card h3 {
            font-size: 26px;
            margin-bottom: 8px;
            font-family: 'Baloo 2', cursive;
            font-weight: 900;
            color: #7a4c22;
            position: relative;
            z-index: 2;
        }

        .child-card p {
            color: #7b5b42;
            font-size: 15px;
            font-weight: 800;
            position: relative;
            z-index: 2;
        }

        .play-label {
            margin-top: 20px;
            background: linear-gradient(135deg, var(--accent-green), #315f39);
            color: white;
            padding: 13px;
            border-radius: 999px;
            text-align: center;
            font-weight: 900;
            box-shadow: 0 7px 0 rgba(47, 92, 52, 0.20);
            position: relative;
            z-index: 2;
        }

        .empty-box {
            max-width: 660px;
            margin: 36px auto 0;
            background: rgba(255, 255, 255, 0.94);
            border-radius: 34px;
            padding: 44px;
            text-align: center;
            box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.18), 0 18px 34px rgba(121, 80, 42, 0.12);
            border: 2px solid rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        .empty-box .icon {
            font-size: 48px;
            margin-bottom: 14px;
        }

        .empty-box h3 {
            font-size: 30px;
            margin-bottom: 10px;
            font-family: 'Baloo 2', cursive;
            color: #7a4c22;
        }

        .empty-box p {
            color: #7b5b42;
            line-height: 1.75;
            margin-bottom: 24px;
            font-weight: 800;
        }

        .footer {
            position: relative;
            z-index: 4;
            overflow: hidden;
            margin: 0 -24px;
            background:
                radial-gradient(circle at 18% 0%, rgba(130, 217, 255, 0.12), transparent 30%),
                radial-gradient(circle at 82% 100%, rgba(123, 44, 255, 0.18), transparent 34%),
                linear-gradient(135deg, #25313c 0%, #18232d 55%, #111a23 100%);
            color: white;
            padding: 36px 48px;
            text-align: center;
            font-size: 14px;
            font-weight: 800;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: inset 0 10px 26px rgba(0, 0, 0, 0.20);
        }

        .footer p {
            max-width: 760px;
            margin: 0 auto;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.88);
        }

        @media (max-width: 1100px) {
            .navbar {
                width: 90%;
            }

            .child-grid {
                grid-template-columns: repeat(2, 1fr);
                max-width: 760px;
                margin-left: auto;
                margin-right: auto;
            }
        }

        @media (max-width: 900px) {
            .navbar {
                width: 90%;
                top: 20px;
                padding: 14px 22px;
                border-radius: 32px;
            }

            .nav-left,
            .nav-right {
                display: none;
            }

            .brand {
                position: static;
                transform: none;
                height: 54px;
                min-width: auto;
                padding: 7px 16px 7px 8px;
            }

            .brand:hover {
                transform: scale(1.03);
            }

            .brand img {
                width: 38px;
                height: 38px;
            }

            .brand span {
                font-size: 16px;
            }

            .hamburger {
                display: flex;
            }

            .page {
                padding-top: 112px;
            }

            .page-bg {
                background-image: url("{{ asset('images/hero-bg-mobile.webp') }}");
                background-size: cover;
                background-position: center top;
            }
        }

        @media (max-width: 620px) {
            .page {
                padding: 96px 14px 0;
            }

            .navbar {
                width: 92%;
                top: 14px;
                padding: 14px 18px;
                border-radius: 24px;
            }

            .mobile-menu {
                top: 82px;
                right: 4%;
            }

            .hero h1 {
                font-size: 34px;
                max-width: 360px;
                margin-left: auto;
                margin-right: auto;
            }

            .hero p {
                font-size: 14px;
                line-height: 1.75;
                max-width: 360px;
            }

            .child-grid {
                grid-template-columns: 1fr;
                max-width: 390px;
                gap: 18px;
            }

            .child-card {
                border-radius: 28px;
                min-height: 210px;
                padding: 20px;
            }

            .empty-box {
                max-width: 390px;
                padding: 34px 22px;
                border-radius: 28px;
            }

            .footer {
                margin: 0 -14px;
                padding: 32px 20px;
                font-size: 12px;
            }
        }

        @media (max-width: 430px) {
            .brand span {
                font-size: 15px;
            }

            .hero h1 {
                font-size: 31px;
            }

            .badge {
                font-size: 12px;
                padding: 8px 16px;
            }

            .child-card h3 {
                font-size: 24px;
            }

            .mobile-menu {
                width: min(300px, 92vw);
            }
        }
    </style>
</head>

<body>
    <div class="page-bg"></div>

    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </div>

        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
            <span>FocusPlay</span>
        </a>

        <div class="nav-right">
            <a class="btn-outline" href="{{ route('anak.create') }}">Tambah Anak</a>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-dark">Logout</button>
            </form>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('dashboard') }}">Dashboard Orang Tua</a>
        <a href="{{ route('anak.create') }}" class="mobile-highlight">+ Tambah Anak</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <main class="page">
        <div class="container">
            <a href="{{ route('pilih-peran') }}" class="page-back">&larr; Kembali</a>

            @if (session('success'))
            <div class="success-alert">
                {{ session('success') }}
            </div>
            @endif

            <section class="hero">
                <span class="badge">Pilih Profil Anak</span>

                <h1>Siapa yang akan <span>bermain hari ini?</span></h1>

                <p>
                    Pilih profil anak terlebih dahulu agar hasil permainan, skor, durasi, akurasi,
                    dan perkembangan sesi dapat tersimpan di dashboard orang tua.
                </p>
            </section>

            @forelse ($anaks as $anak)
            @if ($loop->first)
            <div class="child-grid">
                @endif

                <a href="{{ route('anak.bermain', $anak->id) }}" class="child-card"
                    style="--avatar-url: url('{{ asset('images/karakter/' . ($anak->karakter ?: 'karakter_biru.png')) }}')">
                    <div>
                        <div class="avatar">😊</div>
                        <h3>{{ $anak->nama }}</h3>
                        <p>Usia: {{ $anak->usia ?? '-' }} tahun</p>
                    </div>

                    <div class="play-label">
                        Mulai Bermain
                    </div>
                </a>

                @if ($loop->last)
            </div>
            @endif
            @empty
            <div class="empty-box">
                <div class="icon">👧</div>
                <h3>Belum ada profil anak</h3>
                <p>
                    Tambahkan profil anak terlebih dahulu agar permainan dapat dimulai
                    dan hasil sesi bisa tersimpan dengan rapi.
                </p>
                <a href="{{ route('anak.create') }}" class="btn-peach">+ Tambah Anak</a>
            </div>
            @endforelse
        </div>
    </main>

    <footer class="footer">
        <p>© {{ date('Y') }} FocusPlay — Media latihan atensi dan motorik halus anak.</p>
    </footer>

    <script>
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        if (hamburger && mobileMenu) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('open');
                mobileMenu.classList.toggle('open');
            });

            mobileMenu.querySelectorAll('a, button').forEach(item => {
                item.addEventListener('click', () => {
                    hamburger.classList.remove('open');
                    mobileMenu.classList.remove('open');
                });
            });

            document.addEventListener('click', (event) => {
                if (!hamburger.contains(event.target) && !mobileMenu.contains(event.target)) {
                    hamburger.classList.remove('open');
                    mobileMenu.classList.remove('open');
                }
            });
        }
    </script>
</body>

</html>
