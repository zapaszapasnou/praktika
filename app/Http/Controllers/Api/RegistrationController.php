<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendee;
use App\Models\Organizer;
use App\Models\Registration;
use App\Models\Session;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /** B4a: POST /api/v1/organizers/{organizerSlug}/events/{eventSlug}/registration?token=... */
    public function store(Request $request, string $organizerSlug, string $eventSlug): JsonResponse
    {
        $attendee = Attendee::findByToken($request->query('token'));

        if (! $attendee) {
            return response()->json(['message' => 'User not logged in'], 401);
        }

        $organizer = Organizer::where('slug', $organizerSlug)->first();

        if (! $organizer) {
            return response()->json(['message' => 'Organizer not found'], 404);
        }

        $event = $organizer->events()->where('slug', $eventSlug)->first();

        if (! $event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        $alreadyRegistered = Registration::where('attendee_id', $attendee->id)
            ->whereHas('ticket', fn ($q) => $q->where('event_id', $event->id))
            ->exists();

        if ($alreadyRegistered) {
            return response()->json(['message' => 'User already registered'], 401);
        }

        $ticketId = $request->input('ticket_id');
        $sessionIds = collect((array) $request->input('session_ids', []))
            ->filter(fn ($id) => is_int($id) || (is_string($id) && ctype_digit($id)))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $unavailable = response()->json(['message' => 'Ticket is no longer available'], 401);

        if (! (is_int($ticketId) || (is_string($ticketId) && ctype_digit($ticketId)))) {
            return $unavailable;
        }

        return DB::transaction(function () use ($event, $attendee, $ticketId, $sessionIds, $unavailable) {
            // lock the ticket row so two parallel requests cannot oversell a limited ticket
            $ticket = Ticket::where('event_id', $event->id)
                ->whereKey((int) $ticketId)
                ->lockForUpdate()
                ->first();

            if (! $ticket || ! $ticket->isAvailable()) {
                return $unavailable;
            }

            $registration = Registration::create([
                'attendee_id' => $attendee->id,
                'ticket_id' => $ticket->id,
                'registration_time' => now(),
            ]);

            // only sessions of THIS event are attached; foreign ids are ignored
            $validIds = Session::forEvent($event->id)->whereIn('id', $sessionIds)->pluck('id')->all();
            $registration->sessions()->attach($validIds);

            return response()->json(['message' => 'Registration successful']);
        });
    }

    /** B4b: GET /api/v1/registrations?token=... */
    public function index(Request $request): JsonResponse
    {
        $attendee = Attendee::findByToken($request->query('token'));

        if (! $attendee) {
            return response()->json(['message' => 'User not logged in'], 401);
        }

        $registrations = Registration::where('attendee_id', $attendee->id)
            ->with(['ticket.event.organizer', 'sessionRegistrations'])
            ->orderBy('id')
            ->get();

        return response()->json([
            'registrations' => $registrations->map(fn (Registration $r) => [
                'event' => $r->ticket->event->apiSummary(),
                'session_ids' => $r->sessionRegistrations->pluck('session_id')->map(fn ($id) => (int) $id)->sort()->values(),
            ])->values(),
        ]);
    }
}
