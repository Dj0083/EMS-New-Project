@extends('layouts.portal')
@section('title', 'About')
@section('content')
<section class="page-intro"><div class="portal-container"><span class="portal-kicker">About the portal</span><h1>Events that bring<br class="desktop-break"> schools together.</h1><p>A home for the programmes, competitions, and achievements supported by the Space Applications Division.</p></div></section>
<section class="portal-section portal-container about-layout">
    <article class="detail-card about-story"><span class="portal-kicker">Our purpose</span><h2>One place for every event story</h2><p>The Space Events Management Portal helps students, schools, and families discover upcoming programmes and revisit past events. It brings event information, participant lists, and published results into one easy-to-browse place.</p><p>The portal is maintained by the Space Applications Division at the Arthur C. Clarke Institute for Modern Technologies.</p></article>
    <aside class="about-callout"><span class="about-callout-mark">✦</span><h2>Learn, create, compete, and celebrate.</h2><a href="{{ route('portal.events') }}">Explore events <span>→</span></a></aside>
</section>
@endsection
