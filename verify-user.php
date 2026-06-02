<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'parent@test.com')->first();

if ($user) {
    echo "✓ User found!\n";
    echo "  Email: " . $user->email . "\n";
    echo "  ID: " . $user->id . "\n";
    echo "  Password hash: " . substr($user->password, 0, 20) . "...\n";
    
    // Test password
    if (Hash::check('password', $user->password)) {
        echo "✓ Password 'password' matches!\n";
    } else {
        echo "✗ Password 'password' does NOT match!\n";
    }
} else {
    echo "✗ User not found!\n";
}
