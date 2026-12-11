@extends('premium.layout')

@section('title', 'Pilihan Paket Kredit')
@section('description', 'Kenali FocusPlay Premium. Pilihan paket kredit analisis AI untuk membantu orang tua memahami hasil permainan anak.')

@section('content')
    <div class="premium-actions">
        <a class="btn-kembali premium-back" href="{{ route('dashboard') }}" aria-label="Kembali ke dashboard">Kembali</a>
        <a class="premium-button premium-button-primary" href="#paket">Lihat paket kredit</a>
        @auth
            <a class="premium-button premium-button-outline" href="{{ route('premium.orders.index') }}">Riwayat Pembelian</a>
        @else
            <a class="premium-button premium-button-outline" href="{{ route('login') }}">Masuk untuk melihat riwayat</a>
        @endauth
    </div>

    <section class="premium-section" id="paket" aria-labelledby="pricing-title">
        <div class="premium-section-heading">
            <h1 id="pricing-title">Pilihan paket kredit</h1>
            <p>Semua paket menawarkan analisis AI yang sama. Pilih jumlah kredit yang sesuai dengan kebutuhan Anda.</p>
        </div>
        @unless ($qrisAvailable)
            <p class="premium-feedback">QRIS belum tersedia. Anda dapat membuat pesanan dan membayarnya setelah kode merchant tersedia.</p>
        @endunless
        @error('package')
            <p class="premium-feedback premium-error" role="alert">{{ $message }}</p>
        @enderror

        <div class="premium-plans">
            @foreach ($packages as $code => $package)
                @php($recommended = $package['recommended'] ?? false)
                <article @class(['premium-plan', 'premium-panel', 'premium-plan-family' => $recommended]) aria-labelledby="{{ $code }}-title">
                    <h2 id="{{ $code }}-title">{{ $package['name'] }}</h2>
                    @if ($recommended)
                        <p class="premium-recommendation">Paling direkomendasikan</p>
                    @endif
                    <p class="premium-plan-description">{{ $package['description'] }}</p>
                    <p class="premium-price">Rp{{ number_format($package['price'], 0, ',', '.') }}</p>
                    <p class="premium-credit"><strong>{{ $package['credits'] }}</strong> kredit analisis AI</p>
                    @php($unitPrice = $package['price'] / $package['credits'])
                    <p class="premium-unit-price">Rp{{ number_format($unitPrice, fmod($unitPrice, 1) === 0.0 ? 0 : 2, ',', '.') }} per kredit</p>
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

    <div class="premium-guide premium-section">
        <section class="premium-panel premium-benefits" aria-labelledby="benefits-title" id="fitur">
            <h2 id="benefits-title">Manfaat analisis AI</h2>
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
            <p class="premium-ai-note">Gunakan catatan AI sebagai pendamping latihan. Diagnosis dan penilaian klinis tetap menjadi peran tenaga profesional.</p>
        </section>
        <section class="premium-panel premium-credit-guide" id="kredit" aria-labelledby="credits-title">
            <h2 id="credits-title">Cara menggunakan kredit</h2>
            <p>Gunakan satu kredit untuk membuat laporan AI dari satu sesi permainan.</p>
            <ol>
                <li><strong>Pilih paket kredit.</strong> Sesuaikan jumlahnya dengan kebutuhan analisis keluarga.</li>
                <li><strong>Gunakan untuk analisis AI.</strong> Kredit ditujukan untuk mendapatkan catatan dari hasil permainan anak.</li>
                <li><strong>Baca dan dampingi.</strong> Jadikan catatan sebagai bahan pertimbangan untuk latihan berikutnya.</li>
            </ol>
            <p class="premium-caption">Membuka ulang laporan yang sudah tersimpan tidak memakai kredit lagi.</p>
        </section>
    </div>

    <section class="premium-panel premium-payment premium-section" aria-labelledby="payment-title">
        <div>
            <h2 id="payment-title">Pembayaran QRIS</h2>
            <p>Lihat total pesanan di checkout. Jika kode merchant tersedia, pindai dari aplikasi pembayaran Anda.</p>
        </div>
        <div class="premium-payment-note">
            <strong>{{ $qrisAvailable ? 'Bukti diperiksa secara manual' : 'QRIS belum tersedia' }}</strong>
            <p>{{ $qrisAvailable ? 'Setelah membayar, unggah bukti dan pantau status pesanan di riwayat pembelian.' : 'Tunggu hingga kode merchant tampil di checkout sebelum membayar.' }}</p>
        </div>
    </section>

    <section class="premium-faq premium-section" id="faq" aria-labelledby="faq-title">
        <div class="premium-section-heading">
            <h2 id="faq-title">Pertanyaan umum</h2>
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
@endsection
