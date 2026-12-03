<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportWhiteLabelDiary extends Model
{
    protected $table = 'b0489_diary';

    protected $fillable = ['entry_title', 'happened_on', 'severity', 'witness_name', 'public_flag', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'public_flag' => 'boolean'];
}
