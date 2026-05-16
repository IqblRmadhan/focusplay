<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Anak - FocusPlay</title>
</head>
<body>

    <h2>Pilih Siapa yang Main</h2>

    @if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <br>

    <a href="{{ route('parent-pin.show') }}">
    Dashboard Orang Tua
</a>
    <br><br>

    <a href="{{ route('anak.create') }}">
        + Tambah Anak
    </a>

    <hr>

    @forelse ($anaks as $anak)
        <div>
            <a href="{{ route('anak.bermain', $anak->id) }}">
                <h3>{{ $anak->nama }}</h3>
            </a>

            <p>Usia: {{ $anak->usia ?? '-' }} tahun</p>
        </div>

        <hr>
    @empty
        <p>Belum ada profil anak.</p>
    @endforelse

</body>
</html>