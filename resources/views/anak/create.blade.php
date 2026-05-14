<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anak - FocusPlay</title>
</head>
<body>

    <h2>Tambah Profil Anak</h2>

    <form action="{{ route('anak.store') }}" method="POST">
        @csrf

        <label>Nama Anak</label>
        <br>
        <input type="text" name="nama" required>

        <br><br>

        <label>Usia</label>
        <br>
        <input type="number" name="usia">

        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>

    <a href="{{ route('anak.index') }}">Kembali</a>

</body>
</html>