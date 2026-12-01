@extends('layouts.admin')
@section('sidebar') @include('partials.event-sidebar') @endsection
@section('content')
@include('partials.event-title')
<div class="mb-3 pt-3 pb-2"><h2 class="h4">Create new channel</h2></div>
<form method="POST" action="{{ route('channels.store', $event->id) }}" novalidate>
    @csrf
    <div class="row"><div class="col-12 col-lg-4 mb-3">
        <label for="inputName">Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="inputName" name="name" value="{{ old('name') }}">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div></div>
    <hr class="mb-4">
    <button class="btn btn-primary" type="submit">Save channel</button>
    <a href="{{ route('events.show', $event->id) }}" class="btn btn-link">Cancel</a>
</form>
@endsection
