<div class="card mb-3 shadow-sm">
    <div class="card-body">

        <h5 class="card-title">{{ $event->title }}</h5>

        <h6 class="card-subtitle mb-2 text-muted">
            {{ $event->event_date }}
        </h6>

        <ul class="list-unstyled mb-3">
            <li><strong>Location:</strong>
                {{ $event->venue->name }} ({{ $event->venue->city }})
            </li>

            <li><strong>Category:</strong>
                {{ $event->eventCategory->name }}
            </li>

            <li><strong>Posted by:</strong>
                {{ $event->user->name }}
            </li>

            <li><strong>Date:</strong>
                {{ $event->created_at?->format('Y-m-d') }}
            </li>
        </ul>

       

        <a href="{{ route('event.show', $event->id) }}" class="btn btn-primary">
            View Details
        </a>

    </div>
</div>