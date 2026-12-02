@extends('layouts.admin')
@section('sidebar') @include('partials.event-sidebar') @endsection
@section('content')
<div class="border-bottom mb-3 pt-3 pb-2 event-title">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center">
        <h1 class="h2">{{ $event->name }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group mr-2">
                <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-outline-secondary">Edit event</a>
            </div>
            <form method="POST" action="{{ route('events.destroy', $event->id) }}"
                  onsubmit="return confirm('Delete event «{{ $event->name }}» with all its tickets, sessions and registrations?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Delete event</button>
            </form>
        </div>
    </div>
    <span class="h6">{{ $event->date->format('F j, Y') }}</span>
</div>

<div id="tickets" class="mb-3 pt-3 pb-2">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center">
        <h2 class="h4">Tickets</h2>
        <div class="btn-toolbar mb-2 mb-md-0"><div class="btn-group mr-2">
            <a href="{{ route('tickets.create', $event->id) }}" class="btn btn-sm btn-outline-secondary">Create new ticket</a>
        </div></div>
    </div>
</div>
<div class="row tickets">
@foreach($event->tickets as $ticket)
    <div class="col-md-4">
        <div class="card mb-4 shadow-sm"><div class="card-body">
            <h5 class="card-title">{{ $ticket->name }}</h5>
            <p class="card-text">{{ $ticket->cost_label }}</p>
            <p class="card-text">{!! $ticket->description ? e($ticket->description) : '&nbsp;' !!}</p>
            <form method="POST" action="{{ route('tickets.destroy', [$event->id, $ticket->id]) }}"
                  onsubmit="return confirm('Delete ticket «{{ $ticket->name }}»?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        </div></div>
    </div>
@endforeach
</div>

<div id="sessions" class="mb-3 pt-3 pb-2">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center">
        <h2 class="h4">Sessions</h2>
        <div class="btn-toolbar mb-2 mb-md-0"><div class="btn-group mr-2">
            <a href="{{ route('sessions.create', $event->id) }}" class="btn btn-sm btn-outline-secondary">Create new session</a>
        </div></div>
    </div>
</div>
<div class="table-responsive sessions">
    <table class="table table-striped">
        <thead><tr><th>Time</th><th>Type</th><th class="w-100">Title</th><th>Speaker</th><th>Channel</th></tr></thead>
        <tbody>
        @foreach($sessions as $s)
            <tr>
                <td class="text-nowrap">{{ $s->start->format('H:i') }} - {{ $s->end->format('H:i') }}</td>
                <td>{{ ucfirst($s->type) }}</td>
                <td><a href="{{ route('sessions.edit', [$event->id, $s->id]) }}">{{ $s->title }}</a></td>
                <td class="text-nowrap">{{ $s->speaker }}</td>
                <td class="text-nowrap">{{ $s->place }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div id="channels" class="mb-3 pt-3 pb-2">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center">
        <h2 class="h4">Channels</h2>
        <div class="btn-toolbar mb-2 mb-md-0"><div class="btn-group mr-2">
            <a href="{{ route('channels.create', $event->id) }}" class="btn btn-sm btn-outline-secondary">Create new channel</a>
        </div></div>
    </div>
</div>
<div class="row channels">
@foreach($event->channels as $c)
    <div class="col-md-4">
        <div class="card mb-4 shadow-sm"><div class="card-body">
            <h5 class="card-title">{{ $c->name }}</h5>
            <p class="card-text">{{ $c->rooms->sum(fn($r) => $r->sessions->count()) }} sessions, {{ $c->rooms->count() }} {{ \Illuminate\Support\Str::plural('room', $c->rooms->count()) }}</p>
        </div></div>
    </div>
@endforeach
</div>

<div id="rooms" class="mb-3 pt-3 pb-2">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center">
        <h2 class="h4">Rooms</h2>
        <div class="btn-toolbar mb-2 mb-md-0"><div class="btn-group mr-2">
            <a href="{{ route('rooms.create', $event->id) }}" class="btn btn-sm btn-outline-secondary">Create new room</a>
        </div></div>
    </div>
</div>
<div class="table-responsive rooms">
    <table class="table table-striped">
        <thead><tr><th class="w-100">Name</th><th>Capacity</th></tr></thead>
        <tbody>
        @foreach($rooms as $room)
            <tr><td>{{ $room->name }}</td><td>{{ number_format($room->capacity) }}</td></tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection