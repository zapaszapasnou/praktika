<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRating extends Model
{
    public const UPDATED_AT = null; // only created_at exists

    protected $table = 'event_ratings';
    protected $fillable = ['registration_id', 'rating', 'comment'];
    protected $casts = ['rating' => 'integer', 'created_at' => 'datetime'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'registration_id');
    }
}
