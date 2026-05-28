<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Team;

class TrainingLibrary extends Model
{
    use HasFactory;

    protected $table = 'training_library';

    protected $fillable = [
        'trainer_id', 'title', 'level', 'category',
        'description', 'file_path', 'file_type', 'is_shared', 'shared_team_id',
    ];

    protected function casts(): array
    {
        return ['is_shared' => 'boolean'];
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function sharedTeam()
    {
        return $this->belongsTo(Team::class, 'shared_team_id');
    }
}
