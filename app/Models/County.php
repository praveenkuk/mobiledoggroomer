<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class County extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'listing_count',
        'intro_copy',
        'meta_title',
        'meta_description',
    ];

    public function towns(): HasMany
    {
        return $this->hasMany(Town::class);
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
