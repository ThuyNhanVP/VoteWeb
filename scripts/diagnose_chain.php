<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\BlockchainBlock;
use App\Services\Blockchain\Block;
use App\Services\Blockchain\Blockchain;
use Illuminate\Support\Carbon;

echo "=== PHÂN TÍCH BLOCKCHAIN ===\n\n";

$blocks = BlockchainBlock::orderBy('index')->get();

if ($blocks->isEmpty()) {
    echo "Blockchain trống!\n";
    exit;
}

echo "Tổng số blocks: " . $blocks->count() . "\n\n";

// Kiểm tra từng block
echo "=== KIỂM TRA TỪNG BLOCK ===\n\n";

$blockchain = new Blockchain('0000');
$loadedBlocks = [];

foreach ($blocks as $dbBlock) {
    echo "Block #{$dbBlock->index}:\n";
    echo "  - Timestamp DB: {$dbBlock->timestamp}\n";
    
    // Convert timestamp như trong loadChain
    $timestamp = $dbBlock->timestamp;
    if ($timestamp instanceof \DateTimeInterface) {
        $timestamp = $timestamp->format(\DateTime::ATOM);
    } elseif (is_string($timestamp)) {
        try {
            $timestamp = Carbon::parse($timestamp)->format(\DateTime::ATOM);
        } catch (\Exception $e) {
            $timestamp = Carbon::now()->format(\DateTime::ATOM);
        }
    } else {
        $timestamp = Carbon::now()->format(\DateTime::ATOM);
    }
    
    echo "  - Timestamp after ATOM conversion: {$timestamp}\n";
    
    // Normalize như trong calculateHash
    $normalizedTimestamp = Block::normalizeTimestamp($timestamp);
    echo "  - Timestamp normalized (Z format): {$normalizedTimestamp}\n";
    
    // Tạo block object
    $block = new Block(
        index: (int) $dbBlock->index,
        timestamp: $timestamp,
        electionId: $dbBlock->election_id,
        voterHash: $dbBlock->voter_hash ?? '0',
        candidateId: $dbBlock->candidate_id,
        previousHash: $dbBlock->previous_hash ?? '0',
        nonce: (int) ($dbBlock->nonce ?? 0),
        hash: $dbBlock->hash ?? '',
        difficulty: $dbBlock->difficulty ?? '0000',
        miningTime: (int) ($dbBlock->mining_time ?? 0)
    );
    
    // Tính hash
    $calculatedHash = $block->calculateHash();
    $storedHash = $dbBlock->hash;
    $hashMatch = $calculatedHash === $storedHash;
    
    echo "  - Hash lưu trữ: {$storedHash}\n";
    echo "  - Hash tính lại:  {$calculatedHash}\n";
    echo "  - Hash khớp: " . ($hashMatch ? "✓ CÓ" : "✗ KHÔNG") . "\n";
    
    // Kiểm tra difficulty
    $difficultyMatch = str_starts_with($storedHash, $dbBlock->difficulty);
    echo "  - Difficulty ({$dbBlock->difficulty}): " . ($difficultyMatch ? "✓ CÓ" : "✗ KHÔNG") . "\n";
    
    // Kiểm tra block validity
    $isValid = $blockchain->isValidBlock($block);
    echo "  - Block hợp lệ: " . ($isValid ? "✓ CÓ" : "✗ KHÔNG") . "\n";
    
    $loadedBlocks[] = $block;
    
    echo "\n";
}

// Kiểm tra chuỗi
echo "=== KIỂM TRA CHUỖI ===\n\n";

$chainValid = true;

for ($i = 0; $i < count($loadedBlocks); $i++) {
    $currentBlock = $loadedBlocks[$i];
    
    echo "Kiểm tra Block #{$currentBlock->index}:\n";
    
    // Block đầu tiên
    if ($i === 0) {
        echo "  - Block đầu tiên (genesis)\n";
        if (!$blockchain->isValidBlock($currentBlock)) {
            echo "  ✗ Hash không hợp lệ\n";
            $chainValid = false;
        } else {
            echo "  ✓ Hợp lệ\n";
        }
    } else {
        $previousBlock = $loadedBlocks[$i - 1];
        
        // Kiểm tra hash của block hiện tại
        if (!$blockchain->isValidBlock($currentBlock)) {
            echo "  ✗ Hash không hợp lệ\n";
            $chainValid = false;
        } else {
            echo "  ✓ Hash hợp lệ\n";
        }
        
        // Kiểm tra previous hash
        echo "  - Previous hash trong block: {$currentBlock->previousHash}\n";
        echo "  - Hash của block trước:      {$previousBlock->hash}\n";
        
        if ($currentBlock->previousHash !== $previousBlock->hash) {
            echo "  ✗ Previous hash KHÔNG khớp!\n";
            $chainValid = false;
        } else {
            echo "  ✓ Previous hash khớp\n";
        }
        
        // Kiểm tra index
        if ($currentBlock->index !== $previousBlock->index + 1) {
            echo "  ✗ Index KHÔNG liên tiếp! (Mong đợi " . ($previousBlock->index + 1) . ", nhận được {$currentBlock->index})\n";
            $chainValid = false;
        } else {
            echo "  ✓ Index liên tiếp\n";
        }
    }
    
    echo "\n";
}

echo "=== KẾT QUẢ ===\n";
echo "Chain hợp lệ: " . ($chainValid ? "✓ CÓ" : "✗ KHÔNG") . "\n\n";

// Verify bằng blockchain object
foreach ($loadedBlocks as $block) {
    $blockchain->addBlock($block);
}

$blockchainVerify = $blockchain->verifyChain();
echo "Verify qua Blockchain->verifyChain(): " . ($blockchainVerify ? "✓ CÓ" : "✗ KHÔNG") . "\n";