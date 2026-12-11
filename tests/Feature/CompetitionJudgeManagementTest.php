<?php

namespace Tests\Feature;

use App\Http\Controllers\PortalController;
use App\Models\NewEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CompetitionJudgeManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::create('event_types', function ($table) {
            $table->id();
            $table->string('event_type');
            $table->string('img_path')->nullable();
        });

        Schema::create('new_event', function ($table) {
            $table->id();
            $table->foreignId('event_type_id')->nullable();
            $table->string('event_name');
            $table->string('start_date');
            $table->string('end_date')->nullable();
            $table->string('coordinator')->nullable();
            $table->string('active_status')->default('running');
            $table->boolean('is_published')->default(true);
            $table->text('description')->nullable();
            $table->string('venue')->nullable();
            $table->timestamps();
        });

        Schema::create('assigned_emp', function ($table) {
            $table->id();
            $table->unsignedBigInteger('task_id');
            $table->unsignedBigInteger('emp_id');
        });

        Schema::create('event_instance_tasks', function ($table) {
            $table->id();
            $table->unsignedBigInteger('new_event_id');
        });

        Schema::create('employees', function ($table) {
            $table->id();
            $table->string('emp_name');
        });

        Schema::create('competition_judges', function ($table) {
            $table->id();
            $table->string('competition_type', 32);
            $table->unsignedSmallInteger('competition_year')->nullable();
            $table->foreignId('new_event_id')->nullable()->constrained('new_event')->cascadeOnDelete();
            $table->string('judge_name');
            $table->timestamps();
            $table->unique(['competition_type', 'competition_year', 'judge_name']);
            $table->unique(['new_event_id', 'judge_name']);
        });
    }

    public function test_judges_are_added_and_listed_for_the_selected_competition_year(): void
    {
        $this->postJson(route('admin.competition-judges.store'), [
            'competition_type' => 'water_rocket',
            'competition_key' => 2026,
            'judge_name' => 'Alex Judge',
        ])->assertCreated()
            ->assertJsonPath('judge.judge_name', 'Alex Judge');

        $this->getJson(route('admin.competition-judges.index', [
            'competition_type' => 'water_rocket',
            'competition_key' => 2026,
        ]))->assertOk()
            ->assertJsonCount(1, 'judges')
            ->assertJsonPath('judges.0.judge_name', 'Alex Judge');

        $this->getJson(route('admin.competition-judges.index', [
            'competition_type' => 'water_rocket',
            'competition_key' => 2025,
        ]))->assertOk()->assertJsonCount(0, 'judges');
    }

    public function test_judges_are_unique_per_competition_and_can_be_added_to_events(): void
    {
        $this->postJson(route('admin.competition-judges.store'), [
            'competition_type' => 'art_competition',
            'competition_key' => 2026,
            'judge_name' => 'Alex Judge',
        ])->assertCreated();

        $this->getJson(route('admin.competition-judges.index', [
            'competition_type' => 'art_competition',
            'competition_key' => 2026,
        ]))->assertOk()
            ->assertJsonCount(1, 'judges')
            ->assertJsonPath('judges.0.judge_name', 'Alex Judge');

        $this->postJson(route('admin.competition-judges.store'), [
            'competition_type' => 'art_competition',
            'competition_key' => 2026,
            'judge_name' => 'Alex Judge',
        ])->assertStatus(409);

        $eventId = DB::table('new_event')->insertGetId([
            'event_name' => 'Annual Competition',
            'start_date' => '2026-12-11',
        ]);

        $this->postJson(route('admin.competition-judges.store'), [
            'competition_type' => 'event',
            'competition_key' => $eventId,
            'judge_name' => 'Event Judge',
        ])->assertCreated();

        $this->assertDatabaseHas('competition_judges', [
            'competition_type' => 'event',
            'new_event_id' => $eventId,
            'judge_name' => 'Event Judge',
        ]);
    }

    public function test_public_event_combines_event_and_year_competition_judges(): void
    {
        $eventTypeId = DB::table('event_types')->insertGetId([
            'event_type' => 'Water Rocket Competition',
        ]);
        $eventId = DB::table('new_event')->insertGetId([
            'event_type_id' => $eventTypeId,
            'event_name' => 'Annual Water Rocket Competition',
            'start_date' => '2026-12-11',
            'end_date' => '2026-12-11',
            'active_status' => 'running',
            'is_published' => true,
        ]);

        DB::table('competition_judges')->insert([
            [
                'competition_type' => 'event',
                'competition_year' => null,
                'new_event_id' => $eventId,
                'judge_name' => 'Event Judge',
            ],
            [
                'competition_type' => 'water_rocket',
                'competition_year' => 2026,
                'new_event_id' => null,
                'judge_name' => 'Year Judge',
            ],
        ]);

        $view = app(PortalController::class)->event(NewEvent::findOrFail($eventId));

        $this->assertSame(['Event Judge', 'Year Judge'], $view->getData()['judges']->all());
    }
}
