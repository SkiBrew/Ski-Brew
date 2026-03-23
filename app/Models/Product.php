<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // This allows us to save data into these specific columns
   protected $fillable = [
    'name', 'selling_price', 'material_cost', 'category', 'image_path',
    'price_hot_8oz', 'price_hot_12oz', 'price_iced_12oz', 'price_iced_16oz'
];
}
