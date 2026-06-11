<?php
// Test verifyChain bằng cách load từ database (giống như web gọi)
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BlockchainBlock;
use App\Services\Blockchain\BlockchainService;
use App\Services\Blockchain\Blockchain;
use App\Services\Blockchain\Block;

echo "=== Test verifyChain khi load từ database ===" . PHP_EOL;

// 1) Test qua BlockchainService (giống web)
$service = new BlockchainService('0000');
$isValid = $service->verifyChain();
echo "[Service] verifyChain: " . ($isValid ? 'VALID' : 'INVALID') . PHP_EOL;

// 2) In chi tiết từng block
$chain = $service->getBlockchain()->getChain();
foreach ($chain as $b) {
    $recalc = $b->calculateHash();
    $match = $recalc === $b->hash ? 'OK' : 'MISMATCH';
    echo "  Block #{$b->index}: stored={$b->hash} recalc={$recalc} [$match]" . PHP_EOL;
}

// 3) Test từng block qua service
echo PHP_EOL . "=== Test verifyBlock từng block ===" . PHP_EOL;
foreach (BlockchainBlock::orderBy('index')->get() as $blockRow) {
    $ok = $service->verifyBlock($blockRow);
    echo "  Block id={$blockRow->id} index={$blockRow->index}: " . ($ok ? 'OK' : 'FAIL') . PHP_EOL;
}