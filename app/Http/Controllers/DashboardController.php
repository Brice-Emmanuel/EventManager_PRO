<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role == 'admin') {
            // Statistiques admin
            $stats = [
                'total_events' => Event::count(),
                'upcoming_events' => Event::where('date', '>=', Carbon::today())->count(),
                'total_registrations' => Registration::where('status', 'confirmed')->count(),
                'recent_registrations' => Registration::with(['user', 'event'])
                                            ->where('status', 'confirmed')
                                            ->latest()
                                            ->limit(5)
                                            ->get(),
                'events' => Event::withCount(['registrations' => function ($q) {
                                $q->where('status', 'confirmed');
                            }])
                            ->latest()
                            ->limit(5)
                            ->get(),
            ];

            return view('dashboard.admin', compact('stats'));
        } else {
            // Statistiques participant
            $stats = [
                'my_events' => Registration::where('user_id', $user->id)
                                ->where('status', 'confirmed')
                                ->count(),
                'upcoming' => Registration::where('user_id', $user->id)
                                ->where('status', 'confirmed')
                                ->whereHas('event', function ($q) {
                                    $q->where('date', '>=', Carbon::today());
                                })
                                ->count(),
                'registrations' => Registration::with('event')
                                ->where('user_id', $user->id)
                                ->where('status', 'confirmed')
                                ->latest()
                                ->limit(5)
                                ->get()
            ];

            return view('dashboard.participant', compact('stats'));
        }
    }
}