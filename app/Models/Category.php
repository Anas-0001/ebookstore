<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = "categories";
    protected $fillable = ['name', 'description', 'image', 'is_active'];

    // ek category mein kai books hongi
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}