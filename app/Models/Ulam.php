<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ulam extends Model
{
    protected $fillable = [
        'category_id', 'name', 'description', 'price', 'servings_left', 'is_available',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}