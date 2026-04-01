<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SavingsTransactions extends Model
{
    protected $table    ='savings_transactions';
    protected $fillable =[  'customer_id',
                            'plan_id',
                            'user_id',
                            'weight',
                            'amount',
                            'payment_type',
                            'payment_reference_no',
                            'mobile_no',
                            'bank_name', 'status',
                            'started_at', 'ended_at','gst_amount','todays_rate','transaction_amount'

                            ];

    public static function SavingJoin($data)
    {
            for ($i = 0; $i < 12; $i++)
            {
                SavingsTransactions::create([
                    'plan_id' => $data["plan"],
                    'customer_id' => $data["customer_id"],
                    'user_id' => $data["user_id"],
                    'weight' => $data["weight"],
                    'amount' => $data["price"],
                    'started_at' => $data["started"],
                    'todays_rate' => $data["todays_rate"],

                ]);
            }
            return;

    }                        
}
