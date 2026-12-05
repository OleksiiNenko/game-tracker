<?php

namespace Database\Seeders;

use App\Models\GameMatch;
use App\Models\Player;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 players
        $players = Player::factory(20)->create();

        // Create 10 matches
        $matches = GameMatch::factory(10)->create();

        // Attach players to each match
        foreach ($matches as $match) {
            // Randomly pick 2 to 10 players for this match
            $matchPlayers = $players->random(rand(2, 10));

            foreach ($matchPlayers as $player) {
                $match->players()->attach($player->id, [
                    'score' => rand(0, 500),
                    'team' => rand(0, 1) ? 'Red' : 'Blue',
                    'is_winner' => (bool) rand(0, 1),
                ]);
            }
        }
    }
}
