<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrganizerEventRequest;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    private function oid() { return Auth::guard('organizer')->id(); }

    private function mine($id)
    {
        return Event::where('organizer_id', $this->oid())->findOrFail($id);
    }

    public function index()
    {
        $events = Auth::guard('organizer')->user()
            ->events()->withCount('registrations')->orderBy('date')->get();
        return view('events.index', compact('events'));
    }

    public function create() { return view('events.create'); }

    public function store(OrganizerEventRequest $r)
    {
        $event = Event::create($r->validated() + ['organizer_id' => $this->oid()]);
        return redirect()->route('events.show', $event->id)->with('success', 'Event successfully created');
    }

    public function show($id)
    {
        $event = $this->mine($id);
        $event->load(['tickets', 'channels.rooms.sessions']);
        $sessions = collect();
        $rooms = collect();
        foreach ($event->channels as $c) {
            foreach ($c->rooms as $room) {
                $rooms->push($room);
                foreach ($room->sessions as $s) {
                    $s->setAttribute('place', $c->name . ' / ' . $room->name);
                    $sessions->push($s);
                }
            }
        }
        $sessions = $sessions->sortBy('start')->values();
        return view('events.show', compact('event', 'sessions', 'rooms'));
    }

    public function edit($id)
    {
        return view('events.edit', ['event' => $this->mine($id)]);
    }

    public function update(OrganizerEventRequest $r, $id)
    {
        $event = $this->mine($id);
        $event->update($r->validated());
        return redirect()->route('events.show', $event->id)->with('success', 'Event successfully updated');
    }

    public function destroy($id)
    {
        $event = $this->mine($id);

        DB::transaction(function () use ($event) {
            $ticketIds  = DB::table('event_tickets')->where('event_id', $event->id)->pluck('id');
            $regIds     = DB::table('registrations')->whereIn('ticket_id', $ticketIds)->pluck('id');
            $channelIds = DB::table('channels')->where('event_id', $event->id)->pluck('id');
            $roomIds    = DB::table('rooms')->whereIn('channel_id', $channelIds)->pluck('id');
            $sessionIds = DB::table('sessions')->whereIn('room_id', $roomIds)->pluck('id');

            DB::table('session_registrations')
                ->whereIn('registration_id', $regIds)
                ->orWhereIn('session_id', $sessionIds)
                ->delete();
            DB::table('registrations')->whereIn('id', $regIds)->delete();
            DB::table('sessions')->whereIn('id', $sessionIds)->delete();
            DB::table('rooms')->whereIn('id', $roomIds)->delete();
            DB::table('channels')->whereIn('id', $channelIds)->delete();
            DB::table('event_tickets')->whereIn('id', $ticketIds)->delete();
            $event->delete();
        });

        return redirect()->route('events.index')->with('success', 'Event successfully deleted');
    }
}