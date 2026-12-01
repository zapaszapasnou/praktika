@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Events</h1>
    </div>

    <div class="mb-3 pt-3 pb-2">
        <h2 class="h4">Create new event</h2>
    </div>

    @include('events._form', ['event' => null, 'action' => route('events.store')])
@endsection
