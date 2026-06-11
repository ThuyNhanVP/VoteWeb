<?php
// Rebuild blockchain from current votes
// Run with: php scripts/rebuild_blockchain.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

/** @var \Illuminate\Contracts\Console\Kernel $kernel */
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Vote;
use App\Models\BlockchainBlock;
use App\Services\Blockchain\Block;
use App\Services\Blockchain\Blockchain;

try {
    echo "Clearing blockchain_blocks..." . PHP_EOL;
    BlockchainBlock::truncate();

    $blockchain = new Blockchain('0000');

    echo "Creating genesis block..." . PHP_EOL;
    $genesis = Block::createGenesis();
    $genesis = $blockchain->mineBlock($genesis);
    $blockchain->addBlock($genesis);
    BlockchainBlock::create($genesis->toArray());

    $votes = Vote::orderBy('voted_at')->orderBy('id')->get();
    echo "Rebuilding from votes: " . $votes->count() . PHP_EOL;

    foreach ($votes as $vote) {
        $lastBlock = $blockchain->getLastBlock();

        $newBlock = new Block(
            index: count($blockchain->getChain()),
            timestamp: now()->toIso8601String(),
            electionId: $vote->election_id,
            voterHash: hash('sha256', (string) $vote->voter_id . $vote->election_id),
            candidateId: $vote->candidate_id,
            previousHash: $lastBlock->hash,
            difficulty: '0000'
        );

        $newBlock = $blockchain->mineBlock($newBlock);
        $blockchain->addBlock($newBlock);

        $blockData = $newBlock->toArray();
        $blockData['vote_id'] = $vote->id;
        BlockchainBlock::create($blockData);

        echo "Added block for vote #" . $vote->id . " with hash " . $newBlock->hash . PHP_EOL;
    }

    $verify = $blockchain->verifyChain();
    echo "verifyChain: " . ($verify ? 'VALID' : 'INVALID') . PHP_EOL;

    echo PHP_EOL . "=== Current blockchain_blocks ===" . PHP_EOL;
    foreach (BlockchainBlock::orderBy('index')->orderBy('id')->get() as $b) {
        echo json_encode([
            'id' => $b->id,
            'index' => $b->index,
            'previous_hash' => $b->previous_hash,
            'hash' => $b->hash,
            'election_id' => $b->election_id,
            'candidate_id' => $b->candidate_id,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    }
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
    exit(1);
}