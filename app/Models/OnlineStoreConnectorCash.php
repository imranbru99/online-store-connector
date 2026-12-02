<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineStoreConnectorCash extends Model
{
    protected $table = 'b0040_cash';

    protected $fillable = ['money_title', 'payer_name', 'method_name', 'receipt_sent', 'late_fee', 'money_note'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
