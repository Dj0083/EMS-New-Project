<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CertificateStatusUpdateTest extends TestCase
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
            $table->string('certificate_status')->nullable();
        });

        Schema::create('artcom_competitors', function ($table) {
            $table->increments('id');
            $table->string('certificate_status')->nullable();
        });
    }

    public function test_water_rocket_certificate_status_can_be_changed_to_issued(): void
    {
        $participantId = DB::table('waterrocket_competitors')->insertGetId([
            'certificate_status' => 'not_issued',
        ]);

        $this->postJson(route('scorecard1.certificate-status.update'), [
            'participant_id' => $participantId,
            'certificate_status' => 'issued',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('waterrocket_competitors', [
            'id' => $participantId,
            'certificate_status' => 'issued',
        ]);
    }

    public function test_art_certificate_status_can_be_changed_to_not_issued(): void
    {
        $participantId = DB::table('artcom_competitors')->insertGetId([
            'certificate_status' => 'issued',
        ]);

        $this->postJson(route('scorecard2.certificate-status.update'), [
            'participant_id' => $participantId,
            'certificate_status' => 'not_issued',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('artcom_competitors', [
            'id' => $participantId,
            'certificate_status' => 'not_issued',
        ]);
    }

    public function test_certificate_status_rejects_unsupported_values(): void
    {
        $participantId = DB::table('waterrocket_competitors')->insertGetId([
            'certificate_status' => 'not_issued',
        ]);

        $this->postJson(route('scorecard1.certificate-status.update'), [
            'participant_id' => $participantId,
            'certificate_status' => 'pending',
        ])->assertUnprocessable()->assertJsonValidationErrors('certificate_status');

        $this->assertDatabaseHas('waterrocket_competitors', [
            'id' => $participantId,
            'certificate_status' => 'not_issued',
        ]);
    }
}
