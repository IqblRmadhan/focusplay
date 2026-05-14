<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Game - FocusPlay</title>
</head>
<body>

    <h2>Daftar Game</h2>

    <p>Anak yang bermain: <b><?php echo e($anak->nama); ?></b></p>

    <a href="<?php echo e(route('dashboard', ['anak_id' => $anak->id])); ?>">Kembali ke Dashboard</a>

    <hr>

    <?php $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div>
            <h3><?php echo e($game->nama_game); ?></h3>
            <p><?php echo e($game->deskripsi); ?></p>

            <a href="<?php echo e(route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id])); ?>">
                Lihat Game
            </a>
        </div>

        <hr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</body>
</html><?php /**PATH C:\xampp\htdocs\pplayfocus\resources\views/game/index.blade.php ENDPATH**/ ?>