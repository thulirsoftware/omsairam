<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{
    public function shipping_rate()
    {
        return $this->hasMany(ShippingRate::class, 'shipping_zone_id', 'id');
    }
}
