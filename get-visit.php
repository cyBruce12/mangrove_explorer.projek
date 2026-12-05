<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$visit = \App\Models\VisitSession::first();
echo $visit ? $visit->uuid : "Belum ada data kunjungan.\n";
