<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'total_price', 'status'];

    public function user(){
        return $this->belongsto(User::class);
    }

    public function order_items(){
        return $this->hasMany(Order_item::class);
    }

}
