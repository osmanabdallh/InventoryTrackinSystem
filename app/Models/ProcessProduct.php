<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessProduct extends Model
{
   
    use HasFactory;
    protected $fillable = [
       
        'product_name',
        'product_company',
        'inventory_name',
        'Sales_represen_name',
        'product_quantity',
        'recive_time',
        'sales_quantity',
        'last_inventory_quantity',
        'last_sales_quantity',
       
    ];
    protected $table = 'process_products'; // Ensure this matches your table name
    protected $primaryKey = 'ppid'; // Set this to your actual primary key name
    public $timestamps = true; // Set to true if you have created_at and updated_at fields
    public function user(){
        return $this->belongsTo('App\Models\User');
    }
}
