<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocusPlay</title>

    <style>
        :root {
            --dark: #3f4641;
            --cream: #f8f4ea;
            --sage: #c9d8ca;
            --sage-dark: #9daf9f;
            --yellow: #efc86f;
            --peach: #e8b58d;
            --text: #3f4641;
            --muted: #6c756f;
            --white: #fffdf7;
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
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .page {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            background: var(--cream);
            border-radius: 0;
            overflow: hidden;
            box-shadow: none;
            position: relative;
        }

        .navbar {
            width: 82%;
            margin: 28px auto 0;
            padding: 14px 24px;
            background: rgba(255, 255, 255, 0.82);
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
            position: relative;
            z-index: 10;
        }

        .nav-left,
        .nav-right {
            display: flex;
            gap: 24px;
            align-items: center;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-left a,
        .nav-right a {
            transition: 0.25s ease;
        }

        .nav-left a:hover,
        .nav-right a:hover {
            color: var(--sage-dark);
            transform: translateY(-2px);
        }

        .brand {
            width: auto;
            min-width: 150px;
            height: 64px;
            background: var(--white);
            border: 2px solid #e4dfd4;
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
            overflow: hidden;
            transition: 0.25s ease;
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
            font-size: 16px;
            font-weight: 800;
            color: var(--dark);
            white-space: nowrap;
            letter-spacing: -0.3px;
        }

        .btn-outline,
        .btn-primary,
        .btn-link,
        .card a {
            transition: 0.25s ease;
        }

        .btn-outline {
            padding: 10px 22px;
            border: 1.6px solid var(--dark);
            border-radius: 999px;
            font-weight: 700;
        }

        .btn-outline:hover {
            background: var(--dark);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 0 rgba(0, 0, 0, 0.14);
        }

        .btn-outline:active,
        .btn-primary:active,
        .card a:active {
            transform: translateY(2px);
            box-shadow: 0 3px 0 rgba(0, 0, 0, 0.18);
        }

        .hero {
            min-height: 100vh;
            padding: 90px 40px 120px;
            position: relative;
            text-align: center;
            overflow: hidden;
        }

        .badge {
            display: inline-block;
            padding: 8px 18px;
            border: 1px solid #cfc8ba;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.65);
            font-size: 13px;
            margin-bottom: 24px;
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 64px);
            line-height: 1.1;
            font-weight: 500;
            max-width: 820px;
            margin: 0 auto 18px;
            letter-spacing: -1px;
        }

        .hero h1 span {
            font-weight: 800;
        }

        .hero p {
            max-width: 620px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 16px;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin-top: 34px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: var(--dark);
            color: white;
            padding: 15px 30px;
            border-radius: 999px;
            font-weight: 700;
            box-shadow: 0 8px 0 rgba(0, 0, 0, 0.15);
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 0 rgba(0, 0, 0, 0.14);
            background: #2f3531;
        }

        .btn-buatakun {
            background: var(--sage);
            color:  rgba(0, 0, 0, 0.73);
            padding: 15px 30px;
            border-radius: 999px;
            font-weight: 700;
            box-shadow: 0 8px 0 var(--cream);
            display: inline-block;
        }

        .btn-buatakun:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 0 var(--cream);
            background: var(--sage-dark);
        }

        

        .btn-link {
            padding: 15px 12px;
            font-weight: 700;
            text-decoration: underline;
            display: inline-block;
        }

        .btn-link:hover {
            transform: translateY(-3px);
            color: var(--sage-dark);
        }

        .kid-left,
        .kid-right {
            position: absolute;
            bottom: 0px;
            z-index: 2;
            width: 400px;
            max-width: 32%;
        }

        .kid-left {
            left: 0px;
        }

        .kid-right {
            right: 0px;
        }

        .dashed-line {
            position: absolute;
            left: 27%;
            bottom: 150px;
            width: 46%;
            height: 110px;
            border-bottom: 2px dashed #7a827c;
            border-radius: 50%;
            opacity: 0.5;
        }

        .wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            height: 120px;
            z-index: 4;
        }

        .wave svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .wave path {
            fill: var(--sage);
        }

        .support {
            background: var(--sage);
            padding: 80px 48px 70px;
            position: relative;
            text-align: center;
        }

        .support h2 {
            font-size: clamp(28px, 4vw, 44px);
            line-height: 1.2;
            font-weight: 500;
            margin-bottom: 12px;
        }

        .support h2 span {
            font-weight: 800;
        }

        .support > p {
            color: var(--muted);
            max-width: 620px;
            margin: 0 auto 50px;
            line-height: 1.7;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
            max-width: 980px;
            margin: 0 auto;
        }

        .card {
            background: var(--white);
            border-radius: 32px;
            padding: 16px 16px 22px;
            text-align: left;
            box-shadow: 8px 10px 0 rgba(63, 70, 65, 0.24);
            border: 1px solid rgba(63, 70, 65, 0.08);
            transition: 0.25s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 10px 14px 0 rgba(63, 70, 65, 0.22);
        }

        .game-cards {
            grid-template-columns: repeat(5, 1fr);
            max-width: 1180px;
            gap: 20px;
        }

        .game-card {
            padding: 14px 14px 20px;
        }

        .game-card img {
            height: 150px;
            background: #f4efe3;
        }

        .game-card h3 {
            font-size: 18px;
        }

        .game-card p {
            font-size: 13px;
            min-height: 105px;
        }

        .game-card a {
            margin-top: 14px;
        }

        .card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 24px;
            margin-bottom: 18px;
        }

        .card h3 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
            min-height: 68px;
        }

        .card a {
            display: block;
            margin-top: 18px;
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 12px;
            border-radius: 999px;
            font-weight: 700;
        }

        .card a:hover {
            background: #2f3531;
            transform: translateY(-3px);
        }

        .about {
    background: var(--dark);
    color: white;
    padding: 90px 70px;
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 64px;
    align-items: center;
    position: relative;
    overflow: hidden;
}


