<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockchainBlock extends Model
{
    use HasFactory;

    protected $table = 'blockchain_blocks';

    protected $fillable = [
        'vote_id',
        'index',
        'timestamp',
        'election_id',
        'voter_hash',
        'candidate_id',
        'previous_hash',
        'nonce',
        'hash',
        'difficulty',
        'mining_time',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    /**
     * Relationship: vote
     */
    public function vote(): BelongsTo
    {
        return $this->belongsTo(Vote::class);
    }

    /**
     * Relationship: election
     */
    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    /**
     * Relationship: candidate
     */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}