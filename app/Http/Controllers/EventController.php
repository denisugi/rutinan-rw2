<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Resident;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('organizer')->orderByDesc('event_date')->get();
        return view('pages.events.index', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'location' => 'nullable|string',
            'organizer_id' => 'nullable|exists:residents,id',
        ]);

        Event::create($validated);

        return redirect()->back()->with('success', 'Acara berhasil ditambahkan!');
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'location' => 'nullable|string',
            'organizer_id' => 'nullable|exists:residents,id',
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);

        $event->update($validated);

        return redirect()->back()->with('success', 'Acara berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->back()->with('success', 'Acara berhasil dihapus!');
    }
}