<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
            --danger: #d96b6b;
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: var(--dark);
        }

        .login-wrapper {
            width: 100%;
            max-width: 980px;
            min-height: 620px;
            background: rgba(255, 253, 247, .86);
            border-radius: 38px;
            box-shadow: 16px 18px 0 rgba(63, 70, 65, .16);
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border: 1px solid rgba(63, 70, 65, .08);
        }

        .login-hero {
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
            font-size: 22px;
            font-weight: 900;
        }

        .brand img {
            width: 48px;
            height: 48px;
            background: var(--white);
            border-radius: 50%;
            padding: 6px;
        }

        .login-hero h1 {
            font-size: clamp(34px, 5vw, 52px);
            line-height: 1.08;
            margin-top: 40px;
        }

        .login-hero h1 span {
            color: var(--yellow);
        }

        .login-hero p {
            color: rgba(255, 255, 255, .78);
            line-height: 1.8;
            margin-top: 18px;
            max-width: 390px;
        }

        .hero-note {
            background: rgba(255, 255, 255, .08);
            padding: 18px;
            border-radius: 22px;
            font-size: 14px;
            line-height: 1.7;
        }

        .login-card {
            padding: 52px 46px;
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

        .login-card h2 {
            font-size: 34px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .form-group input {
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

        .form-group input:focus {
            border-color: var(--sage-dark);
            box-shadow: 0 0 0 4px rgba(201, 216, 202, .55);
        }

        .btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 15px 20px;
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
            transition: .25s ease;
        }

        .btn-primary {
            background: var(--dark);
            color: white;
            box-shadow: 0 7px 0 rgba(63, 70, 65, .24);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            background: #2f3531;
        }

        .btn-google {
            background: white;
            color: var(--dark);
            border: 1.8px solid #e4dfd4;
            margin-bottom: 18px;
        }

        .btn-google:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 0 rgba(63, 70, 65, .12);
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
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            margin: 22px 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #ded8cc;
        }

        .register-text {
            text-align: center;
            margin-top: 24px;
            color: var(--muted);
            font-size: 14px;
        }

        .register-text a {
            color: var(--dark);
            font-weight: 900;
            text-decoration: none;
        }

        .toast {
            position: fixed;
            top: 24px;
            right: 24px;
            max-width: 360px;
            padding: 16px 18px;
            border-radius: 20px;
            background: var(--white);
            box-shadow: 0 16px 40px rgba(63, 70, 65, .18);
            display: flex;
            gap: 12px;
            align-items: flex-start;
            transform: translateX(120%);
            opacity: 0;
            transition: .35s ease;
            z-index: 999;
            border-left: 7px solid var(--sage-dark);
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
            background: var(--sage);
            font-weight: 900;
        }

        .toast.error .toast-icon {
            background: #f5cccc;
        }

        .toast.success .toast-icon {
            background: #d8efd9;
        }

        .toast-title {
            font-weight: 900;
            margin-bottom: 4px;
        }

        .toast-message {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 820px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .login-hero {
                padding: 34px;
            }

            .hero-note {
                margin-top: 28px;
            }

            .login-card {
                padding: 38px 28px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 14px;
            }

            .login-wrapper {
                border-radius: 28px;
            }

            .toast {
                left: 16px;
                right: 16px;
                max-width: none;
            }
        }
    </style>
</head>

<body>

    <div class="toast" id="toast">
        <div class="toast-icon" id="toastIcon">!</div>
        <div>
            <div class="toast-title" id="toastTitle">Pesan</div>
            <div class="toast-message" id="toastMessage">Isi pesan</div>
        </div>
    </div>

    <div class="login-wrapper">
        <section class="login-hero">
            <div>
                <div class="brand">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo FocusPlay">
                    <span>FocusPlay</span>
                </div>

                <h1>Masuk dan lanjutkan <span>latihan fokus</span> anak.</h1>

                <p>
                    Kelola profil anak, mulai permainan adaptif, dan pantau hasil sesi bermain
                    melalui dashboard orang tua.
                </p>
            </div>

            <div class="hero-note">
                FocusPlay digunakan sebagai media latihan dan pemantauan ringan, bukan alat diagnosis medis.
            </div>
        </section>

        <section class="login-card">
            <span class="badge">Selamat Datang</span>

            <h2>Login Akun</h2>

            <p class="subtitle">
                Masuk menggunakan Google atau email yang sudah terdaftar.
            </p>

            <button id="googleLogin" class="btn btn-google">
                Login dengan Google
            </button>

            <div class="divider">atau login dengan email</div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" placeholder="Masukkan email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="Masukkan password">
            </div>

            <button id="emailLogin" class="btn btn-primary">
                Login
            </button>

            <p class="register-text">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        </section>
    </div>

    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
        import {
            getAuth,
            GoogleAuthProvider,
            signInWithPopup,
            signInWithEmailAndPassword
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

        const googleBtn = document.getElementById('googleLogin');
        const emailBtn = document.getElementById('emailLogin');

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
                'auth/invalid-email': 'Format email tidak valid.',
                'auth/user-not-found': 'Akun dengan email ini tidak ditemukan.',
                'auth/wrong-password': 'Password yang dimasukkan salah.',
                'auth/invalid-credential': 'Email atau password salah.',
                'auth/popup-closed-by-user': 'Login Google dibatalkan.',
                'auth/network-request-failed': 'Koneksi internet bermasalah.',
                'auth/too-many-requests': 'Terlalu banyak percobaan login. Coba lagi nanti.'
            };

            return messages[errorCode] || 'Terjadi kesalahan saat login. Coba lagi.';
        }

        async function sendTokenToLaravel(user) {
            const idToken = await user.getIdToken();

            const response = await fetch("{{ route('firebase.login') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    idToken: idToken
                })
            });

            const data = await response.json();

            if (data.success) {
                showToast('success', 'Login berhasil', 'Kamu akan diarahkan ke dashboard.');

                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 900);
            } else {
                showToast('error', 'Login gagal', data.message || 'Akun belum bisa diproses.');
            }
        }

        googleBtn.addEventListener('click', async function() {
            try {
                setLoading(googleBtn, true, 'Login dengan Google');

                const result = await signInWithPopup(auth, provider);
                await sendTokenToLaravel(result.user);
            } catch (error) {
                showToast('error', 'Login Google gagal', firebaseErrorMessage(error.code));
            } finally {
                setLoading(googleBtn, false, 'Login dengan Google');
            }
        });

        emailBtn.addEventListener('click', async function() {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!email || !password) {
                showToast('error', 'Data belum lengkap', 'Email dan password wajib diisi.');
                return;
            }

            try {
                setLoading(emailBtn, true, 'Login');

                const result = await signInWithEmailAndPassword(auth, email, password);
                await sendTokenToLaravel(result.user);
            } catch (error) {
                showToast('error', 'Login gagal', firebaseErrorMessage(error.code));
            } finally {
                setLoading(emailBtn, false, 'Login');
            }
        });
    </script>

</body>

</html>