<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\BlockchainBlock;

echo "=== DỮ LIỆU BLOCKCHAIN TRONG DATABASE ===\n\n";

$blocks = BlockchainBlock::orderBy('index')->get();

if ($blocks->isEmpty()) {
    echo "Blockchain trống!\n";
    exit;
}

echo "Tổng số blocks: " . $blocks->count() . "\n\n";

foreach ($blocks as $block) {
    echo "Block Database ID: {$block->id}\n";
    echo "  - Index: {$block->index}\n";
    echo "  - Timestamp: {$block->timestamp}\n";
    echo "  - Election ID: {$block->election_id}\n";
    echo "  - Voter Hash: {$block->voter_hash}\n";
    echo "  - Candidate ID: {$block->candidate_id}\n";
    echo "  - Previous Hash: {$block->previous_hash}\n";
    echo "  - Hash: {$block->hash}\n";
    echo "  - Difficulty: {$block->difficulty}\n";
    echo "  - Nonce: {$block->nonce}\n";
    echo "  - Mining Time: {$block->mining_time}\n";
    echo "\n";
}