<x-layout>

    <x-slot:title>
        Event Details
    </x-slot:title>

    <div class="card shadow-sm">
        <div class="card-body">

            <h2>{{ $event->title }}</h2>

            <p class="text-muted">
                {{ $event->event_date }}
            </p>

            <p>{{ $event->description }}</p>

            <ul class="list-unstyled">
                <li><strong>Location:</strong> {{ $event->venue->name }} ({{ $event->venue->city }})</li>
                <li><strong>Category:</strong> {{ $event->eventCategory->name }}</li>
                <li><strong>Posted by:</strong> {{ $event->user->name }}</li>
                <li><strong>Created:</strong> {{ $event->created_at?->format('Y-m-d') }}</li>
            </ul>

            {{-- EDIT --}}
            @can('update', $event)
                <a href="{{ route('event.edit', $event->id) }}" class="btn btn-warning">
                    Edit Event
                </a>
            @endcan

            {{-- BACK --}}
            <a href="{{ route('event.index') }}" class="btn btn-secondary">
                Back
            </a>

            {{-- DELETE --}}
            @can('delete', $event)
                <form action="{{ route('event.destroy', $event) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this event?');"
                      style="display:inline-block; margin-left:10px;">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>

                </form>
            @endcan

            <hr>

            {{-- REGISTRATION SECTION --}}
            @if(auth()->check())

                @php
                    $registration = $event->registrations
                        ->where('user_id', auth()->id())
                        ->first();
                @endphp

                @if(!$registration)

                    <form action="{{ route('event.register', $event) }}" method="POST">
                        @csrf
                        <button class="btn btn-success">
                            Register for event
                        </button>
                    </form>

                @else
                    <div class="alert alert-success">
                            You are already registered for this event.
                    <br>
                            Registration date:
                            {{ $registration->registered_at }}
                    </div>

                @endif

            @else

                <a href="{{ route('login.form') }}" class="btn btn-primary">
                    Login to register
                </a>

            @endif

        </div>
    </div>

</x-layout>