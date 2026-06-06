<?php
// Debug blockchain verification
// Run with: php scripts/debug_blockchain.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

/** @var \Illuminate\Contracts\Console\Kernel $kernel */
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $svc = new \App\Services\Blockchain\BlockchainService();
    $chain = $svc->getBlockchain()->getChain();
    
    echo "Total blocks: " . count($chain) . PHP_EOL . PHP_EOL;
    
    foreach ($chain as $i => $block) {
        echo "=== Block $i ===" . PHP_EOL;
        echo "Index: " . $block->index . PHP_EOL;
        echo "Timestamp: " . $block->timestamp . PHP_EOL;
        echo "Previous Hash: " . $block->previousHash . PHP_EOL;
        echo "Hash: " . $block->hash . PHP_EOL;
        echo "Difficulty: " . $block->difficulty . PHP_EOL;
        
        $calculatedHash = $block->calculateHash();
        echo "Calculated Hash: " . $calculatedHash . PHP_EOL;
        echo "Hash Match: " . ($calculatedHash === $block->hash ? 'YES' : 'NO') . PHP_EOL;
        echo "Hash starts with difficulty: " . (str_starts_with($block->hash, $block->difficulty) ? 'YES' : 'NO') . PHP_EOL;
        echo "isValidBlock: " . ($svc->getBlockchain()->isValidBlock($block) ? 'YES' : 'NO') . PHP_EOL;
        
        if ($i > 0) {
            $prevBlock = $chain[$i - 1];
            echo "Previous block hash matches: " . ($block->previousHash === $prevBlock->hash ? 'YES' : 'NO') . PHP_EOL;
            echo "Index sequential: " . ($block->index === $prevBlock->index + 1 ? 'YES' : 'NO') . PHP_EOL;
        }
        
        echo PHP_EOL;
    }
    
    echo "verifyChain result: " . ($svc->verifyChain() ? 'VALID' : 'INVALID') . PHP_EOL;
    
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
    exit(1);
}