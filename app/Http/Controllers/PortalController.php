<?php

namespace App\Http\Controllers;

use App\Models\EventType;
use App\Models\EventGallery;
use App\Models\NewEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PortalController extends Controller
{
    public function home()
    {
        $events = $this->publishedEvents();
        $upcoming = $events->filter(fn ($event) => $this->isUpcoming($event))
            ->sortBy(fn ($event) => $this->eventTimestamp($event->start_date))->take(3);
        $current = $events->filter(fn ($event) => $event->active_status === 'running' && !$this->isUpcoming($event))->take(3);
        $currentCount = $events->filter(fn ($event) => $event->active_status === 'running' && !$this->isUpcoming($event))->count();
        $upcomingCount = $events->filter(fn ($event) => $this->isUpcoming($event))->count();
        $recentResults = $events->where('active_status', 'completed')
            ->sortByDesc('end_date')
            ->map(function ($event) {
                $event->public_results = $this->participantsFor($event)
                    ->filter(fn ($participant) => !empty($participant['place']))
                    ->sortBy('place')->take(3)->values();

                return $event;
            })
            ->filter(fn ($event) => $event->public_results->isNotEmpty())
            ->take(3);
        $categories = EventType::orderBy('event_type')->get();

        return view('portal.home', compact('events', 'upcoming', 'current', 'recentResults', 'categories', 'currentCount', 'upcomingCount'));
    }

    public function events(Request $request)
    {
        $allEvents = $this->publishedEvents();
        $events = $allEvents;
        $search = trim((string) $request->query('q', ''));
        $year = (string) $request->query('year', '');
        $category = (string) $request->query('category', '');
        $status = (string) $request->query('status', '');

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $events = $events->filter(fn ($event) => str_contains(mb_strtolower(implode(' ', [
                $event->event_name,
                optional($event->eventType)->event_type,
                $event->coordinator,
            ])), $needle));
        }

        if ($year !== '') {
            $events = $events->filter(fn ($event) => $this->eventYear($event) === $year);
        }

        if ($category !== '') {
            $events = $events->filter(fn ($event) => (string) $event->event_type_id === $category);
        }

        if ($status !== '') {
            $events = $events->filter(fn ($event) => $this->eventStatus($event) === $status);
        }

        return view('portal.events', [
            'events' => $events->values(),
            'years' => $allEvents->map(fn ($event) => $this->eventYear($event))->filter()->unique()->sortDesc()->values(),
            'categories' => EventType::orderBy('event_type')->get(),
            'filters' => compact('search', 'year', 'category', 'status'),
        ]);
    }

    public function event(NewEvent $newEvent)
    {
        abort_unless($this->isPublished($newEvent), 404);
        $event = $newEvent->load('eventType');
        $participants = $this->participantsFor($event);
        $photos = Schema::hasTable('event_gallery')
            ? EventGallery::where('new_event_id', $event->id)->latest()->get()
            : collect();
        $judges = DB::table('assigned_emp')
            ->join('event_instance_tasks', 'assigned_emp.task_id', '=', 'event_instance_tasks.id')
            ->join('employees', 'assigned_emp.emp_id', '=', 'employees.id')
            ->where('event_instance_tasks.new_event_id', $event->id)
            ->pluck('employees.emp_name')
            ->filter()->unique()->values();
        $tasks = DB::table('event_instance_tasks')
            ->join('tasks', 'event_instance_tasks.tasks_id', '=', 'tasks.id')
            ->leftJoin('assigned_emp', 'assigned_emp.task_id', '=', 'tasks.id')
            ->leftJoin('employees', 'assigned_emp.emp_id', '=', 'employees.id')
            ->leftJoin('instance_tasks_assign', function ($join) {
                $join->on('instance_tasks_assign.event_instance_task_id', '=', 'event_instance_tasks.id')
                    ->on('instance_tasks_assign.assigned_emp_id', '=', 'assigned_emp.id');
            })
            ->where('event_instance_tasks.new_event_id', $event->id)
            ->select(
                'event_instance_tasks.id as event_instance_task_id',
                'tasks.task_name',
                'event_instance_tasks.status as task_status',
                'assigned_emp.id as assignment_id',
                'employees.emp_name',
                'instance_tasks_assign.status as assigned_status'
            )
            ->get()
            ->groupBy('event_instance_task_id')
            ->map(function ($rows) {
                $first = $rows->first();
                $employees = $rows->filter(fn ($row) => $row->assignment_id)
                    ->map(function ($row) {
                        return [
                            'name' => $row->emp_name,
                            'status' => in_array(strtolower((string) ($row->assigned_status ?: 'to do')), ['done', 'completed'], true)
                                ? 'Done'
                                : 'To do',
                        ];
                    })
                    ->unique('name')
                    ->values();

                $overallStatus = in_array(strtolower((string) ($first->task_status ?: 'to do')), ['done', 'completed'], true)
                    ? 'Done'
                    : 'To do';

                return (object) [
                    'task_name' => $first->task_name,
                    'status' => $overallStatus,
                    'employees' => $employees,
                ];
            })
            ->values();

        return view('portal.event', compact('event', 'participants', 'judges', 'photos', 'tasks'));
    }

    public function participants(NewEvent $newEvent)
    {
        abort_unless($this->isPublished($newEvent), 404);
        $event = $newEvent->load('eventType');
        $participants = $this->participantsFor($event);

        return view('portal.participants', compact('event', 'participants'));
    }

    public function results(Request $request)
    {
        $completedEvents = $this->publishedEvents()->where('active_status', 'completed');
        $years = $completedEvents->map(fn ($event) => $this->eventYear($event))->filter()->unique()->sortDesc()->values();
        $year = (string) $request->query('year', '');
        $results = $completedEvents
            ->filter(fn ($event) => $year === '' || $this->eventYear($event) === $year)
            ->map(function ($event) {
                $event->public_results = $this->participantsFor($event)
                    ->filter(fn ($participant) => !empty($participant['place']))
                    ->sortBy('place')
                    ->take(3)
                    ->values();

                return $event;
            })
            ->filter(fn ($event) => $event->public_results->isNotEmpty())
            ->values();

        return view('portal.results', compact('results', 'years', 'year'));
    }

    public function gallery(Request $request)
    {
        $events = $this->publishedEvents();
        $year = (string) $request->query('year', '');
        $galleryEvents = $events
            ->filter(fn ($event) => $year === '' || $this->eventYear($event) === $year)
            ->filter(fn ($event) => optional($event->eventType)->img_path)
            ->values();
        $photos = Schema::hasTable('event_gallery')
            ? EventGallery::with('event.eventType')->whereIn('new_event_id', $events->pluck('id'))
                ->latest()->get()
                ->filter(fn ($photo) => $photo->event && ($year === '' || $this->eventYear($photo->event) === $year))
                ->values()
            : collect();
        $photoEventIds = $photos->pluck('new_event_id');
        $galleryEvents = $galleryEvents->reject(fn ($event) => $photoEventIds->contains($event->id))->values();
        $years = $events->map(fn ($event) => $this->eventYear($event))->filter()->unique()->sortDesc()->values();

        return view('portal.gallery', compact('galleryEvents', 'photos', 'years', 'year'));
    }

    public function about()
    {
        return view('portal.about');
    }

    public function contact()
    {
        return view('portal.contact');
    }

    public function account()
    {
        return view('portal.account', ['user' => Auth::user()]);
    }

    public function updateAccount(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->fill($validated)->save();

        return back()->with('status', 'Your profile has been updated.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->forceFill(['password' => Hash::make($validated['password'])])->save();

        return back()->with('status', 'Your password has been updated.');
    }

    private function publishedEvents(): Collection
    {
        $query = NewEvent::with('eventType');

        if (Schema::hasColumn('new_event', 'is_published')) {
            $query->where('is_published', true);
        }

        if (Schema::hasColumn('new_event', 'published_at')) {
            $query->whereNotNull('published_at');
        }

        return $query->get()->sortByDesc(fn ($event) => $this->eventTimestamp($event->start_date))->values();
    }

    private function isPublished(NewEvent $event): bool
    {
        if (Schema::hasColumn('new_event', 'is_published') && !$event->is_published) {
            return false;
        }

        return !Schema::hasColumn('new_event', 'published_at') || $event->published_at !== null;
    }

    private function eventYear(NewEvent $event): ?string
    {
        if (preg_match('/\b(?:19|20)\d{2}\b/', (string) $event->start_date, $match)) {
            return $match[0];
        }

        return null;
    }

    private function isUpcoming(NewEvent $event): bool
    {
        return $this->eventTimestamp($event->start_date) > strtotime('today');
    }

    private function eventTimestamp(?string $date): int
    {
        $timestamp = strtotime((string) $date);

        return $timestamp === false ? 0 : $timestamp;
    }

    private function eventStatus(NewEvent $event): string
    {
        if ($event->active_status === 'completed') {
            return 'completed';
        }

        return $this->isUpcoming($event) ? 'upcoming' : 'running';
    }

    private function participantsFor(NewEvent $event): Collection
    {
        $category = mb_strtolower((string) optional($event->eventType)->event_type);
        $year = $this->eventYear($event);

        if (!$year) {
            return collect();
        }

        if (str_contains($category, 'rocket')) {
            return $this->competitionRows('waterrocket_competitors', $year, true);
        }

        if (str_contains($category, 'art')) {
            return $this->competitionRows('artcom_competitors', $year, false);
        }

        return collect();
    }

    private function competitionRows(string $table, string $year, bool $waterRocket): Collection
    {
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'Year')) {
            return collect();
        }

        $candidateColumns = $waterRocket
            ? ['Competitor_no', 'Name', 'School', 'Year', 'Attempt_1', 'Attempt_2']
            : ['Competitor_no', 'Name', 'School', 'Year', 'Place', 'Prize'];
        $columns = collect($candidateColumns)->filter(fn ($column) => Schema::hasColumn($table, $column))->values()->all();

        if (!in_array('Name', $columns, true)) {
            return collect();
        }

        $rows = DB::table($table)->where('Year', $year)->get($columns)->map(function ($row) use ($waterRocket) {
            $average = $waterRocket && isset($row->Attempt_1, $row->Attempt_2)
                ? (((float) $row->Attempt_1 + (float) $row->Attempt_2) / 2)
                : null;

            return [
                'id' => $row->Competitor_no ?? null,
                'name' => $row->Name ?? 'Participant',
                'school' => $row->School ?? null,
                'place' => $waterRocket ? null : ($row->Place ?? null),
                'award' => $waterRocket ? null : ($row->Prize ?? null),
                'average' => $average,
            ];
        });

        if ($waterRocket) {
            $place = 0;
            $rows = $rows->sortBy(fn ($row) => $row['average'] ?? INF)->values()->map(function ($row) use (&$place) {
                if ($row['average'] !== null) {
                    $row['place'] = ++$place;
                }

                return $row;
            });

            if (Schema::hasTable('water_rocket_prizes')
                && Schema::hasColumn('water_rocket_prizes', 'Year')
                && Schema::hasColumn('water_rocket_prizes', 'Position')
                && Schema::hasColumn('water_rocket_prizes', 'Prize_amount')) {
                $awards = DB::table('water_rocket_prizes')->where('Year', $year)->pluck('Prize_amount', 'Position');
                $rows = $rows->map(function ($row) use ($awards) {
                    $row['award'] = $row['place'] ? ($awards[$row['place']] ?? null) : null;

                    return $row;
                });
            }
        }

        return $rows;
    }
}
