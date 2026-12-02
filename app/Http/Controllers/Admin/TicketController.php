<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketRequest;
use App\Models\Event;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

    public function store(TicketRequest $r, $eventId)
    {
        $event = $this->mine($eventId);
        $d = $r->validated();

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

    public function destroy($eventId, $ticketId)
    {
        $event = $this->mine($eventId);
        $ticket = Ticket::where('event_id', $event->id)->findOrFail($ticketId);

        DB::transaction(function () use ($ticket) {
            $regIds = $ticket->registrations()->pluck('id');
            DB::table('session_registrations')->whereIn('registration_id', $regIds)->delete();
            $ticket->registrations()->delete();
            $ticket->delete();
        });

        return redirect()->route('events.show', $event->id)->with('success', 'Ticket successfully deleted');
    }
}