<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Order;
use App\Models\Book;
class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'book_id',
        'quantity',
        'unit_price',
        'return_date',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'return_date' => 'date',
        ];
    }

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function book() {
        return $this->belongsTo(Book::class);
    }

}
