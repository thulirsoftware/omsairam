<?php

namespace App\Http\Controllers;

use Brian2694\Toastr\Facades\Toastr;
use App\Cart;
use App\Order;
use App\Address;
use App\User;
use App\ShippingZone;
use App\ShippingRate;
use App\PromoCode;
use App\ProductPrice;
use App\Product;
use App\Wishlist;
use Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use DB;

class CartController extends Controller
{
    public function cart(){

        $query = Cart::with('product');
        
        if(Auth::user()){
            $user_id = Auth::user()->id;
            $query->where('user_id', $user_id);
        }else{
            $session_id = Session::getId();
            $query->where('session_id', $session_id);
        }
        $carts = $query->get();
        return view('customer.front.cart')->with([
            'carts' => $carts
        ]); 
    }

    public function addCart(Request $request)
    {  
        $product_id = $request->product_id;
        $weight = $request->weight ? $request->weight : 0;
        $offer_price = $request->offer_price ? $request->offer_price : 0;
        $price = ($offer_price > 0) ? $offer_price : $request->price; 
        $quantity = $request->quantity;
        $amount = $price * $quantity;
        $product_price_id = $request->product_price_id;
        $gst_percent = $request->gst;
        $gst_amount = ($gst_percent * $amount) / 100;

        $query = Cart::where('product_id', $product_id);

        if(Auth::user()){
            $user_id = Auth::user()->id;
            $session_id = null;
            $query->where('user_id', $user_id);
        }else{
            $user_id = null;
            $session_id = Session::getId();
            $query->where('session_id', $session_id);
        }

        $cart = $query->first();

        if($cart){

            // Update Cart
            if($quantity > 0){
                $cart = Cart::find($cart->id);
                $cart->session_id = $session_id;
                $cart->user_id = $user_id;
                $cart->product_id = $product_id;
                $cart->product_price_id = $product_price_id;
                $cart->price = $price;
                $cart->offer_price = $offer_price;
                $cart->weight = $weight;
                $cart->quantity = $quantity;
                $cart->amount = $amount;
                $cart->total_weight = $weight * $quantity;
                $cart->gst_percent = $gst_percent;
                $cart->gst_amount = $gst_amount;
                $cart->save();
            }

            if($quantity == 0){
                Cart::where('id', $cart->id)->delete();
            }

            $message = "Updated in cart successfully";
        }else{
            
            // Add Cart
            $cart = new Cart;
            $cart->session_id = $session_id;
            $cart->user_id = $user_id;
            $cart->product_id = $product_id;
            $cart->product_price_id = $product_price_id;
            $cart->price = $price;
            $cart->offer_price = $offer_price;
            $cart->weight = $weight;
            $cart->quantity = $quantity;
            $cart->amount = $price * $quantity;
            $cart->total_weight = $weight * $quantity;
            $cart->gst_percent = $gst_percent;
            $cart->gst_amount = $gst_amount;
            $cart->save();

            $message = "Added in cart successfully";
        }

       return redirect(route('cart'))->with([
            'success' => $message
        ]);
    }

    public function removeCart($cart_id){
        Cart::where('id', $cart_id)->delete();

        return redirect(route('cart'))->with([
            'success' => 'Product Removed in cart successfully'
        ]);
    }

    public function plusOne($cart_id)
    {
        $cart = Cart::where('id', $cart_id)->first();

        $quantity = $cart->quantity + 1;
        $weight = $cart->weight;
        $price = $cart->price;

        $total_weight = $weight * $quantity;
        $amount = $quantity * $price;

        $gst_amount = ($cart->gst_percent * $amount) / 100;

        Cart::where('id', $cart_id)->update([
            'quantity' => $quantity,
            'total_weight' => $total_weight,
            'amount' => $amount,
            'gst_amount' => $gst_amount
        ]);
        return Redirect::back()->with([
            'success' => 'Cart updated successfully'
        ]);
    }

    public function minusOne($cart_id)
    {
        $cart = Cart::where('id', $cart_id)->first();

        $quantity = $cart->quantity - 1;
        $weight = $cart->weight;
        $price = $cart->price;
        
        $total_weight = $weight * $quantity;
        $amount = $quantity * $price;
        
        $gst_amount = ($cart->gst_percent * $amount) / 100;

        Cart::where('id', $cart_id)->update([
            'quantity' => $quantity,
            'total_weight' => $total_weight,
            'amount' => $amount,
            'gst_amount' => $gst_amount
        ]);
        return Redirect::back()->with([
            'success' => 'Cart updated successfully'
        ]);
    }

    public function proceedCart()
    {
        // dd('proceedCart');
        Session::put('checkout', true);
        return redirect(route('cart.order.place'));
    }

