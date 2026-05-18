<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Resident;
use App\Models\RouletteHistory;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalResidents = Resident::count();
        $activeResidents = Resident::where('is_active', true)->count();
        $upcomingEvents = Event::where('status', 'scheduled')->whereDate('event_date', '>=', now())->count();
        $completedEvents = Event::where('status', 'completed')->count();

        $recentEvents = Event::with('organizer')->orderByDesc('event_date')->limit(5)->get();
        $recentWinners = RouletteHistory::with(['winner', 'event'])->orderByDesc('spun_at')->limit(5)->get();

        return view('pages.dashboard', compact(
            'totalResidents', 'activeResidents', 'upcomingEvents', 'completedEvents',
            'recentEvents', 'recentWinners'
        ));
    }
}