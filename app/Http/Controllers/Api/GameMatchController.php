<?php

namespace App\Http\Controllers\Api;

use App\Models\GameMatch;
use App\Services\GameMatchService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class GameMatchController extends Controller
{
    public function __construct(private readonly GameMatchService $gameMatchService) {}

    /**
     * @return Collection<int, GameMatch>
     */
    public function index(): Collection
    {
        return $this->gameMatchService->getMatches();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): GameMatch
    {
        return $this->gameMatchService->getMatch($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
