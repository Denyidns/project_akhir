<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'admin@example.com';
$password = 'admin123';
$user = App\Models\User::where('email', $email)->first();
if (! $user) {
    echo "User not found\n";
    exit(1);
}
$user->password = bcrypt($password);
$user->save();
echo "Password for {$email} set to: {$password}\n";
