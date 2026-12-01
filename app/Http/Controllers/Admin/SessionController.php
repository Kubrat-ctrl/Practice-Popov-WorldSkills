<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Session;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SessionController extends Controller
{
    use OwnsEvent;

    private function rooms($event)
    {
        return Room::with('channel')
            ->whereHas('channel', fn ($q) => $q->where('event_id', $event->id))
            ->orderBy('channel_id')->orderBy('name')->get();
    }

    private function mineSession($event, $id)
    {
        return Session::whereHas('room.channel', fn ($q) => $q->where('event_id', $event->id))->findOrFail($id);
    }

    private function data(Request $r, $event, $ignoreId = null)
    {
        $fmt = 'date_format:Y-m-d H:i';
        $v = Validator::make($r->all(), [
            'type' => 'required|in:talk,workshop',
            'title' => 'required|max:255',
            'speaker' => 'required|max:45',
            'room_id' => ['required', function ($attr, $val, $fail) use ($event) {
                $ok = Room::where('id', $val)->whereHas('channel', fn ($q) => $q->where('event_id', $event->id))->exists();
                if (!$ok) $fail('Room is invalid.');
            }],
            'cost' => 'nullable|numeric|min:0',
            'start' => "required|$fmt",
            'end' => "required|$fmt|after:start",
            'description' => 'required',
        ], [
            'type.required' => 'Type is required.',
            'type.in' => 'Type is invalid.',
            'title.required' => 'Title is required.',
            'speaker.required' => 'Speaker is required.',
            'room_id.required' => 'Room is required.',
            'cost.numeric' => 'Cost must be a number.',
            'cost.min' => 'Cost must not be negative.',
            'start.required' => 'Start is required.',
            'start.date_format' => 'Start must be in format yyyy-mm-dd HH:MM.',
            'end.required' => 'End is required.',
            'end.date_format' => 'End must be in format yyyy-mm-dd HH:MM.',
            'end.after' => 'End must be after start.',
            'description.required' => 'Description is required.',
        ]);

        $v->after(function ($v) use ($r, $ignoreId) {
            if ($v->errors()->isNotEmpty()) return;
            $start = Carbon::createFromFormat('Y-m-d H:i', $r->start)->format('Y-m-d H:i:00');
            $end = Carbon::createFromFormat('Y-m-d H:i', $r->end)->format('Y-m-d H:i:00');
            $busy = Session::where('room_id', $r->room_id)
                ->where('start', '<', $end)->where('end', '>', $start)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists();
            if ($busy) $v->errors()->add('room_id', 'Room already booked during this time');
        });

        $d = $v->validate();
        $d['start'] = Carbon::createFromFormat('Y-m-d H:i', $d['start'])->format('Y-m-d H:i:00');
        $d['end'] = Carbon::createFromFormat('Y-m-d H:i', $d['end'])->format('Y-m-d H:i:00');
        $d['cost'] = (isset($d['cost']) && (float) $d['cost'] > 0) ? $d['cost'] : null;
        return $d;
    }

    public function create($eventId)
    {
        $event = $this->mineEvent($eventId);
        return view('sessions.create', ['event' => $event, 'rooms' => $this->rooms($event)]);
    }

    public function store(Request $r, $eventId)
    {
        $event = $this->mineEvent($eventId);
        Session::create($this->data($r, $event));
        return redirect()->route('events.show', $event->id)->with('success', 'Session successfully created');
    }

    public function edit($eventId, $id)
    {
        $event = $this->mineEvent($eventId);
        return view('sessions.edit', [
            'event' => $event,
            'session' => $this->mineSession($event, $id),
            'rooms' => $this->rooms($event),
        ]);
    }

    public function update(Request $r, $eventId, $id)
    {
        $event = $this->mineEvent($eventId);
        $session = $this->mineSession($event, $id);
        $session->update($this->data($r, $event, $session->id));
        return redirect()->route('events.show', $event->id)->with('success', 'Session successfully updated');
    }
}
