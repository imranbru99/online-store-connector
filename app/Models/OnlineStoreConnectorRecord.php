<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineStoreConnectorRecord extends Model
{
    protected $table = 'b0040_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'sold_on', 'channel_name', 'approved_flag'];

    protected $casts = ['sold_on' => 'date', 'approved_flag' => 'boolean'];
}
