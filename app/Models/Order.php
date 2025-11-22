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
        'services',
        'quantity',
        'total_price',
        'estimated_minutes',
        'status',
        'pickup',
        'delivery',
        'dry_type',
        'iron_type',
        'admin_note'
    ];

    protected $casts = [
        'services' => 'array',
        'pickup' => 'boolean',
        'delivery' => 'boolean',
    ];

public function user(){
        return $this->belongsTo(User::class);
    }
}
