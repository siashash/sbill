<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$exists = Illuminate\Support\Facades\Schema::hasTable('sessions');
echo $exists ? "sessions table exists\n" : "sessions table missing\n";
