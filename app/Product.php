<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $appends = ['ThumbnailUrl'];

    public function getThumbnailUrlAttribute()
    {
        return url('/').Storage::url('product/').$this->thumbnail;

    }

    public function category()
    {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }
    
    public function subcategory()
    {
        return $this->hasOne(Subcategory::class, 'id', 'subcategory_id');
    }
    
    public function type()
    {
        return $this->hasOne(Type::class, 'id', 'type_id');
    }

    public function prices()
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function one_price()
    {
        return $this->hasOne(ProductPrice::class);
    }

    public function specifications()
    {
        return $this->hasMany(ProductSpecification::class, 'product_id', 'id')->orderBy('display_order', 'asc');
    }

    public function features()
    {
        return $this->hasMany(ProductFeature::class, 'product_id', 'id')->orderBy('display_order', 'asc');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id')->orderBy('display_order', 'asc');
    }

  
}
