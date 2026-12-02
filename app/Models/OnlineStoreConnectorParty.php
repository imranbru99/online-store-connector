<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineStoreConnectorParty extends Model
{
    protected $table = 'b0040_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'owner_name', 'location_name'];

    protected $casts = [];
}
