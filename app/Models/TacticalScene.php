<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TacticalScene extends Model
{
    protected $fillable = [
        'trainer_id', 'title', 'description',
        'data', 'thumbnail', 'is_shared',
    ];

    protected function casts(): array
    {
        return ['is_shared' => 'boolean'];
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }
}
