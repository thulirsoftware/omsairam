<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class cfgGoldSilverPrice extends Model
{
     protected $table    ='cfg_gold_silver_price';
    protected $fillable =[  'fetch_date',
                            'silver_price',
                            'gold_price',
                            'weight',
                            ];
}
