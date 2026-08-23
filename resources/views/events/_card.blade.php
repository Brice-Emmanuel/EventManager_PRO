<div class="bg-white rounded-lg shadow-lg overflow-hidden card-hover">
    @if($event->image)
        <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-full h-48 object-cover">
    @else
        <div class="w-full h-48 bg-gradient-to-r from-primary to-secondary flex items-center justify-center">
            <i class="fas fa-calendar-day text-white text-6xl opacity-50"></i>
        </div>
    @endif

    <div class="p-4 sm:p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-medium px-2 py-1 rounded-full bg-secondary text-white">
                {{ ucfirst($event->category) }}
            </span>
            <span class="text-xs text-gray-500">
                <i class="far fa-calendar mr-1"></i>{{ $event->date->format('d/m/Y') }}
            </span>
        </div>

        <h3 class="text-lg font-bold text-primary mb-2 line-clamp-1">{{ $event->title }}</h3>
        <p class="text-gray-600 text-sm line-clamp-2 mb-3">{{ Str::limit($event->description, 100) }}</p>

        <div class="flex items-center text-sm text-gray-500 mb-3">
            <i class="fas fa-map-marker-alt text-secondary mr-2"></i>
            <span class="truncate">{{ $event->location }}</span>
        </div>

        <div class="flex items-center justify-between">
            <div class="text-sm">
                <span class="text-gray-500">Places:</span>
                <span class="font-bold {{ $event->available_places <= 5 ? 'text-red-600' : 'text-primary' }}">
                    {{ $event->available_places }}
                </span>
                <span class="text-gray-400 text-xs">/ {{ $event->max_capacity }}</span>
            </div>

            <a href="{{ route('events.show', $event) }}" class="btn-primary text-white px-4 py-2 rounded-lg text-sm">
                Voir détails
            </a>
        </div>

        @if($event->isFull())
            <div class="mt-2 text-xs text-red-600 font-medium">
                <i class="fas fa-exclamation-circle mr-1"></i>Complet
            </div>
        @endif
    </div>
</div>