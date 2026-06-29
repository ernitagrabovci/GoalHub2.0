<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drill extends Model
{
    protected $fillable = [
        'trainer_id', 'title', 'description', 'category',
        'duration_minutes', 'repetitions', 'data', 'thumbnail', 'is_shared',
    ];

    protected function casts(): array
    {
        return [
            'is_shared' => 'boolean',
        ];
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }
}
