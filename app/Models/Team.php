<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['club_id', 'name', 'color_hex', 'trainer_id', 'assistant_trainer_id', 'season'];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function assistantTrainer()
    {
        return $this->belongsTo(User::class, 'assistant_trainer_id');
    }

    public function players()
    {
        return $this->hasMany(Player::class);
    }

    public function trainings()
    {
        return $this->hasMany(Training::class);
    }

    public function matches()
    {
        return $this->hasMany(GameMatch::class);
    }
}
