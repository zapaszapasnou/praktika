<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Ticket type of an event (table `event_tickets`).
 * special_validity: NULL | {"type":"date","date":"Y-m-d"} | {"type":"amount","amount":N}
 */
class Ticket extends Model
{
    protected $table = 'event_tickets';
    public $timestamps = false;

    protected $fillable = ['event_id', 'name', 'cost', 'special_validity'];
    protected $casts = ['cost' => 'float'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'ticket_id');
    }

    /** Decoded special rule or null. */
    public function rule(): ?array
    {
        if (empty($this->special_validity)) {
            return null;
        }

        $rule = json_decode($this->special_validity, true);

        return is_array($rule) && isset($rule['type']) ? $rule : null;
    }

    public function description(): ?string
    {
        $rule = $this->rule();

        if (! $rule) {
            return null;
        }

        if ($rule['type'] === 'date' && ! empty($rule['date'])) {
            return 'Available until '.Carbon::parse($rule['date'])->format('F j, Y');
        }

        if ($rule['type'] === 'amount' && isset($rule['amount'])) {
            return $rule['amount'].' tickets available';
        }

        return null;
    }

    public function isAvailable(): bool
    {
        $rule = $this->rule();

        if (! $rule) {
            return true;
        }

        if ($rule['type'] === 'date') {
            return now()->lte(Carbon::parse($rule['date'])->endOfDay());
        }

        if ($rule['type'] === 'amount') {
            $sold = $this->registrations_count ?? $this->registrations()->count();

            return $sold < (int) $rule['amount'];
        }

        return true;
    }
}
