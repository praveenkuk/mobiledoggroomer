<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClaimRequest extends Model
{
    protected $fillable = ['groomer_id', 'business_name', 'business_email', 'phone', 'postcode', 'coverage', 'status', 'reviewed_at'];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function groomer(): BelongsTo
    {
        return $this->belongsTo(Groomer::class);
    }
}
