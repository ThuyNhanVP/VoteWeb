<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_code',
        'full_name',
        'avatar',
        'party_name',
        'description',
        'manifesto',
    ];

    /**
     * Relationship: elections (many-to-many)
     */
    public function elections(): BelongsToMany
    {
        return $this->belongsToMany(Election::class, 'election_candidate');
    }

    /**
     * Relationship: votes received
     */
    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}