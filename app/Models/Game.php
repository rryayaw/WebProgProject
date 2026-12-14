<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    /** @use HasFactory<\Database\Factories\GameFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_image',
        'release_year',
    ];

    /**
     * Use the slug in URLs: /games/elden-ring instead of /games/2.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Public URL of the cover, or null when the game has none.
     * Seeded covers are stored as "images/covers/x.jpg" (in public/), and
     * uploaded covers as a path on the public storage disk ("covers/x.jpg").
     */
    protected function coverUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->cover_image) {
                return null;
            }

            return str_starts_with($this->cover_image, 'images/')
                ? asset($this->cover_image)
                : asset('storage/'.$this->cover_image);
        });
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function platforms(): BelongsToMany
    {
        return $this->belongsToMany(Platform::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function userGames(): HasMany
    {
        return $this->hasMany(UserGame::class);
    }

    /**
     * Average review rating (1-10), or null when there are no reviews.
     * For lists of games, prefer withAvg('reviews', 'rating') in the query.
     */
    public function averageRating(): ?float
    {
        $avg = $this->reviews()->avg('rating');

        return $avg === null ? null : round((float) $avg, 1);
    }
}
