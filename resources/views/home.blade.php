<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocusPlay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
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
                    <img src="{{ asset('images/games/game-pasang-kartu.png') }}" alt="Game Kartu Ingatan">
                    <h3>Kartu Ingatan</h3>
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
