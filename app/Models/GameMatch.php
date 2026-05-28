<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GameMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'team_id', 'opponent', 'competition', 'venue', 'scheduled_at',
        'goals_for', 'goals_against', 'status', 'transport_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'transport_at' => 'datetime',
        ];
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function playerStats()
    {
        return $this->hasMany(MatchPlayerStat::class, 'match_id');
    }

    public function lineup()
    {
        return $this->hasMany(MatchLineup::class, 'match_id')->orderBy('type')->orderBy('order');
    }
}
