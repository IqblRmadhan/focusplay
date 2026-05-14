<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($game->nama_game); ?> - FocusPlay</title>
</head>
<body>

    <a href="<?php echo e(route('anak.bermain', $anak->id)); ?>">Kembali</a>

    <h2><?php echo e($game->nama_game); ?></h2>

    <p>Anak yang bermain: <b><?php echo e($anak->nama); ?></b></p>

    <p><?php echo e($game->deskripsi); ?></p>

    <hr>

    <h3>Instruksi</h3>

    <?php if($game->slug == 'tap-si-merah'): ?>
        <p>Klik lingkaran merah secepat mungkin. Jangan klik warna lain.</p>
    <?php elseif($game->slug == 'antar-ke-rumah'): ?>
        <p>Seret objek ke rumah atau tempat yang sesuai.</p>
    <?php elseif($game->slug == 'pasang-kartu'): ?>
        <p>Buka kartu dan cari pasangan gambar yang sama.</p>
    <?php elseif($game->slug == 'urutkan-angka'): ?>
        <p>Susun angka dari yang paling kecil sampai yang paling besar.</p>
    <?php elseif($game->slug == 'tangkap-warna'): ?>
        <p>Pilih warna sesuai instruksi yang muncul di layar.</p>
    <?php else: ?>
        <p>Ikuti instruksi permainan dengan baik.</p>
    <?php endif; ?>

    <br>

<a href="<?php echo e(route('game.play', [
        'slug' => $game->slug,
        'anak_id' => $anak->id
    ])); ?>">
        Mulai
    </a>

</body>
</html><?php /**PATH C:\xampp\htdocs\pplayfocus\resources\views/game/show.blade.php ENDPATH**/ ?>