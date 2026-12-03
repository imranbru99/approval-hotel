<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalHotelParty extends Model
{
    protected $table = 'b0579_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'priority_band', 'condition_note', 'sequence_no'];

    protected $casts = [];
}
