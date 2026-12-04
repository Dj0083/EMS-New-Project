<?php

namespace App\Http\Controllers;

use App\Models\NewEvent;


class DashboardController extends Controller
{
    public function index()
    {
        $latestEvent = NewEvent::with('eventType')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        return view('admin.dashboard', compact('latestEvent'));
    }

    /*public function index() //old code with active status
    {
        $new_event = NewEvent::where('active_status', 'running')->orderBy('start_date', 'ASC')->get();

        return view('admin.dashboard', compact('new_event'));

    }*/
}
