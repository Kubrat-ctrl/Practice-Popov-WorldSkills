<?php
namespace App\Http\Controllers\Api\Concerns;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\Organizer;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;

trait ApiHelpers
{
    protected function msg($text, $code)
    {
        return response()->json(['message' => $text], $code);
    }

    protected function attendeeByToken(Request $r)
    {
        $token = $r->query('token');
        if (!$token) return null;
        return Attendee::where('login_token', $token)->first();
    }

    protected function fmtOrganizer(Organizer $o)
    {
        return ['id' => $o->id, 'name' => $o->name, 'slug' => $o->slug];
    }

    protected function fmtEvent(Event $e)
    {
        return [
            'id' => $e->id,
            'name' => $e->name,
            'slug' => $e->slug,
            'date' => $e->date->format('Y-m-d'),
            'organizer' => $this->fmtOrganizer($e->organizer),
        ];
    }

    protected function ticketAvailable(Ticket $t)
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
    protected function findEvent($organizerSlug, $eventSlug)
    {
        $organizer = Organizer::where('slug', $organizerSlug)->first();
        if (!$organizer) return $this->msg('Organizer not found', 404);
        $event = Event::where('organizer_id', $organizer->id)->where('slug', $eventSlug)->first();
        if (!$event) return $this->msg('Event not found', 404);
        return [$organizer, $event];
    }
}