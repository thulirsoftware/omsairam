<?php

namespace App\Http\Controllers;

use App\User;
use App\Product;
use App\Category;
use App\Subcategory;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Order;
use Illuminate\Support\Facades\Mail;
use App\Rules\ReCaptchaRule;
use App\SavingsUsers;
use App\SavingsCfg;
use App\MakeOrder;
use Session;
use App\SavingsTransactions;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function upload_image($file_name, $folder_name, $image)
    {
        // File name overwrite here
        $name = $image->getClientOriginalName();
       //  $name = str_replace(' ', '-', $name);
        $extension = $image->getClientOriginalExtension(); 
        $file_name = str_replace('.'.$extension, '', $name);
        // File name overwrite here

       $name = $file_name.'-'.rand().'-'.date('m_d_Y_h_i_a.').$image->getClientOriginalExtension();
       $path = '/'.$folder_name.'/';
       \Storage::disk('public')->put($path.$name, file_get_contents($image), 'public');
       return $name;
    }

    public function sendInvoice($order_id)
    {
        $order = Order::where('id', $order_id)
        ->with('order_details.product')
        ->orderBy('id', 'desc')->first();

        $user = User::where('id', $order->user_id)->first();
        $name = $user->name;
        $email = $user->email;

        Mail::send('email/invoice', compact('order'), function($q) use ($email, $name) {
            $q->to($email, ucfirst($name))
                ->subject('Order Summary | Om Sairam Silver Shop Jewellers');
            $q->from('omsairamsilvershop33@gmail.com','Om Sairam Silver Shop Jewellers');
        });

        Mail::send('email/invoice', compact('order'), function($q) use ($email, $name) {
            $q->to('omsairamsilvershop33@gmail.com', ucfirst($name))
                ->cc('thulirsoft@gmail.com')
                ->subject('New Order Received');
            $q->from('omsairamsilvershop33@gmail.com','Om Sairam Silver Shop Jewellers');
        });
            
        return;
    }
    
    public function sendChitInvoice($user_id,$transactionId,$plan_id)
    {
       
        $transaction = SavingsUsers::where('user_id',$user_id)->first();
        $plan = SavingsCfg::where('id',$plan_id)->first();

        $trsanctions1 = SavingsTransactions::where('user_id',$user_id)->where('id',$transactionId)->first();
        
        $user = User::where('id',$user_id)->first();
        
        $name = $user->name;
        $email = $user->email;
        
        Mail::send('email/email_otp', compact('plan', 'trsanctions1', 'user'), function ($q) use ($email, $name) {
            $q->to($email, ucfirst($name)) 
                ->subject('Chit Scheme | Om Sairam Silver Shop Jewellers');
            $q->from('omsairamsilvershop33@gmail.com', 'Om Sairam Silver Shop Jewellers');
        });

        Mail::send('email/email_otp', compact('plan', 'trsanctions1', 'user'), function ($q) use ($email, $name) {
            $q->to('omsairamsilvershop33@gmail.com', ucfirst($name))
                ->cc('thulirsoft@gmail.com')
                ->subject('Chit Scheme | Om Sairam Silver Shop Jewellers');
            $q->from('omsairamsilvershop33@gmail.com', 'Om Sairam Silver Shop Jewellers');
        });

            
        return;
    }

    public function sendMakeOrder()
    {
        $Order = MakeOrder::orderby('id','desc')->first();
        
        Mail::send('email/makeOrder', compact('Order'), function($q) {
            $q->to('omsairamsilvershop33@gmail.com', 'Om Sairam Silver Shop Jewellers')
                ->cc('thulirsoft@gmail.com')
                ->subject('Make Order');
            $q->from('omsairamsilvershop33@gmail.com', 'Om Sairam Silver Shop Jewellers');
        });
            
        return;
    }
    
    public function getUniqueSlug($name, $type)
    {
        do {
            $rules = [
                '@' => '-',
                '#' => '-',
                '$' => '-',
                '%' => '-',
                '&' => '-',
                '*' => '-',
                ')' => '-',
                '(' => '-',
                '_' => '-',
                '- ' => '-',
                ' -' => '-',
                '   ' => '-',
                '  ' => '-',
                ' ' => '-',
                '----' => '-',
                '---' => '-',
                '--' => '-',
                '-' => '-',
                '/' => '-',
            ];
            
            foreach($rules as $i => $rule){
                $name = str_replace($i, $rule,$name);
            }

            $count = 0;
            $random_number = '-'.rand(100,9999);
            $unique_slug = $name.$random_number;
            
            switch ($type) {
                case 'product':
                    $count = Product::where('slug', $unique_slug)->count();
                    break;
                case 'category':
                    $count = Category::where('slug', $unique_slug)->count();
                    break;
                case 'subcategory':
                    $count = Subcategory::where('slug', $unique_slug)->count();
                    break;
            }
        } while ($count > 0);
        return $unique_slug;
    }

}
