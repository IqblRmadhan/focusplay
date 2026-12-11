@extends('premium.layout')

@section('title', 'Riwayat pembelian')

@section('content')
    <a class="btn-kembali premium-back" href="{{ route('premium.index') }}" aria-label="Kembali ke Premium">Kembali</a>
    <header class="premium-hero">
        <p class="premium-badge">FocusPlay Premium</p>
        <h1>Riwayat pembelian</h1>
    </header>

    <div class="premium-order-history">
        @forelse ($orders as $order)
            <article class="premium-panel">
                <h2>{{ $order->package_name }}</h2>
                <p>{{ $order->statusLabel() }}</p>
                @if ($order->status === \App\Models\PremiumOrder::APPROVED)
                    <p><strong>{{ $order->credits }} kredit AI ditambahkan.</strong></p>
                @elseif ($order->status === \App\Models\PremiumOrder::REJECTED && $order->review?->rejection_reason)
                    <p><strong>Alasan penolakan</strong> {{ $order->review->rejection_reason }}</p>
                @endif
                <dl class="premium-order-facts">
                    <div><dt>Nomor pesanan</dt><dd>{{ $order->order_number }}</dd></div>
                    <div><dt>Total</dt><dd>Rp{{ number_format($order->price, 0, ',', '.') }}</dd></div>
                    <div><dt>Jumlah kredit</dt><dd>{{ $order->credits }} kredit AI</dd></div>
                    <div><dt>Tanggal pesanan</dt><dd>{{ $order->created_at->setTimezone('Asia/Makassar')->format('d/m/Y') }}</dd></div>
                </dl>
                <a class="premium-text-link" href="{{ route('premium.orders.show', $order->order_number) }}" aria-label="Lihat pesanan {{ $order->order_number }}">Lihat detail</a>
            </article>
        @empty
            <div class="premium-panel premium-empty">
                <h2>Belum ada pesanan</h2>
                <a class="premium-button premium-button-primary" href="{{ route('premium.index') }}#paket">Lihat paket kredit</a>
            </div>
        @endforelse
    </div>

    @if ($orders->hasPages())
        <nav class="premium-order-pagination" aria-label="Halaman riwayat">
            @if ($orders->previousPageUrl())
                <a class="premium-button premium-button-outline" href="{{ $orders->previousPageUrl() }}">Sebelumnya</a>
            @endif
            <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span>
            @if ($orders->nextPageUrl())
                <a class="premium-button premium-button-outline" href="{{ $orders->nextPageUrl() }}">Berikutnya</a>
            @endif
        </nav>
    @endif
@endsection
