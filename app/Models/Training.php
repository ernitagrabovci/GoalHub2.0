<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Training extends Model
{
    use HasFactory;

    protected $fillable = ['team_id', 'trainer_id', 'type', 'field', 'training_field_id', 'scheduled_at', 'duration_minutes', 'notes', 'attendance_finalized'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function attendances()
    {
        return $this->hasMany(TrainingAttendance::class);
    }
}
