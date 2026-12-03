<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportWhiteLabelCrew extends Model
{
    protected $table = 'b0489_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'hours_week', 'station_name', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
