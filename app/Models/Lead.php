<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'groomer_id',
        'owner_name',
        'owner_email',
        'owner_phone',
        'owner_postcode',
        'dog_size',
        'dog_breed',
        'preferred_date',
        'preferred_time_window',
        'notes',
        'status',
        'review_requested_at',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'review_requested_at' => 'datetime',
        ];
    }

    public function groomer(): BelongsTo
    {
        return $this->belongsTo(Groomer::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
