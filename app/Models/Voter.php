<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'voter_code',
        'full_name',
        'email',
        'phone',
        'birthday',
        'address',
        'avatar',
        'status',
    ];

    protected $casts = [
        'birthday' => 'date',
    ];

    /**
     * Relationship: user (belongs to)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: votes cast by this voter
     */
    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}