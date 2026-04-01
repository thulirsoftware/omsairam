<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    public function subcategory()
    {
        return $this->hasOne(Subcategory::class, 'id', 'subcategory_id');
    }
}
