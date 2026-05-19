<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anak - FocusPlay</title>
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
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page {
            width: 100%;
            max-width: 980px;
            background: rgba(255, 253, 247, .88);
            border-radius: 38px;
            box-shadow: 16px 18px 0 rgba(63, 70, 65, .16);
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            overflow: hidden;
            border: 1px solid rgba(63,70,65,.08);
        }

        .side {
            background: var(--dark);
            color: white;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 900;
            font-size: 22px;
        }

        .brand img {
            width: 48px;
            height: 48px;
            background: var(--white);
            border-radius: 50%;
            padding: 6px;
        }

        .side h1 {
            font-size: clamp(32px, 5vw, 50px);
            line-height: 1.1;
            margin-top: 40px;
        }

        .side h1 span {
            color: var(--yellow);
        }

        .side p {
            color: rgba(255,255,255,.78);
            line-height: 1.8;
            margin-top: 18px;
        }

        .note {
            background: rgba(255,255,255,.08);
            padding: 18px;
            border-radius: 22px;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-card {
            padding: 56px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .badge {
            width: max-content;
            padding: 8px 16px;
            border-radius: 999px;
            background: var(--sage);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .form-card h2 {
            font-size: 34px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 800;
            font-size: 14px;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 15px 18px;
            border-radius: 18px;
            border: 1.8px solid #e4dfd4;
            background: white;
            outline: none;
            font-size: 15px;
            color: var(--dark);
            transition: .25s ease;
        }

        input:focus {
            border-color: var(--sage-dark);
            box-shadow: 0 0 0 4px rgba(201, 216, 202, .55);
        }

        .hint {
            color: var(--muted);
            font-size: 12px;
            margin-top: 7px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 12px;
        }

        .btn {
            border: none;
            text-decoration: none;
            border-radius: 999px;
            padding: 14px 22px;
            font-weight: 900;
            cursor: pointer;
            transition: .25s ease;
            font-size: 14px;
            text-align: center;
        }

        .btn-dark {
            background: var(--dark);
            color: white;
            flex: 1;
            box-shadow: 0 7px 0 rgba(63,70,65,.24);
        }

        .btn-sage {
            background: var(--sage);
            color: var(--dark);
            flex: 1;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 0 rgba(63,70,65,.14);
        }

        @media (max-width: 820px) {
            .page {
                grid-template-columns: 1fr;
            }

            .side {
                padding: 34px;
            }

            .note {
                margin-top: 30px;
            }

            .form-card {
                padding: 38px 28px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 14px;
            }

            .page {
                border-radius: 28px;
            }

            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="page">
    <section class="side">
        <div>
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo FocusPlay">
                <span>FocusPlay</span>
            </div>

            <h1>Tambahkan profil <span>anak</span>.</h1>

            <p>
                Profil anak digunakan agar hasil permainan, skor, akurasi, durasi,
                dan riwayat sesi dapat tersimpan sesuai masing-masing anak.
            </p>
        </div>

        <div class="note">
            Gunakan nama yang mudah dikenali oleh pendamping agar proses memilih profil menjadi lebih cepat.
        </div>
    </section>

    <section class="form-card">
        <span class="badge">Profil Anak</span>

        <h2>Tambah Anak</h2>

        <p class="subtitle">
            Masukkan data sederhana anak sebelum memulai permainan FocusPlay.
        </p>

        <form action="{{ route('anak.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama">Nama Anak</label>
                <input type="text" id="nama" name="nama" placeholder="Contoh: Aira" required>
                <p class="hint">Nama akan tampil pada halaman pilih anak.</p>
            </div>

            <div class="form-group">
                <label for="usia">Usia</label>
                <input type="number" id="usia" name="usia" placeholder="Contoh: 7" min="1">
                <p class="hint">Usia boleh dikosongkan jika belum ingin diisi.</p>
            </div>

            <div class="actions">
                <a href="{{ route('anak.index') }}" class="btn btn-sage">Kembali</a>
                <button type="submit" class="btn btn-dark">Simpan Profil</button>
            </div>
        </form>
    </section>
</div>

</body>
</html>