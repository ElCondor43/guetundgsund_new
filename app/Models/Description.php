<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Description extends Model
{
    protected $fillable = ['product_id', 'order', 'title', 'content'];
    public function product()   
    {
        return $this->belongsTo(Product::class);
    }
}
