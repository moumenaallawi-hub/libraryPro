<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\OrderItem;
use App\Models\User;


class Book extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'author',
        'quantity',
        'price',
        'description',
        'cover_image'
    ];

    public function category() {
        return $this->belongsTo(Category ::class);
    
    }

    public function orderItems() {
        return $this->hasMany(OrderItem::class);

    }

    public function favoritedBy() {
        return $this->hasMany(User::class , 'favorites');
    }
    
    }
