<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    /** B1: GET /api/v1/events */
    public function index(): JsonResponse
    {
        $query = Event::with('organizer')->orderBy('date')->orderBy('id');

        if (config('events.only_upcoming')) {
            $query->whereDate('date', '>=', today());
        }

        return response()->json([
            'events' => $query->get()->map(fn (Event $e) => $e->apiSummary())->values(),
        ]);
    }

    /** B2: GET /api/v1/organizers/{organizerSlug}/events/{eventSlug} */
    public function show(string $organizerSlug, string $eventSlug): JsonResponse
    {
        $organizer = Organizer::where('slug', $organizerSlug)->first();

        if (! $organizer) {
            return response()->json(['message' => 'Organizer not found'], 404);
        }

        // only events of THIS organizer
        $event = $organizer->events()->where('slug', $eventSlug)->first();

        if (! $event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        $event->load([
            'channels' => fn ($q) => $q->orderBy('id'),
            'channels.rooms' => fn ($q) => $q->orderBy('id'),
            'channels.rooms.sessions' => fn ($q) => $q->orderBy('start')->orderBy('id'),
            'tickets' => fn ($q) => $q->withCount('registrations')->orderBy('id'),
        ]);

        return response()->json([
            'id' => (int) $event->id,
            'name' => $event->name,
            'slug' => $event->slug,
            'date' => $event->date?->format('Y-m-d'),
            'channels' => $event->channels->map(fn ($channel) => [
                'id' => (int) $channel->id,
                'name' => $channel->name,
                'rooms' => $channel->rooms->map(fn ($room) => [
                    'id' => (int) $room->id,
                    'name' => $room->name,
                    'sessions' => $room->sessions->map(fn ($s) => [
                        'id' => (int) $s->id,
                        'title' => $s->title,
                        'description' => $s->description,
                        'speaker' => $s->speaker,
                        'start' => $s->start?->format('Y-m-d H:i:s'),
                        'end' => $s->end?->format('Y-m-d H:i:s'),
                        'type' => $s->type,
                        'cost' => $s->cost, // float or null
                    ])->values(),
                ])->values(),
            ])->values(),
            'tickets' => $event->tickets->map(fn ($t) => [
                'id' => (int) $t->id,
                'name' => $t->name,
                'description' => $t->description(),
                'cost' => $t->cost,
                'available' => $t->isAvailable(),
            ])->values(),
        ]);
    }
}
