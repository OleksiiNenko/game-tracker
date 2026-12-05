<?php

namespace App\Services;

use App\Models\Player;
use App\Repositories\PlayerRepository;
use Illuminate\Database\Eloquent\Collection;

class PlayerService
{
    public function __construct(private readonly PlayerRepository $playerRepository) {}

    /** @return Collection<int, Player> */
    public function getPlayers(): Collection
    {
        return $this->playerRepository->getPlayers();
    }

    public function getPlayer(string $id): Player
    {
        return $this->playerRepository->findWithMatches($id);
    }
}
