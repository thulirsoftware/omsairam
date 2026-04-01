<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\SavingsUsers;
use App\SavingsTransactions;
use App\SavingsCfg;
use App\cfgGoldSilverPrice;
use Carbon\Carbon;
use Razorpay\Api\Api;
use Session;

class SavingsController extends Controller
{
    public function savingsList()
    {

        $transaction = SavingsTransactions::where('user_id',auth()->user()->id)->where('status','Pending')->pluck('plan_id');

        $savings = SavingsCfg::whereNotIn('id',$transaction)->where('status','Active')->get();
        $trsanctions = SavingsTransactions::where('user_id',auth()->user()->id)->where('status','Pending')->count();
        $cfgPrices = cfgGoldSilverPrice::orderby('id','desc')->first();
       
        return view('customer.back.saving.join',compact('savings','cfgPrices'));
       
        
    }

    public function viewJoinedsavings()
    {
       
        $savingsUsers = SavingsUsers::where('user_id',auth()->user()->id)->get();
        $savingsUsers1 = SavingsUsers::where('user_id',auth()->user()->id)->get();
        $savings = SavingsCfg::where('status','Active')->get();
        return view('customer.back.saving.list',compact('savingsUsers','savingsUsers1'));
        
    }

    public function savingsJoin(Request $request)
    {
         $savingsusers = SavingsUsers::where('plan_id',1)->count();

        $dt = Carbon::now();
        $today =  $dt->toDateString();
        $price = cfgGoldSilverPrice::orderby('id','desc')->first();
        $request->request->add(['started' => $today]);
        $request->request->add(['user_id' => auth()->user()->id]);

        if($request->plan==1)
        {
            $dt = Carbon::now();
            $today =  $dt->toDateString();
            $Id= $savingsusers+1;
            $customerId = 'OSRG'.$Id;
            $weight = $request->planGweight / $price->gold_price;  
            $total_weight =number_format((float)$weight, 4, '.', '');     
            $request->request->add(['weight' => $total_weight]);
            $request->request->add(['price' => $request->planGweight]);
            $request->request->add(['customer_id' => $customerId]);
            $request->request->add(['todays_rate' => $price->gold_price]);
            SavingsUsers::SavingsUserJoin($request->all());
            SavingsTransactions::SavingJoin($request->all());
            

        }
        if($request->plan==2)
        {
            
            $silverusers = SavingsUsers::count();
            $Id= $savingsusers+1;
            $customerId = 'OSRS'.$Id;
            $weight = $request->planSweight / $price->silver_price;    
 
            $total_weight =number_format((float)$weight, 4, '.', '');         
            $request->request->add(['weight' => $total_weight]);
            $request->request->add(['price' => $request->planSweight]);
            $request->request->add(['customer_id' => $customerId]);
            $request->request->add(['todays_rate' => $price->silver_price]);
            SavingsUsers::SavingsUserJoin($request->all());
            SavingsTransactions::SavingJoin($request->all());
        }
        if($request->plan==3)
        {
            $goldsilverusers = SavingsUsers::count();
             $Id= $savingsusers+1;
            $customerId = 'OSRGS'.$Id;


            $request->request->add(['weight' => 0]);
            $request->request->add(['price' => $request->amount]);
            $request->request->add(['customer_id' => $customerId]);
             $request->request->add(['todays_rate' => null]);
            SavingsUsers::SavingsUserJoin($request->all());
            SavingsTransactions::SavingJoin($request->all());
        }
        $trsanctions = SavingsTransactions::where('user_id',auth()->user()->id)->where('plan_id',$request->plan)->first();

        Session::put('transaction',$trsanctions);
        return redirect('customer/savings/checkout');

    }

