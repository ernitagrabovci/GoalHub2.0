<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MembershipFee extends Model
{
    use HasFactory;

    protected $table = 'membership_fees';

    protected $fillable = [
        'player_id', 'month', 'period_end', 'amount', 'discount', 'discount_note',
        'due_date', 'paid_at', 'status',
        'payment_method', 'invoice_number', 'transaction_number',
        'authorization_number', 'document_path',
        'notified_grace_at', 'notified_overdue_at',
    ];

    public function getFinalAmountAttribute(): float
    {
        return max(0, $this->amount - $this->discount);
    }

    protected function casts(): array
    {
        return [
            'month'      => 'date',
            'period_end' => 'date',
            'due_date'   => 'date',
            'paid_at'    => 'date',
        ];
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }
}
