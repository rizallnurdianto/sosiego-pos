<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusLog extends Model
{
    protected $table = 'order_status_log';

    const UPDATED_AT = null;

    protected $guarded = [];
}
