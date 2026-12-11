<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentCompetitorUpdateTest extends TestCase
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

        Schema::create('waterrocket_competitors', function ($table) {
            $table->increments('id');
            $table->integer('Competitor_no');
            $table->string('Name');
            $table->string('School');
            $table->string('Incharge')->nullable();
            $table->decimal('Attempt_1', 8, 2);
            $table->decimal('Attempt_2', 8, 2);
            $table->decimal('Average', 8, 2);
            $table->string('Email')->nullable();
            $table->string('Contact')->nullable();
            $table->integer('Year');
            $table->string('certificate_status')->nullable();
        });
    }

    public function test_it_updates_competitor_year_attempts_and_average_without_changing_competitor_number(): void
    {
        $id = DB::table('waterrocket_competitors')->insertGetId([
            'Competitor_no' => 2,
            'Name' => 'Competitor',
            'School' => 'Old School',
            'Incharge' => null,
            'Attempt_1' => 10,
            'Attempt_2' => 20,
            'Average' => 15,
            'Year' => 2025,
        ]);

        $this->post(route('student.update'), [
            'com_id' => $id,
            'edit_competitor_name' => 'Updated Competitor',
            'edit_competitor_school' => 'New School',
            'edit_competitor_incharge' => 'Coach',
            'edit_competitor_attempt_1' => 40,
            'edit_competitor_attempt_2' => 60,
            'edit_competitor_year' => 2026,
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('waterrocket_competitors', [
            'id' => $id,
            'Competitor_no' => 2,
            'Name' => 'Updated Competitor',
            'School' => 'New School',
            'Attempt_1' => 40,
            'Attempt_2' => 60,
            'Average' => 50,
            'Year' => 2026,
        ]);
    }

    public function test_it_rejects_moving_competitor_to_a_year_with_the_same_competitor_number(): void
    {
        $id = DB::table('waterrocket_competitors')->insertGetId([
            'Competitor_no' => 2,
            'Name' => 'Competitor',
            'School' => 'School',
            'Attempt_1' => 10,
            'Attempt_2' => 20,
            'Average' => 15,
            'Year' => 2025,
        ]);

        DB::table('waterrocket_competitors')->insert([
            'Competitor_no' => 2,
            'Name' => 'Other Competitor',
            'School' => 'Other School',
            'Attempt_1' => 30,
            'Attempt_2' => 40,
            'Average' => 35,
            'Year' => 2026,
        ]);

        $this->post(route('student.update'), [
            'com_id' => $id,
            'edit_competitor_name' => 'Competitor',
            'edit_competitor_school' => 'School',
            'edit_competitor_attempt_1' => 10,
            'edit_competitor_attempt_2' => 20,
            'edit_competitor_year' => 2026,
        ])->assertStatus(409)->assertJson(['success' => false]);

        $this->assertDatabaseHas('waterrocket_competitors', [
            'id' => $id,
            'Year' => 2025,
        ]);
    }
}
