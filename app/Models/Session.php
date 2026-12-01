<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Conference session (table `sessions` from the dump; not related to HTTP sessions). */
class Session extends Model
{
    protected $table = 'sessions';
    public $timestamps = false;

    protected $fillable = ['room_id', 'title', 'description', 'speaker', 'start', 'end', 'type', 'cost'];
    protected $casts = [
        'start' => 'datetime',
        'end' => 'datetime',
        'cost' => 'float',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function sessionRegistrations(): HasMany
    {
        return $this->hasMany(SessionRegistration::class, 'session_id');
    }

    public function registrations(): BelongsToMany
    {
        return $this->belongsToMany(Registration::class, 'session_registrations', 'session_id', 'registration_id');
    }

    public function scopeForEvent(Builder $query, int $eventId): Builder
    {
        return $query->whereHas('room.channel', fn ($q) => $q->where('event_id', $eventId));
    }
}
