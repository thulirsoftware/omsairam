@extends('layouts.app-front')
@section('content')
<style>
.jew-banner1.product-listing {
    margin-bottom: 3rem;
}.login-popup .btn {
    height: 3.9rem;
    padding: 0;
    font-size: 1.3rem;
}
.btn.btn-block {
    display: block;
    padding-left: 0;
    padding-right: 0;
    width: 100%;
}
.login-popup .btn {
    height: 3.9rem;
    padding: 0;
    font-size: 1.3rem;
}
.btn.btn-block {
    display: block;
    padding-left: 0;
    padding-right: 0;
    width: 100%;
}
.btn-primary {
    color: #fff;
    border-color: #26b;
    background-color: #26b;
}
a:hover{
    text-decoration: none;
}
a{
    text-decoration: none;
}
.btn-link:hover{
    text-decoration: none;
    color: white;
}
.btn-link{
    text-decoration: none;
}
.shopping-cart,
.wishlist-table,
.order-table {
    margin-bottom: 20px
}

.shopping-cart .table,
.wishlist-table .table,
.order-table .table {
    margin-bottom: 0
}

.shopping-cart .btn,
.wishlist-table .btn,
.order-table .btn {
    margin: 0
}.shopping-cart tbody > tr:last-child > td {
  border-bottom: 0;
}
.shopping-cart>table>thead>tr>th,
.shopping-cart>table>thead>tr>td,
.shopping-cart>table>tbody>tr>th,
.shopping-cart>table>tbody>tr>td,
.wishlist-table>table>thead>tr>th,
.wishlist-table>table>thead>tr>td,
.wishlist-table>table>tbody>tr>th,
.wishlist-table>table>tbody>tr>td,
.order-table>table>thead>tr>th,
.order-table>table>thead>tr>td,
.order-table>table>tbody>tr>th,
.order-table>table>tbody>tr>td {
    vertical-align: middle !important
}

.shopping-cart>table thead th,
.wishlist-table>table thead th,
.order-table>table thead th {
    padding-top: 17px;
    padding-bottom: 17px;
    border-width: 1px
}

.shopping-cart .remove-from-cart,
.wishlist-table .remove-from-cart,
.order-table .remove-from-cart {
    display: inline-block;
    color: #ff5252;
    font-size: 18px;
    line-height: 1;
    text-decoration: none
}

.shopping-cart .count-input,
.wishlist-table .count-input,
.order-table .count-input {
    display: inline-block;
    width: 100%;
    width: 86px
}

.shopping-cart .product-item,
.wishlist-table .product-item,
.order-table .product-item {
    display: table;
    width: 100%;
    min-width: 150px;
    margin-top: 5px;
    margin-bottom: 3px
}

.shopping-cart .product-item .product-thumb,
.shopping-cart .product-item .product-info,
.wishlist-table .product-item .product-thumb,
.wishlist-table .product-item .product-info,
.order-table .product-item .product-thumb,
.order-table .product-item .product-info {
    display: table-cell;
    vertical-align: top
}

.shopping-cart .product-item .product-thumb,
.wishlist-table .product-item .product-thumb,
.order-table .product-item .product-thumb {
    width: 130px;
    padding-right: 20px
}

.shopping-cart .product-item .product-thumb>img,
.wishlist-table .product-item .product-thumb>img,
.order-table .product-item .product-thumb>img {
    display: block;
    width: 100%
}

@media screen and (max-width: 860px) {
    .shopping-cart .product-item .product-thumb,
    .wishlist-table .product-item .product-thumb,
    .order-table .product-item .product-thumb {
        display: none
    }
}

.shopping-cart .product-item .product-info span,
.wishlist-table .product-item .product-info span,
.order-table .product-item .product-info span {
    display: block;
    font-size: 13px
}

.shopping-cart .product-item .product-info span>em,
.wishlist-table .product-item .product-info span>em,
.order-table .product-item .product-info span>em {
    font-weight: 500;
    font-style: normal
}

.shopping-cart .product-item .product-title,
.wishlist-table .product-item .product-title,
.order-table .product-item .product-title {
    margin-bottom: 6px;
    padding-top: 5px;
    font-size: 16px;
    font-weight: 500
}

.shopping-cart .product-item .product-title>a,
.wishlist-table .product-item .product-title>a,
.order-table .product-item .product-title>a {
    transition: color .3s;
    color: #374250;
    line-height: 1.5;
    text-decoration: none
}

.shopping-cart .product-item .product-title>a:hover,
.wishlist-table .product-item .product-title>a:hover,
.order-table .product-item .product-title>a:hover {
    color: #0da9ef
}

