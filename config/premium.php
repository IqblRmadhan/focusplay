<?php

return [
    'qris_image_path' => env('PREMIUM_QRIS_IMAGE_PATH', 'premium/qris/merchant-kuythrifts.jpeg'),

    'packages' => [
        'starter' => ['name' => 'Starter', 'price' => 9900, 'credits' => 5, 'description' => 'Untuk mulai mengenal catatan AI.'],
        'family' => ['name' => 'Family', 'price' => 29900, 'credits' => 20, 'description' => 'Untuk pendampingan yang lebih rutin.', 'recommended' => true],
        'plus' => ['name' => 'Plus', 'price' => 49900, 'credits' => 40, 'description' => 'Untuk kebutuhan analisis lebih banyak.'],
    ],
];
