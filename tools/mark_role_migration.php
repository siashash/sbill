<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$migration = '2026_03_18_160000_add_role_to_users_table';
$exists = Illuminate\Support\Facades\DB::table('migrations')
    ->where('migration', $migration)
    ->exists();

if (!$exists) {
    $batch = (int) Illuminate\Support\Facades\DB::table('migrations')->max('batch');
    Illuminate\Support\Facades\DB::table('migrations')->insert([
        'migration' => $migration,
        'batch' => $batch > 0 ? $batch : 1,
    ]);
    echo "Marked role migration as run.\n";
} else {
    echo "Role migration already marked.\n";
}
