<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Game extends Model
{
    use HasFactory;

    // Below this many reviews a game isn't ranked by score.
    public const MIN_REVIEWS_TO_RANK = 2;

    // Ranking orders, best first; ties: more reviews, title, id.
    private const SCORE_ORDER = ['reviews_avg_rating' => 'desc', 'reviews_count' => 'desc', 'title' => 'asc', 'id' => 'asc'];

    private const POPULARITY_ORDER = ['members_count' => 'desc', 'reviews_count' => 'desc', 'title' => 'asc', 'id' => 'asc'];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'about',
        'developer',
        'publisher',
        'cover_image',
        'release_year',
    ];

    // Slug URLs: /games/elden-ring.
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Seeded covers live in public/, uploads on the public disk.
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

    // For lists, prefer withAvg('reviews', 'rating').
    public function averageRating(): ?float
    {
        $avg = $this->reviews()->avg('rating');

        return $avg === null ? null : round((float) $avg, 1);
    }

    // members_count = users with the game in their backlog.
    public function scopeWithStats(Builder $query): void
    {
        $query->withCount(['reviews', 'userGames as members_count'])->withAvg('reviews', 'rating');
    }

    // Needs at least MIN_REVIEWS_TO_RANK reviews.
    public function scopeRankedByScore(Builder $query): void
    {
        $query->withStats()->has('reviews', '>=', self::MIN_REVIEWS_TO_RANK);

        foreach (self::SCORE_ORDER as $column => $direction) {
            $query->orderBy($column, $direction);
        }
    }

    public function scopeRankedByPopularity(Builder $query): void
    {
        $query->withStats();

        foreach (self::POPULARITY_ORDER as $column => $direction) {
            $query->orderBy($column, $direction);
        }
    }

    // Null when the game has too few reviews to rank.
    public function scoreRank(): ?int
    {
        return $this->positionIn(static::query()->rankedByScore(), self::SCORE_ORDER);
    }

    public function popularityRank(): ?int
    {
        return $this->positionIn(static::query()->rankedByPopularity(), self::POPULARITY_ORDER);
    }

    // Same-genre games: most shared genres first, then best rated.
    public function recommendations(int $limit = 12): Collection
    {
        $genreIds = $this->genres()->pluck('genres.id');

        if ($genreIds->isEmpty()) {
            return new Collection;
        }

        $inGenres = fn ($query) => $query->whereIn('genres.id', $genreIds);

        return static::query()
            ->whereKeyNot($this->getKey())
            ->whereHas('genres', $inGenres)
            ->withCount(['genres as shared_genres_count' => $inGenres])
            ->withStats()
            ->with('genres')
            ->orderByDesc('shared_genres_count')
            ->orderByRaw('reviews_avg_rating IS NULL')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->orderBy('title')
            ->limit($limit)
            ->get();
    }

    // 1-based rank via ROW_NUMBER(); $order is constants, never user input.
    private function positionIn(Builder $ranked, array $order): ?int
    {
        $orderSql = collect($order)->map(fn ($direction, $column) => "{$column} {$direction}")->join(', ');

        $positions = DB::query()
            ->fromSub($ranked->reorder()->toBase(), 'ranked')
            ->select('id')
            ->selectRaw("ROW_NUMBER() OVER (ORDER BY {$orderSql}) AS position");

        $position = DB::query()->fromSub($positions, 'positions')->where('id', $this->getKey())->value('position');

        return $position === null ? null : (int) $position;
    }
}
