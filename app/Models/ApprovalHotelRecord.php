<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalHotelRecord extends Model
{
    protected $table = 'b0579_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'channel_name', 'window_start', 'window_end'];

    protected $casts = ['checked_in' => 'boolean', 'window_start' => 'datetime', 'window_end' => 'datetime'];
}
