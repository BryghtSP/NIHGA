<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Sales;

class Sales_Item extends Model
{
    //
    protected $guarded = [];
    public function product(){
    return $this->belongsTo(Product::class);
    }

    public function sales(){
        return $this->belongsTo(Sales::class);
    }

    
}
