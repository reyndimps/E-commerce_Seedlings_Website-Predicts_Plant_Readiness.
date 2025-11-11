<?php

use Illuminate\Contracts\Console\Kernel;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$status = $kernel->call('batch:alert', [
    'kind' => $argv[1] ?? 'grafting',
    'batch_number' => $argv[2] ?? null,
    'seed_type' => $argv[3] ?? null,
    '--message' => $argv[4] ?? null,
]);

echo $kernel->output();

exit($status);
