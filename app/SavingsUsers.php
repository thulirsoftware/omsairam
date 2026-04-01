<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SavingsUsers extends Model
{
    protected $table    ='savings_users';
    protected $fillable =[  'customer_id',
                            'plan_id',
                            'user_id','acc_weight'
                            ];
    public static function SavingsUserJoin($data)
    {
        SavingsUsers::create([
            'plan_id' => $data["plan"],
            'user_id' => $data["user_id"],
            'customer_id' => $data["customer_id"],
            'acc_weight' => $data["weight"],
            ]);
        return;
    }
}