.about-img {
    position: relative;
    z-index: 2;
}

.about-img img {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    border-radius: 90px 90px 36px 36px;
    display: block;
}

.about-content {
    position: relative;
    z-index: 2;
}


.about h2 {
    font-size: clamp(34px, 4.6vw, 58px);
    line-height: 1.1;
    margin-bottom: 28px;
    font-weight: 600;
    letter-spacing: 1px;
}

.about h2 span {
    color: #e7c57d;
    font-weight: 800;
}

.about-box {
    background: var(--white);
    color: var(--dark);
    border-radius: 28px;
    padding: 34px 42px;
    max-width: 720px;
    box-shadow: 0 12px 0 rgba(0, 0, 0, 0.18);
    margin-bottom: 28px;
}

.about-box p {
    color: var(--text);
    font-size: 18px;
    line-height: 1.9;
    margin-bottom: 0;
}


        .features {
            background: var(--cream);
            padding: 70px 48px;
            text-align: center;
        }

        .features h2 {
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 500;
            margin-bottom: 14px;
        }

        .features h2 span {
            font-weight: 800;
        }

        .features > p {
            color: var(--muted);
            max-width: 700px;
            margin: 0 auto 42px;
            line-height: 1.7;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .feature-item {
            padding: 28px 20px;
            border-radius: 26px;
            background: #f1ddb8;
            box-shadow: 6px 8px 0 rgba(63, 70, 65, 0.18);
            text-align: left;
            min-height: 160px;
        }

        .feature-item:nth-child(2) {
            background: #d6e2d7;
        }

        .feature-item:nth-child(3) {
            background: #efbf96;
        }

        .feature-item:nth-child(4) {
            background: #dfe8ef;
        }

        .feature-item .icon {
            width: 44px;
            height: 44px;
            background: var(--dark);
            color: white;
            border-radius: 50%;
            display: grid;
            place-items: center;
            margin-bottom: 18px;
            font-weight: 800;
        }

        .feature-item h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .feature-item p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .faq {
    background:
        radial-gradient(circle at 15% 18%, rgba(255, 209, 102, 0.35), transparent 26%),
        radial-gradient(circle at 88% 12%, rgba(255, 180, 162, 0.35), transparent 28%),
        var(--cream);
    padding: 90px 70px 110px;
    position: relative;
    overflow: hidden;
}

.faq::before {
    content: "?";
    position: absolute;
    right: 55px;
    top: 28px;
    font-size: 160px;
    font-weight: 900;
    color: rgba(47, 62, 70, 0.06);
    line-height: 1;
}

.faq-header {
    text-align: center;
    max-width: 780px;
    margin: 0 auto 46px;
    position: relative;
    z-index: 2;
}

.faq-label {
    display: inline-block;
    padding: 9px 18px;
    border-radius: 999px;
    background: var(--white);
    border: 1px solid rgba(47, 62, 70, 0.12);
    color: var(--sage-dark);
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 18px;
    box-shadow: 0 8px 20px rgba(47, 62, 70, 0.06);
}

.faq h2 {
    font-size: clamp(34px, 4.6vw, 56px);
    line-height: 1.08;
    font-weight: 600;
    margin-bottom: 16px;
    letter-spacing: -1px;
}

.faq h2 span {
    color: var(--sage-dark);
    font-weight: 900;
}

.faq-header p {
    color: var(--muted);
    font-size: 16px;
    line-height: 1.8;
}

.faq-layout {
    max-width: 1120px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 330px 1fr;
    gap: 28px;
    align-items: start;
    position: relative;
    z-index: 2;
}

.faq-side {
    background: var(--dark);
    color: white;
    border-radius: 32px;
    padding: 28px;
    box-shadow: 12px 14px 0 rgba(47, 62, 70, 0.16);
    position: sticky;
    top: 24px;
}

.faq-side h3 {
    font-size: 24px;
    line-height: 1.2;
    margin-bottom: 12px;
}

.faq-side p {
    color: rgba(255, 255, 255, 0.78);
    line-height: 1.7;
    font-size: 14px;
    margin-bottom: 24px;
}

.faq-tabs {
    display: grid;
    gap: 12px;
}

.faq-tab {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.08);
    color: white;
    font-weight: 700;
    font-size: 14px;
    transition: 0.25s ease;
}

