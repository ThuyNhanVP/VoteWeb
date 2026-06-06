<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlockchainBlock;
use App\Services\Blockchain\BlockchainService;
use Illuminate\Http\JsonResponse;

class BlockchainController extends Controller
{
    private BlockchainService $blockchainService;

    public function __construct()
    {
        $this->blockchainService = new BlockchainService();
    }

    public function index(): JsonResponse
    {
        $blocks = BlockchainBlock::with(['election', 'candidate'])
            ->orderBy('index', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Danh sách blockchain blocks',
            'data' => $blocks,
        ]);
    }

    public function show(BlockchainBlock $block): JsonResponse
    {
        $block->load(['election', 'candidate']);

        return response()->json([
            'success' => true,
            'message' => 'Chi tiết block',
            'data' => [
                'block' => $block,
                'is_valid' => $this->blockchainService->verifyBlock($block),
            ],
        ]);
    }

    public function verifyChain(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Kiểm tra chuỗi blockchain',
            'data' => [
                'is_valid' => $this->blockchainService->verifyChain(),
            ],
        ]);
    }

    public function verifyBlock(BlockchainBlock $block): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Kiểm tra block',
            'data' => [
                'is_valid' => $this->blockchainService->verifyBlock($block),
            ],
        ]);
    }
}