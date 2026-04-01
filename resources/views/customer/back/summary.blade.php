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
.card {
    border: none;
    background-color: #e9ecef;
    border-radius: 4px
    width: 60%;
}
table {
    border-collapse: separate;
    border-spacing: 0 1em;
}

th {
  text-align: left;
}
.close
{
    background-color: #fff;
    border: none;
    font-size: 35px;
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
                                <h5 class="title title-simple text-left">Promo Code</h5>
                                <form action="" method="post">
                                    <table>
                                        <tr class="cart-subtotal">
                                            <th>
                                                <input type="text" name="promo_code" value="{{ @$data['promo_code'] }}" class="form-control" required>
                                        
                                            </th>
                                            <td>
                                                <input type="submit" value="Apply" class="btn btn-primary">
                                            </td>
                                        </tr>
                                        <tr>
                                  <td colspan="2">
                                                @if($data)
                                                    @if($data['status'] == 'Success')
                                                        <p style="color: green;">{{ $data['message'] }}</p>
                                                    @else
                                                        <p style="color: red;">{{ $data['message'] }}</p>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </form><br><br>
                                <form action="" method="POST"  id="payment_form">

                                    @csrf

                               <input type="hidden" name="order_id" value="{{$order->id }}">
                                <h5 class="title title-simple text-left">Order Summary</h5>

                                <table class="table">
                                    <tr class="cart-subtotal">
                                        <th>Subtotal:</th>
                                        
                                        <td>₹ {{ number_format($carts->sum('amount'), 2) }}</td>
                                    </tr>
                                </table>
                            <div class="cart-total">
                                <table  class="table">
                                     @if($order->discount_amount!=0)
                                    <tr class="cart-subtotal" style="color:green">
                                        <th>Discount:</th>
                                        <td >- ₹ {{ number_format($order->discount_amount, 2) }}</td>
                                    </tr>
                                    <tr class="cart-subtotal">
                                        <th>Remaining:</th>
                                        <td >₹ {{ number_format($order->net_amount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr class="cart-subtotal">
                                        <th>Shipping:</th>
                                       
                                             <td>₹ {{ number_format($order->shipping_charge, 2) }}</td>
                                    </tr>

                                    <tr class="cart-subtotal">
                                        <th>GST:</th>
                                        <td>₹ {{ number_format($order->tax, 2) }}</td>
                                    </tr>
                                   
                                    
                                    <?php $net_amount = $order->net_amount +$order->shipping_charge+$order->tax ?>
                                    <tr class="order-total">
                                        <th>Total:</th>
                                        <td>₹ {{ number_format($net_amount, 2) }}</td>
                                         <input type="hidden" name="total_amount" value="{{$net_amount}}">

                                    </tr>
                                 
                                    <tr class="order-total">
                                        <th>Payment Mode</th>
                                        <td><label class="radio-inline">
                                  <input type="radio" name="payment" value="Bank" onclick="paymentChange(this.value)" required>&nbsp;Bank
                                </label><br><br>
                                <label class="radio-inline">
                                  <input type="radio" name="payment" value="gpay" onclick="paymentChange(this.value)" required>&nbsp;Gpay
                                </label><br><br>
                                <label class="radio-inline d-none">
                                  <input type="radio" name="payment" value="whatsapp" onclick="paymentChange(this.value)" required>&nbsp;Whatsapp
                                </label>
                                <label class="radio-inline">
                                  <input type="radio" name="payment" value="online" onclick="paymentChange(this.value)" required>&nbsp;Razorpay
                                </label><br><br>
                            <label class="radio-inline">
                                  <input type="radio" name="payment" value="cashOnPickup" onclick="paymentChange(this.value)" required>&nbsp;Cash on pickup
                                </label></td>
                                    </tr>
                                </table>
                            </div><br>
                            <div id="cashpickup"  class="card p-3" style="display:none">
                                  <span  style=" font-size:17px;"><p style="font-weight:600">Om Sairam Jewellery Palace</p>
Old No. 3/8, New No. 19/8,<br>
Mothilal Street,<br>
<!-- (Near Ranganathan Street, Dhandapani Street)<br> -->
T.Nagar, Chennai – 600017.</span><br>
                            </div>
                            <div id="razorpay"  style="display:none">
                                 <p style="text-align:center;font-weight:bolder;color:red"> For razor pay 3% extra charges will be added.</p>
                            </div>
                            <div class="modal" id="gpay" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">

                                <div class="modal-content">
                    
                                    <div class="modal-header">
                    
                                        <button type="button" class="close" onclick="closeModal('gpay')">&times;</button>
                    
                                        <h4 class="modal-title" id="myModalLabel">Gpay</h4>
                    
                                    </div>
                                     <div class="modal-body">
                                <img  src="{{url('/assetsnew/img/Gpay.jpg')}}" class="img-responsive" class="img-fluid" style="width:90%;height:50%" ><br>
                                <table  class="card p-3"><br><br>
                                <tr>
                                    <th>Gpay No  </th>
                                    <td>9840146088</td>
                                </tr>
                                <tr>
                                    <th>Name  </th>
                                    <td>S SRIRAM</td>
                                </tr>
                                 <tr>
                                    <th>Payment Reference No</th>
                                    <td><input type="text" name="reference_no" class="form-control" style="border-radius: 12px;" ></td>
                                </tr>
                                <tr>
                                    <th>Mobile No</th>
                                    <td><input type="text" name="mobile_no" class="form-control" style="border-radius: 12px;" maxlength="10"  onkeypress="return onlyNumberKey(event)"></td>
                                </tr>
                            </table>
                                <input type="hidden" name="payment_mode_gpay" value="UPI/gpay"><br><br>
                                 <input type="submit" id="Gpaybutton" class="btn btn-primary pull-left btn-checkout" style="border-radius: 12px;display: none;" value="Pay" ><br>
                                </div>
                                </div>
                                </div>
                                
                            </div>
                             <div class="modal" id="whatsapp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                               <div class="modal-dialog">

                                <div class="modal-content">
                    
                                    <div class="modal-header">
                    
                                        <button type="button" class="close" onclick="closeWhatsappModal('gpay')">&times;</button>
                    
                                        <h4 class="modal-title" id="myModalLabel">Whatsapp</h4>
                    
                                    </div>
                                     <div class="modal-body">
                                <img src="{{url('/assetsnew/img/Whatsapp payment.jpg')}}" class="img-fluid" style="width:90%;height:50%"><br><br>
                                <table   class="card p-3">
                                <tr>
                                    <th>Whatsapp No   </th>
                                    <td>9840146088</td>
                                </tr>
                                <tr>
                                    <th>Name  </th>
                                    <td>B SEKAR</td>
                                </tr>
                             <tr>
                                    <th>Payment Reference No</th>
                                    <td><input type="text" name="reference_no_whatsapp"  class="form-control"  style="border-radius: 12px;"></td>
                                </tr><br>
                                <tr>
                                    <th>Mobile No</th>
                                    <td><input type="text" name="mobile_no_whatsapp"  class="form-control" style="border-radius: 12px;" maxlength="10"  onkeypress="return onlyNumberKey(event)"></td>
                                </tr>
                            </table>
                                <input type="hidden" name="payment_mode" value="UPI/whatsapp">
                                 <input type="submit" id="Whatsappbutton" class="btn btn-primary pull-left btn-checkout" style="border-radius: 12px;display: none;" value="Pay" ><br>
                                
                            </div>
                            </div>
                            </div>
                            </div>
                             <div  class="modal" id="Bank" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" id="Bank"  class="card p-3">
                             <div class="modal-dialog">

                                <div class="modal-content">
                    
                                    <div class="modal-header">
                    
                                        <button type="button" class="close" onclick="closeBankModal('gpay')">&times;</button>
                    
                                        <h4 class="modal-title" id="myModalLabel">Bank</h4>
                    
                                    </div>
                                     <div class="modal-body">
                              <table >
                              <tr>
                                    <th>Bank Name</th>
                                    <td>City Union Bank Ltd</td>
                                </tr>
                               <tr>
                                    <th>Acc No</th>
                                    <td>510909010259987</td>
                                </tr>
                                 <tr>
                                    <th>Branch Details</th>
                                    <td>Chennai T Nagar,  <br>No 48, Mahalakshmi Street,  <br>Chennai - 600017</td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>OM SAIRAM JEWELLERY PALACE</td>
                                </tr>
                                
                                <tr>
                                    <th>IFSC No</th>
                                    <td>CIUB0000001</td>
                                </tr>
                                <tr>
                                    <th>Payment Reference No</th>
                                    <td><input type="text" name="reference_no_bank"  class="form-control"  style="border-radius: 12px;"></td>
                                </tr>
                            
                                <tr>
                                    <th>Bank Name</th>
                                    <td><input type="text" name="bank_name"  class="form-control" style="border-radius: 12px;" ></td>
                                </tr>
                                <tr>
                                    <th>Mobile No</th>
                                    <td><input type="text" name="mobile_no_bank"  class="form-control" style="border-radius: 12px;" maxlength="10"  onkeypress="return onlyNumberKey(event)"></td>
                                </tr>
                            </table><br>
                               <input type="submit" id="Bankpaybutton" class="btn btn-primary pull-left btn-checkout" style="border-radius: 12px;display: none;" value="Pay" ><br>
                            </div>
                            </div>
                            </div>
                            </div><br>
                                <input type="submit" id="Cashpaybutton" class="btn btn-primary pull-left btn-checkout" style="border-radius: 12px;display: none;" value="Pay" ><br>
                                </form> 
                                <a href="{{ route('customer.cart.razorpay.summary', [ 'id' => $order->id ]) }}" class="btn btn-success btn-checkout" style="display:none" id="razorpay_next">Next</a>
                        </div>
                       
                    </div>
                </aside>
            </div>
        </div>
    </div>
</main>

<script>
   
   function paymentChange(value)
    {
        console.log(value);
        if(value=="online")
        {
            form = document.getElementById('payment_form');
            form.action = '{{ route('razorpay.payment.store') }}';
             var r = document.getElementById("razorpay");
            r.style.display = "block";
             var r = document.getElementById("Bankpaybutton");
            r.style.display = "none";
             var r = document.getElementById("Whatsappbutton");
            r.style.display = "none";
             var r = document.getElementById("Gpaybutton");
            r.style.display = "none";
             var r = document.getElementById("Cashpaybutton");
            r.style.display = "none";
            var y = document.getElementById("cashpickup");
            y.style.display = "none";
             var x = document.getElementById("razorpay_next");
              if (x.style.display === "none") {
                x.style.display = "block";
              } else {
                x.style.display = "none";
              }
        }
        else if(value=="gpay")
        {
            form = document.getElementById('payment_form');
            form.action = '{{ route('online.payment.store') }}';
             $('#gpay').modal('show');
             var r = document.getElementById("razorpay_next");
            r.style.display = "none";
             var y = document.getElementById("Bankpaybutton");
            r.style.display = "none";
             var r = document.getElementById("razorpay");
            r.style.display = "none";
             var r = document.getElementById("Gpaybutton");
            r.style.display = "block";
            var y = document.getElementById("cashpickup");
            y.style.display = "none";
             var r = document.getElementById("Cashpaybutton");
            r.style.display = "none";
        }
         else if(value=="whatsapp")
        {
            form = document.getElementById('payment_form');
            form.action = '{{ route('online.payment.store') }}';
           var r = document.getElementById("razorpay_next");
            r.style.display = "none";
             var r = document.getElementById("razorpay");
            r.style.display = "none";
              var y = document.getElementById("Bankpaybutton");
            r.style.display = "none";
             var r = document.getElementById("Whatsappbutton");
            r.style.display = "block";
             var r = document.getElementById("Cashpaybutton");
            r.style.display = "none";
            var y = document.getElementById("cashpickup");
            y.style.display = "none";
           $('#whatsapp').modal('show');
        }      
        
        else if(value=="Bank")
        {
            form = document.getElementById('payment_form');
            form.action = '{{ route('online.payment.store') }}'; 
        
             var wwr = document.getElementById("razorpay_next");
            wwr.style.display = "none";
             var sr = document.getElementById("razorpay");
            sr.style.display = "none";
              var y = document.getElementById("Bankpaybutton");
            y.style.display = "block";
             var x = document.getElementById("Cashpaybutton");
            x.style.display = "none";
             var y = document.getElementById("Gpaybutton");
            y.style.display = "none";
              var z = document.getElementById("Whatsappbutton");
            z.style.display = "none";
            var f = document.getElementById("cashpickup");
            f.style.display = "none";
           $('#Bank').modal('show');
              
        }
        else
        {
             form = document.getElementById('payment_form');
            form.action = '{{ route('online.payment.store') }}'; 
            
             var r = document.getElementById("razorpay_next");
            r.style.display = "none";
             var r = document.getElementById("razorpay");
            r.style.display = "none";
              var y = document.getElementById("Bankpaybutton");
            r.style.display = "none";
             var r = document.getElementById("Cashpaybutton");
            r.style.display = "block";
             var r = document.getElementById("Gpaybutton");
            r.style.display = "none";
              var r = document.getElementById("Whatsappbutton");
            r.style.display = "none";
            
          
            var y = document.getElementById("cashpickup");
            y.style.display = "block";

        }
    }
</script>
<script>
    function onlyNumberKey(evt) {
          
        // Only ASCII character in that range allowed
        var ASCIICode = (evt.which) ? evt.which : evt.keyCode
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
            return false;
        return true;
    }
    function closeModal(id)
    {
        console.log('#gpay');
        $("#gpay").modal('hide');
    }
    
    function closeWhatsappModal(id)
    {
        $("#whatsapp").modal('hide');
    }
    function closeBankModal(id)
    {
        $("#Bank").modal('hide');
    }
</script>
@endsection