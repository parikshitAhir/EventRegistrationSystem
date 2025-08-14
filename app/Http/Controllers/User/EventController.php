<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index(): View
    {
        $upcomingEvents = Event::upcoming()
            ->with(['registrations' => function ($query) {
                $query->where('user_id', Auth::id());
            }])
            ->paginate(10);

        return view('user.events.index', compact('upcomingEvents'));
    }

    public function show(Event $event): View
    {
        $isRegistered = $event->isUserRegistered(Auth::id());

        return view('user.events.show', compact('event', 'isRegistered'));
    }

    public function register(Event $event): RedirectResponse
    {
        if (!$event->isUpcoming()) {
            return redirect()->back()
                ->with('error', 'Cannot register for past events.');
        }

        if ($event->isUserRegistered(Auth::id())) {
            return redirect()->back()
                ->with('error', 'You are already registered for this event.');
        }

        EventRegistration::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
            'registered_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Successfully registered for the event!');
    }

    public function unregister(Event $event): RedirectResponse
    {
        $registration = EventRegistration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if (!$registration) {
            return redirect()->back()
                ->with('error', 'You are not registered for this event.');
        }

        $registration->delete();

        return redirect()->back()
            ->with('success', 'Successfully unregistered from the event!');
    }

    public function myEvents(): View
    {
        $registeredEvents = Auth::user()
            ->registeredEvents()
            ->withPivot('registered_at')
            ->orderBy('date')
            ->orderBy('time')
            ->paginate(10);

        return view('user.events.my-events', compact('registeredEvents'));
    }
}
