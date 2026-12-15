<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Town extends Model
{
    use HasFactory;

    protected $fillable = [
        'county_id',
        'name',
        'slug',
        'lat',
        'lng',
        'listing_count',
        'intro_copy',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'decimal:7',
            'lng' => 'decimal:7',
        ];
    }

    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

    public function groomers(): HasMany
    {
        return $this->hasMany(Groomer::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
