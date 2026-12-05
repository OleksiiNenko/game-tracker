<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = ['username', 'avatar_url', 'level', 'experience'];

    public function matches()
    {
        return $this->belongsToMany(GameMatch::class, 'game_match_player')
            ->withPivot('score', 'team', 'is_winner')
            ->withTimestamps();
    }
}
