@extends('layouts.admin')

@section('content')
    @include('partials.event-header')

    <div class="mb-3 pt-3 pb-2">
        <h2 class="h4">Edit event</h2>
    </div>

    @include('events._form', ['action' => route('events.update', $event->id)])
@endsection
