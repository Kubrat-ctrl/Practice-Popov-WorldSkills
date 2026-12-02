<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiHelpers;
use App\Http\Controllers\Controller;
use App\Models\Ticket;

class ApiTicketController extends Controller
{
    use ApiHelpers;

    public function destroy($organizerSlug, $eventSlug, $ticketId)
    {
        $found = $this->findEvent($organizerSlug, $eventSlug);
        if (!is_array($found)) return $found;
        [, $event] = $found;

        $ticket = Ticket::where('event_id', $event->id)->find($ticketId);
        if (!$ticket) return $this->msg('Ticket not found', 404);

        if ($ticket->registrations()->exists()) {
            return $this->msg('Cannot delete ticket: registrations exist', 422);
        }

        $ticket->delete();

        return $this->msg('Ticket deleted', 200);
    }
}