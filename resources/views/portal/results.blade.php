@extends('layouts.portal')
@section('title', 'Winners & Results')
@section('content')
<section class="page-intro"><div class="portal-container"><span class="portal-kicker">Recognising great work</span><h1>Winners &amp; results</h1><p>Published placements from completed competitions.</p></div></section>
<section class="portal-section portal-container">
    <form class="year-filter" method="GET" action="{{ route('portal.results') }}"><label for="results-year">Filter by year</label><select id="results-year" name="year" onchange="this.form.submit()"><option value="">All years</option>@foreach($years as $option)<option value="{{ $option }}" @selected($year === $option)>{{ $option }}</option>@endforeach</select></form>
    @if($results->isNotEmpty())
        <div class="results-events">@foreach($results as $event)<article class="results-event"><div class="results-event-head"><div><span class="portal-kicker">{{ optional($event->eventType)->event_type ?? 'Competition' }} · {{ $event->start_date }}</span><h2><a href="{{ route('portal.event', $event) }}">{{ $event->event_name }}</a></h2></div><span class="result-trophy">✦</span></div>
            <div class="result-list">@foreach($event->public_results as $participant)<div><span class="result-place">{{ $participant['place'] }}</span><span><strong>{{ $participant['name'] }}</strong><small>{{ $participant['school'] ?: 'School not listed' }}</small></span><b>{{ $participant['award'] ?: 'Place '.$participant['place'] }}</b></div>@endforeach</div>
        </article>@endforeach</div>
    @else<div class="portal-empty"><span>✧</span><h3>No published results for this selection</h3><p>Results will show here once placements are available.</p><a href="{{ route('portal.events') }}">Browse all events →</a></div>@endif
</section>
@endsection
