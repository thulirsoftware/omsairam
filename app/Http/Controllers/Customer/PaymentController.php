<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Cart;
use App\Product;
use App\ProductPrice;
use App\Order;
use App\OrderDetail;
use Razorpay\Api\Api;
use Exception;
class PaymentController extends Controller
{
    public function store($order_id)
    {        
        $order = Order::where('id', $order_id)->first();

        $query = Cart::where('user_id', $order->user_id);
        $carts = $query->get();
        $tax = $query->sum('gst_amount');

        return view('customer.razorpayView',compact('tax'));

    }
    public function Razorpaypayment(Request $request)
    {
        $order = Order::where('id', $request->order_id)->first();

        $query = Cart::where('user_id', $order->user_id);
        $carts = $query->get();
        
        $order_amount = $order->net_amount + $order->shipping_charge;
        
        if($carts->sum('gst_amount')>0)
        {
            $gst_amount = (3*$order->net_amount)/100;
            $trans_amount = (3*$order->net_amount)/100;
            $net_amount = round($order_amount + $gst_amount + $trans_amount)*100;
        }
        else
        {
            $gst_amount = 0;
            $trans_amount = (3*$order->net_amount)/100;
            $net_amount = round($order_amount + $trans_amount)*100;
        }
       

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

       

        $check = substr($order->address->postcode, 0, 1);
        
        // Update Order Details
        foreach($carts as $cart)
        {

            // gst calculations
            $gst_percent = $cart->gst_percent;
            $cgst_percent = $gst_percent / 2;
            $cgst_amount = $gst_amount / 2;
            $sgst_percent = $gst_percent / 2;
            $sgst_amount = $gst_amount / 2;
            $igst_percent = $gst_percent;
            $igst_amount = $gst_amount;
            // gst calculations

            if($check == 6){
                $igst_percent = 0;
                $igst_amount = 0;
            }else{
                $cgst_percent = 0;
                $cgst_amount = 0;
                $sgst_percent = 0;
                $sgst_amount = 0;
            }

            $detail = new OrderDetail();
            $detail->order_id = $request->order_id;
            $detail->user_id = $cart->user_id;
            $detail->product_id = $cart->product_id;
            $detail->price = $cart->price;
            $detail->product_price_id = $cart->product_price_id;
            $detail->offer_price = $cart->offer_price;
            $detail->weight = $cart->weight;
            $detail->quantity = $cart->quantity;
            $detail->amount = $cart->amount;
            $detail->total_weight = $cart->total_weight;
            $detail->gst_percent = $gst_percent;
            $detail->gst_amount = $gst_amount;
            $detail->cgst_percent = $cgst_percent;
            $detail->cgst_amount = $cgst_amount;
            $detail->sgst_percent = $sgst_percent;
            $detail->sgst_amount = $sgst_amount;
            $detail->igst_percent = $igst_percent;
            $detail->igst_amount = $igst_amount;
            $detail->payment_type = "Razorpay";
            $detail->save();

            // Inventory Update Here
            $data = ProductPrice::where('product_id', $cart->product_id);
            // Inventory Update Here

            Cart::where('id', $cart->id)->delete();
        }

        // Order Status Update
        Order::where('id', $request->order_id)->update([
            'status' => 'Paid',
            'delivery_status' => 'Order Received',
            'tax'=>$gst_amount,
            'net_amount'=>round($order_amount + $gst_amount + $trans_amount)
        ]);

       if($request->order_id){
            $this->sendInvoice($request->order_id);
        }

        return redirect(route('customer.orders'))->with([
            'success' => 'Thankyou, Your Order Placed Successfully'
        ]);
    }

    public function Onlinepayment(Request $request)
    {
        $order = Order::where('id', $request->order_id)->first();

        $query = Cart::where('user_id', $order->user_id);
        $carts = $query->get();
        
        $order_amount = $order->net_amount+$order->shipping_charge;
        
        if($carts->sum('gst_amount')>0)
        {
            $gst_amount = (3*$order->net_amount)/100;
            $net_amount = round($order_amount + $gst_amount);
        }
        else
        {
             $gst_amount = 0;
            $net_amount = round($order_amount);
        }
        // Update Order Details
        foreach($carts as $cart)
        {

            // gst calculations
            $gst_percent = $cart->gst_percent;
            $cgst_percent = $gst_percent / 2;
            $cgst_amount = $gst_amount / 2;
            $sgst_percent = $gst_percent / 2;
            $sgst_amount = $gst_amount / 2;
            $igst_percent = $gst_percent;
            $igst_amount = $gst_amount;
            // gst calculations
        $check = substr($order->address->postcode, 0, 1);

            if($check == 6){
                $igst_percent = 0;
                $igst_amount = 0;
            }else{
                $cgst_percent = 0;
                $cgst_amount = 0;
                $sgst_percent = 0;
                $sgst_amount = 0;
            }

            $detail = new OrderDetail();
            $detail->order_id = $request->order_id;
            $detail->user_id = $cart->user_id;
            $detail->product_id = $cart->product_id;
            $detail->price = $order->net_amount;
            $detail->product_price_id = $cart->product_price_id;
            $detail->offer_price = $cart->offer_price;
            $detail->weight = $cart->weight;
            $detail->quantity = $cart->quantity;
            $detail->amount = $cart->amount;
            $detail->total_weight = $cart->total_weight;
            $detail->gst_percent = $gst_percent;
            $detail->gst_amount = $gst_amount;
            $detail->cgst_percent = $cgst_percent;
            $detail->cgst_amount = $cgst_amount;
            $detail->sgst_percent = $sgst_percent;
            $detail->sgst_amount = $sgst_amount;
            $detail->igst_percent = $igst_percent;
            $detail->igst_amount = $igst_amount;
            if($request->payment=="gpay")
            {
                $detail->payment_type = $request->payment_mode_gpay;
                $detail->payment_reference_no = $request->reference_no;
                $detail->mobile_no = $request->mobile_no;
            }
            else if($request->payment=="whatsapp")
            {
                $detail->payment_type = $request->payment_mode;
                $detail->payment_reference_no = $request->reference_no_whatsapp;
                $detail->mobile_no = $request->mobile_no_whatsapp;
            }
            else if($request->payment=="Bank")
            {
                $detail->payment_type = "Bank";
                $detail->payment_reference_no = $request->reference_no_bank;
                $detail->mobile_no = $request->mobile_no_bank;
                 $detail->bank_name = $request->bank_name;
            }
            else
            {
                $detail->payment_type = "cashOnPickup";
               
            }
            
            $detail->save();

            // Inventory Update Here
            $data = ProductPrice::where('product_id', $cart->product_id);
            // Inventory Update Here

            Cart::where('id', $cart->id)->delete();
        }

        // Order Status Update
        Order::where('id', $request->order_id)->update([
            'status' => 'Pending',
            'delivery_status' => 'Order Received',
            'net_amount'=>$net_amount,
        ]);

        if($request->order_id){
            $this->sendInvoice($request->order_id);
        }
     
        return redirect(route('customer.orders'))->with([
            'success' => 'Thankyou, Your Order Placed Successfully'
        ]);
    }
}
