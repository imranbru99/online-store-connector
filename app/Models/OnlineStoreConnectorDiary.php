<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineStoreConnectorDiary extends Model
{
    protected $table = 'b0040_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'entry_body', 'attachment_ref', 'next_step'];

    protected $casts = ['happened_at' => 'datetime'];
}
