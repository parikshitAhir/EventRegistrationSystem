<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with('registrations')
            ->orderBy('date')
            ->orderBy('time')
            ->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'location' => 'required|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($validatedData);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully!');
    }


    public function show(Event $event): View
    {
        $event->load(['participants' => function ($query) {
            $query->orderBy('event_registrations.registered_at', 'desc');
        }]);

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'location' => 'required|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validatedData['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validatedData);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully!');
    }


    public function destroy(Event $event): RedirectResponse
    {
        if ($event->image) {
            Storage::delete($event->image);
        }
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event deleted successfully!');
    }

    public function participants(Event $event): View
    {
        $participants = $event->participants()
            ->withPivot('registered_at')
            ->orderByPivot('registered_at', 'desc')
            ->paginate(20);

        return view('admin.events.participants', compact('event', 'participants'));
    }
}
