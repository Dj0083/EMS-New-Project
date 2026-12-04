@extends('layouts.app')

@section('title', 'Dashboard')

@push('css')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<style>
    .scroll {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 340px));
        justify-content: center;
        gap: 20px;
    }

    .card-hover {
        flex: 1 1 300px;
        /* Responsive width */
        width: 100%;
    }

    .cards-container {
        opacity: 0;
        transform: translateY(40px);
        animation: fadeInCards 1s ease-in-out forwards;
        animation-delay: 1.8s;
    }

    @keyframes fadeInCards {
        from {
            opacity: 0;
            transform: translateY(40px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@section('content')
<div class="container content-wrapper">
    <div class="intro text-center">
        <x-title>
            Event Management System of <br>The Space Astronomy Division
        </x-title>

        <h3>
            The system streamlines event organization effortlessly.
            Upcoming events and associated tasks are presented with ease, facilitating coordination.
        </h3>
    </div>

    <div class="cards-container mt-4">
        <div class="scroll">
            @if ($latestEvent)
            @php
                $eventImagePath = optional($latestEvent->eventType)->img_path ?: 'uploads/default.jpg';
            @endphp
            <div class="card-hover">
                <x-cardimage
                    imageUrl="{{ asset($eventImagePath) }}"
                    imageAlt="{{ $latestEvent->event_name }}"
                    title="{{ $latestEvent->event_name }}"
                    content="{{ $latestEvent->description }}"
                    sdate="{{ $latestEvent->start_date }}"
                    edate="{{ $latestEvent->end_date }}"
                    eid="{{ $latestEvent->id }}"
                    status="{{ $latestEvent->active_status }}" />
            </div>
            @else
            <p class="text-center text-secondary">No events have been added yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
