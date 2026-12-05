<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::where('role_id', 1)->first();
if (!$user) {
    die("User visitor tidak ditemukan.\n");
}

$token = $user->createToken('test-token')->plainTextToken;
echo $token . "\n";