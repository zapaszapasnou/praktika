@php
    $s = $session ?? null;
    $selectedRoom = old('room', old('room_id', $s?->room_id));
@endphp
<form class="needs-validation" novalidate method="POST" action="{{ $action }}">
    @csrf
    @if ($s)
        @method('PUT')
    @endif

    <div class="row">
        <div class="col-12 col-lg-4 mb-3">
            <label for="selectType">Type</label>
            <select class="form-control @error('type') is-invalid @enderror" id="selectType" name="type">
                <option value="talk" @selected(old('type', $s?->type ?? 'talk') === 'talk')>Talk</option>
                <option value="workshop" @selected(old('type', $s?->type) === 'workshop')>Workshop</option>
            </select>
            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-4 mb-3">
            <label for="inputTitle">Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="inputTitle" name="title" value="{{ old('title', $s?->title) }}">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-4 mb-3">
            <label for="inputSpeaker">Speaker</label>
            <input type="text" class="form-control @error('speaker') is-invalid @enderror" id="inputSpeaker" name="speaker" value="{{ old('speaker', $s?->speaker) }}">
            @error('speaker') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-4 mb-3">
            <label for="selectRoom">Room</label>
            <select class="form-control @if ($errors->has('room') || $errors->has('room_id')) is-invalid @endif" id="selectRoom" name="room">
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected((string) $selectedRoom === (string) $room->id)>{{ $room->name }} / {{ $room->channel->name }}</option>
                @endforeach
            </select>
            @if ($errors->has('room') || $errors->has('room_id'))
                <div class="invalid-feedback">{{ $errors->first('room') ?: $errors->first('room_id') }}</div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-4 mb-3">
            <label for="inputCost">Cost</label>
            <input type="number" step="0.01" min="0" class="form-control @error('cost') is-invalid @enderror" id="inputCost" name="cost" value="{{ old('cost', $s?->cost ?? 0) }}">
            @error('cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-6 mb-3">
            <label for="inputStart">Start</label>
            <input type="text" class="form-control @error('start') is-invalid @enderror" id="inputStart" name="start"
                   placeholder="yyyy-mm-dd HH:MM" value="{{ old('start', $s?->start?->format('Y-m-d H:i')) }}">
            @error('start') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12 col-lg-6 mb-3">
            <label for="inputEnd">End</label>
            <input type="text" class="form-control @error('end') is-invalid @enderror" id="inputEnd" name="end"
                   placeholder="yyyy-mm-dd HH:MM" value="{{ old('end', $s?->end?->format('Y-m-d H:i')) }}">
            @error('end') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-3">
            <label for="textareaDescription">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="textareaDescription" name="description" rows="5">{{ old('description', $s?->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <hr class="mb-4">
    <button class="btn btn-primary" type="submit">Save session</button>
    <a href="{{ route('events.show', $event->id) }}" class="btn btn-link">Cancel</a>
</form>
