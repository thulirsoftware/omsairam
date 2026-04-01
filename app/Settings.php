<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Settings extends Model
{
    protected $appends = ['ImageUrl'];

    public function getImageUrlAttribute()
    {
        return url('/').Storage::url('categorymenu/').$this->category_menu;
    }
}
