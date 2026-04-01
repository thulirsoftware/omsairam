@extends('layouts.app-front-1')
@section('content')
   <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.css" rel="stylesheet" />

<style>
 p,h1,h2,h3,h4,h5,h6,li,span {
        -webkit-user-select: none;
        -webkit-touch-callout: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }
.product-details li {
    line-height: 35px;
}
.sr-text.mb-5.mt-5 span {
    color: #c72525;
    font-weight: 600;
    font-size: 26px;
}

.pdrct-weight li:first-child {
    border: medium none;
}
.pdrct-weight li {
    float: left;
    color: #c72525;
    font-size: 13px;
    border-left: solid 1px #cccccc;
    line-height: 15px;
    padding: 0 10px 0 10px;

}.pdrct-weight li span {
    color: #000;
    display: block;
    padding-top: 10px;
}
li{
    font-family: 'Montserrat', sans-serif;
}
.rating {
    display: flex;
    margin-top: -10px;
    flex-direction: row-reverse;
    margin-left: -4px;
    float: right
}

.rating>input {
    display: none
}

.rating>label {
    position: relative;
    width: 19px;
    font-size: 25px;
    color: #ff0000;
    cursor: pointer
}

.rating>label::before {
    content: "\2605";
    position: absolute;
    opacity: 0
}

.rating>label:hover:before,
.rating>label:hover~label:before {
    opacity: 1 !important
}

.rating>input:checked~label:before {
    opacity: 1
}

.rating:hover>input:checked~label:before {
    opacity: 0.4
}.user-img {
    margin-top: 4px
}
.card {
    border: none;
    background-color: #f2f5f8;
    border-radius: 4px
    width: 60%;
}.font-weight-bold{
    font-weight: bold;
}
.ratings-full, .ratings {
    position: relative;
    font-family: "Donald";
}
.ratings-full {
    cursor: pointer;
}
.ratings-full::before {
    content: "\2605 ""\2605 ""\2605 ""\2605 ""\2605";
    color: rgba(0, 0, 0, 0.16);
    font-size: 25px;
}
.ratings {
    position: absolute;
    top: 0;
    left: 0;
    white-space: nowrap;
    overflow: hidden;
} .ratings::before {
    color: #ff9089;
}
.ratings::before {
    content: "\2B50 ""\2B50 ""\2B50 ""\2B50 ""\2B50";
    color: #ff9089;
    font-size: 20px;
}
.product-banner {
    margin-bottom: 3rem;
    background-color: #fff;
    padding-top: 3rem;
}
.thumbnailsec {
    background-image: none;
}
h4,h5{
}
.price{
    color: #0c2e78;
}


body{
    background-color: white;
}
.border-bottom {
    border-bottom: 1px solid #f6d18b !important;
}
.btn-info{
    color: white;
    font-weight: bolder;
    background-color: #c72525;
border: 1px solid #c72525;
padding: .375rem 3.35rem;
}
.btn-info:hover{
    color: white;
    font-weight: bolder;
    background-color: #c72525;
border: 1px solid #c72525;
padding: .375rem 3.35rem;
}
.btn-info:focus{
     background-color: #c72525;
border: 1px solid #c72525;
color: white;
padding: .375rem 3.35rem;
}
.pdrct-weight {
    padding-left: 0rem;
}
.prodct-bx:hover .prodcut-item.text-center p{
    color: #f2b80c;
}
.prodct-bx:hover{
    border: 1px solid #f2b80c;
    color: #f2b80c;
}

.checked {
  color: orange;
}
.unchecked {
  color: lightgrey;
}
.col-md-6.thumbnailsec img {
   
    border: 1px solid lightgray;
    border-radius: 20px;
}
.prodct-bx {
    box-shadow: 1px 1px 2px 1px #e6e0e0;
}
.cs-store {
    padding: 8px 32px;
    
}
.value-button {
  display: inline-block;
  border: 1px solid #ddd;
  margin: 0px;
  width: 40px;
  height: 40px;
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
  line-height: 15px;
}

.value-button:hover {
  cursor: pointer;
}

#decrease {
margin-left: 4px;  border-radius: 8px 0 0 8px;
}

#increase {
  margin-left: -4px;
  border-radius: 0 8px 8px 0;
}

#input-wrap {
  margin: 0px;
  padding: 0px;
}

