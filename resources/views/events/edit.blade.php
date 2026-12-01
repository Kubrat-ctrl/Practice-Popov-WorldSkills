@extends('layouts.admin')
@section('sidebar') @include('partials.event-sidebar') @endsection
@section('content')
<div class="border-bottom mb-3 pt-3 pb-2">
    <h1 class="h2">{{ $event->name }}</h1>
    <span class="h6">{{ $event->date->format('F j, Y') }}</span>
</div>
<div class="mb-3 pt-3 pb-2"><h2 class="h4">Edit event</h2></div>
<form method="POST" action="{{ route('events.update', $event->id) }}" novalidate>
    @method('PUT')
    @include('events._form', ['cancel' => route('events.show', $event->id)])
</form>
@endsection
