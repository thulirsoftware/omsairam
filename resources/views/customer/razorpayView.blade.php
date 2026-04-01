@extends('layouts.app-front')
@section('content')
<style>
.razorpay-payment-button{
    display: inline-block;
font-weight: 400;
text-align: center;
white-space: nowrap;
vertical-align: middle;
-webkit-user-select: none;
-moz-user-select: none;
-ms-user-select: none;
user-select: none;
border: 1px solid transparent;
    border-top-color: transparent;
    border-right-color: transparent;
    border-bottom-color: transparent;
    border-left-color: transparent;
padding: .375rem .75rem;
font-size: 1rem;
line-height: 1.5;
border-radius: .25rem;
transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;
color: #fff;
background-color: #28a745;
border-color: #28a745;
}
.btn-link {
    font-weight: 400;
    color: #fff;
    text-decoration: none;
    border-radius: .25rem;

}
.btn-link:hover{
    font-weight: 400;
    color: #fff;
    text-decoration: none;
    border-radius: .25rem;

}
.btn-primary {
    color: #fff;
    border-color: #c72525;
    background-color: #c72525;
}
</style>
<br>
    <!-- End PageHeader -->
   
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
    <!-- End PageHeader -->
 <div class="container">
        <div class="row">
                <div class="col-lg-8">
                    <h5 class="title title-simple text-left">Products List</h5>
                    <table class="shop-table table">
                        <thead >
                            <tr>
                                <th class="product-name"><span>Product</span></th>
                                <th></th>
                                <th class="product-price"><span>Quantiy</span></th>
                                <th class="product-quantity"><span>Amount</span></th>
                                <th class="product-subtotal">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($carts) > 0)
                                @foreach($carts as $cart)
                                    @php
                                        $product_price = ($cart->offer_price > 0) ? $cart->offer_price : $cart->price;
                                    @endphp

                                    <tr>
                                        <td class="product-thumbnail">
                                            <a>
                                                <figure>
                                                    <img src="{{ $cart->product->ThumbnailUrl}}" width="100" height="100" alt="product">
                                                </figure>
                                            </a>
                                        </td>
                                        <td class="product-name">
                                            <a>{{ $cart->product->name }}</a>
                                        </td>
                                        <td class="product-price">
                                            <span class="amount">{{$cart->total_weight}}</span>
                                        </td>
                                       
                                        <td class="product-price">
                                            <span class="amount">₹ {{ number_format($product_price, 2) }}</span>
                                        </td>
                                        <td class="product-subtotal">
                                            <span class="amount">₹ {{ number_format($product_price * $cart->quantity, 2) }}</span>
                                        </td>
                                        <td class="product-remove">
                                            <div>
                                                <a href="{{ route('cart.remove', [ 'cart_id' => $cart->id ]) }}" class="remove" title="Remove this product"><i
                                                        class="d-icon-times"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    <br>
                    <div class="cart-actions mb-6">
                        <a href="{{ route('cart') }}" class="btn btn-link btn-primary ">Go to Cart<i class="d-icon-arrow-right"></i></a>
                    </div> <br>
                    @if($products)
                    <h3 class="title title-simple text-centre" style="text-transform: none;">You can add upto {{ $balance_weight }} grams with same shipping charges.<br> 
Select any of these products.</h3>

                    <div class="row cols-2 cols-sm-3 product-wrapper">

                        @include('customer.front.common.product') 
                    </div>
                    @endif
                    
                </div>
                <aside class="col-lg-4 sticky-sidebar-wrapper">
                    <div class="sticky-sidebar" data-sticky-options="{'bottom': 20}">
                        <div class="summary mb-4">
                             
                                <form action="{{ route('razorpay.payment.store') }}" method="POST" >

                                    @csrf

                               <input type="hidden" name="order_id" value="{{$order->id }}">
                                <h5 class="title title-simple text-left">Order Summary</h5>

                                <table class="table">
                                    <tr class="cart-subtotal">
                                        <th>Subtotal:</th>
                                        <td>₹ {{ number_format($order->net_amount, 2) }}</td>
                                    </tr>
                                </table>
                            <div class="cart-total">
                                <table  class="table">
                                    <tr class="cart-subtotal">
                                        <th>Shipping:</th>
                                         
                                             <td>₹ {{ $order->shipping_charge}}</td>
                                    </tr>
                                    <tr class="cart-subtotal">
                                        <th>GST:</th>
                                        <?php $gst_amount = (3*$order->net_amount)/100;?>
                                        <td>₹ {{ number_format($gst_amount, 2) }}</td>
                                    </tr>
                                     <tr class="cart-subtotal">
                                        <th>Transaction:</th>
                                        <?php  
                                        $trsanction = (3*$order->net_amount)/100;
                                        ?>
                                        <td>₹ {{ number_format($trsanction, 2) }}</td>
                                    </tr>
                                     
                                    <?php $net_amount = $order->net_amount +$order->shipping_charge ;
                                         $gst_amount = (3*$order->net_amount)/100;
                                          $trans_amount = (3*$order->net_amount)/100;
                                        $net_amount = round($net_amount + $gst_amount +$trans_amount);
                               ?>
                                    <tr class="order-total">
                                        <th>Total:</th>
                                        <td>₹ {{ number_format($net_amount, 2) }}</td>
                                    </tr>
                                   
                                </table>
                            </div><br>
                            <?php 
                             
                               $net_amount = round($net_amount)*100;
                         ?>
                            <script src="https://checkout.razorpay.com/v1/checkout.js"

                              data-key="rzp_live_aOxDo36WRpj3Nl"

                                            data-amount="{{ $net_amount}}"

                                            data-buttontext="Make Payment"
                                             data-button.color="#ff7529"

                                            data-name="OSR"

                                            data-description="OSR Payment"

                                            data-image="https://omsairamsilvershop.com/assetsnew/img/Vector Smart Object.png"

                                            data-prefill.name="name"

                                            data-prefill.email="email"

                                            data-theme.color="#ff7529">

                                    </script>
                         </form>
                        </div>
                       
                    </div>
                </aside>
            </div>
        </div>
    </div>
</main>

<script>
    function hitUrl(url){
        window.location = url;
    }
</script>

@endsection