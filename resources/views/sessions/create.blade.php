@extends('layouts.admin')
@section('sidebar') @include('partials.event-sidebar') @endsection
@section('content')
@include('partials.event-title')
<div class="mb-3 pt-3 pb-2"><h2 class="h4">Create new session</h2></div>
<form method="POST" action="{{ route('sessions.store', $event->id) }}" novalidate>
    @include('sessions._form')
</form>
@endsection
