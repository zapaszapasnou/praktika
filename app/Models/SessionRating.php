<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionRating extends Model
{
    public const UPDATED_AT = null; // only created_at exists

    protected $table = 'session_ratings';
    protected $fillable = ['session_registration_id', 'rating'];
    protected $casts = ['rating' => 'integer', 'created_at' => 'datetime'];

    public function sessionRegistration(): BelongsTo
    {
        return $this->belongsTo(SessionRegistration::class, 'session_registration_id');
    }
}
