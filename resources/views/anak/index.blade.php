<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pilih Anak - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root {
            --dark: #3f4641;
            --cream: #f8f4ea;
            --sage: #c9d8ca;
            --sage-dark: #9daf9f;
            --yellow: #efc86f;
            --peach: #e8b58d;
            --muted: #6c756f;
            --white: #fffdf7;
            --success: #6fae75;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 18%, rgba(239, 200, 111, .35), transparent 26%),
                radial-gradient(circle at 88% 12%, rgba(232, 181, 141, .35), transparent 28%),
                var(--cream);
            color: var(--dark);
            padding: 28px;
        }

        .page {
            max-width: 1100px;
            margin: 0 auto;
        }

        .topbar {
            background: rgba(255, 253, 247, .85);
            border-radius: 999px;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(63, 70, 65, .08);
            margin-bottom: 42px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            font-size: 20px;
        }

        .brand img {
            width: 42px;
            height: 42px;
            background: white;
            border-radius: 50%;
            padding: 5px;
        }

        .nav-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn {
            border: none;
            text-decoration: none;
            border-radius: 999px;
            padding: 12px 20px;
            font-weight: 800;
            cursor: pointer;
            transition: .25s ease;
            font-size: 14px;
            display: inline-block;
        }

        .btn-dark {
            background: var(--dark);
            color: white;
        }

        .btn-sage {
            background: var(--sage);
            color: var(--dark);
        }

        .btn-outline {
            background: transparent;
            border: 1.6px solid var(--dark);
            color: var(--dark);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 0 rgba(63, 70, 65, .14);
        }

        .hero {
            text-align: center;
            margin-bottom: 34px;
        }

        .badge {
            display: inline-block;
            padding: 9px 18px;
            border-radius: 999px;
            background: var(--sage);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 54px);
            line-height: 1.1;
            margin-bottom: 14px;
        }

        .hero h1 span {
            color: var(--sage-dark);
        }

        .hero p {
            max-width: 650px;
            margin: 0 auto;
            color: var(--muted);
            line-height: 1.8;
        }

        .success-alert {
            max-width: 720px;
            margin: 0 auto 26px;
            background: #e3f3e4;
            color: #3d7443;
            border-left: 7px solid var(--success);
            padding: 16px 20px;
            border-radius: 20px;
            font-weight: 700;
        }

        .child-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 34px;
        }

        .child-card {
            background: var(--white);
            border-radius: 32px;
            padding: 26px;
            text-decoration: none;
            color: var(--dark);
            box-shadow: 10px 12px 0 rgba(63, 70, 65, .16);
            border: 1px solid rgba(63, 70, 65, .08);
            transition: .25s ease;
            min-height: 220px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .child-card:hover {
            transform: translateY(-8px);
            box-shadow: 12px 16px 0 rgba(63, 70, 65, .18);
        }

        .avatar {
            width: 72px;
            height: 72px;
            border-radius: 24px;
            background: var(--sage);
            display: grid;
            place-items: center;
            font-size: 32px;
            margin-bottom: 18px;
        }

        .child-card:nth-child(2n) .avatar {
            background: #f1ddb8;
        }

        .child-card:nth-child(3n) .avatar {
            background: #efbf96;
        }

        .child-card h3 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .child-card p {
            color: var(--muted);
            font-size: 15px;
        }

        .play-label {
            margin-top: 20px;
            background: var(--dark);
            color: white;
            padding: 12px;
            border-radius: 999px;
            text-align: center;
            font-weight: 900;
        }

        .empty-box {
            max-width: 620px;
            margin: 34px auto 0;
            background: var(--white);
            border-radius: 32px;
            padding: 42px;
            text-align: center;
            box-shadow: 10px 12px 0 rgba(63, 70, 65, .14);
        }

        .empty-box .icon {
            font-size: 46px;
            margin-bottom: 14px;
        }

        .empty-box h3 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        .empty-box p {
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 24px;
        }

        @media (max-width: 900px) {
            .child-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .topbar {
                border-radius: 28px;
                flex-direction: column;
                gap: 16px;
            }

            .nav-actions {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        @media (max-width: 620px) {
            body {
                padding: 18px;
            }

            .child-grid {
                grid-template-columns: 1fr;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .nav-actions,
            .nav-actions form {
                width: 100%;
            }

            .topbar {
                align-items: stretch;
            }

            .brand {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <div class="page">

        <div class="topbar">
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo FocusPlay">
                <span>FocusPlay</span>
            </div>

            <div class="nav-actions">
                <a href="{{ route('dashboard') }}" class="btn btn-sage">Dashboard Orang Tua</a>
                <a href="{{ route('anak.create') }}" class="btn btn-dark">+ Tambah Anak</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline">Logout</button>
                </form>
            </div>
        </div>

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

            <a href="{{ route('anak.bermain', $anak->id) }}" class="child-card">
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
            <a href="{{ route('anak.create') }}" class="btn btn-dark">+ Tambah Anak</a>
        </div>
        @endforelse

    </div>

</body>

</html>