<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

Illuminate\Support\Facades\DB::table('migrations')->insert([
    'migration' => '0001_01_01_000000_create_users_table',
    'batch' => 1,
]);

echo "Marked migration as run.\n";
