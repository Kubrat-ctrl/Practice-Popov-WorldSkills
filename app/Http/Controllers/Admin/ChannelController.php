<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Channel;
use Illuminate\Http\Request;

class ChannelController extends Controller
{
    use OwnsEvent;

    public function create($eventId)
    {
        return view('channels.create', ['event' => $this->mineEvent($eventId)]);
    }

    public function store(Request $r, $eventId)
    {
        $event = $this->mineEvent($eventId);
        $d = $r->validate(['name' => 'required|max:45'], ['name.required' => 'Name is required.']);
        Channel::create(['event_id' => $event->id, 'name' => $d['name']]);
        return redirect()->route('events.show', $event->id)->with('success', 'Channel successfully created');
    }
}
