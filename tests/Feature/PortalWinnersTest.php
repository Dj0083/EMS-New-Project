<?php

namespace Tests\Feature;

use App\Http\Controllers\PortalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PortalWinnersTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::create('event_types', function ($table) {
            $table->increments('id');
            $table->string('event_type');
        });

        Schema::create('new_event', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('event_type_id');
            $table->string('event_name');
            $table->string('start_date');
            $table->string('end_date');
            $table->string('coordinator');
            $table->string('active_status');
        });

        Schema::create('waterrocket_competitors', function ($table) {
            $table->increments('id');
            $table->integer('Competitor_no');
            $table->string('Name');
            $table->string('School')->nullable();
            $table->decimal('Attempt_1', 8, 3);
            $table->decimal('Attempt_2', 8, 3);
            $table->integer('Year');
        });

        Schema::create('water_rocket_prizes', function ($table) {
            $table->increments('id');
            $table->integer('Year');
            $table->integer('Position');
            $table->decimal('Prize_amount', 8, 2);
        });

        DB::table('event_types')->insert([
            'id' => 1,
            'event_type' => 'National Water Rocket Competition',
        ]);
        DB::table('new_event')->insert([
            'id' => 1,
            'event_type_id' => 1,
            'event_name' => 'Water Rocket Competition',
            'start_date' => '2025-06-01',
            'end_date' => '2025-06-02',
            'coordinator' => 'Event Coordinator',
            'active_status' => 'completed',
        ]);

        DB::table('waterrocket_competitors')->insert([
            ['Competitor_no' => 1, 'Name' => 'Average winner', 'School' => 'School A', 'Attempt_1' => 160, 'Attempt_2' => 120, 'Year' => 2025],
            ['Competitor_no' => 2, 'Name' => 'Best single attempt', 'School' => 'School B', 'Attempt_1' => 250, 'Attempt_2' => 0, 'Year' => 2025],
            ['Competitor_no' => 3, 'Name' => 'Third place', 'School' => 'School C', 'Attempt_1' => 130, 'Attempt_2' => 130, 'Year' => 2025],
        ]);

        DB::table('water_rocket_prizes')->insert([
            ['Year' => 2025, 'Position' => 1, 'Prize_amount' => 100],
            ['Year' => 2025, 'Position' => 2, 'Prize_amount' => 50],
            ['Year' => 2025, 'Position' => 3, 'Prize_amount' => 25],
        ]);
    }

    public function test_water_rocket_portal_winners_match_admin_scorecard_ranking(): void
    {
        $page = app(PortalController::class)->results(Request::create('/results'));
        $event = $page->getData()['results']->first();
        $winners = $event->public_results;

        $this->assertSame(
            ['Average winner', 'Third place', 'Best single attempt'],
            $winners->pluck('name')->all()
        );
        $this->assertSame([1, 2, 3], $winners->pluck('place')->all());
        $this->assertEquals([100, 50, 25], $winners->pluck('award')->all());
    }
}
