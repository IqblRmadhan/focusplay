<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kenali FocusPlay Premium. Pilihan paket kredit analisis AI untuk membantu orang tua memahami hasil permainan anak.">
    <title>FocusPlay Premium | Temani Anak, Pahami Prosesnya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    <script src="{{ asset('js/premium.js') }}" defer></script>
</head>
<body class="site-navbar-page premium-page">
    <a class="premium-skip" href="#konten">Lewati navigasi</a>

    <nav class="navbar" aria-label="Navigasi utama">
        <div class="nav-left">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('premium.index') }}" aria-current="page">Premium</a>
        </div>
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="" width="44" height="44">
            <span>FocusPlay</span>
        </a>
        <div class="nav-right">
            <a href="#paket">Pilihan paket</a>
            <a href="#faq">FAQ</a>
        </div>
        <button type="button" class="hamburger" id="premium-menu-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="premium-mobile-menu">
            <span></span><span></span><span></span>
        </button>
    </nav>
    <div class="mobile-menu" id="premium-mobile-menu" inert>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('premium.index') }}" aria-current="page">Premium</a>
        <a href="#paket">Pilihan paket</a>
        <a href="#faq">FAQ</a>
    </div>

    <main class="premium-main" id="konten">
        <a class="premium-back" href="{{ route('dashboard') }}">Kembali ke dashboard</a>

        <section class="premium-hero" aria-labelledby="premium-title">
            <div class="premium-intro">
                <p class="premium-eyebrow">FocusPlay Premium</p>
                <h1 id="premium-title">Temani bermain.<br><span>Pahami prosesnya.</span></h1>
                <p class="premium-lead">Di balik setiap sesi bermain, ada proses belajar anak. FocusPlay AI membantu Anda membaca hasilnya dan menemukan langkah kecil untuk mendampingi latihan berikutnya.</p>
                <a class="premium-button premium-button-primary" href="#paket">Lihat paket kredit</a>
                @if ($aiCreditBalance !== null)
                    <a class="premium-button premium-button-outline" href="{{ route('premium.orders.index') }}">Riwayat Pembelian</a>
                    <p class="premium-caption">Saldo analisis AI Anda <strong>{{ number_format($aiCreditBalance, 0, ',', '.') }} kredit</strong>.</p>
                @else
                    <a class="premium-button premium-button-outline" href="{{ route('login') }}">Masuk untuk melihat riwayat</a>
                @endif
            </div>
            <aside class="premium-benefits" aria-labelledby="benefits-title" id="fitur">
                <p class="premium-eyebrow">Dari hasil bermain ke langkah berikutnya</p>
                <h2 id="benefits-title">Lebih mudah memahami<br>latihan si kecil.</h2>
                <dl>
                    <div>
                        <dt>Catatan yang mudah dipahami</dt>
                        <dd>Ringkasan performa dari data permainan, seperti akurasi, durasi, dan fase latihan.</dd>
                    </div>
                    <div>
                        <dt>Ide untuk mendampingi</dt>
                        <dd>Saran sederhana bagi orang tua untuk menemani anak berlatih secara bertahap.</dd>
                    </div>
                    <div>
                        <dt>Ritme bermain yang nyaman</dt>
                        <dd>Masukan tentang waktu bermain sebagai bahan pertimbangan sesi berikutnya.</dd>
                    </div>
                </dl>
                <p class="premium-ai-note">Analisis AI adalah catatan pendampingan, bukan diagnosis atau pengganti penilaian tenaga profesional.</p>
            </aside>
        </section>

        <section class="premium-pricing premium-section" id="paket" aria-labelledby="pricing-title">
            <div class="premium-section-heading">
                <p class="premium-eyebrow">Pilihan paket</p>
                <h2 id="pricing-title">Ruang untuk setiap kebutuhan keluarga.</h2>
                <p>Semua paket menawarkan analisis AI yang sama. Pilih jumlah kredit yang sesuai dengan kebutuhan Anda.</p>
            </div>
            @unless ($qrisAvailable)
                <p class="premium-availability">QRIS belum tersedia. Anda dapat membuat pesanan dan membayarnya setelah kode merchant tersedia.</p>
            @endunless
            @error('package')
                <p class="premium-availability" role="alert">{{ $message }}</p>
            @enderror

            <div class="premium-plans">
                @foreach ($packages as $code => $package)
                @php($recommended = $package['recommended'] ?? false)
                <article @class(['premium-plan', 'premium-plan-family' => $recommended]) aria-labelledby="{{ $code }}-title">
                    @if ($recommended)
                        <p class="premium-recommendation">Paling direkomendasikan</p>
                    @endif
                    <div class="premium-plan-heading">
                        <h3 id="{{ $code }}-title">{{ $package['name'] }}</h3>
                        <p>{{ $package['description'] }}</p>
                    </div>
                    <p class="premium-price">Rp{{ number_format($package['price'], 0, ',', '.') }}</p>
                    <p class="premium-credit"><strong>{{ $package['credits'] }}</strong> kredit analisis AI</p>
                    @php($unitPrice = $package['price'] / $package['credits'])
                    <p class="premium-unit-price">Rp{{ number_format($unitPrice, fmod($unitPrice, 1) === 0.0 ? 0 : 2, ',', '.') }} per kredit</p>
                    <ul>
                        <li>Ringkasan hasil permainan</li>
                        <li>Saran pendampingan orang tua</li>
                        <li>Masukan waktu bermain</li>
                    </ul>
                    @auth
                        <form class="premium-package-action" method="POST" action="{{ route('premium.orders.store') }}">
                            @csrf
                            <button type="submit" name="package" value="{{ $code }}" class="premium-button {{ $recommended ? 'premium-button-primary' : 'premium-button-outline' }}">Pilih {{ $package['name'] }}</button>
                        </form>
                    @else
                        <a class="premium-button {{ $recommended ? 'premium-button-primary' : 'premium-button-outline' }}" href="{{ route('login') }}">Masuk untuk pilih {{ $package['name'] }}</a>
                    @endauth
                </article>
                @endforeach
            </div>
        </section>

        <section class="premium-explainer premium-section" id="kredit" aria-labelledby="credits-title">
            <div class="premium-credit-guide">
                <p class="premium-eyebrow">Mengenal kredit</p>
                <h2 id="credits-title">Kredit untuk analisis,<br>sesuai kebutuhan Anda.</h2>
                <p>Gunakan satu kredit untuk membuat laporan AI dari satu sesi permainan.</p>
                <ol>
                    <li><strong>Pilih paket kredit.</strong> Sesuaikan jumlahnya dengan kebutuhan analisis keluarga.</li>
                    <li><strong>Gunakan untuk analisis AI.</strong> Kredit ditujukan untuk mendapatkan catatan dari hasil permainan anak.</li>
                    <li><strong>Baca dan dampingi.</strong> Jadikan catatan sebagai bahan pertimbangan untuk latihan berikutnya.</li>
                </ol>
                <p class="premium-caption">Membuka ulang laporan yang sudah tersimpan tidak memakai kredit lagi.</p>
            </div>
            <aside class="premium-payment" aria-labelledby="payment-title">
                <span class="premium-payment-label">Pembayaran</span>
                <h2 id="payment-title">Pembayaran QRIS</h2>
                <p>Lihat total pesanan di checkout. Jika kode merchant tersedia, pindai dari aplikasi pembayaran Anda.</p>
                <div class="premium-payment-note">
                    <strong>{{ $qrisAvailable ? 'Bukti diperiksa secara manual' : 'QRIS belum tersedia' }}</strong>
                    <p>{{ $qrisAvailable ? 'Setelah membayar, unggah bukti dan pantau status pesanan di riwayat pembelian.' : 'Tunggu hingga kode merchant tampil di checkout sebelum membayar.' }}</p>
                </div>
                <a class="premium-text-link" href="#faq">Baca pertanyaan tentang paket</a>
            </aside>
        </section>

        <section class="premium-faq premium-section" id="faq" aria-labelledby="faq-title">
            <div>
                <p class="premium-eyebrow">Tanya jawab</p>
                <h2 id="faq-title">Sebelum memilih paket.</h2>
                <p>Kenali analisis AI dan cara menggunakan kredit FocusPlay.</p>
            </div>
            <div class="premium-questions">
                <details>
                    <summary>Apa yang diberikan analisis AI FocusPlay?</summary>
                    <p>Analisis AI menyusun catatan singkat dari hasil permainan anak, disertai apresiasi, saran pendampingan, dan masukan waktu bermain. Catatan membantu orang tua memahami sesi latihan dan tidak memberikan diagnosis.</p>
                </details>
                <details>
                    <summary>Apa perbedaan Starter, Family, dan Plus?</summary>
                    <p>Paket berbeda pada harga dan jumlah kredit. Jenis analisis AI yang ditawarkan sama pada semua paket.</p>
                </details>
                <details>
                    <summary>Berapa kredit yang dipakai untuk satu analisis?</summary>
                    <p>Satu laporan yang berhasil dibuat memakai satu kredit. Kredit dikembalikan jika analisis gagal.</p>
                </details>
                <details>
                    <summary>Apakah kredit memiliki masa berlaku?</summary>
                    <p>Ketentuan masa berlaku kredit akan diumumkan saat layanan tersedia. Anda dapat melihat pilihan paket terlebih dahulu tanpa melakukan pembelian.</p>
                </details>
                <details>
                    <summary>Apakah saya sudah bisa membayar melalui QRIS?</summary>
                    <p>{{ $qrisAvailable ? 'Ya, gunakan kode merchant yang tampil di checkout. Bukti yang diunggah akan menunggu pemeriksaan admin.' : 'QRIS belum tersedia. Anda bisa membuat pesanan dan kembali ke checkout saat kode merchant sudah tampil.' }}</p>
                </details>
                <details>
                    <summary>Apakah harus membeli paket untuk tetap bermain?</summary>
                    <p>Permainan dan statistik dasar gratis. Kredit hanya dipakai saat Anda meminta laporan AI baru.</p>
                </details>
            </div>
        </section>

        <div class="premium-return">
            <p>Latihan kecil hari ini, bekal untuk langkah berikutnya.</p>
            <a class="premium-button premium-button-outline" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
        </div>
    </main>

    <footer class="premium-footer">
        <a href="{{ route('home') }}">FocusPlay</a>
        <p>Teman bermain anak. Pendamping belajar keluarga.</p>
        <span>&copy; {{ date('Y') }} FocusPlay</span>
    </footer>

</body>
</html>
