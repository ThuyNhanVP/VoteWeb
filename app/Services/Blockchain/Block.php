<?php

namespace App\Services\Blockchain;

use Carbon\Carbon;

class Block
{
    public int $index;
    public string $timestamp;
    public ?int $electionId;
    public string $voterHash;
    public ?int $candidateId;
    public string $previousHash;
    public int $nonce;
    public string $hash;
    public string $difficulty;
    public int $miningTime;

    public function __construct(
        int $index,
        string $timestamp,
        ?int $electionId,
        string $voterHash,
        ?int $candidateId,
        string $previousHash,
        int $nonce = 0,
        string $hash = '',
        string $difficulty = '0000',
        int $miningTime = 0
    ) {
        $this->index = $index;
        $this->timestamp = $timestamp;
        $this->electionId = $electionId;
        $this->voterHash = $voterHash;
        $this->candidateId = $candidateId;
        $this->previousHash = $previousHash;
        $this->nonce = $nonce;
        $this->hash = $hash;
        $this->difficulty = $difficulty;
        $this->miningTime = $miningTime;
    }

    /**
     * Chuẩn hóa timestamp về 1 định dạng duy nhất (UTC ISO8601 với suffix Z)
     * để đảm bảo hash ổn định bất kể input format (MySQL strip "T" và timezone).
     */
    public static function normalizeTimestamp(string $timestamp): string
    {
        try {
            return Carbon::parse($timestamp)->setTimezone('UTC')->format('Y-m-d\TH:i:s\Z');
        } catch (\Exception $e) {
            return Carbon::now()->setTimezone('UTC')->format('Y-m-d\TH:i:s\Z');
        }
    }

    public function calculateHash(): string
    {
        $data = [
            'index' => $this->index,
            'timestamp' => self::normalizeTimestamp($this->timestamp),
            'election_id' => $this->electionId,
            'voter_hash' => $this->voterHash,
            'candidate_id' => $this->candidateId,
            'previous_hash' => $this->previousHash,
            'nonce' => $this->nonce,
            'difficulty' => $this->difficulty,
        ];

        return hash('sha256', json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    public static function createGenesis(): self
    {
        $genesis = new self(
            index: 0,
            timestamp: now()->toISOString(),
            electionId: null,
            voterHash: '0',
            candidateId: null,
            previousHash: '0',
            nonce: 0,
            hash: '',
            difficulty: '0000',
            miningTime: 0
        );

        $genesis->hash = $genesis->calculateHash();

        return $genesis;
    }

    public function toArray(): array
    {
        return [
            'index' => $this->index,
            'timestamp' => $this->timestamp,
            'election_id' => $this->electionId,
            'voter_hash' => $this->voterHash,
            'candidate_id' => $this->candidateId,
            'previous_hash' => $this->previousHash,
            'nonce' => $this->nonce,
            'hash' => $this->hash,
            'difficulty' => $this->difficulty,
            'mining_time' => $this->miningTime,
        ];
    }
}