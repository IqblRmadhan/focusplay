@extends('admin.layout')

@section('title', 'Detail pembayaran')

@section('content')
    <a class="premium-back" href="{{ route('admin.payments.index') }}">Kembali ke daftar pembayaran</a>
    <div class="admin-heading">
        <h1>Detail pembayaran</h1>
        <p>{{ $order->order_number }} <span class="admin-status">{{ $order->statusLabel() }}</span></p>
    </div>

    <div class="admin-summary">
        <section class="premium-order-card" aria-labelledby="order-facts">
            <h2 id="order-facts">Ringkasan pesanan</h2>
            <dl class="premium-order-facts">
                <div><dt>Pembeli</dt><dd>{{ $order->user->name }}</dd></div>
                <div><dt>Email</dt><dd>{{ $order->user->email }}</dd></div>
                <div><dt>Paket</dt><dd>{{ $order->package_name }}</dd></div>
                <div><dt>Total</dt><dd class="premium-order-total">Rp{{ number_format($order->price, 0, ',', '.') }}</dd></div>
                <div><dt>Kredit</dt><dd>{{ $order->credits }} kredit AI</dd></div>
                <div><dt>Pesanan dibuat</dt><dd>{{ $order->created_at->format('d/m/Y H:i') }} WITA</dd></div>
                <div>
                    <dt>Waktu bayar menurut pembeli</dt>
                    <dd>{{ $order->claimed_paid_at ? $order->claimed_paid_at->format('d/m/Y H:i').' WITA' : 'Belum dilaporkan' }}</dd>
                </div>
            </dl>
        </section>

        <section class="premium-order-card" aria-labelledby="proof-heading">
            <h2 id="proof-heading">Bukti dari pembeli</h2>
            @if ($hasProof)
                <img class="admin-proof" src="{{ route('admin.payments.proof', $order->order_number) }}" alt="Bukti pembayaran pesanan {{ $order->order_number }}">
                <a class="premium-text-link" href="{{ route('admin.payments.proof', $order->order_number) }}">Buka gambar ukuran penuh</a>
            @else
                <p>Bukti pembayaran belum tersedia.</p>
            @endif
        </section>
    </div>

    @if ($order->status === \App\Models\PremiumOrder::PENDING_VERIFICATION)
        <section class="admin-review" aria-labelledby="verify-heading">
            <h2 id="verify-heading">Verifikasi GoPay Merchant</h2>
            <p class="premium-order-feedback admin-warning">Pastikan transaksi benar-benar tercatat di GoPay Merchant sebelum menyetujui pembayaran. Screenshot saja bukan bukti bahwa uang sudah diterima.</p>
            <div class="admin-review-forms">
                <form class="premium-order-card admin-form" action="{{ route('admin.payments.approve', $order->order_number) }}" method="POST">
                    @csrf
                    <h3>Setujui pembayaran</h3>
                    <div class="admin-field">
                        <label for="verified-amount">Nominal yang diperiksa (rupiah)</label>
                        <input id="verified-amount" name="verified_amount" type="number" min="1" step="1" value="{{ old('verified_amount') }}" required>
                    </div>
                    <div class="admin-field">
                        <label for="merchant-paid-at">Waktu transaksi merchant (WITA)</label>
                        <input id="merchant-paid-at" name="merchant_paid_at" type="datetime-local" value="{{ old('merchant_paid_at') }}" required>
                    </div>
                    <div class="admin-field">
                        <label for="merchant-reference">Referensi transaksi merchant (jika tersedia)</label>
                        <input id="merchant-reference" name="merchant_reference" maxlength="191" value="{{ old('merchant_reference') }}">
                    </div>
                    <div class="admin-field">
                        <label for="verification-notes">Catatan verifikasi internal</label>
                        <textarea id="verification-notes" name="verification_notes" maxlength="2000" rows="3" required>{{ old('verification_notes') }}</textarea>
                    </div>
                    <label class="admin-confirm">
                        <input name="merchant_confirmed" type="checkbox" value="1" @checked(old('merchant_confirmed')) required>
                        <span>Saya menemukan transaksi ini di riwayat GoPay Merchant.</span>
                    </label>
                    <button class="premium-button premium-button-primary" type="submit">Setujui dan tambahkan {{ $order->credits }} kredit</button>
                </form>

                <form class="premium-order-card admin-form" action="{{ route('admin.payments.reject', $order->order_number) }}" method="POST">
                    @csrf
                    <h3>Tolak pembayaran</h3>
                    <div class="admin-field">
                        <label for="rejection-reason">Alasan penolakan untuk pembeli</label>
                        <p id="reason-hint">Pembeli dapat membaca alasan ini. Jangan cantumkan data sensitif atau catatan internal.</p>
                        <textarea id="rejection-reason" name="rejection_reason" maxlength="1000" rows="4" aria-describedby="reason-hint" required>{{ old('rejection_reason') }}</textarea>
                    </div>
                    <button class="premium-button premium-button-outline" type="submit">Tolak pembayaran</button>
                </form>
            </div>
        </section>
    @elseif ($order->review)
        <section class="premium-order-card admin-review" aria-labelledby="audit-heading">
            <h2 id="audit-heading">Catatan keputusan</h2>
            <dl class="premium-order-facts">
                <div><dt>Keputusan</dt><dd>{{ $order->statusLabel() }}</dd></div>
                <div><dt>Admin</dt><dd>{{ $order->review->admin->name }} ({{ $order->review->admin->email }})</dd></div>
                <div><dt>Waktu keputusan</dt><dd>{{ $order->review->decided_at->format('d/m/Y H:i') }} WITA</dd></div>
                @if ($order->review->merchant_confirmed)
                    <div><dt>Nominal yang diperiksa</dt><dd>Rp{{ number_format($order->review->verified_amount, 0, ',', '.') }}</dd></div>
                    <div><dt>Waktu transaksi merchant</dt><dd>{{ $order->review->merchant_paid_at->format('d/m/Y H:i') }} WITA</dd></div>
                    <div><dt>Referensi merchant</dt><dd>{{ $order->review->merchant_reference ?? 'Tidak tersedia' }}</dd></div>
                    <div><dt>Catatan internal</dt><dd>{{ $order->review->verification_notes }}</dd></div>
                @else
                    <div><dt>Alasan penolakan</dt><dd>{{ $order->review->rejection_reason }}</dd></div>
                @endif
            </dl>
        </section>
    @endif
@endsection
