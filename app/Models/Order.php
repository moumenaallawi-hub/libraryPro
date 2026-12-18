<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\OrderItem;
class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status', 
        'payment_status',
        'payment_method',
        'delivery_location', 
        'payment_info',
        'total_price',
        'payment_deadline'
    ] ;

   protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'payment_deadline' => 'datetime',
        ];
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function items() {
        return $this->hasMany(OrderItem::class);
    }
}