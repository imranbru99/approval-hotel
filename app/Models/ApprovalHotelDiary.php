<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalHotelDiary extends Model
{
    protected $table = 'b0579_diary';

    protected $fillable = ['entry_title', 'location_name', 'severity', 'witness_name', 'attachment_ref', 'public_flag'];

    protected $casts = ['public_flag' => 'boolean'];
}
