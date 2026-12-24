<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Book;
class Category extends Model
{
    protected $fillable = [
        'name',
        'name_ar',
        'name_en',
    ];

    public function books() {
        return $this->hasMany(Book::class);
    }
      
}
