<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Season extends Model
{
    protected $fillable = [
        'club_id', 'name', 'start_date', 'end_date', 'is_active', 'competitions',
    ];

    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'is_active'    => 'boolean',
        'competitions' => 'array',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }
}
