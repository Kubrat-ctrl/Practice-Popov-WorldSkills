<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiHelpers;
use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Session;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiRegistrationController extends Controller
{
    use ApiHelpers;

    public function register(Request $r, $organizerSlug, $eventSlug)
    {
        $attendee = $this->attendeeByToken($r);
        if (!$attendee) return $this->msg('User not logged in', 401);

        $found = $this->findEvent($organizerSlug, $eventSlug);
        if (!is_array($found)) return $found;
        [, $event] = $found;

        $ticket = Ticket::where('event_id', $event->id)->find($r->input('ticket_id'));
        if (!$ticket) return $this->msg('Ticket not found', 422);

        $sessionIds = collect($r->input('session_ids', []))->map(fn ($v) => (int) $v)->unique()->values();
        if ($sessionIds->isNotEmpty()) {
            $valid = Session::whereIn('id', $sessionIds)
                ->whereHas('room.channel', fn ($q) => $q->where('event_id', $event->id))->count();
            if ($valid !== $sessionIds->count()) return $this->msg('Session not found', 422);
        }

        $already = Registration::where('attendee_id', $attendee->id)
            ->whereHas('ticket', fn ($q) => $q->where('event_id', $event->id))->exists();
        if ($already) return $this->msg('User already registered', 401);

        $result = DB::transaction(function () use ($attendee, $ticket, $sessionIds) {
            $locked = Ticket::lockForUpdate()->find($ticket->id);
            if (!$this->ticketAvailable($locked)) return false;

            $reg = Registration::create([
                'attendee_id' => $attendee->id,
                'ticket_id' => $locked->id,
                'registration_time' => now(),
            ]);
            foreach ($sessionIds as $sid) {
                DB::table('session_registrations')->insert(['registration_id' => $reg->id, 'session_id' => $sid]);
            }
            return true;
        });

        if (!$result) return $this->msg('Ticket is no longer available', 401);
        return $this->msg('Registration successful', 200);
    }

    public function registrations(Request $r)
    {
        $attendee = $this->attendeeByToken($r);
        if (!$attendee) return $this->msg('User not logged in', 401);

        $regs = Registration::with('ticket.event.organizer')
            ->where('attendee_id', $attendee->id)->orderBy('id')->get();

        $sessionIds = DB::table('session_registrations')
            ->whereIn('registration_id', $regs->pluck('id'))
            ->orderBy('session_id')->get()->groupBy('registration_id');

        return response()->json(['registrations' => $regs->map(fn ($reg) => [
            'event' => $this->fmtEvent($reg->ticket->event),
            'session_ids' => ($sessionIds[$reg->id] ?? collect())->pluck('session_id')->map(fn ($v) => (int) $v)->values(),
        ])->values()]);
    }
}