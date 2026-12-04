@extends('layouts.portal')
@section('title', 'Participants · '.$event->event_name)
@section('content')
<section class="page-intro"><div class="portal-container"><a class="back-link back-link-light" href="{{ route('portal.event', $event) }}">← {{ $event->event_name }}</a><span class="portal-kicker">{{ optional($event->eventType)->event_type ?? 'Event' }}</span><h1>Participants</h1><p>{{ $event->event_name }} · {{ $event->start_date }}</p></div></section>
<section class="portal-section portal-container">
    @if($participants->isNotEmpty())
        <div class="participant-directory"><div class="directory-heading"><span>Participant</span><span>School</span><span>Entry</span></div>
            @foreach($participants as $participant)<div class="directory-row"><span class="directory-person"><span class="participant-avatar">{{ mb_substr($participant['name'], 0, 1) }}</span><strong>{{ $participant['name'] }}</strong></span><span>{{ $participant['school'] ?: '—' }}</span><span>{{ $participant['id'] ?: '—' }}</span></div>@endforeach
        </div>
        <p class="privacy-note">This public list only shows participant names and schools. Contact details are kept private.</p>
    @else<div class="portal-empty"><span>♙</span><h3>Participant list not available yet</h3><p>There are no public participant records for this event.</p></div>@endif
</section>
@endsection
