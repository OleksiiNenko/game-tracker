<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameMatch extends Model
{
    use HasFactory;

    protected $fillable = ['server_name', 'map', 'status', 'started_at', 'ended_at'];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function players()
    {
        return $this->belongsToMany(Player::class, 'game_match_player')
            ->withPivot('score', 'team', 'is_winner')
            ->withTimestamps();
    }
}
