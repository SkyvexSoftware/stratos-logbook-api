<?php

use App\Models\Enums\PirepState;
use App\Models\Pirep;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Schema::create('airlines', function ($table) {
        $table->increments('id');
        $table->string('icao');
        $table->string('logo')->nullable();
        $table->timestamps();
    });

    // The list eager-loads both airports, so the table has to exist
    Schema::create('airports', function ($table) {
        $table->string('id')->primary();
    });

    Schema::create('pireps', function ($table) {
        $table->string('id')->primary();
        $table->string('user_id');
        $table->unsignedInteger('airline_id');
        $table->unsignedInteger('aircraft_id')->nullable();
        $table->string('flight_number')->nullable();
        $table->string('dpt_airport_id');
        $table->string('arr_airport_id');
        $table->integer('flight_time')->default(0);
        $table->integer('state');
        $table->timestamp('submitted_at')->nullable();
        $table->timestamps();
    });

    User::create(['id' => 'pilot-1', 'api_key' => 'secret']);
});

function makePirep(string $id, ?string $logo): void
{
    $airlineId = DB::table('airlines')->insertGetId(['icao' => 'QFA', 'logo' => $logo]);

    Pirep::create([
        'id' => $id,
        'user_id' => 'pilot-1',
        'airline_id' => $airlineId,
        'flight_number' => '1',
        'dpt_airport_id' => 'YSSY',
        'arr_airport_id' => 'YMML',
        'state' => PirepState::ACCEPTED,
        'submitted_at' => now(),
    ]);
}

it("sends the airline's logo as the light logo", function () {
    makePirep('with-logo', 'https://example.test/logo.png');

    $this->withToken('secret')
        ->getJson('/api/stratos/logbook/pireps')
        ->assertOk()
        ->assertJsonPath('items.0.logo_light', 'https://example.test/logo.png')
        ->assertJsonPath('items.0.logo_dark', null);
});

it('sends no logo when the airline has none', function () {
    makePirep('no-logo', '');

    $this->withToken('secret')
        ->getJson('/api/stratos/logbook/pireps')
        ->assertOk()
        ->assertJsonPath('items.0.logo_light', null)
        ->assertJsonPath('items.0.logo_dark', null);
});
