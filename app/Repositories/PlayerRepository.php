<?php

namespace App\Repositories;

use App\Models\Player;
use Illuminate\Database\Eloquent\Collection;

class PlayerRepository
{
    /** @return Collection<int, Player> */
    public function getPlayers(): Collection
    {
        return Player::orderBy('experience', 'desc')
            ->get();
    }

    public function findWithMatches(string $id): Player
    {
        return Player::with('matches')->findOrFail($id);
    }
}
