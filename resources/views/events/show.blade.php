@extends('layouts.app')

@section('title', $event->title)

@section('content')
{{-- Initialisation d'Alpine.js pour gérer l'affichage de l'image plein écran --}}
<div x-data="{ openImage: false }" class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        
        {{-- Section Image avec gestion du Zoom / Modal --}}
        @if($event->image)
            <div class="relative group cursor-pointer overflow-hidden" @click="openImage = true">
                <img src="{{ $event->image_url }}" 
                     alt="{{ $event->title }}" 
                     class="w-full h-48 sm:h-64 object-cover group-hover:scale-105 transition duration-300">
                
                {{-- Overlay d'indication au survol --}}
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white font-medium text-sm sm:text-base gap-2">
                    <i class="fas fa-search-plus text-lg"></i>
                    <span>Cliquer pour voir la photo entière</span>
                </div>
            </div>
        @else
            <div class="w-full h-48 sm:h-64 bg-gradient-to-r from-primary to-secondary flex items-center justify-center">
                <i class="fas fa-calendar-day text-white text-7xl opacity-30"></i>
            </div>
        @endif
        
        <div class="p-4 sm:p-6">
            <!-- En-tête -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-2">
                <span class="px-3 py-1 rounded-full text-sm font-medium bg-secondary text-white self-start">
                    {{ ucfirst($event->category) }}
                </span>
                <span class="text-sm text-gray-500">
                    <i class="far fa-calendar mr-1"></i>{{ is_string($event->date) ? $event->date : $event->date->format('l d F Y') }}
                    à {{ is_string($event->time) ? $event->time : $event->time->format('H:i') }}
                </span>
            </div>
            
            <h1 class="text-2xl sm:text-3xl font-bold text-primary mb-4">{{ $event->title }}</h1>
            <p class="text-gray-600 text-base sm:text-lg mb-6 whitespace-pre-line">{{ $event->description }}</p>
            
            <!-- Infos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-map-marker-alt text-secondary w-6"></i>
                    <span>{{ $event->location }}</span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-users text-secondary w-6"></i>
                    <span>
                        {{ $event->registrations->where('status', 'confirmed')->count() }} / {{ $event->max_capacity }} participants
                    </span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-clock text-secondary w-6"></i>
                    <span>
                        @if($event->status == 'upcoming')
                            <span class="text-green-600">À venir</span>
                        @elseif($event->status == 'ongoing')
                            <span class="text-orange-600">En cours</span>
                        @else
                            <span class="text-gray-600">Terminé</span>
                        @endif
                    </span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-user text-secondary w-6"></i>
                    <span>Organisé par {{ $event->creator->name ?? 'Admin' }}</span>
                </div>
            </div>
            
            <!-- Boutons d'inscription (masqués pour l'admin) -->
            @auth
                @if(!Auth::user()->isAdmin())
                    @php
                        $registration = $event->registrations->where('user_id', auth()->id())->first();
                        $isRegistered = $registration && $registration->status == 'confirmed';
                    @endphp
                    
                    @if($event->status != 'completed')
                        @if($isRegistered)
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 p-4 bg-green-50 rounded-lg border border-green-200">
                                <span class="text-green-700 font-medium">
                                    <i class="fas fa-check-circle mr-2"></i>Vous êtes inscrit
                                </span>
                                <form action="{{ route('events.cancel-registration', $event) }}" method="POST" class="sm:ml-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition text-sm" 
                                            onclick="return confirm('Annuler votre inscription ?')">
                                        <i class="fas fa-times mr-1"></i>Annuler l'inscription
                                    </button>
                                </form>
                            </div>
                        @else
                            @if(!$event->isFull())
                                <form action="{{ route('events.register', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg text-base sm:text-lg w-full sm:w-auto">
                                        <i class="fas fa-user-plus mr-2"></i>S'inscrire
                                    </button>
                                </form>
                            @else
                                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    Complet - Plus de places disponibles
                                </div>
                            @endif
                        @endif
                    @else
                        <div class="bg-gray-100 text-gray-600 p-4 rounded text-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            Cet événement est terminé
                        </div>
                    @endif
                @endif
            @else
                <div class="bg-blue-50 border border-blue-200 p-4 rounded text-center">
                    <p class="text-gray-700">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        <a href="{{ route('login') }}" class="text-secondary hover:underline font-medium">Connectez-vous</a> 
                        ou 
                        <a href="{{ route('register') }}" class="text-secondary hover:underline font-medium">inscrivez-vous</a> 
                        pour réserver votre place
                    </p>
                </div>
            @endauth
            
            <!-- Liste des participants (admin uniquement) -->
            @auth
                @if(Auth::user()->isAdmin())
                    <div class="mt-8 border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-bold text-primary mb-4">
                            <i class="fas fa-users text-secondary mr-2"></i>
                            Participants ({{ $event->registrations->where('status', 'confirmed')->count() }})
                        </h3>
                        @if($event->registrations->where('status', 'confirmed')->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                                @foreach($event->registrations->where('status', 'confirmed') as $registration)
                                    <div class="bg-gray-50 p-3 rounded-lg">
                                        <p class="font-medium text-sm">{{ $registration->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $registration->user->email }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-sm">Aucun participant pour le moment</p>
                        @endif
                    </div>
                @endif
            @endauth

            <!-- Actions d'administration (Éditer & Supprimer) -->
            @auth
                @if(Auth::user()->isAdmin())
                    <div class="mt-8 border-t border-gray-100 pt-4 flex items-center justify-end gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400 mr-2">Actions Admin :</span>
                        
                        <!-- Bouton Éditer -->
                        <a href="{{ route('admin.events.edit', $event) }}" 
                           title="Éditer l'événement"
                           class="p-2.5 bg-amber-50 hover:bg-amber-100 text-amber-600 hover:text-amber-700 rounded-lg border border-amber-200/60 transition-colors focus:ring-2 focus:ring-amber-500/20 flex items-center gap-2">
                            <i class="fas fa-pen text-base"></i>
                            <span class="text-sm font-medium">Éditer</span>
                        </a>

                        <!-- Bouton Supprimer -->
                        <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    title="Supprimer l'événement"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?')"
                                    class="p-2.5 bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 rounded-lg border border-red-200/60 transition-colors focus:ring-2 focus:ring-red-500/20 flex items-center gap-2">
                                <i class="fas fa-trash-alt text-base"></i>
                                <span class="text-sm font-medium">Supprimer</span>
                            </button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>
    </div>
    
    <div class="mt-4">
        <a href="{{ route('events.index') }}" class="text-primary hover:text-secondary transition">
            <i class="fas fa-arrow-left mr-2"></i>Retour aux événements
        </a>
    </div>

    {{-- Lightbox / Modal d'affichage de la photo en grand --}}
    @if($event->image)
        <div x-show="openImage" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @keydown.escape.window="openImage = false"
             class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4"
             style="display: none;">
            
            {{-- Bouton Fermer --}}
            <button @click="openImage = false" class="absolute top-5 right-5 text-white hover:text-gray-300 text-3xl font-bold p-2 z-10 focus:outline-none">
                <i class="fas fa-times"></i>
            </button>

            {{-- Image sans recadrage --}}
            <div @click.away="openImage = false" class="max-w-full max-h-full">
                <img src="{{ $event->image_url }}" 
                     alt="{{ $event->title }}" 
                     class="max-h-[90vh] max-w-[90vw] object-contain rounded-lg shadow-2xl">
            </div>
        </div>
    @endif
</div>
@endsection