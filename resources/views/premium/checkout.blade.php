@extends('premium.layout')

@section('title', 'Detail pesanan')

@section('content')
    <a class="btn-kembali premium-back" href="{{ route('premium.orders.index') }}" aria-label="Kembali ke riwayat pembelian">Kembali</a>
    <header class="premium-hero">
        <p class="premium-badge">FocusPlay Premium</p>
        <h1>Detail pesanan</h1>
    </header>

    @if (session('premium_success'))
        <p class="premium-feedback premium-success" role="status">{{ session('premium_success') }}</p>
    @endif

    @if ($errors->any())
        <div class="premium-feedback premium-error" role="alert">
            <p><strong>Bukti belum terkirim.</strong></p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="premium-checkout">
        <section class="premium-panel" aria-labelledby="order-summary">
            <h2 id="order-summary">Ringkasan pesanan</h2>
            <dl class="premium-order-facts">
                <div><dt>Nomor pesanan</dt><dd>{{ $order->order_number }}</dd></div>
                <div><dt>Paket</dt><dd>{{ $order->package_name }}</dd></div>
                <div><dt>Jumlah kredit</dt><dd>{{ $order->credits }} kredit AI</dd></div>
                <div><dt>Total pembayaran</dt><dd class="premium-order-total">Rp{{ number_format($order->price, 0, ',', '.') }}</dd></div>
                <div><dt>Metode pembayaran</dt><dd>QRIS</dd></div>
                <div><dt>Status</dt><dd>{{ $order->statusLabel() }}</dd></div>
                @if ($order->claimed_paid_at)
                    <div><dt>Waktu pembayaran yang dilaporkan</dt><dd>{{ $order->claimed_paid_at->setTimezone('Asia/Makassar')->format('d/m/Y H:i') }} WITA</dd></div>
                @endif
            </dl>
        </section>

        <section class="premium-panel" aria-labelledby="order-payment">
            <h2 id="order-payment">Pembayaran QRIS</h2>
            @if ($qrisAvailable)
                <img class="premium-qris-image" src="{{ route('premium.orders.qris', $order->order_number) }}" alt="Pindai kode QRIS merchant FocusPlay">
                <ol class="premium-order-instructions">
                    <li>Pindai kode dari aplikasi pembayaran Anda dan periksa nama merchant.</li>
                    <li>Masukkan total sesuai ringkasan pesanan, lalu simpan bukti pembayaran.</li>
                    <li>Isi waktu pembayaran dan unggah bukti agar pesanan dapat diperiksa.</li>
                </ol>
                <form class="premium-proof-form" method="POST" action="{{ route('premium.orders.proof', $order->order_number) }}" enctype="multipart/form-data">
                    @csrf
                    <label for="paid-at">Waktu pembayaran (WITA)</label>
                    <input id="paid-at" name="paid_at" type="datetime-local" value="{{ old('paid_at') }}" @error('paid_at') aria-invalid="true" @enderror required>
                    <label for="payment-proof">Bukti pembayaran</label>
                    <p id="proof-format">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    <input id="payment-proof" name="proof" type="file" accept=".jpg,.jpeg,.png,.webp" aria-describedby="proof-format" @error('proof') aria-invalid="true" @enderror required>
                    <button class="premium-button premium-button-primary" type="submit" data-proof-submit hidden>Konfirmasi pembayaran</button>
                    <noscript><button class="premium-button premium-button-primary" type="submit">Konfirmasi pembayaran</button></noscript>
                </form>
            @elseif ($order->acceptsProof())
                <p class="premium-feedback"><strong>QRIS belum tersedia.</strong> Tunggu hingga kode merchant tampil di halaman ini sebelum membayar atau mengirim bukti.</p>
            @elseif ($order->status === \App\Models\PremiumOrder::PENDING_VERIFICATION)
                <p>Bukti pembayaran sudah diterima. Pantau status pemeriksaan di riwayat pembelian.</p>
            @elseif ($order->status === \App\Models\PremiumOrder::APPROVED)
                <p><strong>{{ $order->credits }} kredit AI telah ditambahkan ke akun Anda.</strong></p>
            @elseif ($order->review?->rejection_reason)
                <p><strong>Alasan penolakan</strong> {{ $order->review->rejection_reason }}</p>
            @else
                <p>Status pembayaran pesanan ini: <strong>{{ $order->statusLabel() }}</strong>.</p>
            @endif
        </section>
    </div>
@endsection
