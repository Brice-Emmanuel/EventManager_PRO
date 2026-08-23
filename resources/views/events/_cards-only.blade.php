@foreach($events as $event)
    @include('events._card', ['event' => $event])
@endforeach




