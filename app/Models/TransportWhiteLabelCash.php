<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportWhiteLabelCash extends Model
{
    protected $table = 'b0489_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'tax_amount', 'approved_flag', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
