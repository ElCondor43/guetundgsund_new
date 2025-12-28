<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['customer_id', 'status', 'quantity', 'price','product_id', 'product_name', 'short_description', 'long_description', 'picture_path'];
    
}
