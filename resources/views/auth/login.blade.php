<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth-login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
</head>

<body class="site-navbar-page">
    <div class="auth-bg"></div>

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
        <a href="{{ route('register') }}" class="btn-mobile-daftar">Daftar</a>
    </div>

    <main class="auth-page">
        <div class="auth-container">
            <section class="auth-hero">
                <div class="hero-content">
                    <span class="hero-badge">Selamat Datang Kembali</span>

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

            <section class="auth-card">
                <span class="form-badge">Login Akun</span>

                <h2>Masuk Akun</h2>

                <p class="subtitle">
                    Masuk menggunakan Google atau email yang sudah terdaftar di FocusPlay.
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
                    <div class="password-field">
                        <input type="password" id="password" placeholder="Masukkan password">
                        <button type="button" class="toggle-password" data-target="password" aria-label="Lihat password">👁</button>
                    </div>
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
    </main>

    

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

        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const input = document.getElementById(this.dataset.target);
                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';
                this.innerText = isPassword ? '🙈' : '👁';
                this.setAttribute('aria-label', isPassword ? 'Tutup password' : 'Lihat password');
            });
        });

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
                showToast('success', 'Login berhasil', 'Kamu akan diarahkan ke halaman pilih peran.');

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
    @include('layout.footer')
</body>

</html>
