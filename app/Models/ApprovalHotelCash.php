<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalHotelCash extends Model
{
    protected $table = 'b0579_cash';

    protected $fillable = ['money_title', 'due_on', 'paid_amount', 'receipt_sent', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
