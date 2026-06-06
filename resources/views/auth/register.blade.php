<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth-register.css') }}">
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
        <a href="{{ route('register') }}">Daftar</a>
        <a href="{{ route('login') }}" class="btn-mobile-daftar">Login</a>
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
    @include('layout.footer')
</body>

</html>
