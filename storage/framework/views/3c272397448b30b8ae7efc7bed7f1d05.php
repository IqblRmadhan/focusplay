<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Game - FocusPlay</title>
</head>
<body>

<hr>

<h3>Catatan AI</h3>

<p><?php echo e($sesi->ai_message ?? 'Belum ada catatan AI.'); ?></p>

    <h2>Hasil Permainan</h2>

    <p>Nama Anak: <b><?php echo e($sesi->anak->nama); ?></b></p>
    <p>Game: <?php echo e($sesi->game->nama_game); ?></p>
    <p>Durasi: <?php echo e($sesi->durasi); ?> detik</p>
    <p>Skor: <?php echo e($sesi->skor); ?></p>
<p>Akurasi: <?php echo e($sesi->akurasi); ?>%</p>
<p>Fase Akhir: <?php echo e($sesi->fase); ?></p>
<p>Response Time: <?php echo e($sesi->response_time); ?></p>

    <hr>

    <a href="<?php echo e(route('game.index', ['anak_id' => $sesi->anak->id])); ?>">
        Main Lagi
    </a>

    <br><br>

    <a href="<?php echo e(route('dashboard', ['anak_id' => $sesi->anak->id])); ?>">
        Kembali ke Dashboard
    </a>

</body>
</html><?php /**PATH C:\xampp\htdocs\pplayfocus\resources\views/game/hasil.blade.php ENDPATH**/ ?>