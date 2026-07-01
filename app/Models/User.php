<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'role_label', 'team_id', 'avatar', 'language',
        'is_active', 'last_login_at', 'google_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function player()
    {
        return $this->hasOne(Player::class);
    }

    public function trainerTeam()
    {
        return $this->hasOne(Team::class, 'trainer_id');
    }

    public function assistantTeam()
    {
        return $this->hasOne(Team::class, 'assistant_trainer_id');
    }

    public function children()
    {
        return $this->belongsToMany(Player::class, 'parent_player', 'parent_id', 'player_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function isAdmin(): bool      { return $this->role === 'administrator'; }
    public function isTrainer(): bool    { return $this->role === 'trainer'; }
    public function isAssistantTrainer(): bool { return $this->role === 'assistant_trainer'; }
    public function isTechnicalStaff(): bool   { return $this->role === 'technical_staff'; }
    public function isPlayer(): bool     { return $this->role === 'player'; }
    public function isParent(): bool     { return $this->role === 'parent'; }
    public function isFinancier(): bool  { return $this->role === 'financier'; }
}
