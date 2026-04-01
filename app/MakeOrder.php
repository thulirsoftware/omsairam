<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MakeOrder extends Model
{
    protected $table    ='make_order';
    protected $fillable =[  'name',
                            'mobile',
                            'address',
                            'description',
                            'attachment',
                            ];

    public function getImageUrlAttribute()
    {
        return url('/').Storage::url('/attachment/').$this->attachment;

    }   
}
