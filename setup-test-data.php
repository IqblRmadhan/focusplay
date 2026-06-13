<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Anak;
use App\Models\GameSession;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

// Create parent user
$user = User::firstOrCreate(
    ['email' => 'parent@test.com'],
    [
        'name' => 'Test Parent',
        'password' => Hash::make('password'),
        'email_verified_at' => now(),
    ]
);

echo "✓ User created/found: {$user->email} (ID: {$user->id})\n";

// Create child
$anak = Anak::firstOrCreate(
    ['user_id' => $user->id, 'nama' => 'Anak Test'],
    [
        'umur' => 8,
        'karakter' => 'karakter_orange.png',
    ]
);

echo "✓ Child created/found: {$anak->nama} (ID: {$anak->id})\n";

// Create game sessions for last 14 days
for ($i = 13; $i >= 0; $i--) {
    $date = Carbon::today()->subDays($i);
    
    $session = GameSession::create([
        'anak_id' => $anak->id,
        'game_id' => 1,
        'durasi' => rand(60, 300),
        'akurasi' => rand(60, 95),
        'ai_message' => 'Test session',
        'fase' => rand(1, 3),
        'created_at' => $date->addHours(rand(8, 17)),
        'updated_at' => now(),
    ]);
    
    echo "✓ Session created for {$date->format('d M')}\n";
}

echo "\n✓ All done! You can now login with parent@test.com / password\n";
