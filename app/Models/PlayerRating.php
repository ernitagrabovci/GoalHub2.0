<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PlayerRating extends Model
{
    use HasFactory;

    protected $table = 'player_ratings';

    protected $fillable = [
        'player_id', 'trainer_id', 'technique', 'physical',
        'tactics', 'consistency', 'teamwork', 'comment', 'rated_at',
        'context_type', 'context_id',
    ];

    protected function casts(): array
    {
        return ['rated_at' => 'date'];
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }
}
