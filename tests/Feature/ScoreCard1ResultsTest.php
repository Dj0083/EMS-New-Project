<?php

namespace Tests\Feature;

use App\Http\Controllers\ScoreCard1Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ScoreCard1ResultsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::create('waterrocket_competitors', function ($table) {
            $table->increments('id');
            $table->string('Name');
            $table->decimal('Attempt_1', 8, 3);
            $table->decimal('Attempt_2', 8, 3);
            $table->integer('Year');
            $table->string('certificate_status')->nullable();
        });

        Schema::create('water_rocket_prizes', function ($table) {
            $table->increments('id');
            $table->integer('Year');
            $table->integer('Position');
            $table->decimal('Prize_amount', 8, 2);
        });

        DB::table('waterrocket_competitors')->insert([
            ['Name' => 'Average winner', 'Attempt_1' => 160, 'Attempt_2' => 120, 'Year' => 2025],
            ['Name' => 'Best single attempt', 'Attempt_1' => 250, 'Attempt_2' => 0, 'Year' => 2025],
            ['Name' => 'Third place', 'Attempt_1' => 130, 'Attempt_2' => 130, 'Year' => 2025],
        ]);

        DB::table('water_rocket_prizes')->insert([
            ['Year' => 2025, 'Position' => 1, 'Prize_amount' => 100],
            ['Year' => 2025, 'Position' => 2, 'Prize_amount' => 50],
            ['Year' => 2025, 'Position' => 3, 'Prize_amount' => 25],
        ]);

    }

    public function test_results_rank_the_highest_average_and_longest_attempt(): void
    {
        $controller = app(ScoreCard1Controller::class);

        $page = $controller->index(new Request(['year' => 2025]));
        $pageData = $page->getData();
        $this->assertSame('Average winner', $pageData['firstPlace']->Name);
        $this->assertSame('Third place', $pageData['secondPlace']->Name);
        $this->assertSame('Best single attempt', $pageData['bestShooter']->Name);

        $filtered = $controller->filterByYear(new Request(['year' => 2025]))->getData(true);
        $this->assertSame('Average winner', $filtered['firstPlace']['Name']);
        $this->assertSame('Third place', $filtered['secondPlace']['Name']);
        $this->assertSame('Best single attempt', $filtered['bestShooter']['Name']);
        $this->assertSame(3, $filtered['participants'][2]['place']);
    }
}
