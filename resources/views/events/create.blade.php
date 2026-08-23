@extends('layouts.app')

@section('title', 'Créer un événement')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-primary px-6 py-4">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-plus-circle text-secondary mr-2"></i>
                Créer un événement
            </h2>
        </div>
        
        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            
            <div class="space-y-4">
                <!-- Titre -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Titre <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                           value="{{ old('title') }}" placeholder="Ex: Conférence sur le leadership">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" rows="4" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                              placeholder="Décrivez votre événement...">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <!-- Date et Heure -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="date" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                               value="{{ old('date') }}">
                        @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Heure <span class="text-red-500">*</span>
                        </label>
                        <input type="time" name="time" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                               value="{{ old('time', '14:00') }}">
                        @error('time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                
                <!-- Lieu et Catégorie -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Lieu <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="location" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                               value="{{ old('location') }}" placeholder="Ex: Salle A, Université">
                        @error('location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Catégorie <span class="text-red-500">*</span>
                        </label>
                        <select name="category" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary">
                            <option value="">Sélectionner</option>
                            <option value="conference" {{ old('category') == 'conference' ? 'selected' : '' }}>Conférence</option>
                            <option value="workshop" {{ old('category') == 'workshop' ? 'selected' : '' }}>Atelier</option>
                            <option value="seminar" {{ old('category') == 'seminar' ? 'selected' : '' }}>Séminaire</option>
                            <option value="social" {{ old('category') == 'social' ? 'selected' : '' }}>Social</option>
                        </select>
                        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                
                <!-- Capacité -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Capacité maximale <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="max_capacity" required min="1"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary"
                           value="{{ old('max_capacity', 50) }}">
                    @error('max_capacity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <!-- Image -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Image (optionnel)
                    </label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary">
                    <p class="text-xs text-gray-500 mt-1">Formats acceptés: JPG, PNG, GIF (max 2MB)</p>
                    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            
            <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-end">
                <a href="{{ route('events.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-center hover:bg-gray-50 transition">
                    Annuler
                </a>
                <button type="submit" class="btn-primary text-white px-6 py-2 rounded-lg">
                    <i class="fas fa-save mr-2"></i>Créer l'événement
                </button>
            </div>
        </form>
    </div>
</div>
@endsection