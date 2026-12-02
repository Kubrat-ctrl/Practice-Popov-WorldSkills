<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiHelpers;
use App\Http\Controllers\Controller;
use App\Models\Event;

class ApiEventController extends Controller
{
    use ApiHelpers;

    public function events()
    {
        $upcomingOnly = filter_var(env('API_UPCOMING_ONLY', true), FILTER_VALIDATE_BOOLEAN);
        $events = Event::with('organizer')
            ->when($upcomingOnly, fn ($q) => $q->whereDate('date', '>=', today()))
            ->orderBy('date')->orderBy('id')->get();

        return response()->json(['events' => $events->map(fn ($e) => $this->fmtEvent($e))->values()]);
    }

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
}