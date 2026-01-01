<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'price',
        'is_available',
    ];
    // public function category()
    // {
    //     return $this->belongsTo(Category::class);
    // }
}