.shopping-cart .product-item .product-title small,
.wishlist-table .product-item .product-title small,
.order-table .product-item .product-title small {
    display: inline;
    margin-left: 6px;
    font-weight: 500
}

.wishlist-table .product-item .product-thumb {
    display: table-cell !important
}

@media screen and (max-width: 576px) {
    .wishlist-table .product-item .product-thumb {
        display: none !important
    }
}

.shopping-cart-footer {
    display: table;
    width: 100%;
    padding: 10px 0;
    border-top: 1px solid #e1e7ec
}

.shopping-cart-footer>.column {
    display: table-cell;
    padding: 5px 0;
    vertical-align: middle
}

.shopping-cart-footer>.column:last-child {
    text-align: right
}

.shopping-cart-footer>.column:last-child .btn {
    margin-right: 0;
    margin-left: 15px
}

@media (max-width: 768px) {
    .shopping-cart-footer>.column {
        display: block;
        width: 100%
    }
    .shopping-cart-footer>.column:last-child {
        text-align: center
    }
    .shopping-cart-footer>.column .btn {
        width: 100%;
        margin: 12px 0 !important
    }
}

.coupon-form .form-control {
    display: inline-block;
    width: 100%;
    max-width: 235px;
    margin-right: 12px;
}.value-button {
  display: inline-block;
  border: 1px solid #ddd;
  margin: 0px;
  width: 40px;
  text-align: center;
  vertical-align: middle;
  padding: 11px 0;
  background: #eee;
  -webkit-touch-callout: none;
  -webkit-user-select: none;
  -khtml-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

.value-button:hover {
  cursor: pointer;
}

form #decrease {
  margin-right: -4px;
  border-radius: 8px 0 0 8px;
 
}

form #increase {
  margin-left: -4px;
  border-radius: 0 8px 8px 0;
}

form #input-wrap {
  margin: 0px;
  padding: 0px;
}

input#number {
  text-align: center;
  border: none;
  border-top: 1px solid #ddd;
  border-bottom: 1px solid #ddd;
  margin: 0px;
  width: 40px;
}
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
/* Product Quantity */
.quantity {
  padding-top: 20px;
  margin-right: 60px;
}
.quantity input {
  -webkit-appearance: none;
  border: none;
  text-align: center;
  width: 32px;
  font-size: 16px;
  color: #43484D;
  font-weight: 300;
}

.quantity button[class*=btn] {
  width: 30px;
  height: 30px;
  background-color: #E1E8EE;
  border-radius: 6px;
  border: none;
  cursor: pointer;
}
.minus-btn img {
  margin-bottom: 3px;
}
.plus-btn img {
  margin-top: 2px;
}
button:focus,
input:focus {
  outline:0;
}
.table-responsive-stack tr {
  display: -webkit-box;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-orient: horizontal;
  -webkit-box-direction: normal;
      -ms-flex-direction: row;
          flex-direction: row;
}


.table-responsive-stack td,
.table-responsive-stack th {
   display:block;
/*      
   flex-grow | flex-shrink | flex-basis   */
   -ms-flex: 1 1 auto;
    flex: 1 1 auto;
}

.table-responsive-stack .table-responsive-stack-thead {
   font-weight: bold;
}

@media screen and (max-width: 768px) {
   .table-responsive-stack tr {
      -webkit-box-orient: vertical;
      -webkit-box-direction: normal;
          -ms-flex-direction: column;
              flex-direction: column;
      border-bottom: 3px solid #ccc;
      display:block;
      
   }
   /*  IE9 FIX   */
   .table-responsive-stack td {
      float: left\9;
      width:100%;
   }
}
 p,h1,h2,h3,h4,h5,h6,li,span,th,td {
        -webkit-user-select: none;
        -webkit-touch-callout: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }
  

</style>
        <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>

<div class="container pt-5">
        <div class="row">
            <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
