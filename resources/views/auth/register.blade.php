<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
            --danger: #d96b6b;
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
            background: #9ee7ff;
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

        .auth-page {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            padding: 132px 24px 0;
        }

        .auth-bg {
            position: fixed;
            inset: 0;
            z-index: -3;
            background-color: #9ee7ff;
            background-image: url("{{ asset('images/hero-bg-desktop.webp') }}");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center top;
        }

        .auth-bg::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(to bottom,
                    rgba(158, 231, 255, 0.06) 0%,
                    rgba(255, 247, 232, 0.32) 46%,
                    rgba(247, 214, 168, 0.72) 100%);
            z-index: 1;
        }

        .floating-cloud {
            position: fixed;
            z-index: -2;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.48);
            filter: blur(1px);
            animation: floatCloud 7s ease-in-out infinite;
        }

        .cloud-1 {
            width: 180px;
            height: 58px;
            left: 8%;
            top: 22%;
        }

        .cloud-2 {
            width: 230px;
            height: 72px;
            right: 7%;
            top: 30%;
            animation-delay: 1.4s;
        }

        @keyframes floatCloud {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        /* NAVBAR - DISAMAKAN DENGAN LANDING PAGE */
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
            font-family: 'Nunito', sans-serif;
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
        }

        .btn-outline:hover {
            background: var(--accent-blue);
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(33, 87, 216, 0.25);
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
            width: min(280px, 90vw);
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

        .mobile-menu a {
            display: block;
            padding: 14px 16px;
            border-radius: 18px;
            font-weight: 900;
            color: var(--dark);
            font-family: 'Nunito', sans-serif;
            transition: 0.2s ease;
        }

        .mobile-menu a:hover {
            background: #edf6ff;
            color: var(--accent-blue);
        }

        .mobile-menu .mobile-daftar {
            margin-top: 8px;
            background: linear-gradient(135deg, var(--yellow), var(--peach));
            text-align: center;
            color: var(--dark);
        }

        /* AUTH CARD */
        .auth-container {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto 72px;
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            border-radius: 42px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.82);
            border: 2px solid rgba(255, 255, 255, 0.76);
            box-shadow:
                14px 16px 0 rgba(121, 80, 42, 0.16),
                0 26px 60px rgba(37, 49, 60, 0.18);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            position: relative;
            z-index: 3;
        }

        .auth-hero {
            min-height: 650px;
            padding: 48px;
            color: white;
            background:
                radial-gradient(circle at 18% 0%, rgba(255, 221, 0, 0.32), transparent 32%),
                radial-gradient(circle at 85% 20%, rgba(255, 150, 88, 0.35), transparent 34%),
                linear-gradient(145deg, rgba(75, 127, 82, 0.98) 0%, rgba(49, 95, 57, 0.96) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .auth-hero::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            right: -80px;
            top: -70px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
        }

        .auth-hero::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            left: -80px;
            bottom: -60px;
            border-radius: 50%;
            background: rgba(255, 221, 0, 0.14);
        }

        .hero-content,
        .hero-note {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            padding: 9px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1.5px solid rgba(255, 255, 255, 0.22);
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 28px;
        }

        .auth-hero h1 {
            font-size: clamp(36px, 5vw, 56px);
            line-height: 1.08;
            font-weight: 700;
            font-family: 'Baloo 2', cursive;
            letter-spacing: -1px;
            margin-bottom: 18px;
        }

        .auth-hero h1 span {
            color: var(--yellow);
            font-weight: 900;
        }

        .auth-hero p {
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.8;
            max-width: 390px;
            font-weight: 800;
        }

        .hero-note {
            margin-top: 32px;
            background: rgba(255, 255, 255, 0.14);
            border: 1.5px solid rgba(255, 255, 255, 0.18);
            padding: 18px;
            border-radius: 24px;
            line-height: 1.7;
            font-size: 14px;
            font-weight: 800;
        }

        .auth-card {
            padding: 48px;
            background:
                radial-gradient(circle at 100% 0%, rgba(255, 221, 0, 0.18), transparent 30%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.94), rgba(255, 248, 240, 0.94));
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-badge {
            width: max-content;
            padding: 9px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--accent-blue);
            border: 2px solid rgba(33, 87, 216, 0.14);
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 16px;
            box-shadow: 0 8px 22px rgba(37, 49, 60, 0.08);
        }

        .auth-card h2 {
            font-size: 40px;
            line-height: 1.1;
            font-family: 'Baloo 2', cursive;
            font-weight: 900;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .subtitle {
            color: #5f6d78;
            line-height: 1.75;
            font-weight: 800;
            margin-bottom: 24px;
        }

        .btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 15px 20px;
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.25s ease;
            font-family: 'Nunito', sans-serif;
        }

        .btn-google {
            background: white;
            color: var(--dark);
            border: 2px solid rgba(37, 49, 60, 0.10);
            box-shadow: 0 7px 0 rgba(37, 49, 60, 0.08);
            margin-bottom: 18px;
        }

        .btn-google:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 0 rgba(37, 49, 60, 0.08), 0 18px 26px rgba(37, 49, 60, 0.10);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-green) 0%, #315f39 100%);
            color: white;
            box-shadow: 0 8px 0 rgba(47, 92, 52, 0.28), 0 12px 30px rgba(63, 70, 65, 0.14);
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            background: linear-gradient(135deg, #5d9263 0%, #315f39 100%);
            box-shadow: 0 12px 0 rgba(47, 92, 52, 0.25), 0 18px 36px rgba(63, 70, 65, 0.18);
        }

        .btn:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #74808a;
            font-size: 13px;
            font-weight: 900;
            margin: 20px 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: rgba(37, 49, 60, 0.13);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 900;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .form-group input {
            width: 100%;
            padding: 15px 18px;
            border-radius: 18px;
            border: 2px solid rgba(37, 49, 60, 0.10);
            background: white;
            outline: none;
            font-size: 15px;
            color: var(--dark);
            transition: 0.25s ease;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
        }

        .form-group input::placeholder {
            color: #9aa4ad;
            font-weight: 700;
        }

        .form-group input:focus {
            border-color: rgba(33, 87, 216, 0.42);
            box-shadow: 0 0 0 4px rgba(33, 87, 216, 0.10);
        }

        .password-field {
            position: relative;
        }

        .password-field input {
            padding-right: 58px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: none;
            background: #edf6ff;
            color: var(--accent-blue);
            width: 38px;
            height: 38px;
            border-radius: 14px;
            cursor: pointer;
            font-size: 15px;
            display: grid;
            place-items: center;
            transition: 0.2s ease;
        }

        .toggle-password:hover {
            background: var(--accent-blue);
            color: white;
        }

        .password-note {
            color: #697681;
            font-size: 12px;
            line-height: 1.55;
            margin-top: -4px;
            margin-bottom: 16px;
            font-weight: 800;
        }

        .login-text {
            text-align: center;
            margin-top: 24px;
            color: #697681;
            font-size: 14px;
            font-weight: 800;
        }

        .login-text a {
            color: var(--accent-blue);
            font-weight: 900;
        }

        .login-text a:hover {
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .toast {
            position: fixed;
            top: 112px;
            right: 24px;
            max-width: 370px;
            padding: 16px 18px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 16px 40px rgba(37, 49, 60, .18);
            display: flex;
            gap: 12px;
            align-items: flex-start;
            transform: translateX(120%);
            opacity: 0;
            transition: .35s ease;
            z-index: 10000;
            border-left: 7px solid var(--accent-blue);
        }

        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }

        .toast.success {
            border-left-color: var(--success);
        }

        .toast.error {
            border-left-color: var(--danger);
        }

        .toast-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #edf6ff;
            font-weight: 900;
            flex-shrink: 0;
            color: var(--accent-blue);
        }

        .toast.error .toast-icon {
            background: #f5cccc;
            color: #9b3535;
        }

        .toast.success .toast-icon {
            background: #d8efd9;
            color: #2f7b3a;
        }

        .toast-title {
            font-weight: 900;
            margin-bottom: 4px;
        }

        .toast-message {
            color: #697681;
            font-size: 14px;
            line-height: 1.5;
            font-weight: 700;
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

            .auth-container {
                max-width: 980px;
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

            .auth-page {
                padding-top: 112px;
            }

            .auth-bg {
                background-image: url("{{ asset('images/hero-bg-mobile.webp') }}");
                background-size: cover;
                background-position: center top;
            }

            .auth-container {
                grid-template-columns: 1fr;
                max-width: 680px;
                border-radius: 34px;
            }

            .auth-hero {
                min-height: auto;
                padding: 38px 34px;
            }

            .auth-hero h1 {
                font-size: 42px;
            }

            .hero-note {
                margin-top: 28px;
            }

            .auth-card {
                padding: 40px 34px;
            }
        }

        @media (max-width: 620px) {
            .auth-page {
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

            .auth-bg {
                background-size: auto 100%;
                background-position: center top;
            }

            .auth-container {
                border-radius: 28px;
                box-shadow:
                    7px 8px 0 rgba(121, 80, 42, 0.13),
                    0 18px 36px rgba(37, 49, 60, 0.16);
            }

            .auth-hero {
                padding: 32px 24px;
            }

            .auth-hero h1 {
                font-size: 34px;
            }

            .auth-hero p {
                font-size: 14px;
                line-height: 1.7;
            }

            .hero-note {
                font-size: 13px;
            }

            .auth-card {
                padding: 34px 22px;
            }

            .auth-card h2 {
                font-size: 32px;
            }

            .subtitle {
                font-size: 14px;
            }

            .footer {
                margin: 0 -14px;
                padding: 32px 20px;
                font-size: 12px;
            }

            .toast {
                top: 94px;
                left: 16px;
                right: 16px;
                max-width: none;
            }
        }

        @media (max-width: 430px) {
            .brand span {
                font-size: 15px;
            }

            .auth-bg {
                background-size: auto 92%;
                background-position: center top;
            }

            .auth-hero {
                padding: 28px 20px;
            }

            .auth-hero h1 {
                font-size: 31px;
            }

            .auth-card {
                padding: 30px 18px;
            }

            .form-group input {
                padding: 14px 16px;
                font-size: 14px;
            }

            .btn {
                padding: 14px 18px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-bg"></div>
    <div class="floating-cloud cloud-1"></div>
    <div class="floating-cloud cloud-2"></div>

    <div class="toast" id="toast">
        <div class="toast-icon" id="toastIcon">!</div>
        <div>
            <div class="toast-title" id="toastTitle">Pesan</div>
            <div class="toast-message" id="toastMessage">Isi pesan</div>
        </div>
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
            <a href="{{ route('login') }}">Login</a>
            <a class="btn-outline" href="{{ route('register') }}">Daftar</a>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('home') }}#home">Home</a>
        <a href="{{ route('home') }}#fitur">Fitur</a>
        <a href="{{ route('home') }}#faq">FAQ</a>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}" class="mobile-daftar">Daftar</a>
    </div>

    <main class="auth-page">
        <div class="auth-container">
            <section class="auth-hero">
                <div class="hero-content">
                    <span class="hero-badge">Media Latihan Atensi dan Motorik Halus</span>

                    <h1>Buat akun untuk mulai <span>mendampingi anak</span>.</h1>

                    <p>
                        Daftarkan akun pendamping, tambahkan profil anak, lalu mulai sesi permainan
                        adaptif yang ringan, menyenangkan, dan nyaman digunakan.
                    </p>
                </div>

                <div class="hero-note">
                    Setelah daftar, kamu bisa masuk ke dashboard untuk mengelola profil anak dan melihat riwayat sesi bermain.
                </div>
            </section>

            <section class="auth-card">
                <span class="form-badge">Akun Baru</span>

                <h2>Daftar Akun</h2>

                <p class="subtitle">
                    Buat akun menggunakan Google atau email aktif agar hasil latihan anak dapat tersimpan.
                </p>

                <button id="googleRegister" class="btn btn-google">
                    Daftar dengan Google
                </button>

                <div class="divider">atau daftar dengan email</div>

                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" placeholder="Masukkan nama lengkap">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" placeholder="Masukkan email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-field">
                        <input type="password" id="password" placeholder="Minimal 6 karakter">
                        <button type="button" class="toggle-password" data-target="password" aria-label="Lihat password">👁</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="password-field">
                        <input type="password" id="password_confirmation" placeholder="Masukkan ulang password">
                        <button type="button" class="toggle-password" data-target="password_confirmation" aria-label="Lihat konfirmasi password">👁</button>
                    </div>
                </div>

                <p class="password-note">
                    Gunakan password minimal 6 karakter dan pastikan konfirmasi password sama.
                </p>

                <button id="emailRegister" class="btn btn-primary">
                    Daftar
                </button>

                <p class="login-text">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Login di sini</a>
                </p>
            </section>
        </div>
    </main>

    <footer class="footer">
        <p>© {{ date('Y') }} FocusPlay — Media latihan atensi dan motorik halus anak.</p>
    </footer>

    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
        import {
            getAuth,
            GoogleAuthProvider,
            signInWithPopup,
            createUserWithEmailAndPassword,
            updateProfile
        } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";

        const firebaseConfig = {
            apiKey: "AIzaSyCq_090cRj2jM2e8lTSY-yhh28BkCzfCCQ",
            authDomain: "focusplay-20eb1.firebaseapp.com",
            projectId: "focusplay-20eb1",
            storageBucket: "focusplay-20eb1.firebasestorage.app",
            messagingSenderId: "931044958006",
            appId: "1:931044958006:web:863a84a4319634a2b65d97"
        };

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const provider = new GoogleAuthProvider();

        const googleBtn = document.getElementById('googleRegister');
        const emailBtn = document.getElementById('emailRegister');
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        if (hamburger && mobileMenu) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('open');
                mobileMenu.classList.toggle('open');
            });

            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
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

        function showToast(type, title, message) {
            const toast = document.getElementById('toast');
            const toastIcon = document.getElementById('toastIcon');
            const toastTitle = document.getElementById('toastTitle');
            const toastMessage = document.getElementById('toastMessage');

            toast.className = `toast ${type} show`;
            toastIcon.innerText = type === 'success' ? '✓' : '!';
            toastTitle.innerText = title;
            toastMessage.innerText = message;

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3500);
        }

        function setLoading(button, isLoading, defaultText) {
            button.disabled = isLoading;
            button.innerText = isLoading ? 'Memproses...' : defaultText;
        }

        function firebaseErrorMessage(errorCode) {
            const messages = {
                'auth/email-already-in-use': 'Email ini sudah terdaftar. Silakan login.',
                'auth/invalid-email': 'Format email tidak valid.',
                'auth/weak-password': 'Password terlalu lemah. Gunakan minimal 6 karakter.',
                'auth/popup-closed-by-user': 'Pendaftaran Google dibatalkan.',
                'auth/network-request-failed': 'Koneksi internet bermasalah.',
                'auth/too-many-requests': 'Terlalu banyak percobaan. Coba lagi nanti.'
            };

            return messages[errorCode] || 'Terjadi kesalahan saat daftar. Coba lagi.';
        }

        async function sendTokenToLaravel(user, name = null) {
            const idToken = await user.getIdToken();

            const response = await fetch("{{ route('firebase.login') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    idToken: idToken,
                    name: name || user.displayName || null
                })
            });

            const data = await response.json();

            if (data.success) {
                showToast('success', 'Pendaftaran berhasil', 'Akun berhasil dibuat. Kamu akan diarahkan ke dashboard.');

                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            } else {
                showToast('error', 'Pendaftaran gagal', data.message || 'Akun belum bisa diproses.');
            }
        }

        googleBtn.addEventListener('click', async function() {
            try {
                setLoading(googleBtn, true, 'Daftar dengan Google');

                const result = await signInWithPopup(auth, provider);
                await sendTokenToLaravel(result.user);
            } catch (error) {
                showToast('error', 'Daftar Google gagal', firebaseErrorMessage(error.code));
            } finally {
                setLoading(googleBtn, false, 'Daftar dengan Google');
            }
        });

        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const input = document.getElementById(this.dataset.target);
                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';
                this.innerText = isPassword ? '🙈' : '👁';
                this.setAttribute('aria-label', isPassword ? 'Tutup password' : 'Lihat password');
            });
        });

        emailBtn.addEventListener('click', async function() {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();
            const passwordConfirmation = document.getElementById('password_confirmation').value.trim();

            if (!name || !email || !password || !passwordConfirmation) {
                showToast('error', 'Data belum lengkap', 'Nama, email, password, dan konfirmasi password wajib diisi.');
                return;
            }

            if (password.length < 6) {
                showToast('error', 'Password terlalu pendek', 'Gunakan password minimal 6 karakter.');
                return;
            }

            if (password !== passwordConfirmation) {
                showToast('error', 'Password tidak sama', 'Password dan konfirmasi password harus sama.');
                return;
            }

            try {
                setLoading(emailBtn, true, 'Daftar');

                const result = await createUserWithEmailAndPassword(auth, email, password);

                await updateProfile(result.user, {
                    displayName: name
                });

                await result.user.reload();
                await sendTokenToLaravel(result.user, name);
            } catch (error) {
                showToast('error', 'Pendaftaran gagal', firebaseErrorMessage(error.code));
            } finally {
                setLoading(emailBtn, false, 'Daftar');
            }
        });
    </script>
</body>

</html>
