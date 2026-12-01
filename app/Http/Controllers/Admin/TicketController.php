<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    use OwnsEvent;

    public function create(string $event)
    {
        return view('tickets.create', ['event' => $this->ownEvent($event)]);
    }

    public function store(Request $request, string $event): RedirectResponse
    {
        $event = $this->ownEvent($event);

        // The form sends '' for "None"; "none" is accepted too.
        $type = $request->input('special_validity');
        $type = in_array($type, ['amount', 'date'], true) ? $type : null;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:45'],
            'cost' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'special_validity' => ['nullable', Rule::in(['', 'none', 'amount', 'date'])],
            // only the field of the chosen rule is validated; the other one is ignored
            'amount' => $type === 'amount' ? ['required', 'integer', 'min:1'] : ['nullable'],
            'valid_until' => $type === 'date' ? ['required', 'date'] : ['nullable'],
        ], [
            'name.required' => 'Name is required.',
            'cost.required' => 'Cost is required.',
            'cost.numeric' => 'Cost must be a number.',
            'amount.required' => 'Amount is required.',
            'amount.integer' => 'Amount must be a whole number.',
            'amount.min' => 'Amount must be at least 1.',
            'valid_until.required' => 'Date is required.',
            'valid_until.date' => 'Date must be in the format yyyy-mm-dd HH:MM.',
        ]);

        // Same JSON structure as in db-dump.sql
        $validity = match ($type) {
            'amount' => json_encode(['type' => 'amount', 'amount' => (int) $data['amount']]),
            'date' => json_encode(['type' => 'date', 'date' => Carbon::parse($data['valid_until'])->format('Y-m-d')]),
            default => null,
        };

        $event->tickets()->create([
            'name' => $data['name'],
            'cost' => $data['cost'],
            'special_validity' => $validity,
        ]);

        return redirect()->route('events.show', $event->id)->with('success', 'Ticket successfully created');
    }
}
