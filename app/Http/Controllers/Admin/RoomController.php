<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    use OwnsEvent;

    public function create($eventId)
    {
        $event = $this->mineEvent($eventId);
        return view('rooms.create', ['event' => $event, 'channels' => $event->channels()->orderBy('name')->get()]);
    }

    public function store(Request $r, $eventId)
    {
        $event = $this->mineEvent($eventId);
        $d = $r->validate([
            'name' => 'required|max:45',
            'channel_id' => ['required', Rule::exists('channels', 'id')->where('event_id', $event->id)],
            'capacity' => 'required|integer|min:1',
        ], [
            'name.required' => 'Name is required.',
            'channel_id.required' => 'Channel is required.',
            'channel_id.exists' => 'Channel is invalid.',
            'capacity.required' => 'Capacity is required.',
            'capacity.integer' => 'Capacity must be a number.',
            'capacity.min' => 'Capacity must be at least 1.',
        ]);
        Room::create($d);
        return redirect()->route('events.show', $event->id)->with('success', 'Room successfully created');
    }
}
