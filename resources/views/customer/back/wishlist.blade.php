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
  #sidebar {
    padding: 15px 0px 15px 0px;
    border-radius: 10px
}

#sidebar .h4 {
    font-weight: 500;
    padding-left: 15px
}

#sidebar ul {
    list-style: none;
    margin: 0;
    padding-left: 0rem
}

#sidebar ul li {
    padding: 10px 0;
    display: block;
    padding-left: 1rem;
    padding-right: 1rem;
    border-left: 5px solid transparent;
    color: black;
}

#sidebar ul li.active {
    border-left: 5px solid #ff5252;
    color: white;
}

#sidebar ul li a {
    display: block;
    color: black;
}

#sidebar ul li a .fas,
#sidebar ul li a .far {
    color: #ddd
}

#sidebar ul li a .link {
    color: #fff;
    font-weight: 500;
    color: black;
}
#sidebar ul li a .link .active {
    color: #fff;
    font-weight: 500;
    color: white;
}

#sidebar ul li a .link-desc {
    font-size: 0.8rem;
    color: black;
}


.order {
    padding: 10px 30px;
    min-height: 150px
}

.order .order-summary {
    height: 100%
}

.order .blue-label {
    background-color: #aeaeeb;
    color: #0046dd;
    font-size: 0.9rem;
    padding: 0px 3px
}

.order .green-label {
    background-color: #a8e9d0;
    color: #008357;
    font-size: 0.9rem;
    padding: 0px 3px
}

.order .fs-8 {
    font-size: 0.85rem
}

.order .rating img {
    width: 20px;
    height: 20px;
    object-fit: contain
}

.order .rating .fas,
.order .rating .far {
    font-size: 0.9rem
}

.order .rating .fas {
    color: #daa520
}

.order .status {
    font-weight: 600
}

.order .btn.btn-primary {
    background-color: #fff;
    color: #4e2296;
    border: 1px solid #4e2296
}

.order .btn.btn-primary:hover {
    background-color: #4e2296;
    color: #fff
}

.order .progressbar-track {
    margin-top: 20px;
    margin-bottom: 20px;
    position: relative
}

.order .progressbar-track .progressbar {
    list-style: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-left: 0rem
}

.order .progressbar-track .progressbar li {
    font-size: 1.5rem;
    border: 1px solid #333;
    padding: 5px 10px;
    border-radius: 50%;
    background-color: #dddddd;
    z-index: 100;
    position: relative
}

.order .progressbar-track .progressbar li.green {
    border: 1px solid #007965;
    background-color: #d5e6e2
}

.order .progressbar-track .progressbar li::after {
    position: absolute;
    font-size: 0.9rem;
    top: 50px;
    left: 0px
}

#tracker {
    position: absolute;
    border-top: 1px solid #bbb;
    width: 100%;
    top: 25px
}

#step-1::after {
    content: 'Placed'
}

#step-2::after {
    content: 'Accepted';
    left: -10px
}

#step-3::after {
    content: 'Packed'
}

#step-4::after {
    content: 'Shipped'
}

#step-5::after {
    content: 'Delivered';
    left: -10px
}

.bg-purple {
    background-color: #55009b
}

.bg-light1 {
    background-color: #f0ecec !important
}

.green {
    color: #007965 !important
}

@media(max-width: 1199.5px) {
    nav ul li {
        padding: 0 10px
    }
}

@media(max-width: 500px) {
    .order .progressbar-track .progressbar li {
        font-size: 1rem
    }

    .order .progressbar-track .progressbar li::after {
        font-size: 0.8rem;
        top: 35px
    }

    #tracker {
        top: 20px
    }
}

@media(max-width: 440px) {
    #main-content {
        padding: 20px
    }

    .order {
        padding: 20px
    }

    #step-4::after {
        left: -5px
    }
}

@media(max-width: 395px) {
    .order .progressbar-track .progressbar li {
        font-size: 0.8rem
    }

    .order .progressbar-track .progressbar li::after {
        font-size: 0.7rem;
        top: 35px
    }

    #tracker {
        top: 15px
    }

    .order .btn.btn-primary {
        font-size: 0.85rem
    }
}

@media(max-width: 355px) {
    #main-content {
        padding: 15px
    }

    .order {
        padding: 10px
    }
}
.prodct-bx {
    background: #ffff;
    max-width: 231px;
    box-shadow: 1px 9px 33px 8px #f8f8f8;
    margin: 0 auto;
}
</style>
 <style>
 .prodcut-item.text-center p {
    font-size: 15px;
    margin-top: 18px;
    text-align:center;
}

