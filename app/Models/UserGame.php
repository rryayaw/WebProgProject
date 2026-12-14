<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One game in one user's backlog.
 */
class UserGame extends Model
{
    /** @use HasFactory<\Database\Factories\UserGameFactory> */
    use HasFactory;

    public const STATUSES = ['wishlist', 'playing', 'finished', 'dropped'];

    protected $fillable = [
        'user_id',
        'game_id',
        'status',
        'hours_played',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'hours_played' => 'integer',
            'finished_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
