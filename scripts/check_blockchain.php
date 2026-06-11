<?php
// Quick script to bootstrap Laravel and dump blockchain info for debugging.
// Run with: php scripts/check_blockchain.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

/** @var \Illuminate\Contracts\Console\Kernel $kernel */
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $svc = new \App\Services\Blockchain\BlockchainService();

    echo "Block count: " . $svc->getBlockCount() . PHP_EOL;
    echo "verifyChain: " . ($svc->verifyChain() ? 'true' : 'false') . PHP_EOL;

    $chain = $svc->getBlockchain()->getChain();
    foreach ($chain as $b) {
        echo json_encode($b->toArray(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    }

    // Also print DB rows for comparison
    $rows = \Illuminate\Support\Facades\DB::table('blockchain_blocks')->orderBy('index')->get()->map(function($r){ return (array)$r; })->toArray();
    echo "DB rows:" . PHP_EOL;
    echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
    exit(1);
}