    public function Savingscheckout(Request $request)
    {
        $trsanctions =  Session::get('transaction');
         $price = cfgGoldSilverPrice::orderby('id','desc')->first();

         if($trsanctions->plan_id==1)
        {
            $weight =  $trsanctions->amount/$price->gold_price;  
            $total_weight =number_format((float)$weight, 4, '.', '');     
            $request->request->add(['weight' => $total_weight]);  
             $request->request->add(['todays_rate' => $price->gold_price]);
            $trsanctions->update($request->all());          

        }
        if($request->plan==2)
        {
            $weight =  $trsanctions->amount/$price->silver_price; 
            $total_weight =number_format((float)$weight, 4, '.', '');        
             $request->request->add(['todays_rate' => $price->silver_price]);
            $request->request->add(['weight' => $total_weight]);
        }
        
        return view('customer.back.saving.checkout',compact('trsanctions','price'));
    }
    public function getJoinedsavings(Request $request,$id)
    {
        $trsanctions = SavingsTransactions::where('user_id',auth()->user()->id)->where('id',$id)->first();
          $price = cfgGoldSilverPrice::orderby('id','desc')->first();
          if($trsanctions->plan_id==1)
        {
            $weight =  $trsanctions->amount/$price->gold_price;  
            $total_weight =number_format((float)$weight, 4, '.', '');     
            $request->request->add(['weight' => $total_weight]);  
            $request->request->add(['todays_rate' => $price->gold_price]);
            $trsanctions->update($request->all());          

        }
        if($trsanctions->plan_id==2)
        {
            $weight =  $trsanctions->amount/$price->silver_price; 
            $total_weight =number_format((float)$weight, 4, '.', '');    
           $request->request->add(['todays_rate' => $price->silver_price]);
            $request->request->add(['weight' => $total_weight]);
            $trsanctions->update($request->all());  
        }
      
        Session::put('transaction',$trsanctions);
         $trsanctions1 = Session::get('transaction');
        return view('customer.back.saving.checkoutPayment',compact('trsanctions','price'));
    }

    

    public function SavingsPayOnline(Request $request)
    {

        $trsanctions = SavingsTransactions::where('user_id',auth()->user()->id)->where('id',$request->transactionId)->where('status','Pending')->first();

        if($request->payment=="gpay")
            {
                $payment_reference_no = $request->reference_no;
                $mobile_no = $request->mobile_no;
            }
            else if($request->payment=="whatsapp")
            {
                $payment_type = $request->payment_mode;
                $payment_reference_no = $request->reference_no_whatsapp;
                $mobile_no = $request->mobile_no_whatsapp;
            }
            else if($request->payment=="Bank")
            {
                $payment_reference_no = $request->reference_no_bank;
                $mobile_no = $request->mobile_no_bank;
            }
            $trsanctions1 = Session::get('transaction');
            if($trsanctions1==null)
            {
                $trsanctions1 = SavingsTransactions::where('user_id',auth()->user()->id)->where('payment_type','=',null)->where('status','Pending')->first();
            }
            $endedAt = date('y-m-d');
            $trsanctions1->update([
                    'payment_type' => $request->payment,
                    'payment_reference_no' => $payment_reference_no,
                    'mobile_no' => $mobile_no,
                    'bank_name' => $request->bank_name,
                    'amount' => $trsanctions1->amount,
                    'ended_at' => $endedAt,
                    'status' =>"Paid",
                    
                ]);
                
            $this->sendChitInvoice(auth()->user()->id,$request->transactionId,$request->planId);

             return redirect(route('savings.pay'))->with([
            'success' => 'Thankyou,Saving Plan Added  Successfully'
        ]);
    }

    public function savingsRazorpay()
    {
        $trsanctions1 = Session::get('transaction');
        $trsanctions = $trsanctions1;
        
         $transaction_amount = (3 * $trsanctions->amount) / 100;
          $trsanctions->update([
                    'transaction_amount' => $transaction_amount,
 
                ]);
        return view('customer.back.saving.razorpay',compact('trsanctions'));
    }

    public function SavingsRazorPaycheckout(Request $request)
    {
        
       $trsanctions = Session::get('transaction');
        $gst_amount = (3 * $trsanctions->amount) / 100;
        $net_amount = round($trsanctions->amount)*100;

        $api = new Api('rzp_live_aOxDo36WRpj3Nl', 'qZWGaLys4gaBPhkFCIj2krB8');
        $input = $request->all();

        $payment = $api->payment->fetch($input['razorpay_payment_id']);
  

        if(count($input)  && !empty($input['razorpay_payment_id'])) {

            try {

                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>$net_amount)); 

  

            } catch (Exception $e) {

                return  $e->getMessage();

                Session::put('error',$e->getMessage());

                return redirect()->back();

            }

        }
            $trsanctions1 = Session::get('transaction');
            if($trsanctions1==null)
            {
                $trsanctions1 = SavingsTransactions::where('user_id',auth()->user()->id)->where('payment_type','=',null)->where('status','Pending')->first();
            }
            $endedAt = date('yyyy-mm-dd');
        $trsanctions1->update([
                    'payment_type' => "Razorpay",
                    'status' =>"Paid",
                    'ended_at' => $endedAt

                ]);
            $this->sendChitInvoice(auth()->user()->id,$request->transactionId,$request->planId);

        return redirect(route('savings.pay'))->with([
            'success' => 'Thankyou,Saving Plan Added  Successfully']);
      
    }

}
