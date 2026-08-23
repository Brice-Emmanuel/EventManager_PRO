@extends('layouts.app')

@section('title', 'Événements')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-primary">
                <i class="fas fa-calendar-alt text-secondary mr-2"></i>
                Événements
            </h2>
            <p class="text-gray-600 text-sm mt-1">Découvrez nos prochains événements</p>
        </div>
        @if(Auth::check() && Auth::user()->isAdmin())
            <a href="{{ route('admin.events.create') }}" class="btn-primary text-white px-4 py-2 rounded-lg w-full sm:w-auto text-center">
                <i class="fas fa-plus mr-2"></i>Nouvel événement
            </a>
        @endif
    </div>

    <!-- Filtres par catégorie -->
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('events.index') }}" class="px-4 py-2 rounded-lg text-sm {{ !request('category') ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            Tous
        </a>
        @foreach(['conference', 'workshop', 'seminar', 'social'] as $cat)
            <a href="{{ route('events.index', ['category' => $cat]) }}"
               class="px-4 py-2 rounded-lg text-sm {{ request('category') == $cat ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                {{ ucfirst($cat) }}
            </a>
        @endforeach
    </div>

    <!-- Grille des événements -->
    <div id="events-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($events as $event)
            @include('events._card', ['event' => $event])
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4 block"></i>
            <p class="text-gray-500 text-lg">Aucun événement disponible</p>
            @if(Auth::check() && Auth::user()->isAdmin())
                <a href="{{ route('admin.events.create') }}" class="text-secondary hover:underline mt-2 inline-block">
                    <i class="fas fa-plus mr-1"></i>Créer le premier événement
                </a>
            @endif
        </div>
        @endforelse
    </div>

    <div class="flex justify-center mt-4 gap-3">
        @if($events->hasMorePages())
            <button id="load-more-btn"
                    data-next-page="{{ $events->currentPage() + 1 }}"
                    class="btn-primary text-white px-4 py-1.5 rounded-lg text-sm">
                Voir plus
            </button>
        @endif

        <button id="show-less-btn"
                class="hidden px-4 py-1.5 rounded-lg text-sm border border-gray-300 text-gray-600 hover:bg-gray-100">
            Voir moins
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const grid = document.getElementById('events-grid');
    const showLessBtn = document.getElementById('show-less-btn');
    const btnContainer = showLessBtn.parentNode;
    const initialCount = grid.children.length;
    const category = "{{ request('category') }}";

    function attachLoadMore(btn) {
        btn.addEventListener('click', function () {
            const page = btn.dataset.nextPage;
            const originalText = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = 'Chargement...';

            const url = new URL("{{ route('events.load-more') }}", window.location.origin);
            url.searchParams.set('page', page);
            if (category) url.searchParams.set('category', category);

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(res => res.json())
                .then(data => {
                    grid.insertAdjacentHTML('beforeend', data.html);

                    if (grid.children.length > initialCount) {
                        showLessBtn.classList.remove('hidden');
                    }

                    if (data.hasMore) {
                        btn.dataset.nextPage = data.nextPage;
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    } else {
                        btn.remove();
                    }
                })
                .catch(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
        });
    }

    const existingBtn = document.getElementById('load-more-btn');
    if (existingBtn) {
        attachLoadMore(existingBtn);
    }

    showLessBtn.addEventListener('click', function () {
        while (grid.children.length > initialCount) {
            grid.lastElementChild.remove();
        }

        showLessBtn.classList.add('hidden');

        if (!document.getElementById('load-more-btn')) {
            const btn = document.createElement('button');
            btn.id = 'load-more-btn';
            btn.dataset.nextPage = 2;
            btn.className = 'btn-primary text-white px-4 py-1.5 rounded-lg text-sm';
            btn.textContent = 'Voir plus';
            btnContainer.insertBefore(btn, showLessBtn);
            attachLoadMore(btn);
        }

        grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});
</script>
@endsection