.faq-tab:hover {
    background: rgba(255, 255, 255, 0.16);
    transform: translateX(6px);
}

.faq-tab.active {
    background: var(--white);
    color: var(--dark);
}

.faq-tab span {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: var(--yellow);
    color: var(--dark);
    font-weight: 900;
    flex-shrink: 0;
}

.faq-list {
    display: grid;
    gap: 16px;
}

.faq-card {
    background: var(--white);
    border-radius: 24px;
    border: 1px solid rgba(47, 62, 70, 0.09);
    box-shadow: 0 14px 35px rgba(47, 62, 70, 0.08);
    overflow: hidden;
    transition: 0.25s ease;
}

.faq-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 42px rgba(47, 62, 70, 0.12);
}

.faq-card summary {
    list-style: none;
    cursor: pointer;
    padding: 24px 26px;
    display: grid;
    grid-template-columns: 48px 1fr 38px;
    align-items: center;
    gap: 18px;
    font-weight: 800;
    color: var(--text);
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
    background: var(--sage);
    color: var(--dark);
    font-size: 20px;
    box-shadow: inset 0 -4px 0 rgba(47, 62, 70, 0.08);
}

.faq-question {
    display: block;
}

.faq-question small {
    display: block;
    color: var(--muted);
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 5px;
}

.faq-plus {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: var(--cream);
    color: var(--dark);
    font-size: 24px;
    font-weight: 900;
    transition: 0.25s ease;
}

.faq-card[open] .faq-plus {
    transform: rotate(45deg);
    background: var(--yellow);
}

.faq-answer {
    padding: 0 26px 26px 92px;
    color: var(--muted);
    line-height: 1.8;
    font-size: 15px;
}

.faq-answer strong {
    color: var(--text);
}

