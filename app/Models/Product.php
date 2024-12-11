<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   
    use HasFactory;
    protected $fillable = [
       
        'product_type',
        'product_name',
        'product_company',
        'invetory_name',
        'quantity',
       
    ];
    public function user(){
        return $this->belongsTo('App\Models\User');
    }
}
