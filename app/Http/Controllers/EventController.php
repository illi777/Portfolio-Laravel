<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Venue;
use Illuminate\Support\Facades\Auth;
 

class EventController extends Controller
{
    public function __construct()
    {
    $this->middleware('auth')->except(['index', 'show']);
    }
    
    public function index()
    {
        $events = Event::all();
        return view('events.index', compact('events'));
        //
    }

    /**
     *  CREATE
     */

    public function create(Request $request)
    {
    if ($request->user()->cannot('create', Event::class)) {
        abort(403);
    }

    $categories = EventCategory::all();
    $venues = Venue::all();

    return view('events.create', compact('categories', 'venues'));
    }

    /**
     * STORE
     */
   

    public function store(Request $request)
    {
    if ($request->user()->cannot('create', Event::class)) {
        abort(403);
    }

    $request->validate([
        'title' => 'required|min:3',
        'description' => 'required',
        'event_date' => 'required',
        'venue_id' => 'required',
        'event_category_id' => 'required',
    ]);

    Event::create([
        'title' => $request->title,
        'description' => $request->description,
        'event_date' => $request->event_date,
        'user_id' => Auth::id(),
        'venue_id' => $request->venue_id,
        'event_category_id' => $request->event_category_id,
    ]);

    return redirect()->route('event.index')
        ->with('success', 'Event created successfully!');
    }

    /**
     * Display the specified resource.
     */
 

    public function show(Event $event)
    {
    return view('events.show', compact('event'));
    }

    /**
     * EDIT
     */
  
    public function edit(Request $request, Event $event)
    {
    if ($request->user()->cannot('update', $event)) {
        abort(403);
    }

    $categories = EventCategory::all();
    $venues = Venue::all();

    return view('events.edit', compact('event', 'categories', 'venues'));
    }

    /**
     * UPDATE
     */

    public function update(Request $request, Event $event)
    {
    if ($request->user()->cannot('update', $event)) {
        abort(403);
    }

    $request->validate([
        'title' => 'required|min:3',
        'description' => 'required',
        'event_date' => 'required',
        'venue_id' => 'required',
        'event_category_id' => 'required',
    ]);

    $event->update([
        'title' => $request->title,
        'description' => $request->description,
        'event_date' => $request->event_date,
        'venue_id' => $request->venue_id,
        'event_category_id' => $request->event_category_id,
    ]);

    return redirect()->route('event.show', $event->id);
    }

    /**
     * DESTROY
     */
  
    public function destroy(Request $request, Event $event)
    {
    if ($request->user()->cannot('delete', $event)) {
        abort(403);
    }

    $event->delete();

    return redirect()
        ->route('event.index')
        ->with('success', 'Event deleted successfully.');
    }
}