<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    public function zone(){
        return $this->hasOne(ShippingZone::class, 'id', 'shipping_zone_id');
    }
}
