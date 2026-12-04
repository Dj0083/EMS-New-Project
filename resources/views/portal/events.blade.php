@extends('layouts.portal')
@section('title', 'Events')
@section('content')
<section class="page-intro"><div class="portal-container"><span class="portal-kicker">Browse the archive</span><h1>Events</h1><p>Find a competition, festival, or school event.</p></div></section>
<section class="portal-section portal-container">
    <form class="event-filters" method="GET" action="{{ route('portal.events') }}">
        <label class="filter-search"><span aria-hidden="true">⌕</span><span class="visually-hidden">Search events</span><input type="search" name="q" value="{{ $filters['search'] }}" placeholder="Search event name or category"></label>
        <label><span class="visually-hidden">Year</span><select name="year"><option value="">All years</option>@foreach($years as $option)<option value="{{ $option }}" @selected($filters['year'] === $option)>{{ $option }}</option>@endforeach</select></label>
        <label><span class="visually-hidden">Category</span><select name="category"><option value="">All categories</option>@foreach($categories as $option)<option value="{{ $option->id }}" @selected($filters['category'] === (string) $option->id)>{{ $option->event_type }}</option>@endforeach</select></label>
        <label><span class="visually-hidden">Event status</span><select name="status"><option value="">Any status</option><option value="upcoming" @selected($filters['status'] === 'upcoming')>Upcoming</option><option value="running" @selected($filters['status'] === 'running')>In progress</option><option value="completed" @selected($filters['status'] === 'completed')>Completed</option></select></label>
        <button class="portal-button portal-button-dark" type="submit">Apply filters</button>
        @if($filters['search'] || $filters['year'] || $filters['category'] || $filters['status'])<a class="clear-filters" href="{{ route('portal.events') }}">Clear</a>@endif
    </form>
    <div class="results-meta"><strong>{{ $events->count() }}</strong> {{ \Illuminate\Support\Str::plural('event', $events->count()) }} found</div>
    @if($events->isNotEmpty())<div class="event-grid">@foreach($events as $event)@include('components.portal-event-card', ['event' => $event])@endforeach</div>
    @else<div class="portal-empty"><span>⌕</span><h3>No events match those filters</h3><p>Try a different year, category, or search.</p><a href="{{ route('portal.events') }}">Show all events →</a></div>@endif
</section>
@endsection
