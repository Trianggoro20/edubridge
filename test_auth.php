<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

$email = 'admin@edubridge.com';
$password = 'admin123';
$user = User::where('email', $email)->first();
if (!$user) {
    echo "User not found\n";
    exit(1);
}

$check = Hash::check($password, $user->password);
echo "User found: {$user->email} ({$user->role})\n";
echo "Hash check: " . ($check ? 'OK' : 'FAIL') . "\n";
$attempt = Auth::attempt(['email' => $email, 'password' => $password]);
echo "Auth::attempt: " . ($attempt ? 'OK' : 'FAIL') . "\n";
if ($attempt) {
    echo "Logged in as: " . Auth::user()->email . "\n";
}
