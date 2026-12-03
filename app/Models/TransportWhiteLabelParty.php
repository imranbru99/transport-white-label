<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportWhiteLabelParty extends Model
{
    protected $table = 'b0489_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'priority_band', 'location_name', 'external_ref'];

    protected $casts = ['credit_ok' => 'boolean'];
}
