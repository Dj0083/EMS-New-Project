<?php

namespace App\Http\Controllers;

use App\Models\EventGallery;
use App\Models\NewEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EventGalleryController extends Controller
{
    public function index(NewEvent $newEvent)
    {
        $event = $newEvent->load('eventType');
        $photos = EventGallery::where('new_event_id', $event->id)->latest()->get();

        return view('admin.event-gallery', compact('event', 'photos'));
    }

    public function store(Request $request, NewEvent $newEvent)
    {
        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'caption' => ['nullable', 'string', 'max:180'],
        ]);

        $directory = public_path('uploads/event-gallery');
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $photo = $validated['photo'];
        $filename = Str::uuid().'.'.$photo->getClientOriginalExtension();
        $photo->move($directory, $filename);

        EventGallery::create([
            'new_event_id' => $newEvent->id,
            'path' => 'uploads/event-gallery/'.$filename,
            'caption' => $validated['caption'] ?? null,
        ]);

        return redirect()->route('admin.events.gallery.index', $newEvent)->with('status', 'Photo added to the event gallery.');
    }

    public function updateDetails(Request $request, NewEvent $newEvent)
    {
        $validated = $request->validate([
            'venue' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_published' => ['required', 'boolean'],
        ]);

        $newEvent->update($validated);

        return redirect()->route('admin.events.gallery.index', $newEvent)->with('status', 'Public event details saved.');
    }

    public function destroy(NewEvent $newEvent, EventGallery $photo)
    {
        abort_unless((int) $photo->new_event_id === (int) $newEvent->id, 404);

        if (Str::startsWith($photo->path, 'uploads/event-gallery/')) {
            File::delete(public_path($photo->path));
        }

        $photo->delete();

        return redirect()->route('admin.events.gallery.index', $newEvent)->with('status', 'Photo removed from the event gallery.');
    }
}
