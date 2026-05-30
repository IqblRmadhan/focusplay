<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Anak - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #25313c;
            --yellow: #ffdd00;
            --peach: #ff9658;
            --accent-green: #4b7f52;
            --accent-blue: #2157d8;
            --text: #25313c;
            --muted: #667085;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Nunito', 'Segoe UI', Arial, sans-serif;
            color: var(--text);
            background: #f7d6a8;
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

        button,
        input {
            font-family: inherit;
        }

        .page-bg {
            position: fixed;
            inset: 0;
            z-index: -2;
            background-color: #f7d6a8;
            background-image: url("{{ asset('images/support-room-bg.webp') }}");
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
                    rgba(255, 248, 232, 0.10) 0%,
                    rgba(255, 248, 232, 0.26) 48%,
                    rgba(255, 236, 195, 0.62) 100%);
        }

        .page {
            width: 100%;
            min-height: 100vh;
            padding: 132px 24px 0;
            position: relative;
            z-index: 1;
        }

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
        .btn-green,
        .btn-peach {
            border: none;
            text-decoration: none;
            border-radius: 999px;
            padding: 13px 22px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.25s ease;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .btn-outline {
            border: 2px solid var(--accent-blue);
            color: var(--accent-blue);
            background: rgba(255, 255, 255, 0.7);
        }

        .btn-green {
            background: linear-gradient(135deg, var(--accent-green), #315f39);
            color: white;
            box-shadow: 0 7px 0 rgba(47, 92, 52, 0.22);
        }

        .btn-peach {
            background: linear-gradient(135deg, var(--yellow), var(--peach));
            color: #fff;
            box-shadow: 0 7px 0 rgba(255, 150, 88, 0.24);
        }

        .btn:hover,
        .btn-outline:hover {
            transform: translateY(-3px);
        }

        .logout-form {
            display: inline-flex;
        }

        .container {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto 78px;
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

        .form-shell {
            display: grid;
            grid-template-columns: 0.85fr 1.15fr;
            overflow: hidden;
            border-radius: 34px;
            background: rgba(255, 255, 255, 0.94);
            border: 2px solid rgba(255, 255, 255, 0.78);
            box-shadow: 10px 12px 0 rgba(255, 150, 88, 0.16), 0 22px 42px rgba(121, 80, 42, 0.14);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .side {
            padding: 46px;
            color: white;
            background:
                radial-gradient(circle at 18% 0%, rgba(255, 221, 0, 0.28), transparent 32%),
                radial-gradient(circle at 85% 18%, rgba(255, 150, 88, 0.36), transparent 34%),
                linear-gradient(145deg, rgba(75, 127, 82, 0.98) 0%, rgba(49, 95, 57, 0.96) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .side h1 {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(34px, 5vw, 52px);
            line-height: 1.06;
            font-weight: 800;
            margin-top: 36px;
        }

        .side h1 span {
            color: var(--yellow);
        }

        .side p {
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.8;
            font-weight: 800;
            margin-top: 16px;
        }

        .note {
            margin-top: 34px;
            background: rgba(255, 255, 255, 0.14);
            border: 1.5px solid rgba(255, 255, 255, 0.18);
            padding: 18px;
            border-radius: 22px;
            line-height: 1.7;
            font-size: 14px;
            font-weight: 800;
        }

        .form-card {
            padding: 46px;
        }

        .badge {
            display: inline-block;
            padding: 9px 22px;
            border: 2px solid rgba(201, 123, 42, 0.18);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.86);
            font-size: 13px;
            margin-bottom: 16px;
            font-weight: 900;
            color: #c97b2a;
            box-shadow: 0 8px 22px rgba(113, 73, 38, 0.10);
        }

        .form-card h2 {
            font-family: 'Baloo 2', cursive;
            font-size: 36px;
            line-height: 1.08;
            font-weight: 900;
            color: #7a4c22;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #7b5b42;
            line-height: 1.7;
            font-weight: 800;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 900;
            margin-bottom: 8px;
            color: var(--dark);
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 15px 18px;
            border-radius: 18px;
            border: 2px solid rgba(37, 49, 60, 0.10);
            background: white;
            outline: none;
            font-size: 15px;
            color: var(--dark);
            transition: 0.25s ease;
            font-weight: 800;
        }

        input:focus {
            border-color: rgba(33, 87, 216, 0.42);
            box-shadow: 0 0 0 4px rgba(33, 87, 216, 0.10);
        }

        .hint,
        .error {
            font-size: 12px;
            margin-top: 7px;
            font-weight: 800;
        }

        .hint {
            color: var(--muted);
        }

        .error {
            color: #9b3535;
        }

        .character-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .character-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .character-card {
            min-height: 106px;
            display: grid;
            place-items: center;
            border-radius: 22px;
            background: linear-gradient(180deg, #f8fff3 0%, #eaf9df 100%);
            border: 2px solid rgba(37, 49, 60, 0.08);
            box-shadow: inset 0 -5px 0 rgba(122, 76, 34, 0.06);
            cursor: pointer;
            transition: 0.22s ease;
        }

        .character-card img {
            width: 76px;
            height: 76px;
            object-fit: contain;
        }

        .character-option input:checked + .character-card {
            border-color: var(--accent-blue);
            background: #edf6ff;
            box-shadow: 0 0 0 4px rgba(33, 87, 216, 0.12), inset 0 -5px 0 rgba(33, 87, 216, 0.08);
            transform: translateY(-3px);
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .actions .btn {
            flex: 1;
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

        @media (max-width: 980px) {
            .form-shell {
                grid-template-columns: 1fr;
            }

            .side {
                padding: 38px;
            }
        }

        @media (max-width: 900px) {
            .navbar {
                width: 90%;
                top: 20px;
                padding: 14px 22px;
                border-radius: 32px;
            }

            .nav-left {
                gap: 16px;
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

            .page {
                padding-top: 112px;
            }

            .page-bg {
                background-image: url("{{ asset('images/support-room-bg-mobile.webp') }}");
            }
        }

        @media (max-width: 680px) {
            .page {
                padding: 96px 14px 0;
            }

            .navbar {
                width: 92%;
                top: 14px;
                padding: 14px 18px;
                border-radius: 24px;
            }

            .nav-left {
                display: none;
            }

            .nav-right {
                gap: 10px;
            }

            .nav-right .btn-outline {
                padding: 10px 14px;
            }

            .form-card,
            .side {
                padding: 30px 22px;
            }

            .character-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .actions {
                flex-direction: column;
            }

            .footer {
                margin: 0 -14px;
                padding: 32px 20px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
    <div class="page-bg"></div>

    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('anak.index') }}">Pilih Anak</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </div>

        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
            <span>FocusPlay</span>
        </a>

        <div class="nav-right">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-outline">Logout</button>
            </form>
        </div>
    </nav>

    <main class="page">
        <div class="container">
            <a href="{{ route('pilih-peran') }}" class="page-back">&larr; Kembali</a>

            <div class="form-shell">
                <section class="side">
                    <div>
                        <h1>Tambahkan profil <span>anak</span>.</h1>
                        <p>
                            Pilih karakter favorit anak, lalu simpan profilnya agar setiap sesi bermain
                            tersimpan sesuai nama dan avatar masing-masing.
                        </p>
                    </div>
                </section>

                <section class="form-card">
                    <span class="badge">Profil Anak</span>
                    <h2>Tambah Anak</h2>
                    <p class="subtitle">Masukkan data sederhana anak sebelum memulai permainan FocusPlay.</p>

                    <form action="{{ route('anak.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nama">Nama Anak</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Aira" required>
                            <p class="hint">Nama akan tampil pada halaman pilih anak.</p>
                            @error('nama')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="usia">Usia</label>
                            <input type="number" id="usia" name="usia" value="{{ old('usia') }}" placeholder="Contoh: 7" min="1">
                            <p class="hint">Usia boleh dikosongkan jika belum ingin diisi.</p>
                            @error('usia')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        @if ($karakterOptions->count() > 0)
                            <div class="form-group">
                                <label>Pilih Karakter</label>
                                <div class="character-grid">
                                    @foreach ($karakterOptions as $index => $karakter)
                                        <label class="character-option">
                                            <input
                                                type="radio"
                                                name="karakter"
                                                value="{{ $karakter['file'] }}"
                                                {{ old('karakter', $index === 0 ? $karakter['file'] : null) === $karakter['file'] ? 'checked' : '' }}>
                                            <span class="character-card">
                                                <img src="{{ asset('images/karakter/' . $karakter['file']) }}" alt="Karakter {{ $karakter['label'] }}">
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('karakter')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <div class="actions">
                            <a href="{{ route('pilih-peran') }}" class="btn btn-peach">Kembali</a>
                            <button type="submit" class="btn btn-green">Simpan Profil</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} FocusPlay - Media latihan atensi dan motorik halus anak.</p>
    </footer>
</body>

</html>
