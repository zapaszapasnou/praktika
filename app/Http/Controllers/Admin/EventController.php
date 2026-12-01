<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    use OwnsEvent;

    public function index()
    {
        $events = $this->organizer()->events()
            ->withCount('registrations')
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $event = $this->organizer()->events()->create($data);

        return redirect()->route('events.show', $event->id)->with('success', 'Event successfully created');
    }

    public function show(string $event)
    {
        $event = $this->ownEvent($event);

        $event->load([
            'tickets' => fn ($q) => $q->orderBy('id'),
            'channels' => fn ($q) => $q->orderBy('id'),
            'channels.rooms' => fn ($q) => $q->orderBy('id'),
            'channels.rooms.sessions',
        ]);

        $sessions = $event->sessions()
            ->with('room.channel')
            ->orderBy('start')
            ->orderBy('id')
            ->get();

        $rooms = $event->rooms()->with('channel')->orderBy('rooms.id')->get();

        return view('events.show', compact('event', 'sessions', 'rooms'));
    }

    public function edit(string $event)
    {
        return view('events.edit', ['event' => $this->ownEvent($event)]);
    }

    public function update(Request $request, string $event): RedirectResponse
    {
        $event = $this->ownEvent($event);

        $event->update($this->validated($request, $event));

        return redirect()->route('events.show', $event->id)->with('success', 'Event successfully updated');
    }

    private function validated(Request $request, ?Event $event = null): array
    {
        $slugMessage = "Slug must not be empty and only contain a-z, 0-9 and '-'";

        return $request->validate([
            'name' => ['required', 'string', 'max:45'],
            'slug' => [
                'bail', 'required', 'max:45', 'regex:/^[a-z0-9-]+$/',
                // unique only among THIS organizer's events
                Rule::unique('events', 'slug')
                    ->where('organizer_id', $this->organizer()->id)
                    ->ignore($event?->id),
            ],
            'date' => ['required', 'date_format:Y-m-d'],
        ], [
            'name.required' => 'Name is required.',
            'slug.required' => $slugMessage,
            'slug.regex' => $slugMessage,
            'slug.max' => $slugMessage,
            'slug.unique' => 'Slug is already used',
            'date.required' => 'Date is required.',
            'date.date_format' => 'Date must be in the format yyyy-mm-dd.',
        ]);
    }
}
