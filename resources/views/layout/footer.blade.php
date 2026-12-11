@once
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
@endonce

<footer class="footer">
    <div class="footer-inner">
        <div>
            <a href="{{ route('home') }}" class="footer-brand">
                <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
                <span>FocusPlay</span>
            </a>
            <p class="footer-copy">
                Media latihan atensi dan motorik halus anak melalui permainan sederhana,
                adaptif, dan mudah didampingi orang tua.
            </p>
        </div>

        <div class="footer-col">
            <h3>Navigasi</h3>
            <div class="footer-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ $footerSectionUrl ?? '' }}#fitur">Fitur</a>
                <a href="{{ $footerSectionUrl ?? '' }}#faq">FAQ</a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Kontak</h3>
            <div class="footer-links">
                <a href="mailto:focusplay@gmail.com">focusplay@gmail.com</a>
                <a href="tel:+6281234567890">+62 812-3456-7890</a>
                <a href="https://instagram.com/focusplay" target="_blank" rel="noopener">@focusplay</a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} FocusPlay. Semua hak dilindungi.</span>
        <a href="{{ $footerSectionUrl ?? '' }}#faq">Pusat Bantuan</a>
    </div>
</footer>
