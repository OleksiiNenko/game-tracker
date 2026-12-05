<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Repositories\GameMatchRepository;
use Illuminate\Database\Eloquent\Collection;

class GameMatchService
{
    public function __construct(private readonly GameMatchRepository $gameMatchRepository) {}

    /** @return Collection<int, GameMatch> */
    public function getMatches(): Collection
    {
        return $this->gameMatchRepository->getWithPlayers();
    }

    public function getMatch(string $id): GameMatch
    {
        return $this->gameMatchRepository->findWithPlayers($id);
    }
}
