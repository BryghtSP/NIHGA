<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sales_Item;
use App\Models\User;
class Sales extends Model
{
    //
    public function salesItems(){
        return $this->hasMany(Sales_Item::class, 'sales_id');
    }

    public function users(){
        return $this->belongsTo(User::class);
    }
}   
