<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attendee extends Model
{
    protected $table = 'attendees';
    public $timestamps = false;

    protected $fillable = ['firstname', 'lastname', 'username', 'email', 'registration_code', 'login_token'];
    protected $hidden = ['registration_code', 'login_token'];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'attendee_id');
    }

    /** Attendee with an active token (login_token is '' / NULL after logout). */
    public static function findByToken(mixed $token): ?self
    {
        if (! is_string($token) || $token === '') {
            return null;
        }

        return static::where('login_token', $token)->first();
    }
}
