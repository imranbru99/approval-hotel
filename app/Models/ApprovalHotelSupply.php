<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalHotelSupply extends Model
{
    protected $table = 'b0579_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'next_delivery', 'preferred', 'min_order', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
