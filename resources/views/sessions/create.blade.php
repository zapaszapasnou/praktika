@extends('layouts.admin')

@section('content')
    @include('partials.event-header')

    <div class="mb-3 pt-3 pb-2">
        <h2 class="h4">Create new session</h2>
    </div>

    @include('sessions._form', ['session' => null, 'action' => route('sessions.store', $event->id)])
@endsection
