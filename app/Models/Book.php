<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table ="books";
    protected $fillable = ['title', 'author', 'category_id', 'description', 'price', 'format', 'cover_image', 'file_path'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

