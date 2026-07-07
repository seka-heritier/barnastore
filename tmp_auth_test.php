<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;

$ok = Auth::attempt(['email' => 'admin@barnastore.com', 'password' => 'password']);
echo 'attempt=' . ($ok ? 'true' : 'false') . PHP_EOL;
if (Auth::check()) {
    echo 'user=' . Auth::user()->email . PHP_EOL;
}
