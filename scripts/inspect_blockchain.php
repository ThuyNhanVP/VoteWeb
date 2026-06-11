<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BlockchainBlock;
use App\Models\Vote;

echo "=== blockchain_blocks ===" . PHP_EOL;
foreach (BlockchainBlock::orderBy('index')->orderBy('id')->get() as $b) {
    echo json_encode([
        'id' => $b->id,
        'index' => $b->index,
        'timestamp' => (string) $b->timestamp,
        'previous_hash' => $b->previous_hash,
        'hash' => $b->hash,
        'nonce' => $b->nonce,
        'difficulty' => $b->difficulty,
        'election_id' => $b->election_id,
        'candidate_id' => $b->candidate_id,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
}

echo PHP_EOL . "=== votes ===" . PHP_EOL;
echo "count=" . Vote::count() . PHP_EOL;
foreach (Vote::orderBy('id')->get() as $vote) {
    echo json_encode([
        'id' => $vote->id,
        'election_id' => $vote->election_id,
        'candidate_id' => $vote->candidate_id,
        'voter_id' => $vote->voter_id,
        'user_id' => $vote->user_id,
        'vote_hash' => $vote->vote_hash,
        'voted_at' => (string) $vote->voted_at,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
}