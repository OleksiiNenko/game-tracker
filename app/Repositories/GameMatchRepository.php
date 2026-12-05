<?php

namespace App\Repositories;

use App\Models\GameMatch;
use Illuminate\Database\Eloquent\Collection;

class GameMatchRepository
{
    /** @return Collection<int, GameMatch> */
    public function getWithPlayers(): Collection
    {
        return GameMatch::with('players')->latest('started_at')->get();
    }

    public function findWithPlayers(string $id): GameMatch
    {
        return GameMatch::with('players')->findOrFail($id);
    }
}
