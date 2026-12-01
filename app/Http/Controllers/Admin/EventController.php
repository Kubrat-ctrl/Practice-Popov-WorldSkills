<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    private function oid() { return Auth::guard('organizer')->id(); }

    // tenant isolation: only events of the logged-in organizer, otherwise 404
    private function mine($id)
    {
        return Event::where('organizer_id', $this->oid())->findOrFail($id);
    }

    private function validated(Request $r, $ignoreId = null)
    {
        return Validator::make($r->all(), [
            'name' => 'required|max:45',
            'slug' => ['required', 'max:45', 'regex:/^[a-z0-9-]+$/',
                Rule::unique('events', 'slug')->where('organizer_id', $this->oid())->ignore($ignoreId)],
            'date' => 'required|date_format:Y-m-d',
        ], [
            'name.required' => 'Name is required.',
            'slug.required' => "Slug must not be empty and only contain a-z, 0-9 and '-'",
            'slug.regex' => "Slug must not be empty and only contain a-z, 0-9 and '-'",
            'slug.unique' => 'Slug is already used',
            'date.required' => 'Date is required.',
            'date.date_format' => 'Date must be in format yyyy-mm-dd.',
        ])->validate();
    }

    public function index()
    {
        $events = Auth::guard('organizer')->user()
            ->events()->withCount('registrations')->orderBy('date')->get();
        return view('events.index', compact('events'));
    }

    public function create() { return view('events.create'); }

    public function store(Request $r)
    {
        $data = $this->validated($r);
        $event = Event::create($data + ['organizer_id' => $this->oid()]);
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

    public function update(Request $r, $id)
    {
        $event = $this->mine($id);
        $event->update($this->validated($r, $event->id));
        return redirect()->route('events.show', $event->id)->with('success', 'Event successfully updated');
    }
}
