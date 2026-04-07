<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchPlayerStat extends Model
{
    protected $table = 'match_player_stats';

    protected $fillable = [
        'match_id', 'player_id', 'goals', 'assists',
        'minutes_played', 'yellow_cards', 'red_cards', 'rating',
    ];

    public function match()
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }
}
