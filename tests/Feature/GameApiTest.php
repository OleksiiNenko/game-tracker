<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GameApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_can_fetch_matches()
    {
        \App\Models\GameMatch::factory()->count(3)->create();

        $response = $this->getJson('/api/game-matches');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => ['id', 'server_name', 'map', 'status', 'players']
            ]);
    }

    public function test_can_fetch_players()
    {
        \App\Models\Player::factory()->count(3)->create();

        $response = $this->getJson('/api/players');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => ['id', 'username', 'level']
            ]);
    }
}
