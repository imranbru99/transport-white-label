<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportWhiteLabelRecord extends Model
{
    protected $table = 'b0489_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'due_on', 'priority_band', 'condition_note'];

    protected $casts = ['delivered' => 'boolean', 'due_on' => 'date'];
}
