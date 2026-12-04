<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model
{
    protected $fillable = [
        'reference_number', 'customer_name', 'contact_number', 'pickup_time', 'status',
    ];
    protected $casts = ['pickup_time' => 'datetime'];
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}