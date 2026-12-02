<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\Organizer;
use App\Models\Registration;
use App\Models\Session;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    // ---------- helpers ----------
    private function msg($text, $code)
    {
        return response()->json(['message' => $text], $code);
    }

    private function attendeeByToken(Request $r)
    {
        $token = $r->query('token');
        if (!$token) return null;
        return Attendee::where('login_token', $token)->first();
    }

    private function fmtOrganizer(Organizer $o)
    {
        return ['id' => $o->id, 'name' => $o->name, 'slug' => $o->slug];
    }

    private function fmtEvent(Event $e)
    {
        return [
            'id' => $e->id,
            'name' => $e->name,
            'slug' => $e->slug,
            'date' => $e->date->format('Y-m-d'),
            'organizer' => $this->fmtOrganizer($e->organizer),
        ];
    }

    private function ticketAvailable(Ticket $t)
    {
        $v = $t->validity;
        if (!$v) return true;
        if (($v['type'] ?? '') === 'date') {
            return now()->lte(Carbon::parse($v['date'])->endOfDay());
        }
        if (($v['type'] ?? '') === 'amount') {
            return $t->registrations()->count() < (int) $v['amount'];
        }
        return true;
    }

    // returns [organizer, event] or a JSON 404 response
    private function findEvent($organizerSlug, $eventSlug)
    {
        $organizer = Organizer::where('slug', $organizerSlug)->first();
        if (!$organizer) return $this->msg('Organizer not found', 404);
        $event = Event::where('organizer_id', $organizer->id)->where('slug', $eventSlug)->first();
        if (!$event) return $this->msg('Event not found', 404);
        return [$organizer, $event];
    }

    // ---------- B1: all upcoming events ----------
    public function events()
    {
        // set API_UPCOMING_ONLY=false in .env to list past events too (dump events are old)
        $upcomingOnly = filter_var(env('API_UPCOMING_ONLY', true), FILTER_VALIDATE_BOOLEAN);
        $events = Event::with('organizer')
            ->when($upcomingOnly, fn ($q) => $q->whereDate('date', '>=', today()))
            ->orderBy('date')->orderBy('id')->get();

        return response()->json(['events' => $events->map(fn ($e) => $this->fmtEvent($e))->values()]);
    }

    // ---------- B2: event detail ----------
    public function event($organizerSlug, $eventSlug)
    {
        $found = $this->findEvent($organizerSlug, $eventSlug);
        if (!is_array($found)) return $found;
        [, $event] = $found;

        $event->load(['tickets', 'channels.rooms.sessions']);

        $channels = $event->channels->sortBy('id')->map(function ($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'rooms' => $c->rooms->sortBy('id')->map(function ($room) {
                    return [
                        'id' => $room->id,
                        'name' => $room->name,
                        'sessions' => $room->sessions->sortBy('start')->map(fn ($s) => [
                            'id' => $s->id,
                            'title' => $s->title,
                            'description' => $s->description,
                            'speaker' => $s->speaker,
                            'start' => $s->start->format('Y-m-d H:i:s'),
                            'end' => $s->end->format('Y-m-d H:i:s'),
                            'type' => $s->type,
                            'cost' => $s->cost === null ? null : (float) $s->cost,
                        ])->values(),
                    ];
                })->values(),
            ];
        })->values();

        $tickets = $event->tickets->sortBy('id')->map(fn ($t) => [
            'id' => $t->id,
            'name' => $t->name,
            'description' => $t->description,
            'cost' => (float) $t->cost,
            'available' => $this->ticketAvailable($t),
        ])->values();

        return response()->json([
            'id' => $event->id,
            'name' => $event->name,
            'slug' => $event->slug,
            'date' => $event->date->format('Y-m-d'),
            'channels' => $channels,
            'tickets' => $tickets,
        ]);
    }

    // ---------- B3: login / logout ----------
    public function login(Request $r)
    {
        $lastname = $r->input('lastname');
        $code = $r->input('registration_code');
        $attendee = ($lastname && $code)
            ? Attendee::where('lastname', $lastname)->where('registration_code', $code)->first()
            : null;
        if (!$attendee) return $this->msg('Invalid login', 401);

        $attendee->login_token = md5($attendee->username);
        $attendee->save();

        return response()->json([
            'firstname' => $attendee->firstname,
            'lastname' => $attendee->lastname,
            'username' => $attendee->username,
            'email' => $attendee->email,
            'token' => $attendee->login_token,
        ]);
    }

    public function logout(Request $r)
    {
        $attendee = $this->attendeeByToken($r);
        if (!$attendee) return $this->msg('Invalid token', 401);
        $attendee->login_token = '';
        $attendee->save();
        return $this->msg('Logout success', 200);
    }

    // ---------- B4a: register for an event ----------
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

    // ---------- B4b: my registrations ----------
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
