@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Créer un événement</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow space-y-4">
        @csrf

        <div>
            <label for="title" class="block font-medium mb-1">Titre</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}"
                   class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div>
            <label for="description" class="block font-medium mb-1">Description</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full border-gray-300 rounded-lg">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="date" class="block font-medium mb-1">Date</label>
                <input type="date" name="date" id="date" value="{{ old('date') }}"
                       class="w-full border-gray-300 rounded-lg" required>
            </div>
            <div>
                <label for="time" class="block font-medium mb-1">Heure</label>
                <input type="time" name="time" id="time" value="{{ old('time') }}"
                       class="w-full border-gray-300 rounded-lg" required>
            </div>
        </div>

        <div>
            <label for="location" class="block font-medium mb-1">Lieu</label>
            <input type="text" name="location" id="location" value="{{ old('location') }}"
                   class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="max_capacity" class="block font-medium mb-1">Capacité maximale</label>
                <input type="number" name="max_capacity" id="max_capacity" min="1" value="{{ old('max_capacity') }}"
                       class="w-full border-gray-300 rounded-lg" required>
            </div>
            <div>
                <label for="category" class="block font-medium mb-1">Catégorie</label>
                <select name="category" id="category" class="w-full border-gray-300 rounded-lg" required>
                    <option value="">-- Choisir --</option>
                    <option value="conference" @selected(old('category') == 'conference')>Conférence</option>
                    <option value="workshop" @selected(old('category') == 'workshop')>Atelier</option>
                    <option value="seminer" @selected(old('category') == 'seminer')>Séminaire</option>
                    <option value="social" @selected(old('category') == 'social')>Social</option>
                </select>
            </div>
        </div>

        <div>
            <label for="image" class="block font-medium mb-1">Image (optionnelle)</label>
            <input type="file" name="image" id="image" accept="image/*"
                   class="w-full border-gray-300 rounded-lg">
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('events.index') }}" class="px-4 py-2 rounded-lg border">Annuler</a>
            <button type="submit" class="bg-secondary text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition">
                Créer l'événement
            </button>
        </div>
    </form>
</div>
@endsection