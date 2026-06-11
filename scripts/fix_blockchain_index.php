<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\BlockchainBlock;
use App\Models\Vote;
use App\Services\Blockchain\BlockchainService;

echo "=== FIX BLOCKCHAIN INDEX VẤN ĐỀ ===\n\n";

// Kiểm tra hiện tại
$blocks = BlockchainBlock::orderBy('index')->get();
echo "Trước khi fix:\n";
echo "Tổng số blocks: " . $blocks->count() . "\n";
foreach ($blocks as $block) {
    echo "  Block ID: {$block->id}, Index: {$block->index}, Hash: {$block->hash}\n";
}
echo "\n";

// Kiểm tra xem có genesis block không
$hasGenesis = BlockchainBlock::where('index', 0)->exists();
if (!$hasGenesis) {
    echo "Không có genesis block (index 0)!\n";
}

// Phân tích vấn đề
$blocksByIndex = $blocks->groupBy('index');
$duplicateIndices = $blocksByIndex->filter(fn($group) => $group->count() > 1);

if ($duplicateIndices->isNotEmpty()) {
    echo "Có các index trùng lặp:\n";
    foreach ($duplicateIndices as $index => $blocks) {
        echo "  Index {$index} có {$blocks->count()} blocks:\n";
        foreach ($blocks as $block) {
            echo "    - ID: {$block->id}, Hash: {$block->hash}\n";
        }
    }
    echo "\n";
}

// Xác nhận với người dùng
echo "VẤN ĐỀ: Cả 2 block đều có index = 1, chain không hợp lệ.\n";
echo "GIẢI PHÁP: Rebuild blockchain với logic đúng.\n\n";

echo "Bạn có muốn:\n";
echo "1. Xóa tất cả blocks và rebuild từ đầu (khuyên dùng)\n";
echo "2. Sửa index cho các blocks hiện tại (giữ dữ liệu, nhưng hash sẽ thay đổi)\n";
echo "\n";
echo "Nhập lựa chọn (1 hoặc 2): ";

// Đọc input từ user (sử dụng stream)
$handle = fopen("php://stdin", "r");
$choice = trim(fgets($handle));
fclose($handle);

if ($choice == '1') {
    echo "\nĐang xóa tất cả blocks và rebuild blockchain...\n";
    
    // Lưu dữ liệu vote để rebuild
    $votes = Vote::orderBy('created_at')->get();
    echo "Tìm thấy {$votes->count()} votes để rebuild.\n";
    
    // Xóa tất cả blocks hiện tại
    $deleted = BlockchainBlock::truncate();
    echo "Đã xóa tất cả blocks.\n";
    
    // Khởi tạo blockchain service mới
    $blockchainService = new BlockchainService();
    
    // Rebuild từ genesis
    echo "\nĐang tạo blockchain mới...\n";
    foreach ($votes as $vote) {
        echo "Tạo block cho vote ID {$vote->id} (Voter: {$vote->voter_id}, Election: {$vote->election_id})...\n";
        try {
            $block = $blockchainService->createBlockForVote($vote);
            echo "  → Block created: ID {$block->id}, Index {$block->index}, Hash {$block->hash}\n";
        } catch (\Exception $e) {
            echo "  ✗ Lỗi: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\nRebuild hoàn tất!\n";
    
} elseif ($choice == '2') {
    echo "\nSửa index cho blocks hiện tại...\n";
    
    // Lấy genesis hash từ block đầu tiên
    $firstBlock = $blocks->first();
    if ($firstBlock) {
        // Tạo genesis block mới
        $genesisHash = '0'; // Sử dụng '0' cho genesis
        
        // Kiểm tra nếu block đầu tiên có previous_hash = '0'
        if ($firstBlock->previous_hash === '0' || strpos($firstBlock->previous_hash, '0000') === 0) {
            // Đây có thể là block gần genesis
            // Sửa index cho block đầu tiên thành 0 (genesis)
            $firstBlock->index = 0;
            $firstBlock->save();
            echo "Sửa block ID {$firstBlock->id} thành genesis block (index 0)\n";
            
            // Các block còn lại
            $remainingBlocks = BlockchainBlock::where('id', '!=', $firstBlock->id)->orderBy('created_at')->get();
            $expectedIndex = 1;
            
            foreach ($remainingBlocks as $block) {
                $block->index = $expectedIndex;
                $block->save();
                echo "Sửa block ID {$block->id} thành index {$expectedIndex}\n";
                $expectedIndex++;
            }
        }
    }
    
    echo "\nĐã sửa index!\n";
} else {
    echo "\nLựa chọn không hợp lệ. Thoát.\n";
    exit;
}

// Kiểm tra lại
echo "\n=== SAU KHI FIX ===\n";
$blocks = BlockchainBlock::orderBy('index')->get();
echo "Tổng số blocks: " . $blocks->count() . "\n";
foreach ($blocks as $block) {
    echo "  Block ID: {$block->id}, Index: {$block->index}, PrevHash: {$block->previous_hash}, Hash: {$block->hash}\n";
}

// Verify chain
$blockchainService = new BlockchainService();
$isValid = $blockchainService->verifyChain();
echo "\nChain hợp lệ: " . ($isValid ? "✓ CÓ" : "✗ KHÔNG") . "\n";

echo "\nHoàn tất!\n";