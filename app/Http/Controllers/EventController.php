<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Event::withCount([
            'registrations' => function ($q) {
                $q->where('status', 'confirmed');
            }
        ]);

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $events = $query->where('date', '>=', now()->subDay())
                         ->orderBy('date', 'asc')
                         ->paginate(12);

        return view('events.index', compact('events'));
    }

    /**
     * Charge la page suivante d'événements (utilisé par le bouton "Voir plus").
     */
    public function loadMore(Request $request)
    {
        $query = Event::withCount([
            'registrations' => function ($q) {
                $q->where('status', 'confirmed');
            }
        ]);

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $events = $query->where('date', '>=', now()->subDay())
                         ->orderBy('date', 'asc')
                         ->paginate(12, ['*'], 'page', $request->input('page', 1));

        $html = view('events._cards-only', compact('events'))->render();

        return response()->json([
            'html'     => $html,
            'hasMore'  => $events->hasMorePages(),
            'nextPage' => $events->currentPage() + 1,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        $event->load(['registrations.user', 'creator']);

        return view('events.show', compact('event'));
    }

    public function register(Event $event)
    {
        $user = auth()->user();
        $existing = Registration::where('event_id', $event->id)
                                  ->where('user_id', $user->id)
                                  ->first();
        if ($existing) {
            if ($existing->status == 'cancelled') {
                $existing->update(['status' => 'confirmed']);
                return back()->with('success', 'votre inscription a ete re_activé');
            }
            return back()->with('error', 'vous etes deja inscrit a cet evenement');
        }

        $count = Registration::where('event_id', $event->id)
                                  ->where('status', 'confirmed')
                                  ->count();

        if ($count >= $event->max_capacity) {
            return back()->with('error', 'il ya plus assez de place');
        }

        Registration::create([
            'event_id' => $event->id,
            'user_id'  => $user->id,
            'status'   => 'confirmed',
        ]);
        return back()->with('success', 'il ya encore de place disponible vous pouvez etre enregistre');
    }

    public function cancelRegistration(Event $event)
    {
        $registration = Registration::where('event_id', $event->id)
                                     ->where('user_id', auth()->id())
                                     ->first();

        if ($registration) {
            $registration->update(['status' => 'cancelled']);
            return back()->with('success', 'inscription annulée');
        }
    }

    public function myRegistrations()
    {
        $registrations = Registration::with('event')
                               ->where('user_id', auth()->id())
                               ->where('status', 'confirmed')
                               ->orderBy('created_at', 'desc')
                               ->get();

        return view('events.my-registrations', compact('registrations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}