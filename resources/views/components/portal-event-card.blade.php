@php
    $eventImage = optional($event->eventType)->img_path;
    $cardStatus = $event->active_status === 'completed' ? 'completed' : (strtotime((string) $event->start_date) > strtotime('today') ? 'upcoming' : 'running');
@endphp
<article class="event-card">
    <a class="event-card-media" href="{{ route('portal.event', $event) }}" @if($eventImage) style="background-image:linear-gradient(180deg,rgba(12,17,35,.02),rgba(12,17,35,.28)),url('{{ asset($eventImage) }}')" @endif aria-label="View {{ $event->event_name }}">
        @unless($eventImage)<span class="event-card-placeholder">✦</span>@endunless
        <span class="event-status status-{{ $cardStatus }}">{{ ucfirst($cardStatus) }}</span>
    </a>
    <div class="event-card-content">
        <span class="event-category">{{ optional($event->eventType)->event_type ?? 'Event' }}</span>
        <h3><a href="{{ route('portal.event', $event) }}">{{ $event->event_name }}</a></h3>
        <p class="event-card-date">{{ $event->start_date }}@if($event->end_date && $event->end_date !== $event->start_date) <span>—</span> {{ $event->end_date }} @endif</p>
        <a class="event-card-link" href="{{ route('portal.event', $event) }}">View event <span aria-hidden="true">→</span></a>
    </div>
</article>
