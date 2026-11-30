<x-layout>

    <x-slot:title>
        Edit Event
    </x-slot:title>

    <h1 class="mb-4">Edit Event</h1>

    <form method="POST" action="{{ route('event.update', $event->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control"
                   value="{{ old('title', $event->title) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $event->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Event Date</label>
            <input type="datetime-local" name="event_date" class="form-control"
                   value="{{ old('event_date', $event->event_date) }}">
        </div>

        <div class="mb-3">
            <label>Venue</label>
            <select name="venue_id" class="form-select">
                @foreach($venues as $venue)
                    <option value="{{ $venue->id }}"
                        @selected($event->venue_id == $venue->id)>
                        {{ $venue->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="event_category_id" class="form-select">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected($event->event_category_id == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Update</button>

    </form>

</x-layout>