#number {
  text-align: center;
  border: none;
  border-top: 1px solid #ddd;
  border-bottom: 1px solid #ddd;
  margin: 0px;
  width: 40px;
  height: 40px;
}

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
a.buy-now {
    
    padding: 10px 10px;
    }
   .form-select {
    font-size: 0.80rem;
    line-height: 1.2;
}
/* Product Quantity */
.quantity {
  padding-top: 10px;
  margin-right: 20px;
}
.quantity input {
  -webkit-appearance: none;
  border: none;
  text-align: center;
  width: 32px;
  font-size: 16px;
  color: #43484D;
  font-weight: 300;
    border: 1px solid #f3f3f3f3;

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
@media (max-width: 991.98px) {
ul.my-row {
  display: table;
  width: 70% !important;
  padding-top:10px;
}
}
ul.my-row {
  display: table;
  width: 50%;
  padding-top:10px;
  padding-left: 0rem;
}

ul.my-row > li {
  display: table-cell;
}


}
</style>
@php
$collection = $product->prices;
$last = $collection->last();
$first = $collection->first();
if($last['weight']==null)
{
   $last_price = (int)$last['price'];
 
}
elseif($last['weight']!=null && $collection->count()==1)
{
    $last_price = (int)$last['price'];
}                 
else
{
    $last_price = round($silver_price->silver_price, 2) * (int)$last['weight'];

}
$first = $collection->first();


@endphp
<!-- product-banner -->
<div class="product-banner">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 thumbnailsec">
            </div>
            <div class="col-md-6 thumbnailsec">
        @if(session('success'))
   <center> <h6 class="alert alert-success">{{session('success')}}</h6></center>
@endif
@if(session('warning'))
    <center><h6 class="alert alert-danger">{{session('warning')}}</h6></center>
@endif
</div>
</div>
        <div class="row">
            <div class="col-md-6 thumbnailsec">

                <div class="slider-for">
                            @foreach($product->images as $img)
                            <a href="#"   >
                        <img  src="{{ $img->ImageUrl }}" alt="{{ $product->name }}" >
                    </a>
                               
                            @endforeach
                        </div><br>
                            <div class="slider-nav" id="gal1">
                                @foreach($product->images as $img)
                            <div>
                             <a href="{{ $img->ImageUrl }}" class="zb1" rel="group" data-lightbox="roadtrip">
                        <img   src="{{ $img->ImageUrl }}" alt="{{ $product->name }}" style="border: 1px solid lightgrey;border-radius:20px"  >
                    </a>
                    </div>
                               
                            @endforeach
                            </div><br>
                            <!-- #caurosels -->
                        </div>
                                <div class="col-md-6 cs-pendent" id="myresult" class="img-zoom-result">
               
                 @php
                            $heart = in_array($product->id, $wishlists);
                            $type = ($heart == true) ? 'false' : 'true';
                                $show  =false;

                        @endphp 
                         <!-- Offer Price Validation  -->
                       
                <div class="reviw-text">
                    <?php
                    if($last['weight']==null)
                        {
                            $price = $last['price'] ;
                        }
                        elseif($last['weight']!=null && $collection->count()==1)
                        {
                            $price = (int)$first['weight'] * $silver_price->silver_price;
                            
                        }   
                        else
                        {
                            $price = (int)$first['weight'] * $silver_price->silver_price;
                          
                        }?>
                    <div class="row">
                        <div class="col-md-8">
                             <span><h4 style="">{{ $product->name }} </h4> </span>
                        </div>
                       
                    </div>

                   
                    @if($last['weight']==null && $last['price']==null)
                    <span><h6 class="price mb-3">₹{{ $price }} </h6>  <span style="font-size:15px;line-height:15px;color:green;padding-right:20px"></span>
                     @elseif($last['weight']==null && $last['price']!=null)
                    <?php 
                        $first_price = $first->price;
                    ?>
                    @if($first_price!=null)
                        @if($first_price != $last_price)
                          <h6 class="price mb-3">₹{{ $first_price }} - ₹ {{$last['price']}}</h6>
                        @else
                           <h6 class="price mb-3">₹ {{$last['price']}}</h6>
                        @endif
                    @else
                        <h6 class="price mb-3">₹ {{$last['price']}}</h6>
                    @endif

                      @elseif($last['weight']!=null && $collection->count()==1)
                      <h6 class="price mb-3">₹{{ $price }}</h6> 
                     @else
                     <span> <h6 class="price mb-3">₹{{ $price }} - ₹ {{$last_price}}</h6>
                    @endif
                    <span class="mb-4" style="font-size:15px;line-height:15px;color:green;padding-right:20px">Product Code : OSR {{ $product->id }}</span>


        @php
            $average_ratings = $product->average_ratings;
            $ratings_count = $product->ratings_count;
        @endphp 
        <div class="ratings-container  pt-3 mb-3">
           @if($average_ratings>0 && $average_ratings<=2)

                 <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
            @elseif($average_ratings>2&&$average_ratings<=3)
                 <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
            @elseif($average_ratings>3&&$average_ratings<=4)
                 <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                   <span class="fa fa-star checked"></span>
                  <span class="fa fa-star unchecked"></span>
            @elseif($average_ratings>4&&$average_ratings<=5)
                 <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
                   <span class="fa fa-star checked"></span>
                  <span class="fa fa-star checked"></span>
             
            @else
            <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
                   <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
                  <span class="fa fa-star unchecked"></span>
            @endif
           

            <span>{{$ratings_count}} Reviews</span>



               
            </div>
                    @if($last['weight']!=null)
                    <div class="row">
                    <ul class="pdrct-weight" style="list-style: none;">
                         @php
                        $gst_amount = (int)$price * 3 /100;
                        $net_price =  (int)round($price) + (int)round($gst_amount) ;

                            @endphp
                    
                                    <li>Gross Weight<span id="gross-weight">{{$first['weight']}}&nbsp;gms</span></li>
                                    <li>Price per gm<span>₹ {{$silver_price->silver_price}}</span></li> 
                                    <li>Price <span id="new_price">₹ {{ round($price) }} </span></li> 
                                    <li>GST <span id="gst_price">₹ {{ $gst_amount }} </span></li> 

                                         
                 </ul>  
                 </div>              
