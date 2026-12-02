<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineStoreConnectorSupply extends Model
{
    protected $table = 'b0040_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'min_order', 'contract_until', 'warehouse_name'];

    protected $casts = ['contract_until' => 'date'];
}
