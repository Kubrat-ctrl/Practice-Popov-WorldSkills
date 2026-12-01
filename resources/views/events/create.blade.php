@extends('layouts.admin')
@section('content')
<div class="border-bottom mb-3 pt-3 pb-2"><h1 class="h2">Manage Events</h1></div>
<div class="mb-3 pt-3 pb-2"><h2 class="h4">Create new event</h2></div>
<form method="POST" action="{{ route('events.store') }}" novalidate>
    @include('events._form', ['cancel' => route('events.index')])
</form>
@endsection
