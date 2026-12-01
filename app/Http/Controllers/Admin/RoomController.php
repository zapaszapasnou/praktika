<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    use OwnsEvent;

    public function create(string $event)
    {
        $event = $this->ownEvent($event);

        return view('rooms.create', ['event' => $event, 'channels' => $event->channels()->orderBy('id')->get()]);
    }

    public function store(Request $request, string $event): RedirectResponse
    {
        $event = $this->ownEvent($event);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:45'],
            // template field is called "channel"; "channel_id" is accepted as well
            'channel' => ['required_without:channel_id', 'nullable', Rule::in($event->channels()->pluck('id')->all())],
            'channel_id' => ['required_without:channel', 'nullable', Rule::in($event->channels()->pluck('id')->all())],
            'capacity' => ['required', 'integer', 'min:1'],
        ], [
            'name.required' => 'Name is required.',
            'channel.required_without' => 'Channel is required.',
            'channel.in' => 'Channel is invalid.',
            'channel_id.required_without' => 'Channel is required.',
            'channel_id.in' => 'Channel is invalid.',
            'capacity.required' => 'Capacity is required.',
            'capacity.integer' => 'Capacity must be a whole number.',
            'capacity.min' => 'Capacity must be at least 1.',
        ]);

        Room::create([
            'channel_id' => (int) ($data['channel'] ?? $data['channel_id']),
            'name' => $data['name'],
            'capacity' => (int) $data['capacity'],
        ]);

        return redirect()->route('events.show', $event->id)->with('success', 'Room successfully created');
    }
}
