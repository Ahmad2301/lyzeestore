<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Order extends Model
{
protected $fillable = [
'customer_id','product_id','qty','price','status','ref_id','payment_method','payment_status','sn','target','buyer_sku_code','total','customer_no','notes','payment_url','payment_gateway_response','digiflazz_response','digiflazz_callback','order_type','manual_status'
];


public function product() { return $this->belongsTo(Product::class); }
public function customer() { return $this->belongsTo(Customer::class); }
}
