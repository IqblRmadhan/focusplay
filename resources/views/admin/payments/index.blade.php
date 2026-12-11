@extends('admin.layout')

@section('title', 'Daftar pembayaran')

@section('content')
    <div class="admin-heading">
        <h1>Daftar pembayaran</h1>
        <p>Cari pesanan dengan nomor pesanan atau email pembeli.</p>
    </div>

    <form class="premium-order-card admin-filters" action="{{ route('admin.payments.index') }}" method="GET">
        <div class="admin-field">
            <label for="search">Nomor pesanan atau email</label>
            <input type="search" id="search" name="search" value="{{ $search }}" maxlength="254">
        </div>
        <div class="admin-field">
            <label for="status">Status pembayaran</label>
            <select id="status" name="status">
                <option value="">Semua pesanan</option>
                @foreach ($statuses as $code => $label)
                    <option value="{{ $code }}" @selected($status === $code)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="premium-button premium-button-primary" type="submit">Terapkan filter</button>
    </form>

    @if ($orders->isEmpty())
        <div class="premium-order-card admin-empty">
            <h2>Tidak ada pesanan yang cocok</h2>
            @if ($status || $search !== '')
                <a class="premium-text-link" href="{{ route('admin.payments.index') }}">Tampilkan semua pesanan</a>
            @endif
        </div>
    @else
        <div class="admin-table-scroll" tabindex="0" role="region" aria-label="Tabel pembayaran">
            <table class="admin-table">
                <caption>{{ $orders->total() }} pesanan ditemukan</caption>
                <thead>
                    <tr>
                        <th scope="col">Nomor pesanan</th>
                        <th scope="col">Pembeli</th>
                        <th scope="col">Paket</th>
                        <th scope="col">Total</th>
                        <th scope="col">Kredit</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Status</th>
                        <th scope="col">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <th scope="row">{{ $order->order_number }}</th>
                            <td><strong>{{ $order->user->name }}</strong><br>{{ $order->user->email }}</td>
                            <td>{{ $order->package_name }}</td>
                            <td>Rp{{ number_format($order->price, 0, ',', '.') }}</td>
                            <td>{{ $order->credits }}</td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td><span class="admin-status">{{ $order->statusLabel() }}</span></td>
                            <td><a class="premium-text-link" href="{{ route('admin.payments.show', $order->order_number) }}" aria-label="Detail pesanan {{ $order->order_number }}">Lihat detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($orders->hasPages())
            <nav class="premium-order-pagination" aria-label="Halaman pembayaran">
                @if ($orders->previousPageUrl())
                    <a class="premium-button premium-button-outline" href="{{ $orders->previousPageUrl() }}">Sebelumnya</a>
                @endif
                <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span>
                @if ($orders->nextPageUrl())
                    <a class="premium-button premium-button-outline" href="{{ $orders->nextPageUrl() }}">Berikutnya</a>
                @endif
            </nav>
        @endif
    @endif
@endsection
