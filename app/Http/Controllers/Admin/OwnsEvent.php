<?php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Support\Facades\Auth;

/**
 * Multi-tenancy: the event is ALWAYS looked up inside the signed-in organizer's own events.
 * A foreign (or missing) event gives 404, so nothing about other tenants leaks.
 */
trait OwnsEvent
{
    protected function organizer(): Organizer
    {
        return Auth::guard('organizers')->user();
    }

    protected function ownEvent(int|string $id): Event
    {
        return $this->organizer()->events()->findOrFail($id);
    }
}
