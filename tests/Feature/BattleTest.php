<?php

// Creating a test environment by mocking a temporary database
// so the real db doesn't get filled with test data


// Note: some these tests will fail if the frontend isn't running

use App\Models\Battle;
use App\Models\BattleLog;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the play route loads correctly and saves the battle to the database', function () {
    // 1. Simulate a user visiting the /play URL
    $response = $this->get('/play');

    // 2. Assert the page loaded successfully (HTTP 200 OK)
    $response->assertStatus(200);

    // 3. Assert the page contains our specific HTML text
    $response->assertSee('Kratos vs Wild Monster');

    // 4. Check the Database: Ensure exactly 1 Battle was created
    expect(Battle::count())->toBe(1);

    // 5. Check the Database: Ensure logs were created for that battle
    expect(BattleLog::count())->toBeGreaterThan(0);
});

test('the history route loads successfully', function () {
    $response = $this->get('/history');

    $response->assertStatus(200)
        ->assertSee('Hall of Records');
});
