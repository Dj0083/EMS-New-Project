@extends('layouts.app')
@section('title', 'Manage event')
@push('css')<link rel="stylesheet" href="{{ asset('css/portal.css') }}">@endpush
@section('content')
@php
    $backUrl = $event->active_status === 'completed'
        ? route('space_event.completedEvents.completedEvent', $event->id)
        : route('space_event.runnigEvents', $event->id);
@endphp
<div class="portal-container" style="padding-top:42px;padding-bottom:56px">
    <a class="section-link" href="{{ $backUrl }}">← Back to event</a>
    <div class="section-heading" style="margin-top:18px"><div><span class="portal-kicker">Admin · Event management</span><h1 style="font-size:34px;font-weight:800;letter-spacing:-.05em">{{ $event->event_name }}</h1><p style="margin:8px 0 0;color:var(--portal-muted);font-size:12px">Manage the event details, judge list, and public gallery.</p></div><a class="section-link" href="{{ route('portal.event', $event) }}" target="_blank" rel="noopener">Preview visitor page ↗</a></div>

    @if(session('status'))<div class="account-status" style="margin-bottom:16px">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="form-alert" role="alert">{{ $errors->first() }}</div>@endif

    <div class="event-detail-layout" style="grid-template-columns:minmax(0,1fr) minmax(260px,.65fr);padding:0">
        <section class="detail-card">
            <span class="portal-kicker">Published photographs</span><h2>Gallery photos <span style="color:var(--portal-muted);font-size:13px">({{ $photos->count() }})</span></h2>
            @if($photos->isNotEmpty())<div class="admin-gallery-grid">@foreach($photos as $photo)<article class="admin-gallery-item"><img src="{{ asset($photo->path) }}" alt="{{ $photo->caption ?: $event->event_name.' photo' }}"><div><strong>{{ $photo->caption ?: 'No caption' }}</strong><form method="POST" action="{{ route('admin.events.gallery.destroy', [$event, $photo]) }}" onsubmit="return confirm('Remove this photo from the public gallery?')">@csrf @method('DELETE')<button class="portal-button portal-button-light" type="submit">Remove</button></form></div></article>@endforeach</div>
            @else<div class="portal-empty"><span>▧</span><h3>No event photographs yet</h3><p>Uploaded photographs appear on the public event page.</p></div>@endif
        </section>

        <div class="event-detail-side">
            <form class="account-card" method="POST" action="{{ route('admin.events.gallery.store', $event) }}" enctype="multipart/form-data">@csrf
                <span class="portal-kicker">Add to gallery</span><h2>Upload a photo</h2>
                <label for="photo">Image file</label><input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
                <small style="color:var(--portal-muted);font-size:10px">JPG, PNG, or WebP · up to 8 MB</small>
                <label for="caption">Caption <span style="color:var(--portal-muted);font-weight:500">(optional)</span></label><input id="caption" name="caption" maxlength="180" placeholder="A short description">
                <button class="portal-button portal-button-dark" type="submit">Upload photo</button>
            </form>
            <form class="account-card" method="POST" action="{{ route('admin.events.details.update', $event) }}">@csrf @method('PUT')
                <span class="portal-kicker">Public information</span><h2>Event details</h2>
                <label for="venue">Venue</label><input id="venue" name="venue" value="{{ old('venue', $event->venue) }}" maxlength="255">
                <label for="description">Description</label><textarea id="description" name="description" class="form-control" rows="5" maxlength="5000">{{ old('description', $event->description) }}</textarea>
                <label class="remember-row"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $event->is_published))> Publish this event on the visitor portal</label>
                <button class="portal-button portal-button-dark" type="submit">Save event details</button>
            </form>
        </div>
    </div>

    @include('partials.competition_judges', [
        'competitionType' => 'event',
        'competitionKey' => $event->id,
        'competitionLabel' => $event->event_name,
    ])
</div>
@endsection

@push('js')
@include('jQuery.competition_judges_jQ')
@endpush
