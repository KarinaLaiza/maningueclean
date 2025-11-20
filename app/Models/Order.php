<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_name',
        'address',
        'service_type',
        'dry_type',
        'iron_type',
        'estimated_time',
        'total_price',
        'status',
    ];
}