.non-download1 {
    object-fit: contain;
    width: 221px;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

</style>
<div class="container pt-5">
        <div class="row">
         <div class="col-md-3 pt-5">
                 @include('customer.back.common.sidebar')
            </div>
            <div class="col-md-9 pt-5">

                    <!-- my profile -->
                    <div class="tab-pane active in" id="profile"  style="padding-left:20px">
                        <div class="page-content pt-10 pb-2">
                            <h5>My Wishlist</h5>
                                <div class="row main-content-wrap gutter-lg"> <div class="container home-suc-msg">
                                    @if(Session::get('success')) <div class="sxs">{{ Session::get('success') }}</div> @endif
                                  
                                </div>
                          

                                           <!-- Offer Price Validation  -->
<div class="wocommerce-prodcut">
    <div class="container">
        <div class="row">
                
@foreach($products as $product)

@php
$collection = $product->prices;
$last = $collection->last();
$last_price = (int)$silver_price->silver_price * (int)$last['weight'];
    $url = route('product.details', [ 'price_id' => (@$silver_price->id ? @$silver_price->id : 'all'), 'slug' => $product->slug ]);
    $show  =false;
    $first = $collection->first();

@endphp

<div class="col-md-6 slick-sliders" style="padding-bottom:20px">

 <div class="prodct-bx">
             <a href="{{$url}}">
                                <img class="non-download1" src="{{ $product->ThumbnailUrl }}" lazy="loading" alt="">
                                <div class="prodcut-item text-center">
                                     <?php
                    if($last['weight']==null)
                        {
                            $price = $last['price'] ;
                        }
                        else
                        {
                            $price = (int)$first['weight'] * $silver_price->silver_price;
                        }?>
                                    <p>{{ $product->name }}</p>
                   @if($last['weight']==null)
                     <a href="#" class="price">₹{{ $price }} </a>
                     @elseif($last['weight']!=null && $collection->count()==1)
                     <a href="#" class="price">₹{{ $price }} </a>
                    @else
                      <a href="#" class="price">₹{{ $price }} - ₹ {{$last_price}}</a>
                    @endif

                                   
                                </div>
                                <ul class="buy-item">
                                    <li><a href="#"><img src="{{url('/assetsnew/img/share.png')}}" alt=""></a></li>
                                    <li><a onclick="$('#cart_form_{{$product->id}}').submit();" data-toggle="modal" data-target="#addCartModal" style="cursor:pointer"><img src="{{url('/assetsnew/img/car3.png')}}" alt=""></a>
                  <form action="{{ route('cart.add') }}" method="post" id="cart_form_{{$product->id}}">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="product_price_id" value="{{ @$silver_price->id }}">
                @if($last['weight']==null)
                <input type="hidden" name="price" value=" {{ $last['price'] }}" id="price">
                @else
                    <input type="hidden" name="price" value=" {{ $price }}" id="price">
                @endif
                <input type="hidden" name="offer_price" value="{{ $show == true ? $silver_price->silver_price : 0 }}">
                <input type="hidden" name="weight" value="{{ @$silver_price->weight }}">
                <input type="hidden" name="quantity" id="quantity" value="1"> 
                @if($last['weight']==null)
                <input type="hidden" name="gst" value="0">
                @else
                    <input type="hidden" name="gst" value=" {{ $product->gst }}" id="gst">
                @endif                        
            </form>
                                    </li>
                                     @php
                $heart = in_array($product->id, $wishlists);
                $type = ($heart == true) ? 'false' : 'true';
            @endphp
                                    <li><a href="{{ route('wishlist.add', [ 'product_id' => $product->id, 'type' => $type ] ) }}"><img src="{{url('/assetsnew/img/heart.png')}}" alt=""></a></li>
                                    <li><a href="#"><img src="{{url('/assetsnew/img/bookmark.png')}}" alt=""></a></li>
                                </ul>
                            </a>
           </div>
           </div>

@endforeach

</div>
   <br>      
</div>
</div>
                                    
                                    @if( count($products) > 0)
                                    <nav class="toolbox toolbox-pagination">
                                        <p class="show-info">Showing <span>{{ (($products->currentPage() - 1) * $products->perPage() + 1) }} to {{ (($products->currentPage() - 1) * 4 + $products->count()) }} of {{ $products->total() }}</span> Products</p>
                                        <ul class="pagination">
                                            {{ $products->links() }}
                                        </ul>
                                    </nav>
                                    @else
                                        <h6>No products added as wishlist.</h6>
                                    @endif
                                    
                                </div>
                            </div>                                

                    </div>
                    <!-- my profile -->
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection