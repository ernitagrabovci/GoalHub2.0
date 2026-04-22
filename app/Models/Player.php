<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'team_id', 'jersey_number', 'position',
        'date_of_birth', 'nationality', 'contract_start', 'contract_end',
        'ffk_license', 'health_status', 'contract_type', 'monthly_amount',
        'payment_deadline_days', 'billing_cycle',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth'  => 'date',
            'contract_start' => 'date',
            'contract_end'   => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function injuries()
    {
        return $this->hasMany(Injury::class);
    }

    public function fees()
    {
        return $this->hasMany(MembershipFee::class);
    }

    public function ratings()
    {
        return $this->hasMany(PlayerRating::class);
    }

    public function attendances()
    {
        return $this->hasMany(TrainingAttendance::class);
    }

    public function matchStats()
    {
        return $this->hasMany(MatchPlayerStat::class);
    }

    public function parents()
    {
        return $this->belongsToMany(User::class, 'parent_player', 'player_id', 'parent_id');
    }
}
