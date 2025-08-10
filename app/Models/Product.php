<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sales_Item;

class Product extends Model
{
    //
    protected $guarded = [];
    public function salesItem(){
    return $this->hasMany(Sales_Item::class, 'product_id');
    }
}