    public function placeOrder()
    {
        $user_id = Auth::user()->id;
        $country = Auth::user();
        $carts = Cart::where('user_id', $user_id)->get();
        $order = Order::where('user_id', $user_id)->where('status', 'Created')->first();

        $sub_total = $carts->sum('amount');
        $net_amount = $sub_total;
        
        if($order){
            Order::where('id', $order->id)->update([
                'items' => count($carts),
                'sub_total' => $carts->sum('amount'),
                'net_amount' => $net_amount,
                'tax' => $carts->sum('gst_amount')
                ]);
        }else{
            $ord = new Order();
            $ord->user_id = $user_id;
            $ord->items = count($carts);
            $ord->sub_total = $sub_total;
            $ord->net_amount = $net_amount;
            $ord->tax = $carts->sum('gst_amount');
            $ord->save();     
        }
        Session::put('checkout', false);
        return redirect(route('customer.address.select'));
    }
    
    public function selectAddress()
    {
        $addresses = Address::where('user_id', Auth::user()->id)
            ->orderBy('id', 'desc')
            ->where('status', 'Active')
            ->get();

        $zones = ShippingZone::where('status', 'Active')
            ->get();
        return view('customer.back.address.select-address')->with([
            'addresses' => $addresses,
            'zones' => $zones
        ]);
    }

    public function addAddress(Request $request)
    {
        // dd('addAddress');
        $add = new Address();
        $add->user_id = Auth::user()->id;
        $add->address = $request->address;
        $add->city = $request->city;
        $add->postcode = $request->postcode;
        $add->country = $request->country;
        $add->save();
        
        return Redirect::back()->with([
            'success' => 'Address Added successfully'
        ]);

    }

    public function updateAdressAndFare($id)
    {
        $user_id = Auth::user()->id;
        $country = Auth::user();
        $carts = Cart::where('user_id', $user_id)->pluck('product_price_id');
        $weight = ProductPrice::whereIn('id',$carts)->pluck('weight');
        $total_weight = $weight[0];
        for ($i=1;$i<count($weight);$i++) {
            $total_weight = $total_weight * $weight[$i];
        }
         $quantity = Cart::where('user_id', $user_id)->sum('quantity');
       
        $total_weight =  $total_weight * $quantity;
        $address = Address::where('id', $id)->first();
        $shipping_zone = ShippingZone::where('type',$address->country)->value('id');
        if($shipping_zone==2)
        {
            if($total_weight<=2000)
            {
                $shipping_rate_id = 3;
            }
            elseif($total_weight>2000 && $total_weight<=4000)
            {
                $shipping_rate_id = 4;
            }
            else
            {
                $shipping_rate_id = 5;
            }
        }
        else
        {
            $total_carts = Cart::where('user_id', $user_id)->get();
            $sub_total = $total_carts->sum('amount');
            if($sub_total<=7000 && in_array(null, $weight->toArray(), true)==true)
            {
                $shipping_rate_id = 1;
            }
            elseif($sub_total<=7000 && in_array(null, $weight->toArray(), true)==false)
            {
                $shipping_rate_id = 1;
            }
            elseif($sub_total>7000 && in_array(null, $weight->toArray(), true)==false)
            {
                $shipping_rate_id = 6;
            }

            else
            {
                $shipping_rate_id = 6;
            }
            
        }
        
        
       

        // Shipping Address Calculations
        
        Order::where('user_id', Auth::user()->id)->where('status', 'Created')->update([
            'address_id' => $id,
            'shipping_rate_id' => $shipping_rate_id
        ]);

        $order = Order::where('user_id', Auth::user()->id)->where('status', 'Created')->first();

        return redirect(route('customer.cart.summary', [ 'id' => $order->id ]));
    }

