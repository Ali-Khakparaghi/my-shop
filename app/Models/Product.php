<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function brand(){
        return $this->belongsTo(Brand::class);
    }
    
    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function atributes() {
        return $this->hasMany(ProductAttribute::class);
    }

    public function images() {
        return $this->hasMany(ProductImage::class);
    }

    
}
