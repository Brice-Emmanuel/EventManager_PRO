@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <h2 class="text-2xl font-bold text-primary">
        <i class="fas fa-chart-line text-secondary mr-2"></i>
        Tableau de bord - Admin
    </h2>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Événements</p>
                    <p class="text-2xl font-bold text-primary">{{ $stats['total_events'] }}</p>
                </div>
                <i class="fas fa-calendar-alt text-4xl text-secondary opacity-50"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Participants</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['total_registrations'] }}</p>
                </div>
                <i class="fas fa-users text-4xl text-secondary opacity-50"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">À venir</p>
                    <p class="text-2xl font-bold text-orange-500">{{ $stats['upcoming_events'] }}</p>
                </div>
                <i class="fas fa-clock text-4xl text-secondary opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- Derniers événements -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-primary px-6 py-4">
            <h3 class="text-lg font-semibold text-white">
                <i class="fas fa-list mr-2"></i> Derniers événements
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Inscrits</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($stats['events'] as $event)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium">{{ $event->title }}</td>
                        <td class="px-6 py-4 text-sm">{{ $event->date->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm">{{ $event->registrations_count }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('events.show', $event) }}" class="text-blue-600 hover:text-secondary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-sm text-center text-gray-500">
                            Aucun événement pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection