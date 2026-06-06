<?php
// Debug hash calculation
// Run with: php scripts/debug_hash.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

/** @var \Illuminate\Contracts\Console\Kernel $kernel */
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Create genesis block manually
    $genesis = \App\Services\Blockchain\Block::createGenesis();
    
    echo "Genesis Block Data:" . PHP_EOL;
    echo json_encode($genesis->toArray(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . PHP_EOL . PHP_EOL;
    
    // Calculate hash
    $calculatedHash = $genesis->calculateHash();
    echo "Calculated Hash: " . $calculatedHash . PHP_EOL;
    echo "Block Hash property: " . $genesis->hash . PHP_EOL;
    echo "Match: " . ($calculatedHash === $genesis->hash ? 'YES' : 'NO') . PHP_EOL . PHP_EOL;
    
    // Try to find nonce that gives hash with "0000" prefix
    echo "Attempting to mine genesis block..." . PHP_EOL;
    $blockchain = new \App\Services\Blockchain\Blockchain('0000');
    $minedGenesis = $blockchain->mineBlock($genesis);
    
    echo "Mined Genesis Block Data:" . PHP_EOL;
    echo json_encode($minedGenesis->toArray(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . PHP_EOL . PHP_EOL;
    
    echo "Mined Hash: " . $minedGenesis->hash . PHP_EOL;
    echo "Hash starts with 0000: " . (str_starts_with($minedGenesis->hash, '0000') ? 'YES' : 'NO') . PHP_EOL;
    echo "isValidBlock: " . ($blockchain->isValidBlock($minedGenesis) ? 'YES' : 'NO') . PHP_EOL;
    
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
    exit(1);
}