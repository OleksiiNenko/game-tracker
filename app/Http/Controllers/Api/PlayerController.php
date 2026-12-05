<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PlayerResource;
use App\Models\Player;
use App\Services\PlayerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PlayerController extends Controller
{
    public function __construct(private readonly PlayerService $playerService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $players = $this->playerService->getPlayers();

        return response()->json(PlayerResource::collection($players)->resolve($request));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // test
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): Player
    {
        return $this->playerService->getPlayer($id);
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
