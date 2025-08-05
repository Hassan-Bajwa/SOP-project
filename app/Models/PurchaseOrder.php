<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PurchaseOrder extends Model
{
   use HasFactory;
    protected $fillable=[
        'supplier_id',
        'order_no',
        'status',
        'total_amount',
    ];
     public function supplier()
{
    return $this->belongsTo(Supplier::class);
}
//defin relation that Orderitems has manay orders in purchase orders
public function orderItems()

 {       
    return $this->hasMany(OrderItem::class);
  
 }
}
