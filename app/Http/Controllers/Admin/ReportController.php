<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    use OwnsEvent;

    public function capacity($eventId)
    {
        $event = $this->mineEvent($eventId);

        $sessions = Session::with('room')
            ->whereHas('room.channel', fn ($q) => $q->where('event_id', $event->id))
            ->orderBy('start')->get();

        // talk: no extra registration needed -> everyone registered for the event may attend
        $eventRegistrations = $event->registrations()->count();
        // workshop: only people who registered for this particular session
        $workshopCounts = DB::table('session_registrations')
            ->whereIn('session_id', $sessions->pluck('id'))
            ->selectRaw('session_id, count(*) as c')->groupBy('session_id')->pluck('c', 'session_id');

        $rows = $sessions->map(function ($s) use ($eventRegistrations, $workshopCounts) {
            $attendees = $s->type === 'workshop' ? (int) ($workshopCounts[$s->id] ?? 0) : $eventRegistrations;
            return [
                'title' => $s->title,
                'capacity' => (int) $s->room->capacity,
                'attendees' => $attendees,
            ];
        })->values();

        return view('reports.capacity', ['event' => $event, 'rows' => $rows]);
    }
}
