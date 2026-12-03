<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportWhiteLabelSupply extends Model
{
    protected $table = 'b0489_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'preferred', 'quality_ok', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
