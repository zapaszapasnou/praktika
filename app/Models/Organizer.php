<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Organizer extends Authenticatable
{
    protected $table = 'organizers';
    public $timestamps = false;

    protected $fillable = ['name', 'slug', 'email', 'password_hash'];
    protected $hidden = ['password_hash'];

    // The dump stores the hash in `password_hash`, not in `password`.
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    // No remember_token column in the dump.
    public function getRememberToken()
    {
        return null;
    }

    public function setRememberToken($value)
    {
        //
    }

    public function getRememberTokenName()
    {
        return '';
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }
}
