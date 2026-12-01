<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Event extends Model
{
    protected $table = 'events';
    public $timestamps = false;

    protected $fillable = ['organizer_id', 'name', 'slug', 'date'];
    protected $casts = ['date' => 'date'];

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class, 'organizer_id');
    }

    public function channels(): HasMany
    {
        return $this->hasMany(Channel::class, 'event_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'event_id');
    }

    public function rooms(): HasManyThrough
    {
        return $this->hasManyThrough(Room::class, Channel::class, 'event_id', 'channel_id');
    }

    /** Registrations of the event (registrations -> ticket -> event). */
    public function registrations(): HasManyThrough
    {
        return $this->hasManyThrough(Registration::class, Ticket::class, 'event_id', 'ticket_id');
    }

    /** Sessions of the event (sessions -> room -> channel -> event). */
    public function sessions()
    {
        return Session::forEvent($this->id);
    }

    /** Short representation used by the API (B1 and B4). */
    public function apiSummary(): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'date' => $this->date?->format('Y-m-d'),
            'organizer' => [
                'id' => (int) $this->organizer->id,
                'name' => $this->organizer->name,
                'slug' => $this->organizer->slug,
            ],
        ];
    }
}
