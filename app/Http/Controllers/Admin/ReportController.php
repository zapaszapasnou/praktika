<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SessionRegistration;

class ReportController extends Controller
{
    use OwnsEvent;

    /** Room capacity chart (A7). */
    public function index(string $event)
    {
        $event = $this->ownEvent($event);

        $totalRegistrations = $event->registrations()->count();

        $sessions = $event->sessions()->with('room')->orderBy('start')->orderBy('id')->get();

        // registrations per workshop
        $perSession = SessionRegistration::query()
            ->whereIn('session_id', $sessions->pluck('id'))
            ->selectRaw('session_id, COUNT(*) as aggregate')
            ->groupBy('session_id')
            ->pluck('aggregate', 'session_id');

        $rows = $sessions->map(function ($s) use ($totalRegistrations, $perSession) {
            // talk: everybody who registered for the event; workshop: registrations for this very session
            $attendees = $s->type === 'talk' ? $totalRegistrations : (int) ($perSession[$s->id] ?? 0);
            $capacity = (int) $s->room->capacity;

            return [
                'title' => $s->title,
                'capacity' => $capacity,
                'attendees' => $attendees,
                'over' => $attendees > $capacity,
            ];
        })->values();

        return view('reports.index', compact('event', 'rows'));
    }
}
