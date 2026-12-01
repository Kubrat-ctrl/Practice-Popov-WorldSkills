@extends('layouts.admin')
@section('sidebar') @include('partials.event-sidebar') @endsection
@section('content')
@include('partials.event-title')
<div class="mb-3 pt-3 pb-2"><h2 class="h4">Create new room</h2></div>
<form method="POST" action="{{ route('rooms.store', $event->id) }}" novalidate>
    @csrf
    <div class="row"><div class="col-12 col-lg-4 mb-3">
        <label for="inputName">Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="inputName" name="name" value="{{ old('name') }}">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div></div>
    <div class="row"><div class="col-12 col-lg-4 mb-3">
        <label for="selectChannel">Channel</label>
        <select class="form-control @error('channel_id') is-invalid @enderror" id="selectChannel" name="channel_id">
            @foreach($channels as $c)
                <option value="{{ $c->id }}" @selected(old('channel_id') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('channel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div></div>
    <div class="row"><div class="col-12 col-lg-4 mb-3">
        <label for="inputCapacity">Capacity</label>
        <input type="number" class="form-control @error('capacity') is-invalid @enderror" id="inputCapacity" name="capacity" value="{{ old('capacity') }}">
        @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div></div>
    <hr class="mb-4">
    <button class="btn btn-primary" type="submit">Save room</button>
    <a href="{{ route('events.show', $event->id) }}" class="btn btn-link">Cancel</a>
</form>
@endsection
