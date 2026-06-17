<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;

$credentials = ['email' => 'admin@example.com', 'password' => 'password'];
$result = Auth::attempt($credentials);
echo $result ? "AUTH OK\n" : "AUTH FAILED\n";
if($result){ echo 'User id: '.Auth::id() . "\n"; }
