<?php

namespace App\Services\Blockchain;

use App\Models\BlockchainBlock;
use App\Models\Vote;
use App\Models\Election;
use Illuminate\Support\Carbon;

class BlockchainService
{
    private Blockchain $blockchain;
    private string $difficulty;

    public function __construct(string $difficulty = '0000')
    {
        $this->difficulty = $difficulty;
        $this->blockchain = new Blockchain($difficulty);
        $this->loadChainFromDatabase();
    }

    /**
     * Tải blockchain từ database.
     */
    public function loadChainFromDatabase(): void
    {
        $blocks = BlockchainBlock::orderBy('index')->get()->toArray();

        if (!empty($blocks)) {
            $this->blockchain->loadChain($blocks);
        }
    }

    /**
     * Tạo block mới cho một phiếu bầu.
     */
    public function createBlockForVote(Vote $vote): BlockchainBlock
    {
        $lastBlock = $this->blockchain->getLastBlock();

        if ($lastBlock === null) {
            $lastBlock = Block::createGenesis();
            $lastBlock = $this->blockchain->mineBlock($lastBlock);
            $this->blockchain->addBlock($lastBlock);
        }

        $index = count($this->blockchain->getChain());
        $timestamp = Carbon::now()->toIso8601String();
        $voterHash = hash('sha256', (string) $vote->voter_id . $vote->election_id);
        $previousHash = $lastBlock->hash;

        $newBlock = new Block(
            index: $index,
            timestamp: $timestamp,
            electionId: $vote->election_id,
            voterHash: $voterHash,
            candidateId: $vote->candidate_id,
            previousHash: $previousHash,
            difficulty: $this->difficulty
        );

        // Mine block
        $newBlock = $this->blockchain->mineBlock($newBlock);

        // Lưu vào chain
        $this->blockchain->addBlock($newBlock);

        // Lưu vào database
        $blockchainBlock = BlockchainBlock::create($newBlock->toArray());

        return $blockchainBlock;
    }

    /**
     * Kiểm tra blockchain có hợp lệ không.
     */
    public function verifyChain(): bool
    {
        return $this->blockchain->verifyChain();
    }

    /**
     * Kiểm tra một block cụ thể có hợp lệ không.
     */
    public function verifyBlock(BlockchainBlock $blockchainBlock): bool
    {
        // Normalize timestamp to ISO8601 string to match how hashes were originally calculated
        $timestamp = $blockchainBlock->timestamp ?? null;
        if ($timestamp instanceof \DateTimeInterface) {
            $timestamp = $timestamp->format(\DateTime::ATOM);
        } else {
            $timestamp = (string) $timestamp;
        }
 
        $block = new Block(
            index: $blockchainBlock->index,
            timestamp: $timestamp,
            electionId: $blockchainBlock->election_id,
            voterHash: $blockchainBlock->voter_hash ?? '0',
            candidateId: $blockchainBlock->candidate_id,
            previousHash: $blockchainBlock->previous_hash ?? '0',
            nonce: $blockchainBlock->nonce,
            hash: $blockchainBlock->hash,
            difficulty: $blockchainBlock->difficulty,
            miningTime: $blockchainBlock->mining_time
        );
 
        return $this->blockchain->isValidBlock($block);
    }

    /**
     * Lấy toàn bộ blockchain.
     */
    public function getBlockchain(): Blockchain
    {
        return $this->blockchain;
    }

    /**
     * Lấy toàn bộ blocks từ database.
     */
    public function getAllBlocks()
    {
        return BlockchainBlock::orderBy('index')->get();
    }

    /**
     * Lấy block cuối cùng từ database.
     */
    public function getLastBlockFromDatabase(): ?BlockchainBlock
    {
        return BlockchainBlock::orderBy('index', 'desc')->first();
    }

    /**
     * Đếm số blocks trong blockchain.
     */
    public function getBlockCount(): int
    {
        return BlockchainBlock::count();
    }

    /**
     * Lấy block theo index.
     */
    public function getBlockByIndex(int $index): ?BlockchainBlock
    {
        return BlockchainBlock::where('index', $index)->first();
    }

    /**
     * Lấy block theo hash.
     */
    public function getBlockByHash(string $hash): ?BlockchainBlock
    {
        return BlockchainBlock::where('hash', $hash)->first();
    }
}