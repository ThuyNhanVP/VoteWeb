<?php

namespace App\Services\Blockchain;
 
use Illuminate\Support\Carbon;
 
class Blockchain
{
    private string $difficulty;

    /** @var Block[] */
    private array $chain = [];

    public function __construct(string $difficulty = '0000')
    {
        $this->difficulty = $difficulty;
    }

    /**
     * Lấy difficulty hiện tại.
     */
    public function getDifficulty(): string
    {
        return $this->difficulty;
    }

    /**
     * Thêm block vào chain.
     */
    public function addBlock(Block $block): void
    {
        $this->chain[] = $block;
    }

    /**
     * Lấy block cuối cùng trong chain.
     */
    public function getLastBlock(): ?Block
    {
        if (empty($this->chain)) {
            return null;
        }

        return end($this->chain);
    }

    /**
     * Lấy toàn bộ chain.
     *
     * @return Block[]
     */
    public function getChain(): array
    {
        return $this->chain;
    }

    /**
     * Mining block: tìm nonce sao cho hash bắt đầu bằng difficulty prefix.
     */
    public function mineBlock(Block $block): Block
    {
        $startTime = microtime(true);
        $prefix = $this->difficulty;

        $block->nonce = 0;

        do {
            $block->hash = $block->calculateHash();
            if (str_starts_with($block->hash, $prefix)) {
                break;
            }
            $block->nonce++;
        } while (true);

        $endTime = microtime(true);
        $block->miningTime = (int) round($endTime - $startTime);

        return $block;
    }

    /**
     * Kiểm tra một block có hợp lệ không.
     */
    public function isValidBlock(Block $block): bool
    {
        $calculatedHash = $block->calculateHash();

        if ($calculatedHash !== $block->hash) {
            return false;
        }

        if (!str_starts_with($block->hash, $block->difficulty)) {
            return false;
        }

        return true;
    }

    /**
     * Kiểm tra toàn bộ chain có hợp lệ không.
     */
    public function verifyChain(): bool
    {
        if (empty($this->chain)) {
            return true;
        }

        for ($i = 0; $i < count($this->chain); $i++) {
            $currentBlock = $this->chain[$i];

            // Hash hiện tại phải đúng
            if (!$this->isValidBlock($currentBlock)) {
                return false;
            }

            // Với block đầu tiên, chỉ cần dữ liệu hash hợp lệ
            if ($i === 0) {
                continue;
            }

            $previousBlock = $this->chain[$i - 1];

            // Previous hash phải khớp với hash của block trước
            if ($currentBlock->previousHash !== $previousBlock->hash) {
                return false;
            }

            // Index phải tăng tuần tự
            if ($currentBlock->index !== $previousBlock->index + 1) {
                return false;
            }
        }

        return true;
    }

    /**
     * Tải chain từ mảng dữ liệu (thường từ database).
     *
     * @param array $blocksData
     */
    public function loadChain(array $blocksData): void
    {
        $this->chain = [];

foreach ($blocksData as $data) {
            $timestamp = $data['timestamp'] ?? null;
            if ($timestamp instanceof \DateTimeInterface) {
                $timestamp = $timestamp->format(\DateTime::ATOM);
            } elseif (is_string($timestamp)) {
                // Normalize all timestamp formats to ISO8601/RFC3339 (ATOM) format consistently
                try {
                    $timestamp = Carbon::parse($timestamp)->format(\DateTime::ATOM);
                } catch (\Exception $e) {
                    $timestamp = Carbon::now()->format(\DateTime::ATOM);
                }
            } else {
                $timestamp = Carbon::now()->format(\DateTime::ATOM);
            }
 
            $block = new Block(
                index: (int) $data['index'],
                timestamp: $timestamp,
                electionId: $data['election_id'] ?? null,
                voterHash: $data['voter_hash'] ?? '0',
                candidateId: $data['candidate_id'] ?? null,
                previousHash: $data['previous_hash'] ?? '0',
                nonce: (int) ($data['nonce'] ?? 0),
                hash: $data['hash'] ?? '',
                difficulty: $data['difficulty'] ?? '0000',
                miningTime: (int) ($data['mining_time'] ?? 0)
            );
 
            $this->chain[] = $block;
        }
    }
}