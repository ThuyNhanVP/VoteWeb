<?php
// Initialize blockchain with genesis block
// Run with: php scripts/init_blockchain.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

/** @var \Illuminate\Contracts\Console\Kernel $kernel */
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Create and mine genesis block
    $blockchain = new \App\Services\Blockchain\Blockchain('0000');
    $genesis = \App\Services\Blockchain\Block::createGenesis();
    $genesis = $blockchain->mineBlock($genesis);
    
    // Save to database
    $blockData = $genesis->toArray();
    
    $saved = \App\Models\BlockchainBlock::create($blockData);
    
    echo "Genesis block created successfully!" . PHP_EOL;
    echo "Block ID: " . $saved->id . PHP_EOL;
    echo "Block Index: " . $saved->index . PHP_EOL;
    echo "Block Hash: " . $saved->hash . PHP_EOL;
    echo "Previous Hash: " . $saved->previous_hash . PHP_EOL;
    
    // Verify blockchain
    $svc = new \App\Services\Blockchain\BlockchainService();
    $isValid = $svc->verifyChain();
    
    echo "Blockchain valid: " . ($isValid ? 'YES' : 'NO') . PHP_EOL;
    
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
    exit(1);
}