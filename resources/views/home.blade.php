<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocusPlay</title>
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
            --accent-purple: #7b2cff;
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
            font-family: 'Nunito', 'Segoe UI', Arial, sans-serif;
            background: #4b260f;
            color: var(--text);
            overflow-x: hidden;
        }

        img {
            max-width: 100%;
            display: block;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .page {
            width: 100%;
            min-height: 100vh;
            background: #4b260f;
            overflow-x: clip;
            position: relative;
            display: flow-root;
        }

        /* HERO BACKGROUND */
        .hero-bg-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: clamp(720px, 100vh, 920px);
            min-height: 720px;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background: #9ee7ff;
        }

        .hero-bg-layer img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
        }

        /* NAVBAR */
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

        /* BUTTONS */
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

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-green) 0%, #315f39 100%);
            color: white;
            padding: 16px 46px;
            border-radius: 999px;
            font-weight: 900;
            font-family: 'Nunito', sans-serif;
            box-shadow: 0 8px 0 rgba(47, 92, 52, 0.28), 0 12px 30px rgba(63, 70, 65, 0.18);
            display: inline-block;
            letter-spacing: 0.3px;
            transition: 0.25s ease;
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 0 rgba(47, 92, 52, 0.25), 0 18px 36px rgba(63, 70, 65, 0.2);
            background: linear-gradient(135deg, #5d9263 0%, #315f39 100%);
        }

        .btn-primary:active {
            transform: translateY(2px);
            box-shadow: 0 3px 0 rgba(47, 92, 52, 0.3);
        }

        /* HAMBURGER */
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

        .mobile-menu a {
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
        }

        .mobile-menu a:hover {
            color: var(--accent-blue);
            background: rgba(33, 87, 216, 0.08);
            transform: translateX(4px);
        }

        .mobile-menu a.btn-mobile-daftar {
            justify-content: center;
            margin-top: 10px;
            background: linear-gradient(135deg, var(--yellow) 0%, var(--peach) 100%);
            color: #fff;
            box-shadow: 0 8px 18px rgba(255, 150, 88, 0.20);
        }

        .mobile-menu a.btn-mobile-daftar:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, var(--yellow) 0%, var(--peach) 100%);
            color: var(--dark);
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

        /* HERO */
        .hero {
            min-height: calc(100vh - 110px);
            padding: 125px 40px 130px;
            position: relative;
            text-align: center;
            overflow: hidden;
            z-index: 2;
            background: transparent;
        }

        .hero .badge,
        .hero h1,
        .hero p,
        .hero-actions {
            position: relative;
            z-index: 5;
        }

        .badge {
            display: inline-block;
            padding: 9px 22px;
            border: 2px solid rgba(33, 87, 216, 0.15);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.78);
            font-size: 13px;
            margin-bottom: 24px;
            font-weight: 900;
            font-family: 'Nunito', sans-serif;
            letter-spacing: 0.3px;
            color: var(--accent-blue);
            box-shadow: 0 8px 22px rgba(37, 49, 60, 0.08);
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 66px);
            line-height: 1.1;
            font-weight: 700;
            max-width: 820px;
            margin: 0 auto 18px;
            letter-spacing: -1.5px;
            font-family: 'Baloo 2', cursive;
            color: var(--dark);
            text-shadow: 0 2px 12px rgba(255, 255, 255, 0.55);
        }

        .hero h1 span {
            font-weight: 900;
            color: var(--accent-blue);
        }

        .hero p {
            max-width: 650px;
            margin: 0 auto;
            color: #334b5b;
            font-size: 17px;
            line-height: 1.8;
            font-weight: 900;
            text-shadow: 0 2px 12px rgba(255, 255, 255, 0.55);
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 36px;
            flex-wrap: wrap;
        }

        /* DIVIDER HERO KE SUPPORT */
        .hero-support-divider {
            position: relative;
            z-index: 6;
            height: 82px;
            margin-top: -82px;
            overflow: hidden;
            background: transparent;
        }

        .hero-support-divider::after {
            content: "";
            position: absolute;
            left: -5%;
            right: -5%;
            bottom: 0;
            height: 52px;
            border-radius: 45px 45px 0 0;
            background:
                linear-gradient(rgba(255, 255, 255, 0.12), rgba(111, 66, 29, 0.08)),
                repeating-linear-gradient(90deg,
                    #c97933 0px,
                    #c97933 95px,
                    #b8692b 95px,
                    #b8692b 100px,
                    #d98b43 100px,
                    #d98b43 190px);
            box-shadow:
                0 -8px 20px rgba(38, 84, 54, 0.14),
                inset 0 5px 0 rgba(255, 255, 255, 0.18),
                inset 0 -8px 0 rgba(111, 66, 29, 0.16);
        }

        .hero-support-divider::before {
            content: "";
            position: absolute;
            left: -4%;
            right: -4%;
            bottom: 38px;
            height: 46px;
            background:
                radial-gradient(circle at 6% 100%, #1f9b55 0 38px, transparent 39px),
                radial-gradient(circle at 16% 100%, #54c65d 0 34px, transparent 35px),
                radial-gradient(circle at 28% 100%, #2fad57 0 42px, transparent 43px),
                radial-gradient(circle at 42% 100%, #70d85e 0 32px, transparent 33px),
                radial-gradient(circle at 55% 100%, #1f9b55 0 40px, transparent 41px),
                radial-gradient(circle at 70% 100%, #54c65d 0 35px, transparent 36px),
                radial-gradient(circle at 84% 100%, #2fad57 0 42px, transparent 43px),
                radial-gradient(circle at 96% 100%, #70d85e 0 36px, transparent 37px);
        }

        /* SUPPORT / GAMES */
        .support {
            position: relative;
            text-align: center;
            padding: 120px 48px 115px;
            z-index: 5;
            overflow: hidden;
            background-color: #f7d6a8;
            background-image: url("{{ asset('images/support-room-bg.webp') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .support::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom,
                    rgba(255, 248, 232, 0.10) 0%,
                    rgba(255, 248, 232, 0.04) 45%,
                    rgba(255, 236, 195, 0.18) 100%);
            z-index: 0;
            pointer-events: none;
        }

        .support>* {
            position: relative;
            z-index: 2;
        }

        .support .badge {
            background: rgba(255, 255, 255, 0.86);
            color: #c97b2a;
            border: 2px solid rgba(201, 123, 42, 0.18);
            box-shadow: 0 8px 22px rgba(113, 73, 38, 0.10);
        }

        .support h2 {
            font-size: clamp(28px, 4vw, 46px);
            line-height: 1.2;
            font-weight: 700;
            margin-bottom: 12px;
            font-family: 'Baloo 2', cursive;
            letter-spacing: -0.5px;
            color: #7a4c22;
            text-shadow: 0 2px 10px rgba(255, 255, 255, 0.55);
        }

        .support h2 span {
            font-weight: 900;
            color: #ff8a3d;
        }

        .support>p {
            color: #7b5b42;
            max-width: 650px;
            margin: 0 auto 50px;
            line-height: 1.8;
            font-weight: 800;
            text-shadow: 0 2px 10px rgba(255, 255, 255, 0.35);
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
            max-width: 980px;
            margin: 0 auto;
        }

        .game-cards {
            grid-template-columns: repeat(5, 1fr);
            max-width: 1180px;
            gap: 20px;
            padding-bottom: 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.94);
            border-radius: 32px;
            padding: 16px 16px 22px;
            text-align: left;
            border: 2px solid rgba(255, 255, 255, 0.85);
            transition: 0.25s ease;
            backdrop-filter: blur(6px);
            box-shadow: 0 12px 28px rgba(121, 80, 42, 0.12);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 30px rgba(121, 80, 42, 0.18);
        }

        .card:nth-child(1) {
            background: linear-gradient(180deg, #fff8f2 0%, #ffe8e1 100%);
            box-shadow: 8px 10px 0 rgba(255, 99, 88, 0.20);
        }

        .card:nth-child(2) {
            background: linear-gradient(180deg, #f8fff3 0%, #eaf9df 100%);
            box-shadow: 8px 10px 0 rgba(96, 182, 89, 0.20);
        }

        .card:nth-child(3) {
            background: linear-gradient(180deg, #fffaf0 0%, #ffeec9 100%);
            box-shadow: 8px 10px 0 rgba(255, 187, 62, 0.22);
        }

        .card:nth-child(4) {
            background: linear-gradient(180deg, #f3fbff 0%, #dff3ff 100%);
            box-shadow: 8px 10px 0 rgba(66, 169, 232, 0.20);
        }

        .card:nth-child(5) {
            background: linear-gradient(180deg, #fff6fd 0%, #ffe0f1 100%);
            box-shadow: 8px 10px 0 rgba(237, 110, 182, 0.22);
        }

        .game-card {
            padding: 14px 14px 20px;
        }

        .card img {
            width: 100%;
            aspect-ratio: 4 / 3;
            height: auto;
            min-height: 0;
            object-fit: cover;
            object-position: center;
            border-radius: 24px;
            margin-bottom: 18px;
        }

        .game-card img {
            aspect-ratio: 1 / 1;
            height: auto;
            background: rgba(255, 255, 255, 0.75);
            border: 2px solid rgba(255, 255, 255, 0.8);
        }

        .card h3,
        .game-card h3 {
            font-size: 20px;
            margin-bottom: 8px;
            font-family: 'Baloo 2', cursive;
            font-weight: 900;
            color: #7a4c22;
        }

        .game-card h3 {
            font-size: 18px;
        }

        .card p,
        .game-card p {
            color: #7b5b42;
            font-size: 14px;
            line-height: 1.65;
            font-weight: 700;
        }

        .game-card p {
            font-size: 13px;
            min-height: 100px;
        }

        .card a {
            display: block;
            margin-top: 18px;
            background: linear-gradient(135deg, #ff9b4a 0%, #ff7446 100%);
            color: white;
            text-align: center;
            padding: 12px;
            border-radius: 999px;
            font-weight: 900;
            font-family: 'Nunito', sans-serif;
            transition: 0.25s ease;
            box-shadow: 0 8px 18px rgba(255, 132, 73, 0.22);
        }

        .card a:hover {
            background: linear-gradient(135deg, #ff7f50 0%, #ff5f75 100%);
            transform: translateY(-3px);
        }

        /* DIVIDER SUPPORT KE FEATURES */
        .support-feature-divider {
            position: relative;
            z-index: 8;
            height: 72px;
            margin-top: -1px;
            margin-bottom: -1px;
            overflow: hidden;
            background: #5b2f14;
            pointer-events: none;
        }

        .support-feature-divider::before {
            content: "";
            position: absolute;
            left: -8%;
            right: -8%;
            top: 0;
            height: 72px;
            border-radius: 0 0 38px 38px;
            background:
                linear-gradient(to bottom,
                    rgba(255, 214, 139, 0.34) 0%,
                    rgba(200, 116, 48, 0.10) 42%,
                    rgba(81, 41, 17, 0.28) 100%),
                repeating-linear-gradient(90deg,
                    #c97933 0px,
                    #c97933 92px,
                    #d88a43 92px,
                    #d88a43 184px,
                    #b8652a 184px,
                    #b8652a 190px);
            box-shadow:
                inset 0 6px 0 rgba(255, 221, 155, 0.25),
                inset 0 -9px 0 rgba(82, 41, 18, 0.28),
                0 8px 16px rgba(34, 17, 7, 0.24);
        }

        .support-feature-divider::after {
            content: "";
            position: absolute;
            left: -8%;
            right: -8%;
            bottom: 0;
            height: 8px;
            background: #4b260f;
        }

/* FEATURES */
        .features {
            position: relative;
            z-index: 5;
            margin-top: -1px;
            text-align: center;
            padding: 120px 48px 105px;
            overflow: hidden;

            background-color: #4b260f;
            background-image: url("{{ asset('images/feature-underground-bg.webp') }}");
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
        }

        .features::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 50% 20%, rgba(255, 177, 71, 0.24), transparent 36%),
                linear-gradient(to bottom,
                    rgba(35, 16, 6, 0.30) 0%,
                    rgba(82, 43, 18, 0.16) 45%,
                    rgba(28, 13, 6, 0.44) 100%);
            z-index: 0;
            pointer-events: none;
        }

        .features>* {
            position: relative;
            z-index: 2;
        }

        .features h2 {
            font-size: clamp(28px, 4vw, 46px);
            font-weight: 700;
            margin-bottom: 14px;
            font-family: 'Baloo 2', cursive;
            letter-spacing: -0.5px;
            color: #fff6ea;
            text-shadow: 0 3px 12px rgba(0, 0, 0, 0.22);
        }

        .features h2 span {
            font-weight: 900;
            color: #ffd24d;
        }

        .features>p {
            color: rgba(255, 245, 235, 0.92);
            max-width: 680px;
            margin: 0 auto 52px;
            line-height: 1.8;
            font-weight: 700;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .feature-item {
            padding: 36px 26px 32px;
            border-radius: 32px;
            text-align: left;
            position: relative;
            overflow: hidden;
            transition: 0.3s ease;
            border: 2px solid rgba(255, 242, 218, 0.42);
            backdrop-filter: blur(7px);
            -webkit-backdrop-filter: blur(7px);
            box-shadow:
                0 18px 34px rgba(20, 10, 4, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.45);
        }

        .feature-item:hover {
            transform: translateY(-10px);
            box-shadow:
                0 26px 50px rgba(18, 10, 5, 0.36),
                inset 0 1px 0 rgba(255, 255, 255, 0.50);
        }

        .feature-item:nth-child(1) {
            background:
                radial-gradient(circle at 22% 0%, rgba(255, 220, 143, 0.36), transparent 34%),
                linear-gradient(145deg, rgba(128, 72, 31, 0.96) 0%, rgba(206, 135, 67, 0.94) 100%);
            box-shadow: 8px 10px 0 rgba(65, 31, 12, 0.36), 0 18px 34px rgba(20, 10, 4, 0.28);
        }

        .feature-item:nth-child(2) {
            background:
                radial-gradient(circle at 22% 0%, rgba(255, 213, 135, 0.28), transparent 34%),
                linear-gradient(145deg, rgba(94, 55, 30, 0.96) 0%, rgba(157, 101, 55, 0.94) 100%);
            box-shadow: 8px 10px 0 rgba(48, 25, 12, 0.38), 0 18px 34px rgba(20, 10, 4, 0.28);
        }

        .feature-item:nth-child(3) {
            background:
                radial-gradient(circle at 22% 0%, rgba(255, 222, 161, 0.28), transparent 34%),
                linear-gradient(145deg, rgba(146, 79, 35, 0.96) 0%, rgba(223, 143, 72, 0.94) 100%);
            box-shadow: 8px 10px 0 rgba(74, 35, 14, 0.36), 0 18px 34px rgba(20, 10, 4, 0.28);
        }

        .feature-item:nth-child(4) {
            background:
                radial-gradient(circle at 22% 0%, rgba(255, 216, 150, 0.26), transparent 34%),
                linear-gradient(145deg, rgba(111, 65, 37, 0.96) 0%, rgba(188, 121, 69, 0.94) 100%);
            box-shadow: 8px 10px 0 rgba(55, 29, 14, 0.38), 0 18px 34px rgba(20, 10, 4, 0.28);
        }

        .feature-num {
            font-size: 72px;
            font-weight: 900;
            font-family: 'Baloo 2', cursive;
            line-height: 1;
            opacity: 0.18;
            position: absolute;
            top: 12px;
            right: 18px;
            color: #fff0cf;
            pointer-events: none;
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            background: rgba(255, 245, 226, 0.96);
            color: #6a3717;
            border-radius: 18px;
            display: grid;
            place-items: center;
            margin-bottom: 20px;
            font-size: 20px;
            box-shadow:
                0 7px 18px rgba(35, 17, 7, 0.24),
                inset 0 -4px 0 rgba(106, 55, 23, 0.10);
        }

        .feature-item h3 {
            font-size: 19px;
            margin-bottom: 10px;
            font-family: 'Baloo 2', cursive;
            font-weight: 900;
            color: #fff3df;
            text-shadow: 0 2px 7px rgba(35, 16, 6, 0.28);
        }

        .feature-item p {
            color: #ffe6c3;
            font-size: 14px;
            line-height: 1.65;
            font-weight: 800;
            text-shadow: 0 1px 5px rgba(35, 16, 6, 0.18);
        }

        /* DIVIDER FEATURES KE FAQ - GARIS TANAH (TANPA ASLI) */
.features-faq-divider {
    position: relative;
    z-index: 8;
    height: 100px;
    margin-top: -1px;
    overflow: hidden;
    pointer-events: none;
    background: linear-gradient(
        to bottom, 
        #5c2d10 0%, 
        #4a230c 30%, 
        #3d1c08 60%, 
        #2a1305 100%
    );
}

.features-faq-divider::before {
    content: "";
    position: absolute;
    left: -10%;
    right: -10%;
    top: 0;
    height: 70px;
    background:
        radial-gradient(ellipse 18px 12px at 8% 25%, #7a4520 0%, transparent 100%),
        radial-gradient(ellipse 14px 10px at 15% 45%, #5d3218 0%, transparent 100%),
        radial-gradient(ellipse 22px 14px at 22% 20%, #8a5530 0%, transparent 100%),
        radial-gradient(ellipse 11px 8px at 28% 55%, #6b3d1c 0%, transparent 100%),
        radial-gradient(ellipse 16px 11px at 35% 30%, #794820 0%, transparent 100%),
        radial-gradient(ellipse 20px 13px at 42% 50%, #5a2d14 0%, transparent 100%),
        radial-gradient(ellipse 13px 9px at 50% 22%, #8c6028 0%, transparent 100%),
        radial-gradient(ellipse 17px 12px at 58% 48%, #6e421c 0%, transparent 100%),
        radial-gradient(ellipse 15px 10px at 65% 35%, #7a4a22 0%, transparent 100%),
        radial-gradient(ellipse 19px 13px at 72% 55%, #5c2e16 0%, transparent 100%),
        radial-gradient(ellipse 12px 8px at 80% 28%, #906530 0%, transparent 100%),
        radial-gradient(ellipse 18px 11px at 88% 45%, #684018 0%, transparent 100%),
        radial-gradient(ellipse 14px 9px at 95% 20%, #7a4820 0%, transparent 100%);
    filter: drop-shadow(0 4px 6px rgba(20, 10, 4, 0.4));
}

.features-faq-divider::after {
    content: "";
    position: absolute;
    left: -5%;
    right: -5%;
    bottom: -30px;
    height: 60px;
    background:
        radial-gradient(ellipse 28px 18px at 3% 10%, #4a2010 0%, transparent 100%),
        radial-gradient(ellipse 22px 14px at 12% 0%, #5c2d14 0%, transparent 100%),
        radial-gradient(ellipse 30px 20px at 20% 15%, #3d1810 0%, transparent 100%),
        radial-gradient(ellipse 25px 16px at 30% 5%, #5a2812 0%, transparent 100%),
        radial-gradient(ellipse 32px 22px at 40% 12%, #4d220e 0%, transparent 100%),
        radial-gradient(ellipse 20px 12px at 48% 0%, #6a3418 0%, transparent 100%),
        radial-gradient(ellipse 26px 18px at 58% 10%, #3f1a0c 0%, transparent 100%),
        radial-gradient(ellipse 24px 15px at 66% 0%, #5c2c16 0%, transparent 100%),
        radial-gradient(ellipse 28px 20px at 76% 8%, #48220e 0%, transparent 100%),
        radial-gradient(ellipse 22px 14px at 84% 0%, #6a3016 0%, transparent 100%),
        radial-gradient(ellipse 30px 18px at 92% 12%, #4a2010 0%, transparent 100%),
        radial-gradient(ellipse 18px 10px at 98% 0%, #5c2c14 0%, transparent 100%);
    filter: drop-shadow(0 -3px 8px rgba(15, 8, 4, 0.35));
    transform: scaleY(-1);
}

        /* FAQ */
        .faq {
            position: relative;
            overflow: hidden;
            z-index: 5;
            padding: 115px 70px 120px;
            background-color: #22104e;
            background-image: url("{{ asset('images/faq-crystal-bg.webp') }}");
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
        }

  

        .faq-header {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 52px;
            position: relative;
            z-index: 2;
        }

        .faq .badge {
            background: rgba(245, 244, 255, 0.90);
            color: #4b49ff;
            border: 2px solid rgba(120, 141, 255, 0.34);
            box-shadow: 0 10px 28px rgba(21, 15, 54, 0.28);
        }

        .faq h2 {
            font-size: clamp(30px, 4.5vw, 52px);
            line-height: 1.1;
            font-weight: 700;
            margin-bottom: 16px;
            font-family: 'Baloo 2', cursive;
            letter-spacing: -0.5px;
            color: #f8f5ff;
            text-shadow: 0 4px 16px rgba(9, 6, 24, 0.52);
        }

        .faq h2 span {
            color: #82d9ff;
            font-weight: 900;
            text-shadow: 0 0 18px rgba(93, 202, 255, 0.38);
        }

        .faq-header p {
            color: rgba(245, 244, 255, 0.92);
            font-size: 16px;
            line-height: 1.8;
            font-weight: 800;
            text-shadow: 0 2px 10px rgba(9, 6, 24, 0.42);
        }

        .faq-list {
            display: grid;
            gap: 16px;
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .faq-card {
            background:
                radial-gradient(circle at 8% 0%, rgba(255, 224, 176, 0.20), transparent 30%),
                linear-gradient(135deg, rgba(92, 52, 26, 0.96) 0%, rgba(126, 74, 38, 0.95) 55%, rgba(82, 43, 22, 0.96) 100%);
            border-radius: 26px;
            border: 2px solid rgba(130, 217, 255, 0.72);
            box-shadow:
                8px 10px 0 rgba(45, 22, 10, 0.34),
                0 18px 34px rgba(8, 6, 28, 0.24),
                inset 0 1px 0 rgba(255, 255, 255, 0.28);
            overflow: hidden;
            transition: 0.25s ease;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .faq-card:nth-child(2) {
            border-color: rgba(153, 117, 255, 0.76);
            background:
                radial-gradient(circle at 8% 0%, rgba(255, 224, 176, 0.18), transparent 30%),
                linear-gradient(135deg, rgba(82, 47, 25, 0.96) 0%, rgba(118, 70, 39, 0.95) 55%, rgba(72, 39, 22, 0.96) 100%);
        }

        .faq-card:nth-child(3) {
            border-color: rgba(100, 226, 255, 0.76);
            background:
                radial-gradient(circle at 8% 0%, rgba(255, 224, 176, 0.18), transparent 30%),
                linear-gradient(135deg, rgba(96, 55, 27, 0.96) 0%, rgba(135, 82, 42, 0.95) 55%, rgba(77, 40, 20, 0.96) 100%);
        }

        .faq-card:nth-child(4) {
            border-color: rgba(202, 120, 255, 0.76);
            background:
                radial-gradient(circle at 8% 0%, rgba(255, 224, 176, 0.18), transparent 30%),
                linear-gradient(135deg, rgba(88, 50, 26, 0.96) 0%, rgba(122, 72, 38, 0.95) 55%, rgba(69, 37, 21, 0.96) 100%);
        }

        .faq-card:nth-child(5) {
            border-color: rgba(130, 217, 255, 0.76);
        }

        .faq-card:hover {
            transform: translateY(-5px);
            box-shadow:
                10px 14px 0 rgba(35, 17, 82, 0.32),
                0 24px 44px rgba(8, 6, 28, 0.34),
                inset 0 1px 0 rgba(255, 255, 255, 0.38);
        }

        .faq-card summary {
            list-style: none;
            cursor: pointer;
            padding: 24px 26px;
            display: grid;
            grid-template-columns: 48px 1fr 38px;
            align-items: center;
            gap: 18px;
            font-weight: 900;
            color: #ffffff;
            font-family: 'Nunito', sans-serif;
        }

        .faq-card summary::-webkit-details-marker {
            display: none;
        }

        .faq-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: rgba(242, 248, 255, 0.94);
            color: #7a4c22;
            font-size: 20px;
            box-shadow:
                0 8px 18px rgba(11, 8, 40, 0.26),
                inset 0 -4px 0 rgba(82, 92, 255, 0.12);
        }

        .faq-question {
            display: block;
        }

        .faq-question small {
            display: block;
            color: #ffd8a8;
            font-size: 11px;
            font-weight: 900;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .faq-plus {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(235, 245, 255, 0.94);
            color: #7a4c22;
            font-size: 24px;
            font-weight: 900;
            transition: 0.25s ease;
            box-shadow: 0 6px 16px rgba(11, 8, 40, 0.20);
        }

        .faq-card[open] .faq-plus {
            transform: rotate(45deg);
            background: #ffd8a8;
            color: #4b260f;
        }

        .faq-answer {
            padding: 0 26px 26px 92px;
            color: rgba(244, 250, 255, 0.92);
            line-height: 1.85;
            font-size: 15px;
            font-weight: 750;
            text-shadow: 0 1px 5px rgba(11, 8, 40, 0.22);
        }

        .faq-answer strong {
            color: #ffffff;
        }

        /* RESPONSIVE DESKTOP KECIL */
        @media (max-width: 1100px) {
            .navbar {
                width: 90%;
                margin-top: 24px;
            }

            .hero {
                min-height: 720px;
                padding: 125px 32px 120px;
            }

            .hero-bg-layer {
                height: 760px;
                min-height: 760px;
            }

            .hero h1 {
                max-width: 720px;
                font-size: clamp(34px, 6vw, 54px);
            }

            .hero p {
                max-width: 620px;
            }

            .game-cards {
                grid-template-columns: repeat(3, 1fr);
                max-width: 900px;
            }
        }

        /* RESPONSIVE TABLET */
        @media (max-width: 900px) {
            .navbar {
                width: 90%;
                margin-top: 20px;
                padding: 14px 22px;
                border-radius: 32px;
                top: 14px;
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

            .mobile-menu {
                top: 88px;
                right: 5%;
                width: min(280px, 90vw);
            }

            .hero {
                min-height: 720px;
                padding: 120px 24px 120px;
            }

            .hero-bg-layer {
                height: 760px;
                min-height: 760px;
            }

            .hero h1 {
                font-size: clamp(34px, 6vw, 52px);
                max-width: 640px;
            }

            .hero p {
                font-size: 16px;
                max-width: 560px;
            }

            .hero-support-divider {
                height: 70px;
                margin-top: -70px;
            }

            .hero-support-divider::after {
                height: 46px;
            }

            .hero-support-divider::before {
                bottom: 34px;
                height: 40px;
            }

            .support {
                padding: 105px 24px 95px;
                background-image: url("{{ asset('images/support-room-bg-mobile.webp') }}");
                background-position: center top;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .game-cards {
                grid-template-columns: repeat(2, 1fr);
                max-width: 680px;
                gap: 18px;
            }

            .support-feature-divider {
                height: 64px;
            }

            .support-feature-divider::before {
                height: 56px;
                border-radius: 0 0 30px 30px;
            }

            .features {
                padding: 105px 24px 90px;
                background-image: url("{{ asset('images/feature-underground-bg-mobile.webp') }}");
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .faq-card summary {
                grid-template-columns: 44px 1fr 34px;
                padding: 20px;
            }

            .faq-icon {
                width: 44px;
                height: 44px;
            }

            .faq-answer {
                padding: 0 20px 22px 80px;
            }

            .features-faq-divider {
                height: 78px;
            }

            .faq {
                padding: 92px 24px 96px;
                background-image: url("{{ asset('images/faq-crystal-bg-mobile.webp') }}");
            }
        }


        /* FIX AREA TABLET KECIL: mencegah gambar hilang/terpotong pada rentang 621px-900px */
        @media (min-width: 621px) and (max-width: 900px) {
            .hero-bg-layer {
                height: 800px;
                min-height: 800px;
            }

        }

        /* RESPONSIVE HP */
        @media (max-width: 620px) {
            .navbar {
                width: 92%;
                margin-top: 14px;
                padding: 14px 18px;
                border-radius: 24px;
                top: 10px;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }


            .mobile-menu {
                top: 78px;
                right: 4%;
                width: min(270px, 92vw);
                border-radius: 22px;
            }

            .hero {
                min-height: 820px;
                padding: 105px 22px 120px;
            }

            .hero-bg-layer {
                height: 900px;
                min-height: 900px;
            }

            .hero h1 {
                font-size: clamp(32px, 10vw, 44px);
                max-width: 360px;
                margin-bottom: 18px;
            }

            .hero p {
                font-size: 15px;
                line-height: 1.75;
                max-width: 340px;
            }

            .hero-actions {
                flex-direction: column;
                align-items: center;
                margin-top: 32px;
            }

            .btn-primary {
                width: 100%;
                max-width: 260px;
                text-align: center;
            }

            .hero-support-divider {
                height: 62px;
                margin-top: -62px;
            }

            .hero-support-divider::after {
                height: 40px;
                border-radius: 32px 32px 0 0;
            }

            .hero-support-divider::before {
                bottom: 30px;
                height: 34px;
            }

            .support {
                padding: 92px 14px 85px;
                background-image: url("{{ asset('images/support-room-bg-mobile.webp') }}");
                background-position: center top;
            }

            .support h2,
            .features h2,
            .faq h2 {
                font-size: 30px;
                max-width: 340px;
                margin-left: auto;
                margin-right: auto;
            }

            .support>p,
            .features>p,
            .faq-header p {
                font-size: 14px;
                line-height: 1.75;
                max-width: 340px;
                margin-left: auto;
                margin-right: auto;
            }

            .support>p,
            .features>p {
                margin-bottom: 34px;
            }

            .game-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                max-width: 390px;
                gap: 14px;
                padding-bottom: 12px;
            }

            .game-card {
                border-radius: 22px;
                padding: 10px 10px 14px;
            }

            .game-card img {
                aspect-ratio: 1 / 1;
                height: auto;
                border-radius: 18px;
                margin-bottom: 12px;
            }

            .game-card h3 {
                font-size: 15px;
                line-height: 1.1;
                margin-bottom: 6px;
            }

            .game-card p {
                font-size: 11px;
                line-height: 1.45;
                min-height: auto;
            }

            .card {
                box-shadow: 5px 6px 0 rgba(121, 80, 42, 0.16);
            }

            .features {
                padding: 108px 14px 82px;
                background-image: url("{{ asset('images/feature-underground-bg-mobile.webp') }}");
                background-position: center 28px;
            }

            .feature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
                max-width: 390px;
            }

            .feature-item {
                padding: 20px 14px 18px;
                border-radius: 24px;
            }

            .feature-icon {
                width: 42px;
                height: 42px;
                border-radius: 14px;
                margin-bottom: 14px;
                font-size: 17px;
            }

            .feature-item h3 {
                font-size: 15px;
                line-height: 1.15;
            }

            .feature-item p {
                font-size: 11.5px;
                line-height: 1.45;
            }

            .feature-num {
                font-size: 48px;
                top: 9px;
                right: 12px;
            }

            .support-feature-divider {
                height: 62px;
            }

            .support-feature-divider::before {
                height: 54px;
                border-radius: 0 0 26px 26px;
            }

            .faq-answer {
                padding: 0 18px 22px 74px;
                font-size: 13px;
                line-height: 1.7;
            }

            .features-faq-divider {
                height: 66px;
            }

            .features-faq-divider::after {
                height: 42px;
                bottom: -14px;
            }

            .faq {
                padding: 82px 14px 88px;
                background-image: url("{{ asset('images/faq-crystal-bg-mobile.webp') }}");
            }

            .faq-list {
                max-width: 390px;
                gap: 14px;
            }

            .faq-card {
                border-radius: 22px;
                box-shadow:
                    5px 7px 0 rgba(35, 17, 82, 0.32),
                    0 14px 26px rgba(8, 6, 28, 0.26);
            }

            .faq-card summary {
                grid-template-columns: 42px 1fr 32px;
                gap: 12px;
                padding: 18px 16px;
                font-size: 13px;
                line-height: 1.35;
            }

            .faq-icon {
                width: 42px;
                height: 42px;
                border-radius: 14px;
                font-size: 17px;
            }

            .faq-plus {
                width: 32px;
                height: 32px;
                font-size: 21px;
            }

            .faq-question small {
                font-size: 9px;
            }
        }

        /* HP KECIL */
        @media (max-width: 430px) {
            .hero {
                min-height: 800px;
                padding: 95px 18px 110px;
            }

            .hero-bg-layer {
                height: 860px;
                min-height: 860px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero p {
                font-size: 14px;
                max-width: 320px;
            }

            .badge {
                font-size: 12px;
                padding: 8px 16px;
            }

            .brand span {
                font-size: 15px;
            }

            .support {
                padding: 85px 12px 80px;
            }

            .game-cards {
                max-width: 360px;
                gap: 12px;
            }

            .game-card img {
                height: auto;
            }

            .game-card h3 {
                font-size: 14px;
            }

            .game-card p {
                font-size: 10.5px;
            }

            .features {
                padding: 104px 12px 76px;
                background-position: center 26px;
            }

            .feature-grid {
                max-width: 360px;
                gap: 12px;
            }

            .feature-item {
                padding: 18px 12px 16px;
            }

            .feature-item h3 {
                font-size: 14px;
            }

            .feature-item p {
                font-size: 10.5px;
            }

            .faq {
                padding: 78px 12px 82px;
                background-position: center top;
            }

            .faq-list {
                max-width: 360px;
            }

            .faq-card summary {
                padding: 16px 14px;
                grid-template-columns: 40px 1fr 30px;
            }

            .faq-answer {
                padding: 0 16px 20px 70px;
                font-size: 12.5px;
            }
        }

        /* SCROLL REVEAL */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        /* Rapikan section permainan agar kartu sejajar dan berada di tengah. */
        .games-grid,
        .game-grid,
        .game-list,
        .permainan-grid,
        .permainan-list {
            width: min(100%, 980px) !important;
            margin: 46px auto 0 !important;
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 280px)) !important;
            justify-content: center !important;
            align-items: stretch !important;
            gap: 28px !important;
        }

        .game-card,
        .games-card,
        .permainan-card {
            width: 100% !important;
            height: 100% !important;
            min-height: 470px;
            display: flex !important;
            flex-direction: column !important;
        }

        .game-card img,
        .games-card img,
        .permainan-card img {
            width: 100% !important;
            aspect-ratio: 1 / 1 !important;
            object-fit: cover !important;
        }

        .game-card h3,
        .games-card h3,
        .permainan-card h3 {
            min-height: 34px;
        }

        .game-card p,
        .games-card p,
        .permainan-card p {
            flex: 1;
        }

        @media (max-width: 1024px) {
            .games-grid,
            .game-grid,
            .game-list,
            .permainan-grid,
            .permainan-list {
                width: min(100%, 640px) !important;
                grid-template-columns: repeat(2, minmax(0, 280px)) !important;
                gap: 24px !important;
            }
        }

        @media (max-width: 640px) {
            .games-grid,
            .game-grid,
            .game-list,
            .permainan-grid,
            .permainan-list {
                width: min(100%, 330px) !important;
                grid-template-columns: 1fr !important;
                gap: 20px !important;
                margin-top: 34px !important;
            }

            .game-card,
            .games-card,
            .permainan-card {
                min-height: 0;
            }
        }

        /* Section kartu permainan di landing page. */
        div:has(> article:has(img[src*="game-antar"])):has(> article:has(img[src*="game-pasang"])):has(> article:has(img[src*="game-urut"])),
        div:has(> div:has(img[src*="game-antar"])):has(> div:has(img[src*="game-pasang"])):has(> div:has(img[src*="game-urut"])) {
            width: min(100%, 920px) !important;
            margin: 48px auto 0 !important;
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 280px)) !important;
            justify-content: center !important;
            align-items: stretch !important;
            gap: 28px !important;
        }

        article:has(img[src*="game-antar"]),
        article:has(img[src*="game-pasang"]),
        article:has(img[src*="game-urut"]),
        div:has(> img[src*="game-antar"]),
        div:has(> img[src*="game-pasang"]),
        div:has(> img[src*="game-urut"]) {
            width: 100% !important;
            max-width: 280px !important;
        }

        article:has(img[src*="game-antar"]) img,
        article:has(img[src*="game-pasang"]) img,
        article:has(img[src*="game-urut"]) img,
        div:has(> img[src*="game-antar"]) > img,
        div:has(> img[src*="game-pasang"]) > img,
        div:has(> img[src*="game-urut"]) > img {
            width: 100% !important;
            height: auto !important;
            aspect-ratio: 1 / 1 !important;
            object-fit: cover !important;
        }

        @media (max-width: 980px) {
            div:has(> article:has(img[src*="game-antar"])):has(> article:has(img[src*="game-pasang"])):has(> article:has(img[src*="game-urut"])),
            div:has(> div:has(img[src*="game-antar"])):has(> div:has(img[src*="game-pasang"])):has(> div:has(img[src*="game-urut"])) {
                width: min(100%, 620px) !important;
                grid-template-columns: repeat(2, minmax(0, 280px)) !important;
                gap: 24px !important;
            }
        }

        @media (max-width: 640px) {
            div:has(> article:has(img[src*="game-antar"])):has(> article:has(img[src*="game-pasang"])):has(> article:has(img[src*="game-urut"])),
            div:has(> div:has(img[src*="game-antar"])):has(> div:has(img[src*="game-pasang"])):has(> div:has(img[src*="game-urut"])) {
                width: min(100%, 320px) !important;
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }

            article:has(img[src*="game-antar"]),
            article:has(img[src*="game-pasang"]),
            article:has(img[src*="game-urut"]),
            div:has(> img[src*="game-antar"]),
            div:has(> img[src*="game-pasang"]),
            div:has(> img[src*="game-urut"]) {
                max-width: 320px !important;
            }
        }

        section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            text-align: center;
        }

        section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) > div:has(img[src*="game-antar-rumah"]),
        section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) div:has(> article img[src*="game-antar-rumah"]),
        section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) div:has(> div img[src*="game-antar-rumah"]) {
            width: min(100%, 920px) !important;
            margin: 48px auto 0 !important;
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 280px)) !important;
            justify-content: center !important;
            justify-items: stretch !important;
            align-items: stretch !important;
            gap: 28px !important;
            transform: none !important;
            left: auto !important;
            right: auto !important;
        }

        section:has(img[src*="game-antar-rumah"]) article,
        section:has(img[src*="game-antar-rumah"]) div:has(> img[src*="game-antar-rumah"]),
        section:has(img[src*="game-antar-rumah"]) div:has(> img[src*="game-pasang-kartu"]),
        section:has(img[src*="game-antar-rumah"]) div:has(> img[src*="game-urut-angka"]) {
            text-align: left;
        }

        @media (max-width: 980px) {
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) > div:has(img[src*="game-antar-rumah"]),
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) div:has(> article img[src*="game-antar-rumah"]),
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) div:has(> div img[src*="game-antar-rumah"]) {
                width: min(100%, 620px) !important;
                grid-template-columns: repeat(2, minmax(0, 280px)) !important;
                gap: 24px !important;
            }
        }

        @media (max-width: 640px) {
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) > div:has(img[src*="game-antar-rumah"]),
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) div:has(> article img[src*="game-antar-rumah"]),
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) div:has(> div img[src*="game-antar-rumah"]) {
                width: min(100%, 320px) !important;
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
        }

        section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) {
            width: 100vw !important;
            max-width: none !important;
            margin-left: calc(50% - 50vw) !important;
            margin-right: calc(50% - 50vw) !important;
            padding-left: 24px !important;
            padding-right: 24px !important;
        }

        section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) :is(.game-cards, .games-cards, .game-card-grid, .games-card-grid, .game-list, .games-list, .permainan-grid, .permainan-list, .cards, .card-grid) {
            width: min(100%, 920px) !important;
            max-width: 920px !important;
            margin-left: auto !important;
            margin-right: auto !important;
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 280px)) !important;
            justify-content: center !important;
            justify-items: stretch !important;
            align-items: stretch !important;
            gap: 28px !important;
        }

        section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) > div:last-child {
            width: min(100%, 920px) !important;
            max-width: 920px !important;
            margin-left: auto !important;
            margin-right: auto !important;
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 280px)) !important;
            justify-content: center !important;
            justify-items: stretch !important;
            align-items: stretch !important;
            gap: 28px !important;
        }

        @media (max-width: 980px) {
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) :is(.game-cards, .games-cards, .game-card-grid, .games-card-grid, .game-list, .games-list, .permainan-grid, .permainan-list, .cards, .card-grid),
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) > div:last-child {
                width: min(100%, 620px) !important;
                grid-template-columns: repeat(2, minmax(0, 280px)) !important;
                gap: 24px !important;
            }
        }

        @media (max-width: 640px) {
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) {
                padding-left: 14px !important;
                padding-right: 14px !important;
            }

            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) :is(.game-cards, .games-cards, .game-card-grid, .games-card-grid, .game-list, .games-list, .permainan-grid, .permainan-list, .cards, .card-grid),
            section:has(img[src*="game-antar-rumah"]):has(img[src*="game-pasang-kartu"]):has(img[src*="game-urut-angka"]) > div:last-child {
                width: min(100%, 320px) !important;
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
        }
        .support .cards.game-cards {
            width: min(100%, 920px) !important;
            max-width: 920px !important;
            margin: 48px auto 0 !important;
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 280px)) !important;
            justify-content: center !important;
            justify-items: stretch !important;
            align-items: stretch !important;
            gap: 28px !important;
        }

        .support .cards.game-cards .card.game-card {
            width: 100% !important;
            max-width: 280px !important;
            min-height: 470px;
            margin: 0 !important;
        }

        .support .cards.game-cards .card.game-card img {
            width: 100% !important;
            aspect-ratio: 1 / 1 !important;
            object-fit: cover !important;
        }

        @media (max-width: 980px) {
            .support .cards.game-cards {
                width: min(100%, 620px) !important;
                max-width: 620px !important;
                grid-template-columns: repeat(2, minmax(0, 280px)) !important;
                gap: 24px !important;
            }
        }

        @media (max-width: 640px) {
            .support .cards.game-cards {
                width: min(100%, 320px) !important;
                max-width: 320px !important;
                grid-template-columns: 1fr !important;
                gap: 20px !important;
                margin-top: 34px !important;
            }

            .support .cards.game-cards .card.game-card {
                max-width: 320px !important;
                min-height: 0;
            }
        }
    </style>
</head>

<body>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu" id="mobileMenu">
        <span class="close-btn" id="closeMenu">✕</span>
        <a href="#home" onclick="closeMenu()">Home</a>
        <a href="#fitur" onclick="closeMenu()">Fitur</a>
        <a href="#faq" onclick="closeMenu()">FAQ</a>
        @auth
            <a href="{{ route('pilih-peran') }}" class="btn-mobile-daftar" onclick="closeMenu()">Lanjutkan</a>
        @else
            <a href="{{ route('login') }}" onclick="closeMenu()">Login</a>
            <a href="{{ route('register') }}" class="btn-mobile-daftar" onclick="closeMenu()">Daftar</a>
        @endauth
    </div>

    <main class="page">

        <picture class="hero-bg-layer">
            <source
                media="(max-width: 900px)"
                srcset="{{ asset('images/hero-bg-mobile.webp') }}">
            <img
                src="{{ asset('images/hero-bg-desktop.webp') }}"
                alt="Background FocusPlay">
        </picture>

        <nav class="navbar">
            <div class="nav-left">
                <a href="#home">Home</a>
                <a href="#fitur">Fitur</a>
                <a href="#faq">FAQ</a>
            </div>

            <a href="" class="brand">
                <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
                <span>FocusPlay</span>
            </a>

            <div class="nav-right">
                @auth
                    <a class="btn-outline" href="{{ route('pilih-peran') }}">Lanjutkan</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a class="btn-outline" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>

            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </nav>

        <!-- ─── HERO ─── -->
        <section class="hero" id="home">

            <span class="badge">Media Latihan Atensi dan Motorik Halus</span>

            <h1 class="reveal">
                Bermain dengan <span>Fokus</span>,<br>Belajar dengan <span>Nyaman</span>
            </h1>

            <p class="reveal" style="transition-delay:0.1s">
                FocusPlay adalah website intervensi digital berbasis game based learning untuk membantu
                melatih atensi, motorik halus, dan kontrol impuls anak melalui permainan sederhana
                yang adaptif dan ramah pengguna.
            </p>

            <div class="hero-actions reveal" style="transition-delay:0.2s">
                @auth
                    <a href="{{ route('pilih-peran') }}" class="btn-primary">Mulai</a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary">Mulai</a>
                @endauth

            </div>


        </section>
        <div class="hero-support-divider"></div>
        <!-- ─── SUPPORT / GAMES ─── -->
        <section class="support" id="fitur">
            <span class="badge">Mini Game FocusPlay</span>

            <h2 class="reveal">Permainan yang Tersedia di <br><span>FocusPlay</span></h2>

            <p class="reveal">
                FocusPlay menyediakan beberapa permainan sederhana yang dirancang untuk membantu
                melatih atensi, motorik halus, konsentrasi, dan kontrol impuls anak.
            </p>

            <div class="cards game-cards">
                <div class="card game-card reveal">
                    <img src="{{ asset('images/games/antar-si-domba/icon_antar_si_domba.png') }}" alt="Game Antar si Domba">
                    <h3>Antar si Domba</h3>
                    <p>Anak menyeret domba ke rumah dengan warna yang sesuai. Melatih koordinasi mata dan tangan serta kemampuan mencocokkan warna.</p>
                </div>
                <div class="card game-card reveal" style="transition-delay:0.07s">
                    <img src="{{ asset('images/games/game-pasang-kartu.png') }}" alt="Game Pasang Kartu">
                    <h3>Pasang Kartu</h3>
                    <p>Anak membuka kartu dan mencari pasangan gambar yang sama. Melatih daya ingat visual, konsentrasi, dan ketelitian.</p>
                </div>
                <div class="card game-card reveal" style="transition-delay:0.14s">
                    <img src="{{ asset('images/games/game-urut-angka.png') }}" alt="Game Urutkan Angka">
                    <h3>Urutkan Angka</h3>
                    <p>Anak memilih angka sesuai urutan yang benar. Melatih logika sederhana, fokus bertahap, dan pengenalan urutan angka.</p>
                </div>
            </div>


        </section>
        <div class="support-feature-divider"></div>
        <!-- ─── FEATURES ─── -->
        <section class="features">

            <span class="badge">Kenapa FocusPlay?</span>
            <h2 class="reveal">Fitur Utama <span>FocusPlay</span></h2>
            <p class="reveal">
                Fitur dibuat sederhana agar mudah digunakan oleh pendamping dan tidak membebani
                anak dengan tampilan yang terlalu rumit.
            </p>

            <div class="feature-grid">
                <div class="feature-item reveal">
                    <div class="feature-num">1</div>
                    <div class="feature-icon">👤</div>
                    <h3>Profil Anak</h3>
                    <p>Orang tua dapat menambahkan dan memilih profil anak sebelum memulai permainan, sehingga data tersimpan terpisah.</p>
                </div>
                <div class="feature-item reveal" style="transition-delay:0.08s">
                    <div class="feature-num">2</div>
                    <div class="feature-icon">🎮</div>
                    <h3>Mini Game Adaptif</h3>
                    <p>Game naik fase jika anak benar berturut-turut dan turun jika sering salah — menyesuaikan kemampuan anak secara otomatis.</p>
                </div>
                <div class="feature-item reveal" style="transition-delay:0.16s">
                    <div class="feature-num">3</div>
                    <div class="feature-icon">📋</div>
                    <h3>Riwayat Sesi</h3>
                    <p>Setiap hasil bermain tersimpan otomatis, termasuk durasi, skor, akurasi, dan fase akhir yang dicapai anak.</p>
                </div>
                <div class="feature-item reveal" style="transition-delay:0.24s">
                    <div class="feature-num">4</div>
                    <div class="feature-icon">🧠</div>
                    <h3>Catatan AI</h3>
                    <p>AI memberikan apresiasi dan saran sederhana berdasarkan hasil permainan sebagai panduan pendampingan orang tua.</p>
                </div>
            </div>
        </section>

        <div class="features-faq-divider"></div>

        <!-- ─── FAQ ─── -->
        <section class="faq" id="faq">
            <div class="faq-header">
                <span class="badge">Pusat Bantuan FocusPlay</span>
                <h2 class="reveal">Pertanyaan yang <span>Sering Ditanyakan</span></h2>
                <p class="reveal">
                    Temukan penjelasan singkat tentang cara kerja FocusPlay, permainan adaptif,
                    dashboard orang tua, dan batasan penggunaan sistem.
                </p>
            </div>

            <div class="faq-list">
                <details class="faq-card reveal" open>
                    <summary>
                        <span class="faq-icon">❓</span>
                        <span class="faq-question">
                            <small>Umum</small>
                            Apa itu FocusPlay?
                        </span>
                        <span class="faq-plus">+</span>
                    </summary>
                    <div class="faq-answer">
                        FocusPlay adalah <strong>media interaktif berbasis game</strong> untuk membantu
                        latihan atensi, motorik halus, dan kontrol impuls anak melalui permainan yang
                        sederhana, menyenangkan, dan adaptif.
                    </div>
                </details>

                <details class="faq-card reveal" style="transition-delay:0.06s">
                    <summary>
                        <span class="faq-icon">🎮</span>
                        <span class="faq-question">
                            <small>Game Adaptif</small>
                            Bagaimana cara kerja fase permainan?
                        </span>
                        <span class="faq-plus">+</span>
                    </summary>
                    <div class="faq-answer">
                        Permainan dimulai dari fase awal yang mudah. Jika anak menjawab benar beberapa kali
                        berturut-turut, fase naik. Jika anak salah beberapa kali berturut-turut, fase turun
                        agar permainan tetap nyaman.
                    </div>
                </details>

                <details class="faq-card reveal" style="transition-delay:0.12s">
                    <summary>
                        <span class="faq-icon">📊</span>
                        <span class="faq-question">
                            <small>Dashboard Orang Tua</small>
                            Data apa saja yang dapat dilihat orang tua?
                        </span>
                        <span class="faq-plus">+</span>
                    </summary>
                    <div class="faq-answer">
                        Orang tua dapat melihat durasi bermain, skor, akurasi, fase akhir, response time,
                        riwayat sesi, serta catatan AI sederhana sebagai bahan pendampingan.
                    </div>
                </details>

                <details class="faq-card reveal" style="transition-delay:0.18s">
                    <summary>
                        <span class="faq-icon">🧠</span>
                        <span class="faq-question">
                            <small>Batasan Sistem</small>
                            Apakah FocusPlay mendiagnosis ADHD?
                        </span>
                        <span class="faq-plus">+</span>
                    </summary>
                    <div class="faq-answer">
                        Tidak. FocusPlay <strong>bukan alat diagnosis</strong>. Sistem ini hanya membantu
                        menampilkan hasil permainan dan catatan pendampingan. Diagnosis tetap harus dilakukan
                        oleh tenaga profesional yang berwenang.
                    </div>
                </details>

                <details class="faq-card reveal" style="transition-delay:0.24s">
                    <summary>
                        <span class="faq-icon">👨‍👩‍👧</span>
                        <span class="faq-question">
                            <small>Pendampingan</small>
                            Bagaimana orang tua memakai hasil permainan?
                        </span>
                        <span class="faq-plus">+</span>
                    </summary>
                    <div class="faq-answer">
                        Orang tua dapat memakai hasil permainan sebagai gambaran perkembangan latihan,
                        lalu mendampingi anak dengan aktivitas yang singkat, konsisten, dan tetap menyenangkan.
                    </div>
                </details>
            </div>
        </section>

        @include('layout.footer')

    </main>

    <script>
        // Hamburger menu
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
            const klikDiMenu = mobileMenu.contains(event.target);
            const klikHamburger = hamburger.contains(event.target);

            if (!klikDiMenu && !klikHamburger && mobileMenu.classList.contains('open')) {
                closeMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeMenu();
        });

        // Scroll reveal
        const revealEls = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    observer.unobserve(e.target);
                }
            });
        }, {
            threshold: 0.12
        });

        revealEls.forEach(el => observer.observe(el));
    </script>

</body>

</html>
