<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number', 'client', 'description',
        'amount', 'invoice_date', 'due_date', 'status', 'paid_at',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date'     => 'date',
        'paid_at'      => 'date',
        'amount'       => 'decimal:2',
    ];
}
