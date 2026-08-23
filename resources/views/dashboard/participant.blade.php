@extends('layouts.app')

@section('title', 'Mes événements')

@section('content')
<div class="space-y-6">
    <h2 class="text-2xl font-bold text-primary">
        <i class="fas fa-ticket-alt text-secondary mr-2"></i>
        Mes événements
    </h2>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Mes réservations</p>
                    <p class="text-2xl font-bold text-primary">{{ $stats['my_events'] }}</p>
                </div>
                <i class="fas fa-ticket-alt text-4xl text-secondary opacity-50"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">À venir</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['upcoming'] }}</p>
                </div>
                <i class="fas fa-calendar-check text-4xl text-secondary opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- Mes réservations -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-primary px-6 py-4">
            <h3 class="text-lg font-semibold text-white">
                <i class="fas fa-list mr-2"></i> Mes réservations
            </h3>
        </div>
        @if($stats['registrations']->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($stats['registrations'] as $registration)
                <div class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-primary">{{ $registration->event->title }}</p>
                            <p class="text-sm text-gray-500">
                                <i class="far fa-calendar mr-1"></i>
                                {{ $registration->event->date->format('d/m/Y') }}
                                <i class="fas fa-map-marker-alt ml-3 mr-1"></i>
                                {{ $registration->event->location }}
                            </p>
                        </div>
                        <a href="{{ route('events.show', $registration->event) }}" 
                           class="btn-primary text-white px-4 py-2 rounded-lg text-sm">
                            Voir
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-3 block"></i>
                Aucune réservation
                <br>
                <a href="{{ route('events.index') }}" class="text-secondary hover:underline mt-2 inline-block">
                    <i class="fas fa-arrow-right mr-1"></i>Découvrir les événements
                </a>
            </div>
        @endif
    </div>
</div>
@endsection