.faq-note {
    margin-top: 24px;
    padding: 22px 24px;
    border-radius: 24px;
    background: linear-gradient(135deg, var(--sage), #eafff1);
    border: 1px solid rgba(47, 62, 70, 0.08);
    color: var(--text);
    line-height: 1.7;
    box-shadow: 8px 10px 0 rgba(47, 62, 70, 0.12);
}

.faq-note strong {
    display: block;
    margin-bottom: 6px;
}
        .footer {
            background: var(--dark);
            color: white;
            padding: 30px 48px;
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 900px) {
            .navbar {
                width: 92%;
                padding: 14px 18px;
            }

            .brand {
                position: static;
                transform: none;
                width: auto;
                min-width: auto;
                height: 54px;
                padding: 7px 14px 7px 8px;
                border-radius: 999px;
                background: var(--white);
                border: 2px solid #e4dfd4;
                order: -1;
            }

            .brand:hover {
                transform: scale(1.03);
            }

            .brand img {
                width: 38px;
                height: 38px;
            }

            .brand span {
                font-size: 15px;
            }

            .kid-left,
            .kid-right,
            .dashed-line {
                display: none;
            }

            .hero {
                padding: 80px 24px 120px;
                min-height: auto;
            }

            .cards,
            .feature-grid,
            .about {
                grid-template-columns: 1fr;
            }
            .game-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .about,
            .support,
            .features,
           .faq {
    padding: 70px 24px 90px;
}

.faq-layout {
    grid-template-columns: 1fr;
}

.faq-side {
    position: relative;
    top: 0;
}

.faq-tabs {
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
    padding: 0 20px 22px 82px;
}

            
        }

        @media (max-width: 620px) {
            .page {
                margin: 0;
                width: 100%;
            }

            .game-cards {
                grid-template-columns: 1fr;
            }

            .navbar {
                width: 94%;
                flex-direction: column;
                gap: 14px;
                border-radius: 28px;
                padding: 16px;
            }

            .brand {
                width: 100%;
                justify-content: center;
                height: 56px;
            }

            .brand img {
                width: 40px;
                height: 40px;
            }

            .brand span {
                font-size: 17px;
            }

            .nav-left,
            .nav-right {
                width: 100%;
                flex-wrap: wrap;
                justify-content: center;
                gap: 14px;
            }

            .nav-left a,
            .nav-right a {
                font-size: 13px;
            }

            .hero-actions {
                flex-direction: column;
                align-items: center;
            }

            .btn-primary,
            .btn-link {
                width: 100%;
                max-width: 260px;
                text-align: center;
            }

            .faq {
    padding: 70px 24px 90px;
}

.faq-layout {
    grid-template-columns: 1fr;
}

.faq-side {
    position: relative;
    top: 0;
}

.faq-tabs {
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
    padding: 0 20px 22px 82px;
}
        }
    </style>
</head>
<body>

    <main class="page">

        <nav class="navbar">
            <div class="nav-left">
                <a href="#home">Home</a>
                <a href="#tentang">Tentang</a>
                <a href="#fitur">Fitur</a>
            </div>

            <a href="" class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo FocusPlay">
                <span>FocusPlay</span>
            </a>

            <div class="nav-right">
                <a href="#faq">FAQ</a>
                <a href="{{ route('login') }}">Login</a>
                <a class="btn-outline" href="{{ route('register') }}">Daftar</a>
            </div>
        </nav>

        <section class="hero" id="home">
     

            <img class="kid-left" src="{{ asset('images/karakter-1.png') }}">
            <img class="kid-right" src="{{ asset('images/karakter-2.png') }}">

            <div class="dashed-line"></div>

            <span class="badge">Media Latihan Atensi dan Motorik Halus</span>

            <h1>
                Bermain dengan <span>Fokus</span>, Belajar dengan <span>Nyaman</span>
            </h1>

            <p>
                FocusPlay adalah website intervensi digital berbasis gamifikasi untuk membantu
                melatih atensi, motorik halus, dan kontrol impuls anak melalui permainan sederhana
                yang adaptif dan ramah pengguna.
            </p>

            <div class="hero-actions">
                <a href="{{ route('register') }}" class="btn-primary">Mulai Sekarang</a>
                <a href="#fitur" class="btn-link">Lihat Fitur</a>
            </div>

            <div class="wave">
                <svg viewBox="0 0 1440 140" preserveAspectRatio="none">
                    <path d="M0,70 C160,130 320,10 480,70 C640,130 800,10 960,70 C1120,130 1280,10 1440,70 L1440,140 L0,140 Z"></path>
                </svg>
            </div>
        </section>

        <section class="support" id="fitur">
        <span class="badge">Mini Game FocusPlay</span>

        <h2>Permainan yang Tersedia di <br><span>FocusPlay</span></h2>

        <p>
            FocusPlay menyediakan beberapa permainan sederhana yang dirancang untuk membantu
            melatih atensi, motorik halus, konsentrasi, dan kontrol impuls anak melalui aktivitas
            bermain yang ringan dan adaptif.
        </p>

        <div class="cards game-cards">
            <div class="card game-card">
                <img src="{{ asset('images/games/game-tap-merah.png') }}" alt="Game Tap si Merah">
                <h3>Tap si Merah</h3>
                <p>
                    Anak diminta memilih lingkaran merah dan menghindari warna pengecoh. Game ini
                    membantu melatih fokus, atensi visual, dan kecepatan respons.
                </p>
            </div>

            <div class="card game-card">
                <img src="{{ asset('images/games/game-antar-rumah.png') }}" alt="Game Antar ke Rumah">
                <h3>Antar ke Rumah</h3>
                <p>
                    Anak menyeret objek ke tempat yang sesuai. Game ini membantu melatih koordinasi
                    mata dan tangan serta kemampuan mencocokkan warna atau bentuk.
                </p>
            </div>

            <div class="card game-card">
                <img src="{{ asset('images/games/game-pasang-kartu.png') }}" alt="Game Pasang Kartu">
                <h3>Pasang Kartu</h3>
                <p>
                    Anak membuka kartu dan mencari pasangan gambar yang sama. Game ini membantu
                    melatih daya ingat visual, konsentrasi, dan ketelitian.
                </p>
            </div>

            <div class="card game-card">
                <img src="{{ asset('images/games/game-urut-angka.png') }}" alt="Game Urutkan Angka">
                <h3>Urutkan Angka</h3>
                <p>
                    Anak memilih angka sesuai urutan yang benar. Game ini membantu melatih logika
                    sederhana, fokus bertahap, dan pengenalan urutan angka.
                </p>
            </div>

            <div class="card game-card">
                <img src="{{ asset('images/games/game-tangkap-warna.png') }}" alt="Game Tangkap Warna">
                <h3>Tangkap Warna</h3>
                <p>
                    Anak memilih warna sesuai instruksi yang muncul. Game ini membantu melatih
                    kemampuan mengikuti instruksi dan perhatian visual.
                </p>

            </div>
        </div>
    </section>

    <section class="about" id="tentang">
    <div class="about-img">
        <img src="{{ asset('images/pendamping.png') }}" alt="Pendamping FocusPlay">
    </div>

    <div class="about-content">
        <h2>Halo, Ini <span>FocusPlay</span></h2>

        <div class="about-box">
            <p>
                FocusPlay adalah media interaktif berbasis permainan yang dirancang untuk
                membantu melatih atensi, motorik halus, dan kontrol impuls anak. Melalui
                permainan sederhana yang adaptif, orang tua atau pendamping dapat memantau
                perkembangan anak berdasarkan durasi bermain, akurasi, skor, fase akhir,
                dan riwayat sesi.
            </p>
        </div>
    </div>
</section>
        <section class="features">
            <h2>Fitur Utama <span>FocusPlay</span></h2>
            <p>
                Fitur dibuat sederhana agar mudah digunakan oleh pendamping dan tidak membebani
                anak dengan tampilan yang terlalu rumit.
            </p>

            <div class="feature-grid">
                <div class="feature-item">
                    <div class="icon">1</div>
                    <h3>Profil Anak</h3>
                    <p>Orang tua dapat menambahkan dan memilih profil anak sebelum memulai permainan.</p>
                </div>

                <div class="feature-item">
                    <div class="icon">2</div>
                    <h3>Mini Game Adaptif</h3>
                    <p>Game dapat naik fase jika anak benar berturut-turut dan turun jika sering salah.</p>
                </div>

                <div class="feature-item">
                    <div class="icon">3</div>
                    <h3>Riwayat Sesi</h3>
                    <p>Setiap hasil bermain tersimpan, termasuk durasi, skor, akurasi, dan fase akhir.</p>
                </div>

                <div class="feature-item">
                    <div class="icon">4</div>
                    <h3>Catatan AI</h3>
                    <p>AI memberikan apresiasi dan saran sederhana berdasarkan hasil permainan anak.</p>
                </div>
            </div>
        </section>

       <section class="faq" id="faq">
    <div class="faq-header">
        <span class="faq-label">Pusat Bantuan FocusPlay</span>
        <h2>Pertanyaan yang <span>Sering Ditanyakan</span></h2>
        <p>
            Temukan penjelasan singkat tentang cara kerja FocusPlay, permainan adaptif,
            dashboard orang tua, dan batasan penggunaan sistem.
        </p>
    </div>

    <div class="faq-layout">
        <aside class="faq-side">
            <h3>Butuh panduan cepat?</h3>
            <p>
                FocusPlay dibuat agar anak dapat belajar melalui permainan, sementara orang tua
                dapat memantau hasil sesi secara sederhana.
            </p>

            <div class="faq-tabs">
                <a href="#faq" class="faq-tab active">
                    <span>1</span>
                    Umum
                </a>
                <a href="#faq" class="faq-tab">
                    <span>2</span>
                    Game
                </a>
                <a href="#faq" class="faq-tab">
                    <span>3</span>
                    Dashboard
                </a>
                <a href="#faq" class="faq-tab">
                    <span>4</span>
                    Keamanan
                </a>
            </div>
        </aside>

        <div class="faq-list">
            <details class="faq-card" open>
                <summary>
                    <span class="faq-icon">?</span>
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

            <details class="faq-card">
                <summary>
                    <span class="faq-icon">🎮</span>
                    <span class="faq-question">
                        <small>Game Adaptif</small>
                        Bagaimana cara kerja fase permainan?
                    </span>
                    <span class="faq-plus">+</span>
                </summary>
                <div class="faq-answer">
                    Permainan dimulai dari fase awal yang mudah. Jika anak menjawab benar beberapa
                    kali berturut-turut, fase dapat naik. Jika anak salah beberapa kali berturut-turut,
                    fase dapat turun agar permainan tetap nyaman.
                </div>
            </details>

            <details class="faq-card">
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

            <details class="faq-card">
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

            <details class="faq-card">
                <summary>
                    <span class="faq-icon">👨‍👩‍👧</span>
                    <span class="faq-question">
                        <small>Pendampingan</small>
                        Bagaimana orang tua memakai hasil permainan?
                    </span>
                    <span class="faq-plus">+</span>
                </summary>
                <div class="faq-answer">
                    Hasil permainan dapat digunakan untuk melihat pola sederhana, seperti apakah anak
                    lebih stabil dengan durasi pendek, apakah akurasi meningkat, atau apakah anak perlu
                    jeda sebelum sesi berikutnya.
                </div>
            </details>

            <div class="faq-note">
                <strong>Catatan penting</strong>
                FocusPlay digunakan sebagai media latihan dan pemantauan ringan. Gunakan hasil permainan
                sebagai bahan observasi, bukan sebagai kesimpulan medis.
            </div>
        </div>
    </div>
</section>
        <footer class="footer">
            <p>© {{ date('Y') }} FocusPlay — Media latihan atensi dan motorik halus anak.</p>
        </footer>

    </main>

</body>
</html>