@csrf
@php
    $s = $session ?? null;
    $type = old('type', $s->type ?? 'talk');
@endphp
<div class="row"><div class="col-12 col-lg-4 mb-3">
    <label for="selectType">Type</label>
    <select class="form-control @error('type') is-invalid @enderror" id="selectType" name="type">
        <option value="talk" @selected($type === 'talk')>Talk</option>
        <option value="workshop" @selected($type === 'workshop')>Workshop</option>
    </select>
    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div></div>
<div class="row"><div class="col-12 col-lg-6 mb-3">
    <label for="inputTitle">Title</label>
    <input type="text" class="form-control @error('title') is-invalid @enderror" id="inputTitle" name="title" value="{{ old('title', $s->title ?? '') }}">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div></div>
<div class="row"><div class="col-12 col-lg-6 mb-3">
    <label for="inputSpeaker">Speaker</label>
    <input type="text" class="form-control @error('speaker') is-invalid @enderror" id="inputSpeaker" name="speaker" value="{{ old('speaker', $s->speaker ?? '') }}">
    @error('speaker')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div></div>
<div class="row"><div class="col-12 col-lg-6 mb-3">
    <label for="selectRoom">Room</label>
    <select class="form-control @error('room_id') is-invalid @enderror" id="selectRoom" name="room_id">
        @foreach($rooms as $room)
            <option value="{{ $room->id }}" @selected(old('room_id', $s->room_id ?? null) == $room->id)>{{ $room->name }} / {{ $room->channel->name }}</option>
        @endforeach
    </select>
    @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div></div>
<div class="row"><div class="col-12 col-lg-6 mb-3">
    <label for="inputCost">Cost</label>
    <input type="number" step="0.01" class="form-control @error('cost') is-invalid @enderror" id="inputCost" name="cost" value="{{ old('cost', $s->cost ?? 0) }}">
    @error('cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div></div>
<div class="row">
    <div class="col-12 col-lg-6 mb-3">
        <label for="inputStart">Start</label>
        <input type="text" class="form-control @error('start') is-invalid @enderror" id="inputStart" name="start" placeholder="yyyy-mm-dd HH:MM" value="{{ old('start', isset($s) ? $s->start->format('Y-m-d H:i') : '') }}">
        @error('start')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-lg-6 mb-3">
        <label for="inputEnd">End</label>
        <input type="text" class="form-control @error('end') is-invalid @enderror" id="inputEnd" name="end" placeholder="yyyy-mm-dd HH:MM" value="{{ old('end', isset($s) ? $s->end->format('Y-m-d H:i') : '') }}">
        @error('end')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="row"><div class="col-12 mb-3">
    <label for="textareaDescription">Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="textareaDescription" name="description" rows="6">{{ old('description', $s->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div></div>
<hr class="mb-4">
<button class="btn btn-primary" type="submit">Save session</button>
<a href="{{ route('events.show', $event->id) }}" class="btn btn-link">Cancel</a>
