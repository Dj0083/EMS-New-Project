@extends('layouts.portal')
@section('title', 'Home')
@section('content')
<section class="portal-hero">
    <div class="portal-hero-grid" aria-hidden="true"></div>
    <div class="portal-container portal-hero-content">
        
        <h1>Event Management System of<br><span>The Space Astronomy Division</span></h1>
        <p>The system streamlines event organization effortlessly. Upcoming events and associated tasks are presented with ease, facilitating coordination.</p>
    </div>
    <div class="portal-container portal-hero-tools">
        <form class="hero-search" action="{{ route('portal.events') }}" method="GET">
            <label class="visually-hidden" for="hero-query">Search events, venues, or keywords</label>
            <span aria-hidden="true">⌕</span><input id="hero-query" name="q" type="search" placeholder="Search events, categories, keywords…" value="{{ request('q') }}">
            <button type="submit">Search</button>
        </form>
        <div class="hero-quick-links"><a href="{{ route('portal.events') }}">Explore events <span>↗</span></a><a href="{{ route('portal.results') }}">See recent winners <span>↗</span></a></div>
    </div>
    <div class="portal-container hero-stats">
        <div><strong>{{ $events->count() }}</strong><span>Archived events</span></div>
        <div><strong>{{ $currentCount }}</strong><span>In progress</span></div>
        <div><strong>{{ $upcomingCount }}</strong><span>Coming up</span></div>
        <div><strong>{{ $categories->count() }}</strong><span>Event categories</span></div>
    </div>
</section>

<section class="portal-section portal-container">
    <div class="section-heading"><div><span class="portal-kicker">What’s happening</span><h2>Current events</h2></div><a class="section-link" href="{{ route('portal.events', ['status' => 'running']) }}">All events <span>→</span></a></div>
    @if($current->isNotEmpty())<div class="event-grid">@foreach($current as $event)@include('components.portal-event-card', ['event' => $event])@endforeach</div>
    @else<div class="portal-empty"><span>✦</span><h3>Nothing underway right now</h3><p>Browse the archive or check back for the next event.</p><a href="{{ route('portal.events') }}">Explore all events →</a></div>@endif
</section>

<section class="portal-section portal-section-soft">
    <div class="portal-container">
        <div class="section-heading"><div><span class="portal-kicker">Mark your calendar</span><h2>Upcoming events</h2></div><a class="section-link" href="{{ route('portal.events', ['status' => 'upcoming']) }}">View calendar <span>→</span></a></div>
        @if($upcoming->isNotEmpty())<div class="event-grid">@foreach($upcoming as $event)@include('components.portal-event-card', ['event' => $event])@endforeach</div>
        @else<div class="portal-empty portal-empty-light"><span>◷</span><h3>New dates are on the way</h3><p>Past and current events are available in the archive.</p></div>@endif
    </div>
</section>

<section class="portal-section portal-container">
    <div class="section-heading"><div><span class="portal-kicker">Celebrating achievement</span><h2>Recent results</h2></div><a class="section-link" href="{{ route('portal.results') }}">All winners <span>→</span></a></div>
    @if($recentResults->isNotEmpty())<div class="results-events">@foreach($recentResults as $event)<article class="results-event"><div class="results-event-head"><div><span class="portal-kicker">{{ optional($event->eventType)->event_type ?? 'Competition' }} · {{ $event->start_date }}</span><h2><a href="{{ route('portal.event', $event) }}">{{ $event->event_name }}</a></h2></div><span class="result-trophy">✦</span></div><div class="result-list">@foreach($event->public_results as $participant)<div><span class="result-place">{{ $participant['place'] }}</span><span><strong>{{ $participant['name'] }}</strong><small>{{ $participant['school'] ?: 'School not listed' }}</small></span><b>{{ $participant['award'] ?: 'Place '.$participant['place'] }}</b></div>@endforeach</div></article>@endforeach</div>
    @else<div class="portal-empty"><span>✧</span><h3>Results will appear here</h3><p>Published placements are shared after competitions conclude.</p></div>@endif
</section>

<section class="portal-section portal-categories-section">
    <div class="portal-container"><div class="section-heading"><div><span class="portal-kicker">Find your interest</span><h2>Explore categories</h2></div></div>
        <div class="category-links">
            @foreach($categories as $category)
                <a href="{{ route('portal.events', ['category' => $category->id]) }}"><span class="category-icon">✦</span><span><strong>{{ $category->event_type }}</strong><small>Browse category events</small></span><span class="category-arrow">↗</span></a>
            @endforeach
            @if($categories->isEmpty())<div class="portal-empty"><p>Categories will appear as events are published.</p></div>@endif
        </div>
    </div>
</section>
@endsection
