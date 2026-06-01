@once
    <style>
        .footer {
            position: relative;
            z-index: 5;
            background: #ffffff;
            color: #25313c;
            padding: 54px 48px 28px;
            border-top: 1px solid rgba(37, 49, 60, 0.10);
            box-shadow: 0 -18px 48px rgba(37, 49, 60, 0.08);
        }

        .footer-inner {
            width: min(1120px, 100%);
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(260px, 1.4fr) repeat(2, minmax(160px, 0.8fr));
            gap: 36px;
            align-items: start;
        }

        .footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #17212b;
            text-decoration: none;
            font-size: 22px;
            font-weight: 950;
            margin-bottom: 16px;
        }

        .footer-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .footer-copy {
            max-width: 430px;
            color: #5a6875;
            font-size: 14px;
            line-height: 1.7;
            font-weight: 650;
        }

        .footer-col h3 {
            margin-bottom: 14px;
            color: #17212b;
            font-size: 14px;
            font-weight: 950;
            letter-spacing: 0.02em;
        }

        .footer-links {
            display: grid;
            gap: 10px;
        }

        .footer-links a,
        .footer-links span {
            color: #5a6875;
            text-decoration: none;
            font-size: 14px;
            font-weight: 750;
            line-height: 1.5;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: #1f8bcb;
        }

        .footer-bottom {
            width: min(1120px, 100%);
            margin: 38px auto 0;
            padding-top: 22px;
            border-top: 1px solid rgba(37, 49, 60, 0.10);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            color: #7a8793;
            font-size: 13px;
            font-weight: 750;
        }

        .footer-bottom a {
            color: #5a6875;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-bottom a:hover {
            color: #1f8bcb;
        }

        @media (max-width: 640px) {
            .footer {
                padding: 42px 20px 24px;
            }

            .footer-inner {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .footer-bottom {
                margin-top: 30px;
                flex-direction: column;
                align-items: flex-start;
                font-size: 12px;
            }
        }
    </style>
@endonce

<footer class="footer">
    <div class="footer-inner">
        <div>
            <a href="#home" class="footer-brand">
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
                <a href="#home">Home</a>
                <a href="#fitur">Fitur</a>
                <a href="#faq">FAQ</a>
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
        <a href="#faq">Pusat Bantuan</a>
    </div>
</footer>
