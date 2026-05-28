<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchLineup extends Model
{
    protected $fillable = ['match_id', 'player_id', 'type', 'position', 'order'];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function match()
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }
}
