<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TicketController extends Controller
{
    private function mine($id)
    {
        return Event::where('organizer_id', Auth::guard('organizer')->id())->findOrFail($id);
    }

    public function create($eventId)
    {
        return view('tickets.create', ['event' => $this->mine($eventId)]);
    }

    public function store(Request $r, $eventId)
    {
        $event = $this->mine($eventId);
        $d = Validator::make($r->all(), [
            'name' => 'required|max:45',
            'cost' => 'required|numeric|min:0',
            'special_validity' => 'nullable|in:amount,date',
            'amount' => 'required_if:special_validity,amount|nullable|integer|min:1',
            'valid_until' => 'required_if:special_validity,date|nullable|date',
        ], [
            'name.required' => 'Name is required.',
            'cost.required' => 'Cost is required.',
            'cost.numeric' => 'Cost must be a number.',
            'amount.required_if' => 'Amount is required.',
            'amount.min' => 'Amount must be at least 1.',
            'valid_until.required_if' => 'Date is required.',
            'valid_until.date' => 'Date is invalid.',
        ])->validate();

        $validity = null;
        if (($d['special_validity'] ?? null) === 'amount') {
            $validity = json_encode(['type' => 'amount', 'amount' => (int) $d['amount']]);
        } elseif (($d['special_validity'] ?? null) === 'date') {
            $validity = json_encode(['type' => 'date', 'date' => Carbon::parse($d['valid_until'])->format('Y-m-d')]);
        }

        Ticket::create([
            'event_id' => $event->id,
            'name' => $d['name'],
            'cost' => $d['cost'],
            'special_validity' => $validity,
        ]);
        return redirect()->route('events.show', $event->id)->with('success', 'Ticket successfully created');
    }
}
