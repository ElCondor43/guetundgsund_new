<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['title', 'slug', 'short_description', 'long_description', 'active', 'category_id', 'price', 'quantity', 'picture_path'];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function descriptions()
    {
        return $this->hasMany(Description::class);
    }
}
