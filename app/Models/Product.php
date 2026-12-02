<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'category_id'];

    // RELASI: Satu produk memiliki satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
