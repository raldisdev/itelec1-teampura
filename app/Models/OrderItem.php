<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model
{
    protected $fillable = ['order_id', 'ulam_id', 'quantity', 'unit_price'];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function ulam()
    {
        return $this->belongsTo(Ulam::class);
    }
}