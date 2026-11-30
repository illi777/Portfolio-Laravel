<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function store(Event $event)
    {
        // event must be in future
        if ($event->event_date < now()) {
            return redirect()->route('event.show', $event)
                ->with('error', 'Event is already finished.');
        }

        // prevent duplicate
        $exists = Registration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->exists();

        if ($exists) {
            return redirect()->route('event.show', $event)
                ->with('error', 'You are already registered.');
        }

        // save registration
        Registration::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
            'registered_at' => now(),
        ]);

        return redirect()->route('event.show', $event)
            ->with('success', 'Successfully registered!');
    }
}