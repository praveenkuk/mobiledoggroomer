<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'groomer_id',
        'type',
        'path',
        'external_id',
        'playback_url',
        'thumbnail_url',
        'is_primary',
        'position',
        'status',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    public function groomer(): BelongsTo
    {
        return $this->belongsTo(Groomer::class);
    }
}
