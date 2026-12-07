@extends('layouts.portal')
@section('title', $event->event_name)
@section('content')
@php
    $eventImage = optional($event->eventType)->img_path;
    $organiser = \App\Models\Employee::find($event->coordinator);
    $status = $event->active_status === 'completed' ? 'Completed' : (strtotime((string) $event->start_date) > strtotime('today') ? 'Upcoming' : 'In progress');
@endphp
<section class="event-hero" @if($eventImage) style="--event-cover:url('{{ asset($eventImage) }}')" @endif>
    <div class="event-hero-shade"></div><div class="portal-container event-hero-content">
        <a class="back-link" href="{{ route('portal.events') }}">← All events</a>
        <div class="event-hero-tags"><span class="event-status status-{{ strtolower(str_replace(' ', '-', $status)) }}">{{ $status }}</span><span class="hero-category">{{ optional($event->eventType)->event_type ?? 'Event' }}</span></div>
        <h1>{{ $event->event_name }}</h1>
        <div class="event-meta"><span>▦ {{ $event->start_date }}@if($event->end_date && $event->end_date !== $event->start_date) → {{ $event->end_date }}@endif</span>@if($organiser)<span>♙ Coordinator: {{ $organiser->emp_name }}</span>@elseif($event->coordinator)<span>♙ Coordinator: {{ $event->coordinator }}</span>@endif</div>
        <p class="event-updated">{{ optional($event->updated_at)->format('d M Y · H:i') ? 'Updated '.$event->updated_at->format('d M Y · H:i') : '' }}</p>
    </div>
</section>
<nav class="event-subnav"><div class="portal-container"><a class="is-active" href="#overview">Overview</a><a href="#participants">Participants</a><a href="#team">Judges &amp; team</a><a href="#tasks">Tasks</a><a href="#results">Results</a><a href="#gallery">Gallery</a></div></nav>
<div class="portal-container event-detail-layout" id="overview">
    <div class="event-detail-main">
        <section class="detail-card"><span class="portal-kicker">About this event</span><h2>{{ $event->event_name }}</h2>
            @if($event->description)<p>{{ $event->description }}</p>@else<p>Event details and programme information will be shared by the organisers as they become available.</p>@endif
        </section>
        <section class="detail-card" id="participants"><div class="detail-card-heading"><div><span class="portal-kicker">Who’s taking part</span><h2>Participants</h2></div><a class="section-link" href="{{ route('portal.participants', $event) }}">Full list <span>→</span></a></div>
            @if($participants->isNotEmpty())<div class="participant-preview">@foreach($participants->take(6) as $participant)<div class="participant-row"><span class="participant-avatar">{{ mb_substr($participant['name'], 0, 1) }}</span><span><strong>{{ $participant['name'] }}</strong><small>{{ $participant['school'] ?: 'School not listed' }}</small></span></div>@endforeach</div>@else<p class="muted-copy">Participant details will appear here when they are available for this competition.</p>@endif
        </section>
        <section class="detail-card" id="team"><span class="portal-kicker">People making it happen</span><h2>Judges &amp; event team</h2>
            @if($judges->isNotEmpty())<div class="team-chips">@foreach($judges as $judge)<span class="team-chip">♙ {{ $judge }}</span>@endforeach</div>@else<p class="muted-copy">The event team has not been published yet.</p>@endif
        </section>
        <section class="detail-card" id="tasks">
            <div class="detail-card-heading">
                <div><span class="portal-kicker">Event work plan</span><h2>Task list</h2></div>
            </div>
            @if($tasks->isNotEmpty())
                <div class="public-task-table">
                    <div class="public-task-head">
                        <span>Task</span>
                        <span>Assigned employee(s)</span>
                        <span>Status</span>
                    </div>
                    @foreach($tasks as $task)
                        <div class="public-task-row">
                            <strong>{{ $task->task_name }}</strong>
                            <div class="public-task-employees">
                                @forelse($task->employees as $employee)
                                    <span>{{ $employee['name'] }}</span>
                                @empty
                                    <span class="muted-copy">Not assigned</span>
                                @endforelse
                            </div>
                            <span class="public-task-status {{ $task->status === 'Done' ? 'public-task-status-done' : 'public-task-status-todo' }}">{{ $task->status }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="muted-copy">No tasks have been added for this event.</p>
            @endif
        </section>
        <section class="detail-card" id="gallery"><div class="detail-card-heading"><div><span class="portal-kicker">Event gallery</span><h2>Event imagery</h2></div><a class="section-link" href="{{ route('portal.gallery', ['year' => preg_match('/\b(?:19|20)\d{2}\b/', (string) $event->start_date, $m) ? $m[0] : '']) }}">Browse gallery <span>→</span></a></div>
            @if($photos->isNotEmpty())<div class="event-photo-grid">@foreach($photos as $photo)<figure><img src="{{ asset($photo->path) }}" alt="{{ $photo->caption ?: $event->event_name.' photo' }}">@if($photo->caption)<figcaption>{{ $photo->caption }}</figcaption>@endif</figure>@endforeach</div>
            @elseif($eventImage)<img class="event-gallery-image" src="{{ asset($eventImage) }}" alt="{{ optional($event->eventType)->event_type }} category artwork"><p class="gallery-caption">Category artwork · Event photographs have not been added yet.</p>
            @else<p class="muted-copy">Event photographs have not been published yet.</p>@endif
        </section>
        <section class="detail-card" id="results"><span class="portal-kicker">Celebrate the achievements</span><h2>Winners &amp; results</h2>
            @if($event->active_status === 'completed' && $participants->whereNotNull('place')->isNotEmpty())<div class="result-list">@foreach($participants->whereNotNull('place')->sortBy('place')->take(3) as $participant)<div><span class="result-place">{{ $participant['place'] }}</span><span><strong>{{ $participant['name'] }}</strong><small>{{ $participant['school'] }}</small></span><b>{{ $participant['award'] ?: 'Place '.$participant['place'] }}</b></div>@endforeach</div>@else<p class="muted-copy">Results will be published after the event is complete.</p>@endif
        </section>
    </div>
    <aside class="event-detail-side">
        <div class="detail-card"><span class="portal-kicker">Event dates</span><strong class="side-value">{{ $event->start_date }}</strong><span class="side-subtle">Through {{ $event->end_date ?: $event->start_date }}</span></div>
        <div class="detail-card"><span class="portal-kicker">Category</span><strong class="side-value">{{ optional($event->eventType)->event_type ?? 'Event' }}</strong><span class="side-subtle">{{ $status }}</span></div>
        <div class="detail-card"><span class="portal-kicker">Venue</span><strong class="side-value">{{ $event->venue ?: 'Venue details coming soon' }}</strong>@if($event->venue)<a class="section-link" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($event->venue) }}" target="_blank" rel="noopener">Map &amp; directions →</a>@else<p class="side-subtle">The organiser will share location information when confirmed.</p>@endif</div>
        @if($organiser)<div class="detail-card"><span class="portal-kicker">Public contact</span><strong class="side-value">{{ $organiser->emp_name }}</strong><a class="section-link" href="{{ route('portal.contact') }}">Contact the division →</a></div>@endif
    </aside>
</div>
@endsection
