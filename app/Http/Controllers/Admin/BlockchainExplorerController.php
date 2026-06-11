<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockchainBlock;
use App\Services\Blockchain\BlockchainService;
use Illuminate\Http\Request;

class BlockchainExplorerController extends Controller
{
    private BlockchainService $blockchainService;

    public function __construct()
    {
        $this->blockchainService = new BlockchainService();
    }

    public function index(Request $request)
    {
        $query = BlockchainBlock::with(['election', 'candidate'])
            ->whereNotNull('vote_id')
            ->orderBy('index', 'desc');

        if ($request->has('election_id')) {
            $query->where('election_id', $request->election_id);
        }

        $blocks = $query->paginate(20);

        $isValid = $this->blockchainService->verifyChain();
        // Đếm số blocks có vote (không bao gồm genesis) để phù hợp với dữ liệu hiển thị trên bảng
        $totalBlocks = $this->blockchainService->getVoteBlockCount();

        return view('admin.blockchain.index', compact('blocks', 'isValid', 'totalBlocks'));
    }

    public function show(BlockchainBlock $block)
    {
        $block->load(['election', 'candidate']);
        $isValid = $this->blockchainService->verifyBlock($block);

        $previousBlock = null;
        if ($block->index > 0) {
            $previousBlock = BlockchainBlock::where('index', $block->index - 1)->first();
        }

        $nextBlock = BlockchainBlock::where('index', $block->index + 1)->first();

        return view('admin.blockchain.show', compact('block', 'isValid', 'previousBlock', 'nextBlock'));
    }

    public function verify()
    {
        $isValid = $this->blockchainService->verifyChain();

        if ($isValid) {
            return back()->with('success', 'Blockchain hợp lệ!');
        }

        return back()->with('error', 'Blockchain không hợp lệ!');
    }

    public function verifyBlock(BlockchainBlock $block)
    {
        $isValid = $this->blockchainService->verifyBlock($block);

        if ($isValid) {
            return back()->with('success', 'Block hợp lệ!');
        }

        return back()->with('error', 'Block không hợp lệ!');
    }
}