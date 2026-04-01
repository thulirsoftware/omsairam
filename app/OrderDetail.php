<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    public function product()
    {
        return $this->hasOne(Product::class, 'id', 'product_id');
    }

    public function productPrices()
    {
        return $this->hasOne(ProductPrice::class, 'id', 'product_price_id');
    }
}
