<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PIN Dashboard Orang Tua</title>
</head>
<body>

    <h2>Keamanan Dashboard Orang Tua</h2>

    @if (Auth::user()->parent_pin)
        <p>Masukkan PIN untuk membuka dashboard.</p>
    @else
        <p>Buat PIN 4 digit terlebih dahulu untuk melindungi dashboard orang tua.</p>
    @endif

    @if (session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    @if (session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('parent-pin.verify') }}" method="POST">
        @csrf

        <label>PIN</label>
        <br>
        <input type="password" name="pin" maxlength="4" required>

        <br><br>

        <button type="submit">
            {{ Auth::user()->parent_pin ? 'Buka Dashboard' : 'Buat PIN' }}
        </button>
    </form>

    <br>

    <a href="{{ route('anak.index') }}">Kembali</a>

</body>
</html>