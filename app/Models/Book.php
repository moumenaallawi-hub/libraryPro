<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;


class Book extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'category_id',
        'title',
        'author',
        'quantity',
        'price',
        'description',
        'cover_image',
      
    ];

    protected $appends = ['cover_image_url'];

    public function getCoverImageUrlAttribute()
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : null;
    }

    public function category() {
        return $this->belongsTo(Category ::class);
    
    }

    public function orderItems() {
        return $this->hasMany(OrderItem::class);

    }

    public function favoritedBy() {
        return $this->belongsToMany(User::class , 'favorites');
    }
    
    }
