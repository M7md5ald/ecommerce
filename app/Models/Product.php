<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'quantity', 'image', 'category_id'];

    public function category(){
        return $this->belongsto(Category::class);
    }

    public function order_items(){
        return $this->hasMany(Order_item::class);
    }
}
