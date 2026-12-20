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
    /** @use HasFactory<\Database\Factories\GameFactory> */
    use HasFactory;

    /**
     * A game needs at least this many reviews to be ranked by score, so a
     * single 10/10 can't put it at the top of the chart.
     */
    public const MIN_REVIEWS_TO_RANK = 2;

    /**
     * Sort order of each ranking, best first. Shared by the ranked lists
     * (scopes below) and the rank of one game, so both always agree.
     * Ties: more reviews first, then title, then id.
     */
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

    /**
     * Adds reviews_count, reviews_avg_rating and members_count (how many
     * users have the game in their backlog, whatever the status).
     */
    public function scopeWithStats(Builder $query): void
    {
        $query->withCount(['reviews', 'userGames as members_count'])->withAvg('reviews', 'rating');
    }

    /**
     * Games ranked by average score, best first. Only games with at least
     * MIN_REVIEWS_TO_RANK reviews take part.
     */
    public function scopeRankedByScore(Builder $query): void
    {
        $query->withStats()->has('reviews', '>=', self::MIN_REVIEWS_TO_RANK);

        foreach (self::SCORE_ORDER as $column => $direction) {
            $query->orderBy($column, $direction);
        }
    }

    /**
     * Games ranked by members (users tracking them), most first. Every game
     * takes part.
     */
    public function scopeRankedByPopularity(Builder $query): void
    {
        $query->withStats();

        foreach (self::POPULARITY_ORDER as $column => $direction) {
            $query->orderBy($column, $direction);
        }
    }

    /**
     * Position in the score ranking (1 = best), or null when the game has
     * too few reviews to be ranked.
     */
    public function scoreRank(): ?int
    {
        return $this->positionIn(static::query()->rankedByScore(), self::SCORE_ORDER);
    }

    /**
     * Position in the popularity ranking (1 = most members).
     */
    public function popularityRank(): ?int
    {
        return $this->positionIn(static::query()->rankedByPopularity(), self::POPULARITY_ORDER);
    }

    /**
     * Games to suggest on this game's page: those sharing a genre with it,
     * the ones sharing the most genres first, then the best rated
     * (unreviewed games last). Loaded with genres and stats for game cards.
     *
     * @return Collection<int, Game>
     */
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

    /**
     * This game's 1-based position in a ranked query, computed by the
     * database with ROW_NUMBER() over the same order the lists use.
     *
     * @param  array<string, string>  $order  column => direction (constants above, never user input)
     */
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
