<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Session;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SessionController extends Controller
{
    use OwnsEvent;

    public function create(string $event)
    {
        $event = $this->ownEvent($event);

        return view('sessions.create', ['event' => $event, 'rooms' => $this->rooms($event)]);
    }

    public function store(Request $request, string $event): RedirectResponse
    {
        $event = $this->ownEvent($event);

        Session::create($this->validated($request, $event));

        return redirect()->route('events.show', $event->id)->with('success', 'Session successfully created');
    }

    public function edit(string $event, string $session)
    {
        $event = $this->ownEvent($event);
        $session = $event->sessions()->findOrFail($session);

        return view('sessions.edit', ['event' => $event, 'session' => $session, 'rooms' => $this->rooms($event)]);
    }

    public function update(Request $request, string $event, string $session): RedirectResponse
    {
        $event = $this->ownEvent($event);
        $session = $event->sessions()->findOrFail($session);

        $session->update($this->validated($request, $event, $session));

        return redirect()->route('events.show', $event->id)->with('success', 'Session successfully updated');
    }

    /** Rooms of the event as "Room / Channel" options. */
    private function rooms(Event $event)
    {
        return $event->rooms()->with('channel')->orderBy('rooms.id')->get();
    }

    private function validated(Request $request, Event $event, ?Session $current = null): array
    {
        $roomIds = $event->rooms()->pluck('rooms.id')->all();

        $validator = Validator::make($request->all(), [
            'type' => ['required', Rule::in(['talk', 'workshop'])],
            'title' => ['required', 'string', 'max:255'],
            'speaker' => ['required', 'string', 'max:45'],
            // template field is "room"; "room_id" is accepted as well
            'room' => ['required_without:room_id', 'nullable', Rule::in($roomIds)],
            'room_id' => ['required_without:room', 'nullable', Rule::in($roomIds)],
            'cost' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after:start'],
            'description' => ['required', 'string'],
        ], [
            'type.required' => 'Type is required.',
            'type.in' => 'Type must be talk or workshop.',
            'title.required' => 'Title is required.',
            'speaker.required' => 'Speaker is required.',
            'room.required_without' => 'Room is required.',
            'room.in' => 'Room is required.',
            'room_id.required_without' => 'Room is required.',
            'room_id.in' => 'Room is required.',
            'cost.numeric' => 'Cost must be a number.',
            'start.required' => 'Start is required.',
            'start.date' => 'Start must be in the format yyyy-mm-dd HH:MM.',
            'end.required' => 'End is required.',
            'end.date' => 'End must be in the format yyyy-mm-dd HH:MM.',
            'end.after' => 'End must be after start.',
            'description.required' => 'Description is required.',
        ]);

        $validator->after(function ($v) use ($request, $current) {
            if ($v->errors()->hasAny(['room', 'room_id', 'start', 'end'])) {
                return;
            }

            $roomId = (int) ($request->input('room') ?: $request->input('room_id'));
            $start = Carbon::parse($request->input('start'));
            $end = Carbon::parse($request->input('end'));

            // A room cannot host two sessions at the same time: existing.start < new.end AND existing.end > new.start
            // (back-to-back sessions, end == start, are allowed).
            $clash = Session::where('room_id', $roomId)
                ->where('start', '<', $end)
                ->where('end', '>', $start)
                ->when($current, fn ($q) => $q->where('id', '!=', $current->id))
                ->exists();

            if ($clash) {
                $v->errors()->add('room', 'Room already booked during this time');
            }
        });

        $data = $validator->validate();

        $cost = $data['cost'] ?? null;

        return [
            'room_id' => (int) ($data['room'] ?? $data['room_id']),
            'type' => $data['type'],
            'title' => $data['title'],
            'speaker' => $data['speaker'],
            'description' => $data['description'],
            'start' => Carbon::parse($data['start'])->format('Y-m-d H:i:s'),
            'end' => Carbon::parse($data['end'])->format('Y-m-d H:i:s'),
            // no cost (empty / 0) is stored as NULL => the API returns "cost": null
            'cost' => ($cost === null || $cost === '' || (float) $cost == 0.0) ? null : $cost,
        ];
    }
}
