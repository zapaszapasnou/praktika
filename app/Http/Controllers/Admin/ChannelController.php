<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChannelController extends Controller
{
    use OwnsEvent;

    public function create(string $event)
    {
        return view('channels.create', ['event' => $this->ownEvent($event)]);
    }

    public function store(Request $request, string $event): RedirectResponse
    {
        $event = $this->ownEvent($event);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:45'],
        ], ['name.required' => 'Name is required.']);

        $event->channels()->create(['name' => $data['name']]);

        return redirect()->route('events.show', $event->id)->with('success', 'Channel successfully created');
    }
}
