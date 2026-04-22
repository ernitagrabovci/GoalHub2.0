<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'abbreviation', 'logo', 'address', 'city', 'country',
        'phone', 'email', 'website', 'founded_year', 'federation', 'category',
        'license_number', 'color_primary', 'color_secondary', 'color_accent',
        'facebook', 'instagram', 'youtube', 'twitter', 'description',
        'fee_grace_days', 'fee_due_day',
    ];

    public static function graceDays(): int
    {
        return (int) (self::first()?->fee_grace_days ?? 10);
    }

    /** Day of month when fees are due (1–28). */
    public static function dueDay(): int
    {
        return (int) (self::first()?->fee_due_day ?? 5);
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function seasons()
    {
        return $this->hasMany(Season::class);
    }

    public function activeSeason()
    {
        return $this->hasOne(Season::class)->where('is_active', true);
    }

    public function trainingFields()
    {
        return $this->hasMany(TrainingField::class);
    }
}
