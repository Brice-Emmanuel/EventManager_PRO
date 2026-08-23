@extends('layouts.app')

@section('title', 'Mes réservations')

@section('content')
<div class="space-y-6">
    <h2 class="text-2xl font-bold text-primary">
        <i class="fas fa-ticket-alt text-secondary mr-2"></i>
        Mes réservations
    </h2>

    @if($registrations->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($registrations as $registration)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden card-hover">
                    <div class="p-4 sm:p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-medium px-2 py-1 rounded-full bg-secondary text-white">
                                {{ ucfirst($registration->event->category) }}
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ $registration->event->date->format('d/m/Y') }}
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-bold text-primary mb-2">{{ $registration->event->title }}</h3>
                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($registration->event->description, 80) }}</p>
                        
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-map-marker-alt text-secondary mr-2"></i>
                            {{ $registration->event->location }}
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm">
                                <i class="fas fa-calendar text-secondary mr-1"></i>
                                {{ $registration->event->date->format('d/m/Y') }}
                            </span>
                            
                            <a href="{{ route('events.show', $registration->event) }}" class="btn-primary text-white px-4 py-2 rounded-lg text-sm">
                                Voir
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <i class="fas fa-ticket-alt text-6xl text-gray-300 mb-4 block"></i>
            <p class="text-gray-500 text-lg">Vous n'avez aucune réservation</p>
            <a href="{{ route('events.index') }}" class="text-secondary hover:underline mt-2 inline-block">
                <i class="fas fa-arrow-right mr-1"></i>Découvrir les événements
            </a>
        </div>
    @endif
</div>
@endsection