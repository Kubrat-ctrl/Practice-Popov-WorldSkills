@extends('layouts.admin')
@section('sidebar') @include('partials.event-sidebar') @endsection
@section('content')
@include('partials.event-title')
<div class="mb-3 pt-3 pb-2"><h2 class="h4">Edit session</h2></div>
<form method="POST" action="{{ route('sessions.update', [$event->id, $session->id]) }}" novalidate>
    @method('PUT')
    @include('sessions._form')
</form>
@endsection
