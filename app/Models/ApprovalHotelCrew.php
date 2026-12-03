<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalHotelCrew extends Model
{
    protected $table = 'b0579_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hired_on', 'hours_week', 'active_crew', 'station_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