    public function summary(Request $request, $id)
    {
        $query = Cart::with('product', 'product');

        
        if(Auth::user()){
            $user_id = Auth::user()->id;
            $query->where('user_id', $user_id);
        }else{
            $session_id = Session::getId();
            $query->where('session_id', $session_id);
        }
        $carts = $query->get();

        $order_weight = $query->pluck('total_weight')->toArray();

        // Shipping Charge
        $order = Order::where('id', $id)->first();
        $shipping_charge = ShippingRate::where('id', $order->shipping_rate_id)->value('fixed_rate');
        $tax = $query->sum('gst_amount');

        $net_amount = $order->sub_total;        
        
        // Prmomcode
        $discount_amount = 0;
        $promo_code_id = null;   
        $discount_percent = 0;
        $data = [];
        if($request->promo_code){            
            $data = $this->applyPromocode($request->promo_code, $net_amount);
            $data['promo_code'] = $request->promo_code;
            $discount_amount = $data['discount_amount'];
            $promo_code_id = $data['promo_code_id']; 
            $discount_percent = $data['discount_percent'];
            $net_amount = $net_amount - $discount_amount;
            if($query->sum('gst_amount')>0)
            {
                $tax = ($net_amount * 3) / 100;
            }
            else
            {
                $tax = 0;
            }
            if($net_amount<=7000 && $order->shipping_charge!=0)
            {
                $shipping_charge = $order->shipping_charge;
            }
            else
            {
                $shipping_charge = $order->shipping_charge;
            }
            

             Order::where('id', $id)->update([
            'tax' => $tax,
            'shipping_charge' => $shipping_charge,
            'net_amount' => $net_amount,
            'promo_code_id' => $promo_code_id,
            'discount_percent' => $discount_percent,
            'discount_amount' => $discount_amount
        ]);
            
        }
        // Prmomcode

        Order::where('id', $id)->update([
            'shipping_charge' => $shipping_charge,
            'net_amount' => $net_amount,
            'promo_code_id' => $promo_code_id,
            'discount_percent' => $discount_percent,
            'discount_amount' => $discount_amount
        ]);
        // Shipping Charge
        
        $order = Order::where('id', $id)->first();

        // Get product weight show product for weight - Added by Mahesh

        $total_weight = 0;
        $products = null;
        $balance_weight = 0;
       

        $user_id = Auth::user() ? Auth::user()->id : 0;
        $wishlists = WishList::where('user_id', $user_id)->pluck('product_id')->toArray();


        //  End Get product weight show product for weight 

            
        if(Auth::user()->mobile == '' || Auth::user()->mobile == null){
            return view('customer.back.mobile')->with([
                'id' => $id
            ]);
        }else{           
            return view('customer.back.summary')->with([
                'carts' => $carts,
                'order' => $order,
                'data' => $data,
                'products' => $products,
                'wishlists' => $wishlists,
                'balance_weight' => $balance_weight
            ]);
        }
    }
     public function razorpaySummary(Request $request, $id)
    {
        $query = Cart::with('product', 'product');

        
        if(Auth::user()){
            $user_id = Auth::user()->id;
            $query->where('user_id', $user_id);
        }else{
            $session_id = Session::getId();
            $query->where('session_id', $session_id);
        }
        $carts = $query->get();

        $order_weight = $query->pluck('total_weight')->toArray();

        // Shipping Charge
        $order = Order::where('id', $id)->first();
        $shipping_charge = ShippingRate::where('id', $order->shipping_rate_id)->value('fixed_rate');
        $tax = $query->sum('gst_amount');

        $net_amount = $order->sub_total + $shipping_charge + $tax;        
        
        // Prmomcode
        $discount_amount = 0;
        $promo_code_id = null;   
        $discount_percent = 0;
        $data = [];
    
      
        // Shipping Charge
        
        $order = Order::where('id', $id)->first();

        // Get product weight show product for weight - Added by Mahesh

        $total_weight = 0;
        $products = null;
        $balance_weight = 0;
        foreach ($order_weight as $weight) {
            $total_weight += $weight;
        }
        //dd($total_weight);
        if($total_weight<=1000){

        }else{
            $balance_weight = 500 - ($total_weight % 500);
            
            if($balance_weight != 0){
                $product_ids = ProductPrice::where('weight','<=', $balance_weight)->where('status', 'Active')->orderBy('weight', 'desc')->take(8)->pluck('product_id');
                
                $products = Product::whereIn('id', $product_ids)->where('status', 'Active')->get();
                
                if($products->count() == 0){
                    $products = null;
                }
                
            } 
        }

        $user_id = Auth::user() ? Auth::user()->id : 0;
        $wishlists = WishList::where('user_id', $user_id)->pluck('product_id')->toArray();


        //  End Get product weight show product for weight 

            
        if(Auth::user()->mobile == '' || Auth::user()->mobile == null){
            return view('customer.back.mobile')->with([
                'id' => $id
            ]);
        }else{           
            return view('customer.razorpayView')->with([
                'carts' => $carts,
                'order' => $order,
                'data' => $data,
                'products' => $products,
                'wishlists' => $wishlists,
                'balance_weight' => $balance_weight
            ]);
        }
    }

    public function applyPromocode($promo_code, $net_amount)
    {
        $discount = [];

        $today =  date('Y-m-d', strtotime(date('Y-m-d')));

        $promo = PromoCode::where('code', $promo_code)->first();
        
        // Is Valid       
        if($promo == null or $promo->status != 'Active'){
            $data['status'] = "Error";
            $data['message'] = "Invalid Promocode";
            $data['discount_amount'] = 0;
            $data['discount_percent'] = 0;
            $data['promo_code_id'] = null;
            return $data;
        }

        $start_date = date('Y-m-d', strtotime(date($promo->start_date)));
        $end_date = date('Y-m-d', strtotime(date($promo->end_date)));
        
        // Is Expired
        if( $start_date <= $today and $end_date <= $today){
            $data['status'] = "Error";
            $data['message'] = "Promocode Expired";
            $data['discount_amount'] = 0;
            $data['discount_percent'] = 0;
            $data['promo_code_id'] = null;
            return $data;
        }

        $discount_percent = $promo->discount_percent;
        $minimum_booking = $promo->minimum_booking;
        $maximum_discount = $promo->maximum_discount;
        $budget = $promo->budget;
        $spent = $promo->spent;

    
        
        // Discount Calculation
        $discount_amount = ($net_amount * $discount_percent) / 100;
        
        // Offer Success
        $data['status'] = "Success";
        $data['message'] = 'Promo Code Applied';
        $data['discount_amount'] = $discount_amount;
        $data['discount_percent'] = $discount_percent;
        $data['promo_code_id'] = null;
        return $data;
    }

    public function addMobile(Request $request)
    {
        User::where('id', Auth::user()->id)->update([
            'mobile' => $request->mobile
        ]);

        return redirect(route('customer.cart.summary', [ 'id' => $request->id ]));
    }

}