<div class="container padding-bottom-3x mb-1">
    @if(auth()->user()!=null)
    <?php
        $dt = \Carbon\Carbon::now();
        $today =  $dt->toDateString();
        $today =  date('d/m/Y');
        $product_price = App\cfgGoldSilverPrice::orderby('id','desc')->first();
        $date = strtok($product_price->fetch_date, ' ');

        $cart = App\Cart::where('user_id',auth()->user()->id)->orderby('id','desc')->first();
        if($cart!=null)
        {
            $cart_date = strtok($cart->created_at, ' ');
            $cart_date = date('d/m/Y', strtotime($cart_date));
        }
        else
        {
            $cart_date ="";
        }
        $carts = App\Cart::where('user_id',auth()->user()->id)->orderby('id','desc')->get();
       
    ?>
    @if($date>$cart_date && $cart!=null)
        <div class="alert alert-success">
            Today Amount is Updated Buy Again
        </div>
        <?php 
         $cartRemove = App\Cart::where('user_id',auth()->user()->id)->delete();
       

        ?>
    @elseif($date>$cart_date && $cart==null)
        <div class="alert alert-success">
            Today Amount is Updated Buy Again
        </div>
        <?php
        $cartRemove = App\Cart::where('user_id',auth()->user()->id)->delete();?>
     
    @endif  
    @endif   
    <!-- Shopping Cart-->
    <div class="table-responsive shopping-cart table-striped">
        <table class="table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th class="text-center">Price</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-center">Price With GST</th>
                    <th class="text-center">Remove</th>
                </tr>
            </thead>
            <tbody>
                @if(count($carts) > 0)
                                @foreach($carts as $cart)
                                     @php
                                        $product_price = ($cart->offer_price > 0) ? $cart->offer_price : $cart->price;
                                        $productUrl =  route('product.details', [ 'price_id' => $cart->product_price_id, 'slug' => $cart->product->slug ]);
                                    @endphp
                <tr>
                    <td>
                        <div class="product-item">
                            <a class="product-thumb" href="#"><img src="{{ $cart->product->ThumbnailUrl}}" alt="Product"></a>
                            <div class="product-info">
                                <h4 class="product-title"><a href="#">{{ $cart->product->name }}</a></h4>
                            </div>
                        </div>
                    </td>
                 
                    <td class="text-center text-lg text-medium">₹ {{ number_format($product_price, 2) }}</td>
                    
                      <td class="product-quantity" style="text-align:center">
                         @if($cart->quantity > 1)
                            @php($minusOne = route('cart.minusOne', [ 'cart_id' => $cart->id ]) )
                        @else
                            @php($minusOne = route('cart.remove', [ 'cart_id' => $cart->id ]) )
                        @endif
                        @php($plusOne = route('cart.plusOne', [ 'cart_id' => $cart->id ]) )
                       <div class="quantity">
          <button class="plus-btn" type="button" name="button"onclick="hitUrl('{{ $plusOne }}')">
            <img src="assetsnew/img/plus.svg" alt="" />
          </button>
          <input type="text" name="name"  min="1" value="{{$cart->quantity}}">
          <button class="minus-btn" type="button" name="button" onclick="hitUrl('{{ $minusOne }}')">
            <img src="assetsnew/img/minus.svg" alt="" />
          </button>
        </div>
                                        </td>
                    <?php
                        $total = $cart->gst_amount+$cart->amount;
                    ?>
                    <td class="text-center text-lg text-medium">₹ {{ number_format($total, 2) }}</td>
                    
                    
                    
                    <td class="text-center product-remove">
                         <div>
                         <a href="{{ route('cart.remove', [ 'cart_id' => $cart->id ]) }}" class="remove-from-cart" title="Remove this product"><i class="fa fa-trash"></i></a>
                                            </div>
                                        </td>
                </tr>
                @endforeach
                            @else
                                <tr>
                                    <td colspan="5"> No Items in cart </td>                                     
                                </tr>
                            @endif
            </tbody>
        </table>
    </div>
    <div class="shopping-cart-footer">
                    @if($carts->sum('gst_percent')!=0)
                    <?php
                        $total = $carts->sum('gst_amount')+$carts->sum('amount');
                    ?>
                    <div class="column text-lg">Total: <span class="text-medium">₹ {{ number_format($total, 2) }}</span></div>
                    
                    @else
                    <div class="column text-lg">Total: <span class="text-medium">₹ {{ number_format($carts->sum('amount'), 2) }}</span></div>
                    
                    @endif
                    
           

    </div>
    
    <div class="shopping-cart-footer">
        <div class="column"><a class="btn btn-outline-secondary" href="javascript:history.back()"><i class="icon-arrow-left"></i>&nbsp;Back to Shopping</a></div>
        <div class="column">
             @if(count($carts) > 0)
                        <a href="{{ route('cart.checkout') }}" class="btn btn-success btn-checkout">Proceed to checkout</a>
                        @endif
    </div>
</div>
         
            </div>
        </div>
    </div>

<script>
    function hitUrl(url){
        console.log(url);
        window.location = url;
    }
    function increaseValue() {
  var value = parseInt(document.getElementById('number').value, 10);
  value = isNaN(value) ? 0 : value;
  value++;
  document.getElementById('number').value = value;
}

function decreaseValue() {
  var value = parseInt(document.getElementById('number').value, 10);
  value = isNaN(value) ? 0 : value;
  value < 1 ? value = 1 : '';
  value--;
  document.getElementById('number').value = value;
}
</script>

@endsection