</div>
<br>
                 <div class="row">
                    <div class="col-md-4">
                        <p style="padding-top:10px;word-wrap: break-word;">Weight(Grams)</p>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" onchange="getPrice(this.value,{{round($silver_price->silver_price, 2)}})">
                             <option value="">Choose Weight
                            </option>
                            @foreach($collection as $Collection)
                            <option value="{{$Collection->weight}}-{{$Collection->id}}">{{$Collection->weight}}
                            </option>
                            @endforeach
                        </select>
                    </div>
                     
                 </div>
                
                 <ul class="my-row">
    <li><h5 style="color:#c72525;font-weight:bolder" id="new_price_1">₹ {{$net_price}}</h5></li>
    <li></li>
</ul>

                 <div class="row">
                    <div class="col-md-3">
                         
                        </div>
                        <div class="col-md-4">
                        </div>
                        </div>
      @endif
      @if($last['price']!=null && $last['category']=="M")
       <div class="row">
                    <div class="col-md-4">
                        <p style="padding-top:10px;word-wrap: break-word;">Price</p>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" onchange="getPriceOnly(this.value)">
                             <option value="">Choose Price
                            </option>
                            @foreach($collection as $Collection)
                            <option value="{{$Collection->price}}">{{$Collection->price}}
                            </option>
                            @endforeach
                        </select>
                    </div>
                     
                 </div>
                  <ul class="my-row">
                    <?php  
                    if($last['price']!=null && $last['category']=="M")
                    {
                             $new_price_first= $collection->first();
                        $gst_amount = (int)$new_price_first->price * 3 /100;
                        $net_price =  (int)round($new_price_first->price) + (int)round($gst_amount) ;
                    }
                    else
                    {
                        $new_price_first= $collection->first();
                        $net_price =  (int)$new_price_first->price;
                    }
                   
                ?>
    <li><h5 style="color:#c72525;font-weight:bolder" id="new_price_1">₹ {{$net_price}}</h5></li>
    <li></li>
</ul>
                 @endif
      <div class="row pt-2">
        <div class="col-md-4 pb-2">

          <div class="quantity">
          <button class="plus-btn" type="button" name="button"onclick="increaseValue()">
            <img src="{{url('assetsnew/img/plus.svg')}}" alt="" />
          </button>
          <input type="text" name="name"  value="1" id="number1">
          <button class="minus-btn" type="button" name="button" onclick="decreaseValue()">
            <img src="{{url('assetsnew/img/minus.svg')}}" alt="" />
          </button>
        </div>

        
    </div>
