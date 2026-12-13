<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Groomer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'county_id',
        'town_id',
        'name',
        'slug',
        'google_place_id',
        'formatted_address',
        'lat',
        'lng',
        'google_rating',
        'google_review_count',
        'google_business_status',
        'google_types',
        'opening_hours',
        'description',
        'phone',
        'website',
        'email',
        'service_area_notes',
        'service_radius_miles',
        'services_offered',
        'price_guide',
        'status',
        'source',
        'seeded_at',
        'google_synced_at',
        'owner_updated_at',
        'claimed_at',
        'is_published',
        'tier',
        'tier_expires_at',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'decimal:7',
            'lng' => 'decimal:7',
            'google_types' => 'array',
            'opening_hours' => 'array',
            'services_offered' => 'array',
            'price_guide' => 'array',
            'is_published' => 'boolean',
            'seeded_at' => 'datetime',
            'google_synced_at' => 'datetime',
            'owner_updated_at' => 'datetime',
            'claimed_at' => 'datetime',
            'tier_expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

    public function town(): BelongsTo
    {
        return $this->belongsTo(Town::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function activeSubscription(): ?Subscription
    {
        return $this->subscriptions()->where('status', 'active')->latest()->first();
    }

    public function isClaimed(): bool
    {
        return $this->status === 'claimed';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotIn('status', ['suspended']);
    }

    /**
     * Order free/Featured/Video Premium per PRD §7.4 — paid tiers above
     * standard, Video Premium above Featured.
     */
    public function scopeOrderedByTier(Builder $query): Builder
    {
        // CASE (not MySQL's FIELD()) so the same query runs on sqlite for local dev and tests.
        return $query->orderByRaw("CASE tier WHEN 'video_premium' THEN 0 WHEN 'featured' THEN 1 ELSE 2 END");
    }

    /**
     * Haversine distance (miles) from a given lat/lng, for postcode/location
     * search (PRD §7.1, §10 — MySQL full-text + haversine, no Elasticsearch
     * needed at this scale). Adds a `distance` column to the query.
     */
    public function scopeNearest(Builder $query, float $lat, float $lng): Builder
    {
        $haversine = '(3959 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat))))';

        return $query
            ->selectRaw("groomers.*, {$haversine} AS distance", [$lat, $lng, $lat])
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->orderBy('distance');
    }

    public function initials(): string
    {
        $words = preg_split('/[^A-Za-z0-9]+/', $this->name, -1, PREG_SPLIT_NO_EMPTY);

        return strtoupper(mb_substr($words[0] ?? '?', 0, 1).mb_substr($words[1] ?? '', 0, 1));
    }

    public function ratingValue(): ?float
    {
        return is_numeric($this->google_rating) ? (float) $this->google_rating : null;
    }

    /** Below this many Google reviews we do not show the star score: 4.9 from two reviews says very little. */
    public const MIN_REVIEWS_FOR_RATING = 5;

    public function reviewCount(): int
    {
        return (int) ($this->google_review_count ?? 0);
    }

    /** True when there is a Google rating backed by enough reviews to be worth showing as a score. */
    public function hasReliableRating(): bool
    {
        return $this->ratingValue() !== null && $this->reviewCount() >= self::MIN_REVIEWS_FOR_RATING;
    }

    /** When the Google rating/count were last fetched (refresh date, else the original seed date). */
    public function ratingAsOf(): ?\Illuminate\Support\Carbon
    {
        return $this->google_synced_at ?? $this->seeded_at;
    }

    /** Official Google Maps URL for this place: opens the live listing, including its newest reviews. */
    public function googleReviewsUrl(): ?string
    {
        return $this->google_place_id
            ? 'https://www.google.com/maps/search/?api=1&query=Google&query_place_id='.rawurlencode($this->google_place_id)
            : null;
    }

    /**
     * Order by a review-count-weighted score so a 4.8 from 80 reviews beats a 5.0 from 2.
     * score = (rating * n + prior * weight) / (n + weight); unrated listings go last.
     */
    public function scopeOrderedByQuality(Builder $query): Builder
    {
        $prior = 4.6;
        $weight = 10;

        return $query->orderByRaw(
            "CASE WHEN google_rating IS NULL THEN 0 ELSE ((CAST(google_rating AS DECIMAL(4,2)) * COALESCE(google_review_count, 0)) + ({$prior} * {$weight})) / (COALESCE(google_review_count, 0) + {$weight}) END DESC"
        )->orderByDesc('google_review_count');
    }

    /** @return array<int, array{day:int,label:string,time:string}> Monday-first rows from Google's weekdayDescriptions. */
    public function hoursRows(): array
    {
        $rows = [];
        foreach (($this->opening_hours['weekdayDescriptions'] ?? []) as $i => $line) {
            $line = str_replace(["\u{202F}", "\u{2009}", "\u{2013}"], [' ', ' ', '–'], $line);
            [$label, $time] = array_pad(explode(': ', $line, 2), 2, '');
            $rows[] = ['day' => $i, 'label' => trim($label), 'time' => trim(preg_replace('/\s+/u', ' ', $time))];
        }

        return $rows;
    }

    public function url(): string
    {
        return route('groomers.show', [$this->county->slug, $this->town?->slug ?? 'area', $this->slug]);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
