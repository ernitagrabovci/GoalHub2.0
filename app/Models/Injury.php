<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Injury extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_id', 'injury_type', 'occurred_during', 'injury_date',
        'expected_return', 'recovered_at', 'status', 'description', 'treatment', 'medical_notes', 'notify_admin',
    ];

    protected function casts(): array
    {
        return [
            'injury_date'     => 'date',
            'expected_return' => 'date',
            'recovered_at'    => 'date',
            'notify_admin'    => 'boolean',
        ];
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }
}