<div class="col-md-6 ">
  <button onclick="$('#cart_form_{{$product->id}}').submit();" data-toggle="modal" data-target="#addCartModal" class="btn btn-info" style="cursor:pointer;">Add to Cart</a>
</div>
</div>
                <div class="little-bx pt-4">
                    <div class="cs-store">
                        <h6><img src="{{url('assetsnew/img/pure.png')}}" alt="pic1" width="30px"> &nbsp;Pure Silver</h6>
                       <h6><i class="fa fa-check" aria-hidden="true" style="color:#c72525"></i> &nbsp;Free Shipping </h6>
                       <h6><i class="fa fa-check" aria-hidden="true" style="color:#c72525"></i> &nbsp;Wholesale price ( No wastages , No Making charges)</h6>
                       
                   </div>
                   
                </div>
                @if($product->category_id=='8' || $product->category_id=='4' )
                <div class="little-bx pt-4">
                    <div class="cs-store">
                       {!! $product->description !!}
                       
                   </div>
                   
                </div>
                @endif
                 <div class="col-md-12 product-details pt-2" >
              
                       
                </div>
                

                 <form action="{{ route('cart.add') }}" method="post" id="cart_form_{{$product->id}}">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <?php 
                $first_price = $collection->first();
            ?>
                 @if($last['weight']!=null)
                <input type="hidden" name="product_price_id"  id="product_price_id" value="{{ $first_price->id }}">
                @else
                    <input type="hidden" name="product_price_id" value="{{ $last['id'] }}" >
                @endif
                @if($last['weight']==null)
                 <?php 
                        $first_price = $first->price;
                    ?>
                    @if($first_price!=null)
                      <input type="hidden" name="price" value=" {{ $first_price}}" id="price">
                    @else
                       <input type="hidden" name="price" value=" {{ $last['price'] }}" id="price">
                    @endif                
                @else
                    <input type="hidden" name="price" value=" {{ $price }}" id="price">
                @endif
                <input type="hidden" name="offer_price" value="{{ $show == true ? round($silver_price->silver_price, 2) : 0 }}">
                <input type="hidden" name="weight" value="{{ @$silver_price->weight }}">
                <input type="hidden" name="quantity" id="quantity" value="1"> 
                @if($last['weight']==null)
                <input type="hidden" name="gst" value="0">
                @else
                    <input type="hidden" name="gst" value=" {{ $product->gst }}" id="gst">
                @endif
            </form>
            </div>
                    </div>
                </div>
            </div>
           
        </div>
            <div class="container" style="background-color:#f7f7f6">
        <div class="row" >
            <div class="col-md-12 product-details pt-5 pb-5" >
                  <h5 style="padding-left:10px">Note</h5>
                       <ul>
                           <li>For International shipping call / whatsapp we will help you .</li>
                           <li>Shipping value below 7000 charges of RS 300 Will apply</li>
                           <li>For online payments thro Razorpay, 3% extra will be charged on the order total value.</li>
                            <li>Products are subject to availability, before making payment please call us or whatsapp on +91 82208 32758 to check the product availablity.</li>
                       </ul>
                       
                </div>
               
        </div>

    </div>
       
    <div class="container">
        <div class="row">
        <div class="sr-catagories1 pt-3">
        <div class="row">
            <div class="col-md-12">
                <div class="sr-text mb-5 mt-5">
                    <p><span>OSR Guarantees</span></p>
                </div>
             </div>
        </div>
         <div class="row">
            <div class="col-md-5">
                 <p><img src="{{url('assetsnew/img/pure.png')}}" alt="pic1" width="30px"> &nbsp;Pure Silver</p>

                  <p><img src="{{url('assetsnew/img/certified.png')}}" alt="pic1" width="30px"> &nbsp;Certified shop</p>

                  <p><img src="{{url('assetsnew/img/thumbs-up.webp')}}" alt="pic1" width="30px"> &nbsp;50 + Years of trust </p>

                  <p><img src="{{url('assetsnew/img/member.png')}}" alt="pic1" width="30px"> &nbsp;Member of Madras Jewellers Diamond Traders Association</p>

                   <p><img src="{{url('assetsnew/img/certification.jpeg')}}" alt="pic1" width="30px"> &nbsp;Certification of BIS Hallmark , IGI .</p>
            </div>
             <div class="col-md-2">
             </div>
             <div class="col-md-5">
                    <p><img src="{{url('assetsnew/img/insured-shipping.png')}}" alt="pic1" width="30px"> &nbsp;Worldwide Insured Shipping</p>

                   <p><img src="{{url('assetsnew/img/no-extra-charges.png')}}" alt="pic1" width="30px"> &nbsp;Wholesale price no extra charges</p>

                    <p><img src="{{url('assetsnew/img/member.png')}}" alt="pic1" width="30px"> &nbsp;100% Customer Satisfaction</p>

                    <p><img src="{{url('assetsnew/img/free-returns.png')}}" alt="pic1" width="30px"> &nbsp;Hassle free Returns</p>

                    <p><img src="{{url('assetsnew/img/product.png')}}" alt="pic1" width="30px"> &nbsp;Lifetime Product Repairs and Services</p>
            </div> 
            </div>
        </div>
        </div>
    </div>
