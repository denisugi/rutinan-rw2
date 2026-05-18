<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Resident;
use App\Models\RouletteHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RouletteController extends Controller
{
    public function index()
    {
        $residents = Resident::where('is_active', true)->orderBy('name')->get();
        $events = Event::where('status', 'scheduled')->orderByDesc('event_date')->get();
        $history = RouletteHistory::with(['event', 'winner', 'spunBy'])->orderByDesc('spun_at')->limit(20)->get();

        return view('pages.roulette.index', compact('residents', 'events', 'history'));
    }

    public function spin(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'spun_by' => 'required|exists:residents,id',
        ]);

        $event = Event::findOrFail($validated['event_id']);
        $spunBy = Resident::findOrFail($validated['spun_by']);

        $participants = Resident::where('is_active', true)->get();

        if ($participants->isEmpty()) {
            return response()->json(['error' => 'Tidak ada warga yang bisa diundi.'], 422);
        }

        // Random winner
        $winner = $participants->random();

        // Simpan ke history
        $history = RouletteHistory::create([
            'event_id' => $validated['event_id'],
            'winner_id' => $winner->id,
            'spun_by' => $validated['spun_by'],
        ]);

        // Update event organizer
        $event->update(['organizer_id' => $winner->id, 'status' => 'scheduled']);

        return response()->json([
            'success' => true,
            'winner' => [
                'id' => $winner->id,
                'name' => $winner->name,
            ],
            'history_id' => $history->id,
        ]);
    }

    public function history()
    {
        $history = RouletteHistory::with(['event', 'winner', 'spunBy'])
            ->orderByDesc('spun_at')
            ->paginate(20);

        return view('pages.roulette.history', compact('history'));
    }
}