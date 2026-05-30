<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pilih Peran - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #25313c;
            --yellow: #ffdd00;
            --peach: #ff9658;
            --text: #25313c;
            --accent-green: #4b7f52;
            --accent-blue: #2157d8;
            --teal: #4fd0bb;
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
            background: #4b260f;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .page {
            width: 100%;
            min-height: 100vh;
            background: #9ee7ff;
            overflow-x: clip;
            position: relative;
            display: flow-root;
        }

        .role-bg-layer {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background: #9ee7ff;
        }

        .role-bg-layer img {
            width: 100%;
            height: 100%;
            min-height: 100vh;
            object-fit: cover;
            object-position: center top;
        }

        .role-bg-layer::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(to bottom,
                    rgba(60, 178, 225, 0.22) 0%,
                    rgba(150, 229, 246, 0.08) 44%,
                    rgba(64, 128, 75, 0.16) 100%);
        }

        .navbar {
            width: 82%;
            max-width: 1180px;
            margin: 28px auto 0;
            padding: 14px 24px;
            background: rgba(255, 255, 255, 0.74);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(37, 49, 60, 0.13);
            position: sticky;
            top: 18px;
            z-index: 100;
            transition: 0.3s ease;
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

        .btn-outline {
            padding: 10px 24px;
            border: 2px solid var(--accent-blue);
            color: var(--accent-blue);
            background: rgba(255, 255, 255, 0.7);
            border-radius: 999px;
            font-weight: 900;
            font-family: 'Nunito', sans-serif;
            transition: 0.25s ease;
            letter-spacing: 0.2px;
            cursor: pointer;
        }

        .btn-outline:hover {
            background: var(--accent-blue);
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(33, 87, 216, 0.25);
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
            display: block;
            position: fixed;
            top: 92px;
            right: max(24px, calc((100vw - 1180px) / 2));
            width: 260px;
            padding: 18px;
            background: rgba(255, 248, 235, 0.96);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            z-index: 9999;
            border-radius: 26px;
            border: 2px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 18px 40px rgba(37, 49, 60, 0.22);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-12px) scale(0.96);
            transform-origin: top right;
            transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s ease;
        }

        .mobile-menu.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .mobile-menu a,
        .mobile-menu button {
            width: 100%;
            color: var(--dark);
            font-size: 16px;
            font-weight: 900;
            font-family: 'Nunito', sans-serif;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 14px;
            border-radius: 18px;
            transition: 0.2s ease;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
        }

        .mobile-menu a:hover,
        .mobile-menu button:hover {
            color: var(--accent-blue);
            background: rgba(33, 87, 216, 0.08);
            transform: translateX(4px);
        }

        .mobile-menu .btn-mobile-daftar {
            justify-content: center;
            margin-top: 10px;
            background: linear-gradient(135deg, var(--yellow) 0%, var(--peach) 100%);
            color: #fff;
            box-shadow: 0 8px 18px rgba(255, 150, 88, 0.20);
        }

        .mobile-menu .close-btn {
            display: none;
        }

        .mobile-menu::before {
            content: "";
            position: absolute;
            top: -10px;
            right: 24px;
            width: 20px;
            height: 20px;
            background: rgba(255, 248, 235, 0.96);
            transform: rotate(45deg);
            border-left: 2px solid rgba(255, 255, 255, 0.85);
            border-top: 2px solid rgba(255, 255, 255, 0.85);
        }

        .role-page {
            min-height: calc(100vh - 130px);
            width: 100%;
            padding: 64px 18px 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .role-shell {
            width: min(390px, 100%);
        }

        .greeting {
            color: white;
            text-align: center;
            margin: 0 0 28px;
            text-shadow: 0 3px 14px rgba(37, 49, 60, 0.28);
        }

        .greeting h1 {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(32px, 9vw, 42px);
            line-height: 1;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .greeting p {
            font-weight: 900;
            font-size: 15px;
        }

        .role-card {
            background: rgba(255, 255, 255, 0.94);
            border: 2px solid rgba(255, 255, 255, 0.76);
            border-radius: 30px;
            padding: 24px 20px;
            box-shadow: 0 20px 45px rgba(37, 49, 60, 0.18);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .role-card h2 {
            font-family: 'Baloo 2', cursive;
            font-size: 31px;
            line-height: 1.05;
            color: var(--dark);
            font-weight: 800;
            margin-bottom: 6px;
        }

        .role-card > p {
            color: #7a8792;
            font-weight: 800;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .role-list {
            display: grid;
            gap: 14px;
        }

        .role-option {
            min-height: 98px;
            display: grid;
            grid-template-columns: 72px 1fr 42px;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border-radius: 22px;
            background: #f8fbff;
            border: 2px solid rgba(111, 178, 255, 0.38);
            box-shadow: 0 7px 0 rgba(71, 156, 211, 0.13), 0 14px 24px rgba(37, 49, 60, 0.08);
            transition: 0.22s ease;
        }

        .role-option:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 0 rgba(71, 156, 211, 0.12), 0 18px 30px rgba(37, 49, 60, 0.12);
        }

        .role-option.child {
            background: #f3fde9;
            border-color: rgba(130, 198, 111, 0.45);
            box-shadow: 0 7px 0 rgba(93, 177, 81, 0.13), 0 14px 24px rgba(37, 49, 60, 0.08);
        }

        .role-avatar {
            width: 60px;
            height: 60px;
            border-radius: 22px;
            display: grid;
            place-items: center;
            font-family: 'Baloo 2', cursive;
            font-weight: 900;
            font-size: 23px;
            color: white;
            background:
                radial-gradient(circle at 35% 25%, rgba(255, 255, 255, 0.62), transparent 20%),
                linear-gradient(145deg, #71b7ff, #326ed7);
            box-shadow: inset 0 -6px 0 rgba(37, 49, 60, 0.12);
        }

        .child .role-avatar {
            background:
                radial-gradient(circle at 35% 25%, rgba(255, 255, 255, 0.68), transparent 20%),
                linear-gradient(145deg, var(--yellow), var(--peach));
            color: #7a4c22;
        }

        .role-copy h3 {
            font-size: 18px;
            font-weight: 900;
            margin-bottom: 4px;
        }

        .role-copy p {
            color: #596774;
            font-size: 12px;
            line-height: 1.35;
            font-weight: 800;
        }

        .children-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 7px;
        }

        .child-chip {
            max-width: 108px;
            padding: 5px 9px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.70);
            color: #4d6b42;
            font-size: 11px;
            font-weight: 900;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .arrow {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--teal);
            color: white;
            font-size: 24px;
            font-family: Arial, sans-serif;
            box-shadow: 0 7px 16px rgba(79, 208, 187, 0.30);
        }

        .helper {
            display: grid;
            grid-template-columns: 42px 1fr;
            gap: 12px;
            align-items: center;
            margin-top: 16px;
            padding: 14px;
            border-radius: 18px;
            border: 1.5px solid rgba(37, 49, 60, 0.08);
            background: rgba(255, 255, 255, 0.70);
        }

        .helper-mark {
            width: 34px;
            height: 34px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: #ddf7ee;
            color: #289f82;
            font-weight: 900;
        }

        .helper p {
            color: #687580;
            font-size: 12px;
            line-height: 1.45;
            font-weight: 800;
        }

        .footer {
            position: relative;
            z-index: 5;
            overflow: hidden;
            background:
                radial-gradient(circle at 18% 0%, rgba(130, 217, 255, 0.12), transparent 30%),
                radial-gradient(circle at 82% 100%, rgba(123, 44, 255, 0.18), transparent 34%),
                linear-gradient(135deg, #25313c 0%, #18232d 55%, #111a23 100%);
            color: white;
            padding: 38px 48px;
            text-align: center;
            font-size: 14px;
            font-weight: 800;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: inset 0 10px 26px rgba(0, 0, 0, 0.20);
        }

        .footer::before {
            content: "";
            position: absolute;
            left: 50%;
            top: 0;
            width: min(760px, 92%);
            height: 1px;
            transform: translateX(-50%);
            background: linear-gradient(90deg, transparent, rgba(130, 217, 255, 0.85), rgba(123, 44, 255, 0.75), transparent);
        }

        .footer p {
            position: relative;
            z-index: 2;
            max-width: 760px;
            margin: 0 auto;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.88);
        }

        @media (max-width: 1100px) {
            .navbar {
                width: 90%;
                margin-top: 24px;
            }
        }

        @media (max-width: 900px) {
            .navbar {
                width: 90%;
                top: 16px;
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

            .role-bg-layer img {
                content: url("{{ asset('images/hero-bg-mobile.webp') }}");
            }
        }

        @media (max-width: 620px) {
            .navbar {
                width: 92%;
                margin-top: 14px;
                padding: 14px 18px;
                border-radius: 24px;
            }

            .mobile-menu {
                top: 82px;
                right: 4%;
                width: min(300px, 92vw);
            }

            .role-page {
                min-height: calc(100vh - 108px);
                padding: 42px 14px 44px;
            }

            .role-card {
                border-radius: 28px;
            }

            .footer {
                padding: 32px 20px;
                font-size: 12px;
            }
        }

        @media (max-width: 380px) {
            .role-option {
                grid-template-columns: 58px 1fr 34px;
                gap: 9px;
                padding: 12px;
            }

            .role-avatar {
                width: 52px;
                height: 52px;
                border-radius: 18px;
                font-size: 20px;
            }

            .role-copy h3 {
                font-size: 16px;
            }

            .arrow {
                width: 30px;
                height: 30px;
            }
        }
    </style>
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
            <a href="{{ route('anak.index') }}" class="btn-mobile-daftar" onclick="closeMenu()">Pilih Anak</a>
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
                            <div class="role-avatar">OT</div>
                            <div class="role-copy">
                                <h3>Orang Tua</h3>
                                <p>Pantau progres dan kelola aktivitas anak.</p>
                            </div>
                            <div class="arrow">&rsaquo;</div>
                        </a>

                        <a href="{{ route('anak.index') }}" class="role-option child">
                            <div class="role-avatar">AN</div>
                            <div class="role-copy">
                                <h3>Anak</h3>
                                <p>Mulai bermain dan latihan fokus.</p>
                            </div>
                            <div class="arrow">&rsaquo;</div>
                        </a>
                    </div>

                    <div class="helper">
                        <div class="helper-mark">i</div>
                        <p>FocusPlay membantu anak belajar fokus dengan cara yang menyenangkan.</p>
                    </div>
                </section>
            </div>
        </section>

        <footer class="footer">
            <p>&copy; {{ date('Y') }} FocusPlay - Media latihan atensi dan motorik halus anak.</p>
        </footer>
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
</body>

</html>
