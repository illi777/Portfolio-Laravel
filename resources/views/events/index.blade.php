<x-layout>

    <x-slot:title>
        Events
    </x-slot:title>

    <h1 class="mb-4">Events</h1>

    @if ($events->count())
        <div class="row">
            @foreach ($events as $event)
                <div class="col-md-6 col-lg-4">
                    <x-event-card :event="$event" />
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            No events available.
        </div>
    @endif

</x-layout>