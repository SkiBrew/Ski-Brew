<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'cashier_name',
        'transaction_id',
        'product_name',
        'price',
        'order_number',
        'qty',
        'status',
        'prep_status',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];
}
