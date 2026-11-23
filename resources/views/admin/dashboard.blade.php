@extends('admin.layout')

@section('title', 'Ringkasan pembayaran')

@section('content')
    <div class="admin-heading">
        <h1>Ringkasan pembayaran</h1>
        <p>Pantau pesanan Premium dan buka antrean bukti yang perlu diperiksa.</p>
    </div>

    <div class="admin-summary">
        <section class="premium-order-card admin-revenue" aria-labelledby="revenue-heading">
            <h2 id="revenue-heading">Pendapatan disetujui</h2>
            <strong>Rp{{ number_format($revenue, 0, ',', '.') }}</strong>
            <p>Dihitung dari pesanan yang sudah disetujui.</p>
        </section>
        <section class="premium-order-card" aria-labelledby="count-heading">
            <h2 id="count-heading">Status pesanan</h2>
            <dl class="premium-order-facts">
                <div><dt>Total pesanan</dt><dd>{{ $total }}</dd></div>
                @foreach ($statuses as $code => $label)
                    <div><dt>{{ $label }}</dt><dd>{{ $counts->get($code, 0) }}</dd></div>
                @endforeach
            </dl>
            <a class="premium-button premium-button-primary" href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}">Buka antrean verifikasi</a>
        </section>
    </div>
@endsection
