<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti PIN</title>
</head>
<body>

    <h2>Ganti PIN Dashboard</h2>

    @if (session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    @if (session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('parent-pin.update') }}" method="POST">
        @csrf

        <label>PIN Lama</label>
        <br>
        <input type="password" name="pin_lama" maxlength="4" required>

        <br><br>

        <label>PIN Baru</label>
        <br>
        <input type="password" name="pin_baru" maxlength="4" required>

        <br><br>

        <label>Konfirmasi PIN Baru</label>
        <br>
        <input type="password" name="konfirmasi_pin" maxlength="4" required>

        <br><br>

        <button type="submit">Simpan PIN Baru</button>
    </form>

    <br>

    <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>

</body>
</html>