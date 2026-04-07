<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingField extends Model
{
    protected $fillable = [
        'club_id', 'name', 'type', 'status', 'address', 'capacity',
        'dimensions', 'has_lighting', 'locker_rooms', 'availability', 'notes',
    ];

    protected $casts = [
        'has_lighting' => 'boolean',
        'capacity'     => 'integer',
        'locker_rooms' => 'integer',
        'availability' => 'array',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }
}
