<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$count = \App\Models\VisitSession::whereIn('status', ['checked_in', 'in_progress'])
    ->update([
        'status' => 'completed',
        'ended_at' => now(),
    ]);

echo "Berhasil menutup {$count} sesi aktif.\n";