<div class="container">
        <div class="row">
            <div class="col-md-12 product-details pt-3">
                <h4>Reviews</h4>
            </div>
        </div>
    </div>
 
                        @include('customer.front.common.reviews')
 <div class="container">
        <div class="row">
            <div class="col-md-12 product-details pt-5 pb-1">
                <h4>Related Products</h4>
            </div>
        </div>
    </div>
 
                        @include('customer.front.common.product')

      

</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.js"></script>
<script type="text/javascript" src="{{ url('assetsnew/zbox-master/jquery.zbox.min.js')}}"></script>


<script>
 
    function getPrice(weightId,originalPrice)
    {
        parts = weightId.split("-");
        weight = parts[0];
        price_id = parts[1];
        if(weight!="")
        {
            document.getElementById("gross-weight").innerHTML=weight+" gms";
            new_price = parseFloat(weight) * parseFloat(originalPrice);
            gst_amount = new_price * 3 /100;
            breakup_price = Math.round(new_price) +  Math.round(gst_amount);

            document.getElementById("new_price").innerHTML="₹ " + Math.round(new_price);
            document.getElementById("new_price_1").innerHTML="₹ " + Math.round(breakup_price);
            document.getElementById("price").value=  Math.round(new_price);
            document.getElementById("product_price_id").value=  price_id;
            document.getElementById("gst_price").innerHTML=  Math.round(gst_amount);
            
            
        }
        else
        {
            document.getElementById("gross-weight").innerHTML=weight+" gms";
           // document.getElementById("breakup_price").innerHTML="₹ ";
            document.getElementById("new_price").innerHTML="₹ ";
            document.getElementById("new_price_1").innerHTML="₹ ";
        }
        
    }
    </script>
<script>
    var title = '{{ $product->name }}';

    var cat = '{{ $product->category->category }}';
    var sub_cat = '{{ $product->subcategory->subcategory }}';

    var keywords = title +', '+ cat +', '+ sub_cat;
    var description = title;
    $('#title').html(title + ' | {{ config("app.name") }}');
    $('#keywords').html(keywords);
    $('#description').html(description);
</script>
<script>
    function increaseValue() {
  var value = parseInt(document.getElementById('number1').value, 10);
  value = isNaN(value) ? 0 : value;
  value++;
  document.getElementById('number1').value = value;
    document.getElementById('quantity').value = value;
}

function decreaseValue() {
  var value = parseInt(document.getElementById('number1').value, 10);
    console.log(value);

  value1 = isNaN(value) ? 0 : value;
  value < 1 ? value = 1 : '';
  value--;
    console.log(value);
    if(value!=0)
    
    {
        document.getElementById('number1').value = value;
        document.getElementById('quantity').value = value;
    }
}
</script>
<script>
 
    function getPriceOnly(price)
    {
        gst_amount = price * 3 /100;
        console.log(gst_amount);
        original_price =  Math.round(price) + gst_amount;
        console.log(original_price);
         document.getElementById("new_price_1").innerHTML="₹ " + original_price;
         document.getElementById("price").value =  price;
    }
    </script>
@endsection