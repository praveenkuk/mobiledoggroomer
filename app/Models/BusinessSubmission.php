<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessSubmission extends Model
{
    protected $fillable = [
        'business_name', 'business_email', 'phone', 'postcode', 'county_id', 'county_other', 'area',
        'website', 'description', 'services', 'coverage', 'status', 'groomer_id', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return ['services' => 'array', 'reviewed_at' => 'datetime'];
    }

    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

    public function groomer(): BelongsTo
    {
        return $this->belongsTo(Groomer::class);
    }
}
