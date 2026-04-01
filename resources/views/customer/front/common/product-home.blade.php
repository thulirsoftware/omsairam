@extends('layouts.app-front')
@section('content')<!--jewllery-banner-->
<style>
.overlay h5{
color:black;
margin-top:55%;
text-align: center;
font-weight: bolder;
background-color: white;
opacity:100%
}
.store-locater {
    display: block !important; 
}
.testimonial-section {
    max-width: 100%;
    }
 #mycarousel1 .carousel-inner {
    position: relative;
    width: 100%;
    overflow: hidden;
    padding-bottom: 50px;
}
@media (max-width: 575.98px) {
    .cs-google{
        width: 100% !important;
    }
    }
@media (max-width: 991.98px) {
    .cs-google{
        width: 100% !important;
    }
    .store-locater {
    display: block !important; 
}
.store-locater img {
    width: 75%;
    height: 280px;
    text-align: center;
    margin: 0 auto;
}

}

.btn-link{
    text-decoration: none;
color: #af2727;
}

.jwellery-btn1 {
    margin-bottom: 0 !important;
    max-width: 1150px;
    position: relative;
}
.jwellery-btn1 a {
    background: #c52525;
        background-image: none;
    padding: 16px 20px;
    line-height: 40px;
    text-decoration: none;
    font-size: 14px;
    color: white;
    border-radius: 12px;
    background-image: -moz-linear-gradient( 90deg, rgb(164,34,34) 0%, rgb(214,39,39) 100%);
    background-image: -webkit-linear-gradient( 90deg, rgb(149,34,34) 0%, rgb(179,39,39) 100%);
    background-image: -ms-linear-gradient( 90deg, rgb(164,34,34) 0%, rgb(214,39,39) 100%);
    box-shadow: 0px 18px 32px 0px rgba(203, 38, 38, 5%);
    -webkit-transition: all 0.3s ease-out,line-height 0.1s ease-out;
    -moz-transition: all 0.3s ease-out,line-height 0.1s ease-out;
    -o-transition: all 0.3s ease-out,line-height 0.1s ease-out;
    -ms-transition: all 0.3s ease-out,line-height 0.1s ease-out;
    transition: all 0.3s ease-out,line-height 0.1s ease-out;
}
@media (max-width: 767.98px) {     
    .srjeweller-text h3 {
    font-size: 30px;
    text-align: center;
}
}
.slick-slide img {
    width: 331px;
    height: 183px;
}.finest-text-collection {
    background-color: #f6f6f6;
    margin-top: 6rem;
    padding-bottom: 2rem;
}
.jews-collection {
    margin-top: 1rem;
}
.testimonial-text{
    text-align:center;
}
.safe-text{
    text-align:center;
}
.text-center{
    text-align:center;
}
p {
   
    text-align: center;
}
.col-md-12.seasional-img img {
    width: 100%;
    margin-top: 0;
}
.col-md-12.seasional-img.fest-overlay .overlay {
    width: 100% !important;
    border-radius: 5px;
}
.overlay {
    position: absolute;
    bottom: 0;
    opacity: 0.5;
    background-color: #eecc4e;
    overflow: hidden;
    height: 100%;
    -webkit-transform: scale(0);
    -ms-transform: scale(0);
    transform: scale(0);
    -webkit-transition: .3s ease;
    transition: .3s ease;
    border-radius: 5px;
    color:white;
}
.arival-text {
    text-align: center;
    transform: translateY(-54px);
    line-height: 30px;
    margin-top: 50px;
    background-color: #eee;
    border-radius: 2px;
    
    border-right: 1px solid #fff;
}.new-arrivals button.slick-next.slick-arrow {
    background: #ac2626;
    height: 248px;
    padding: 0px 23px;
    border-bottom-right-radius: 14px;
    border-top-right-radius: 14px;
    transform: translateY(-100px);
}
.featured-product {
    background: rgb(255, 245, 245);
    padding: 65px 0px 65px;
    text-align: center;
    box-shadow: 2px 2px 2px aliceblue;
}
@media only screen and (max-width: 600px) {

.col-md-2.safe-border.text-center img {
    max-width: 20%;
}


    a.Arrivals-bx::before {

    content: "";
    position: absolute;
     height: max-content;
width:max-content;
    border-radius: 9px;
    z-index: 999999999;
    opacity: 0.3;
    visibility: hidden;
    background-color: #eecc4e;
    -webkit-transform: scale(0);
    -ms-transform: scaleY(0);
    transform: scaleY(0);
    -webkit-transition: .3s ease;
    transition: .3s ease;
    box-shadow: 2px 2px 2px aliceblue;
}
#myCarousel .thumb-wrapper {
    margin-top: 20px;
}
#mycarousel-next{
    position: absolute;
    top: 18px;
    bottom: 0;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 13%;
    padding: 0;
    color: #fff;
    text-align: center;
    background: none;
    background-color: #ac2626;
    border: 0;
    opacity: 1.5;
    transition: opacity 1.15s ease;
    border-bottom-right-radius: 14px;
border-top-right-radius: 14px;
margin-right: 10px;

}
.col-md-7.finest-text p {
    font-size: 17px;
    font-family: 'Montserrat';
    font-weight: 300;
    margin-top: 4rem;
    margin-bottom: 2rem;
}
.col-md-4.jew-house {
   
    text-align:center;
}
.col-md-4.jew-house h6 {
    line-height: 30px;
    font-weight: 700;
    margin-top: 1rem;
    margin-bottom: 1rem;
    text-align:center;
}
.cs-jwbtn a {
   text-align:center;
}
.row.festivals.mb-2 {
    padding: 0px 0px;
    font-family: 'Montserrat';
    justify-content: initial;
}
.col-md-12.seasional-img.fest-overlay .overlay {
    width: 100% !important;
    border-radius: 5px;
}
}
@media only screen and (min-width: 600px) {

.col-md-2.safe-border.text-center img {
    max-width: 20%;
}


}
@media only screen and (min-width: 768px) {
    .col-md-12.seasional-img.fest-overlay .overlay {
    width: 100% !important;
    border-radius: 5px;
}
a.Arrivals-bx::before {

    content: "";
    position: absolute;
     height: 250px;
width: 23.5%;
    border-radius: 9px;
    z-index: 999999999;
    opacity: 0.3;
    visibility: hidden;
    background-color: #eecc4e;
    -webkit-transform: scale(0);
    -ms-transform: scaleY(0);
    transform: scaleY(0);
    -webkit-transition: .3s ease;
    transition: .3s ease;
    box-shadow: 2px 2px 2px aliceblue;
}
#mycarousel-next{
    position: absolute;
    right: 20px;
    top: 0;
    bottom: 0;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 5%;
    padding: 0;
    color: #fff;
    text-align: center;
    background: none;
    background-color: #ac2626;
    border: 0;
    opacity: 1.5;
    transition: opacity 1.15s ease;
    border-bottom-right-radius: 14px;
border-top-right-radius: 14px;
}

}
#myCarousel {
    margin-top: 50px;
    padding-right:70px;
    background-color: #fff;

}
#myCarousel .carousel-item {
   
    box-shadow: 1px 4px 1px 2px  #eee;
}


#myCarousel #myCarousel-item h4 {
    font-size: 18px;
    margin: 10px 0;
}
#myCarousel #myCarousel-item .btn {
    color: #333;
    border-radius: 0;
    font-size: 11px;
    text-transform: uppercase;
    font-weight: bold;
    background: none;
    border: 1px solid #ccc;
    padding: 5px 10px;
    margin-top: 5px;
    line-height: 16px;
}
#myCarousel #myCarousel-item .btn:hover, #myCarousel #myCarousel-item .btn:focus {
    color: #fff;
    background: #000;
    border-color: #000;
    box-shadow: none;
}
#myCarousel #myCarousel-item .btn i {
    font-size: 14px;
    font-weight: bold;
    margin-left: 5px;
}
#myCarousel .thumb-wrapper {
    text-align: center;
    background-color: #fff;
    box-shadow: 1px 4px 1px 2px #eee;
    border: 1px solid #eee;
}
#myCarousel .thumb-content {
    padding: 5px;
}

#myCarousel-control-prev i, #myCarousel-control-next i {
    font-size: 30px;
    position: absolute;
    top: 50%;
    display: inline-block;
    margin: -16px 0 0 0;
    z-index: 5;
    left: 0;
    right: 0;
    color: rgba(0, 0, 0, 0.8);
    text-shadow: none;
    font-weight: bold;
}
#myCarousel-control-prev i {
    margin-left: -3px;
}
#myCarousel-control-next i {
    margin-right: -3px;
}
#myCarousel .item-price {
    font-size: 13px;
    padding: 2px 0;
}

#myCarousel .item-price span {
    color: #ac2626;
    font-size: 110%;
}   
#myCarousel #myCarousel-indicators {
    bottom: -50px;
}
#myCarousel-indicators li, #myCarousel-indicators li.active {
    width: 10px;
    height: 10px;
    margin: 4px;
    border-radius: 50%;
    border-color: transparent;
    border: none;
}
#myCarousel-indicators li { 
    background: rgba(1, 0, 0, 0.2);
}
#myCarousel-indicators li.active {  
    background: rgba(1, 0, 0, 0.6);
}

.img-fluid {
    max-width: 100%;
    height: 150px;
    object-fit: cover;
    object-position: 50% 50%;
}
a.thumb-content {
    padding: 5px;
   text-align: center;
    line-height: 30px;
    border-radius: 2px;
   text-align: center;
   color: black;
   text-decoration: none;
}
.testimonial-section {
   border-radius: 16px;

}

.col-md-4.crop-img img {
    max-width: 80%;
}
.cs-testimonial {
    padding-top: 2rem;
    padding-left: 1rem;
    padding-right: 1rem;
}
 .srjeweller-text h3 {
    font-size: 30px;
    text-align: center;
}
#myCarousel .thumb-wrapper .img-box{
   padding-top: 13px;
}
#mycarousel1-next{
    color: black;
    width: 5%;
}
#mycarousel1-prev{
    color: black;
    width: 5%;
}
.testimonial-heading {
    margin-bottom: 3rem;
    margin-top: 2rem;
}
</style>
@php
            use App\Category;
                    $lamp = Category::where('id', '2')->where('status', 'Active')->first();
                    $pooja = Category::where('id', '1')->where('status', 'Active')->first();
                    $cups = Category::where('id', '4')->where('status', 'Active')->first();
                    $idols = Category::where('id', '3')->where('status', 'Active')->first();
                    $essentials = Category::where('id', '5')->where('status', 'Active')->first();
                    $seasonal = Category::where('id', '6')->where('status', 'Active')->first();
                    $toys = Category::where('id', '7')->where('status', 'Active')->first();
                    $gifts = Category::where('id', '6')->where('status', 'Active')->first();
                    $combo = Category::where('id', '8')->where('status', 'Active')->first();
                    use App\Settings;
                    $settings = Settings::orderBy('id', 'desc')->limit(1)->first();
            @endphp
                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">
   
   
     <div class="carousel-item active">

      <img  src="{{url('/assetsnew/img/banners/dining.jpg')}}" width="100%" height="100%">
    </div>
     <div class="carousel-item">
      <img  src="{{url('/assetsnew/img/banners/ganesh.jpg')}}" width="100%" height="100%">
    </div>
   
     <div class="carousel-item">
      <img  src="{{url('/assetsnew/img/banners/kerala lamp.jpg')}}" width="100%" height="100%">
    </div>
      <div class="carousel-item">
      <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $pooja->slug, 'sub_slug' => 'all' ]) }}"><img  src="{{url('/assetsnew/img/banners/pooja set.jpg')}}" width="100%" height="100%"></a>
    </div>
     <div class="carousel-item">
      <img  src="{{url('/assetsnew/img/banners/vilakku.jpg')}}" width="100%" height="100%">
    </div>
      <div class="carousel-item">
      <img  src="{{url('/assetsnew/img/banners/gold Banner.jpg')}}" width="100%" height="100%">
    </div>
     <div class="carousel-item ">
      <img src="{{url('/assetsnew/img/banners/diamond.jpg')}}" width="100%" height="100%">
    </div>
   
    
  </div>
  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
         
            <div id="myCarousel" class="carousel slide" data-ride="carousel" data-interval="0">
                <div class="container">
            <div class="row">
        <div class="col-md-12">
            <!-- Carousel indicators -->
            <ol class="carousel-indicators">
                <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                <li data-target="#myCarousel" data-slide-to="1"></li>
                <li data-target="#myCarousel" data-slide-to="2"></li>
            </ol>   
            <!-- Wrapper for carousel items -->
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="thumb-wrapper">
                                 <div>
                        <div class="newarivals-text">
                            <h5>New Arrivals</h5>
                        </div>
                        <div class="featured-product">
                            <h5>Featured Product</h5>
                        </div>
                    </div>
                            </div>
                        </div>
                        @foreach($products as $i=>$product)
                    @php
                    $collection = $product->prices;
                    $last = $collection->last();
                    $last_price = (int)$silver_price->silver_price * (int)$last['weight'];
                        $url = route('product.details', [ 'price_id' => (@$silver_price->id ? @$silver_price->id : 'all'), 'slug' => $product->slug ]);
                        $show  =false;
                        $first = $collection->first();
                    
                    @endphp
                    <?php
                    if($last['weight']==null)
                        {
                            $price = $last['price'] ;
                        }
                        else
                        {
                            $price = (int)$first['weight'] * $silver_price->silver_price;
                        }?>
                        @if($i<3)

                        <div class="col-sm-3">
                             <a class="Arrivals-bx" href="{{ $url}}">
                            <div class="thumb-wrapper">
                               
                                <div class="img-box">
                                    <img src="{{ $product->ThumbnailUrl }}" class="img-fluid" alt="">
                                </div>
                                <div class="thumb-content" >
                                    <h6>{{ $product->name }}</h6>
                                    @if($last['weight']==null)
                                    <p class="item-price"><span>₹{{ $price }}</span></p>
                     @elseif($last['weight']!=null && $collection->count()==1)
                      <p class="item-price"><span>₹{{ $price }}</span></p>
                    @else
                     <p class="item-price"><span>₹{{ $price }} - ₹ {{$last_price}}</span></p>
                    @endif

                                 </div>   
                                                    
                            </div>
                            </a>  
                        </div>
                        @endif
                        
                        @endforeach
                    </div>
                </div>
                
                <div class="carousel-item">
                    <div class="row">
                         @foreach($products as $i=>$product)
                    @php
                    $collection = $product->prices;
                    $last = $collection->last();
                    $last_price = (int)$silver_price->silver_price * (int)$last['weight'];
                        $url = route('product.details', [ 'price_id' => (@$silver_price->id ? @$silver_price->id : 'all'), 'slug' => $product->slug ]);
                        $show  =false;
                        $first = $collection->first();
                    
                    @endphp
                    <?php
                    if($last['weight']==null)
                        {
                            $price = $last['price'] ;
                        }
                        else
                        {
                            $price = (int)$first['weight'] * $silver_price->silver_price;
                        }?>
                        @if($i>=4 && $i<=7)
                        <div class="col-sm-3">
                             <a class="Arrivals-bx" href="{{ $url}}">
                            <div class="thumb-wrapper">
                                <div class="img-box">
                                    <img src="{{ $product->ThumbnailUrl }}" class="img-fluid" alt="">
                                </div>
                                <div class="thumb-content">
                                    <h6>{{ $product->name }}</h6>
                                    @if($last['weight']==null)
                                    <p class="item-price"><span>₹{{ $price }}</span></p>
                     @elseif($last['weight']!=null && $collection->count()==1)
                      <p class="item-price"><span>₹{{ $price }}</span></p>
                    @else
                     <p class="item-price"><span>₹{{ $price }} - ₹ {{$last_price}}</span></p>
                    @endif

                                    
                                    
                                </div>                      
                            </div>
                        </a>
                        </div>
                        @endif
                        @endforeach
                       
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row">
                         @foreach($products as $i=>$product)
                    @php
                    $collection = $product->prices;
                    $last = $collection->last();
                    $last_price = (int)$silver_price->silver_price * (int)$last['weight'];
                        $url = route('product.details', [ 'price_id' => (@$silver_price->id ? @$silver_price->id : 'all'), 'slug' => $product->slug ]);
                        $show  =false;
                        $first = $collection->first();
                    
                    @endphp
                    <?php
                    if($last['weight']==null)
                        {
                            $price = $last['price'] ;
                        }
                        else
                        {
                            $price = (int)$first['weight'] * $silver_price->silver_price;
                        }?>
                        @if($i>7 && $i<=11)
                        <div class="col-sm-3">
                             <a class="Arrivals-bx" href="{{ $url}}">
                            <div class="thumb-wrapper">
                                <div class="img-box">
                                    <img src="{{ $product->ThumbnailUrl }}" class="img-fluid" alt="">
                                </div>
                                <div class="thumb-content">
                                    <h6>{{ $product->name }}</h6>
                                    @if($last['weight']==null)
                                    <p class="item-price"><span>₹{{ $price }}</span></p>
                     @elseif($last['weight']!=null && $collection->count()==1)
                      <p class="item-price"><span>₹{{ $price }}</span></p>
                    @else
                     <p class="item-price"><span>₹{{ $price }} - ₹ {{$last_price}}</span></p>
                    @endif

                                    
                                    
                                </div>                      
                            </div>
                        </a>
                        </div>
                        @endif
                        @endforeach
                       
                    </div>
                </div>
                  <div class="carousel-item">
                    <div class="row">
                         @foreach($products as $i=>$product)
                    @php
                    $collection = $product->prices;
                    $last = $collection->last();
                    $last_price = (int)$silver_price->silver_price * (int)$last['weight'];
                        $url = route('product.details', [ 'price_id' => (@$silver_price->id ? @$silver_price->id : 'all'), 'slug' => $product->slug ]);
                        $show  =false;
                        $first = $collection->first();
                    
                    @endphp
                    <?php
                    if($last['weight']==null)
                        {
                            $price = $last['price'] ;
                        }
                        else
                        {
                            $price = (int)$first['weight'] * $silver_price->silver_price;
                        }?>
                        @if($i>=9 && $i<=13)
                        <div class="col-sm-3">
                             <a class="Arrivals-bx" href="{{ $url}}">
                            <div class="thumb-wrapper">
                                <div class="img-box">
                                    <img src="{{ $product->ThumbnailUrl }}" class="img-fluid" alt="">
                                </div>
                                <div class="thumb-content">
                                    <h6>{{ $product->name }}</h6>
                                    @if($last['weight']==null)
                                    <p class="item-price"><span>₹{{ $price }}</span></p>
                     @elseif($last['weight']!=null && $collection->count()==1)
                      <p class="item-price"><span>₹{{ $price }}</span></p>
                    @else
                     <p class="item-price"><span>₹{{ $price }} - ₹ {{$last_price}}</span></p>
                    @endif

                                    
                                    
                                </div>                      
                            </div>
                        </a>
                        </div>
                        @endif
                        @endforeach
                       
                    </div>
                </div>
            </div>
            <!-- Carousel controls -->
          
            <a class="carousel-control-next" href="#myCarousel" id="mycarousel-next" data-slide="next">
                <i class="fa fa-angle-right"></i>
            </a>
        </div>
        </div>
    </div>
    
        
    </div>
<div class="finest-text-collection">
    <div class="container">
        <div class="row" >
            <div class="col-md-7 finest-text">
                <p>We make timeless pieces of antique jewellery. Our collection offers a wide choice of magnificent antique pieces of exquisite designs.
Exceptionally fashionable & trendy designs to make you look beautiful every day. Our collection offers a wide choice of magnificent antique pieces of exquisite designs.</p>
            </div>
            <div class="col-md-4 jew-house">
                <h6>Welcome to the  <span>World of</span> Enchantment</h6>
                <div class="cs-jwbtn"><a href="{{ url('about-us') }}">Read More <img src="{{url('/assetsnew/img/arrow.png')}}" alt=""></a></div>
            </div><br><br>
            
        </div>
    </div>
</div>
<!--jews-collection-->
<div class="jews-collection">
    <div class="container">
        <div class="row">
            <div class="col-md-12 pt-2 pb-1">
                <div class="collection-text text-center">
                    <h3>Shop By <span>Collections</span></h3>
                    <p>Our Collections are inspired by eternal artistry that is deep rooted in our culture and tradition.</p>
                </div>
            </div>
        </div>
        
                
       <div class="row festivals mb-2">
            <div class="col-md-6 fest-overlay">
                <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $pooja->slug, 'sub_slug' => 'all' ]) }}" class="collect-img"><img src="{{url('/assetsnew/img/shopByCollection/Pooja Set.jpg')}}" alt="">
                <div class="overlay"><h5>Pooja Collections</h5></div></a>
            </div>
            <div class="col-md-6 fest-overlay">
                <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $lamp->slug, 'sub_slug' => 'all' ]) }}" class="collect-img"><img src="{{url('/assetsnew/img/shopByCollection/lamp.jpg')}}" alt="">
                <div class="overlay" ><h5>Lamps & Agal Collections</h5></div></a>
            </div>
        </div>
        <div class="row festivals mb-5">
            <div class="col-md-6 fest-overlay">
                <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $essentials->slug, 'sub_slug' => 'all' ]) }}" class="collect-img"><img src="{{url('/assetsnew/img/shopByCollection/Silver Essentials.jpg')}}" alt="">
                <div class="overlay"><h5>Silver Essentials</h5></div></a>
            </div>
            <div class="col-md-6 fest-overlay">
                <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $toys->slug, 'sub_slug' => 'all' ]) }}" class="collect-img"><img src="{{url('/assetsnew/img/shopByCollection/Baby Gifts.jpg')}}" alt="">
                <div class="overlay"><h5>Toys Collections</h5></div></a>
            </div>
        </div>
        <div class="row festivals mb-5">
            <div class="col-md-6 fest-overlay">
                <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $idols->slug, 'sub_slug' => 'all' ]) }}" class="collect-img"><img src="{{url('/assetsnew/img/shopByCollection/Idols.jpg')}}" alt="">
                <div class="overlay"><h5>Idols Collections</h5></div></a>
            </div>
            <div class="col-md-6 fest-overlay">
                <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $cups->slug, 'sub_slug' => 'all' ]) }}" class="collect-img"><img src="{{url('/assetsnew/img/shopByCollection/Cups_and_Tumbler.jpg')}}" alt="">
                <div class="overlay"><h5>Dinner Set Collections</h5></div></a>
            </div>
        </div>
        <div class="row festivals mb-5">
            <div class="col-md-6 fest-overlay">
                <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $combo->slug, 'sub_slug' => 'all' ]) }}" class="collect-img"><img src="{{url('/assetsnew/img/shopByCollection/silver.jpg')}}" alt="">
                <div class="overlay"><h5>Silver Combo Collections</h5></div></a>
            </div>
            <div class="col-md-6 fest-overlay">
                <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $gifts->slug, 'sub_slug' => 'all' ]) }}" class="collect-img"><img src="{{url('/assetsnew/img/shopByCollection/Silver Combo.jpg')}}" alt="">
                <div class="overlay"><h5>Silver Baby Gifts & Coins Collections</h5></div></a>
            </div>
        </div>
    </div>
</div>
<!--Join Our Chit Scheme-->
<div class="Join Our Chit Scheme" style="background-color: #f6f6f6;">
        <div class="scheme-text text-center">
            <h4>Join Our Saving <span>Scheme</span></h4>
        </div>
    <div class="container">
        <div class="row festivals mb-0">
            <p style="text-align:justify">OSR Savings Flexi Plan is one of the best options to purchase and accumulate gold or silver. This is a twelve months scheme where you need to select the plan for participating in this scheme. You have two options, value-based option or weight-based option for both gold and silver. Our schemes build your gold & silver assets and creates financial stability. Systematic investment in gold & silver at regular intervals helps to build commitment and discipline in customers and thereby enjoy fruits of wealth through planned strategy.</p>
        </div>
        <div class="jwellery-btn join-btn text-center">
            <a href="{{ route('osr-saving-scheme') }}" tabindex="0">Join Now</a>
        </div>
    </div>
</div>
<!--Seasonal Collections-->
<div class="Seasonal-Collections">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="seasonal-text text-center">
                    <h3>Seasonal <span>Collections</span></h3>
                    <p>Offering you the finest ornaments,
                        designed with taste</p>
                </div>
            </div>
            <div class="col-md-12 seasional-img fest-overlay">
                          <div id="carouselExampleIndicators1" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators1" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators1" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators1" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $seasonal->slug, 'sub_slug' => 'all' ]) }}"><img src="{{url('/assetsnew/img/seasonalposters/necklance.jpg')}}" alt="">
                <div class="overlay"></div></a>
    </div>
   
     <div class="carousel-item">
     <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $seasonal->slug, 'sub_slug' => 'all' ]) }}"><img src="{{url('/assetsnew/img/seasonalposters/pre Pongal.jpg')}}" alt="">
                <div class="overlay"></div></a>
    </div>
     <div class="carousel-item">
     <a href="{{ route('products', [ 'menu' => 'categories', 'slug' => $seasonal->slug, 'sub_slug' => 'all' ]) }}"><img src="{{url('/assetsnew/img/seasonalposters/Temple Kavasam works undertaken.jpg')}}" alt="">
                <div class="overlay"></div></a>
     </div>
       <div class="carousel-item">
    <img src="{{url('/assetsnew/img/seasonalposters/season4.jpeg')}}" alt="">
                <div class="overlay"></div>
     </div>
   
    
  </div>
  <a class="carousel-control-prev" href="#carouselExampleIndicators1" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators1" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>

                
            </div>
        </div>
    </div>
</div>
<div class="cs-testimonial mb-5">
    <div class="container">
        <div class="col-md-12">
         <div class="row">
           <div class="col-md-3 place-lft pt-3">
                <div class="cs-palce clearfix">
                   <div class="fb-page" data-href="https://www.facebook.com/omsairamsilvershopjewellers/" data-tabs="timeline" data-width="" data-height="" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/omsairamsilvershopjewellers/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/omsairamsilvershopjewellers/">Om Sairam Jewellery Palace</a></blockquote></div>
                </div>
               
            </div>
            <div class="col-md-8 testimonial-section  ">
                <div class="our-testimonial text-center">
                    <div class="testimonial-heading">
                        <h4>  <span>Testimonials</span></h4>
                        <p>Offering you the finest ornaments, designed with taste</p>
                        <!---<h4>What People Say About Us</h>-->


                    </div>
                                <div id="myCarousel1" class="carousel slide" data-ride="carousel" data-interval="0">
                <div class="container">
            <div class="row">
        <div class="col-md-12">
            <!-- Carousel indicators -->
            <ol class="carousel-indicators">
                <li data-target="#myCarousel1" data-slide-to="0" class="active"></li>
                <li data-target="#myCarousel1" data-slide-to="1"></li>
                <li data-target="#myCarousel1" data-slide-to="2"></li>
            </ol>   
            <!-- Wrapper for carousel items -->
            <div class="carousel-inner" style="padding-bottom: 50px;">
                <div class="carousel-item active">
                    <div class="row">
                        <div class="col-sm-1">
                            </div>
                        <div class="col-sm-5">
                     <p>I loved their service. Product was exactly how it’s shown. They packed in no time after the payment. I am very happy with the product and the service. I will definitely do more purchases from them. Note: I stay in Hyderabad and I received through speed post in 3 working days.  </p>
                                <h6>Divya, Hyderabad</h6>
                            </div>
                           
                             <div class="col-sm-5">
                     <p>I bought panchapathiram uthrini online at Om Sairam Jewellery Palace . Perfect size and best price according to my requirements. The packing was excellent and reached me on time . I appreciate the Customised approach 👏</p>
                                <h6>Nithya Vasu Chennai</h6>
                            </div>
                            <div class="col-sm-1">
                            </div>
                        </div>
                </div>
                
                <div class="carousel-item" >
                     <div class="row">
                        <div class="col-sm-1">
                            </div>
                        <div class="col-sm-5">
                    <p>The cup is very nice. Customer service is very good. I would buy more silverware in this shop. Thank you.</p>
                                <h6>Indu Prakash, Chennai</h6>
                            </div>
                            
                             <div class="col-sm-5">
                     <p>The product is very beautiful one.The product is as same as shown
I would like to purchase more from your shop . The Customer friendly service.</p>
                                <h6>Shwetha Shetty</h6>
                            </div>
                            <div class="col-sm-1">
                            </div>
                        </div>
                </div>
                <div class="carousel-item">
                     <div class="row">
                        <div class="col-sm-1">
                            </div>
                        <div class="col-sm-5">
                   <p>Awesome product and fast delivery than expected.The package is good .Thanks for your quick delivery.</p>
                                <h6>Shwetha Shetty</h6>
                            </div>
                            
                             <div class="col-sm-5">
                     
                            </div>
                        </div>
                  
                </div>
                 
            </div>
            <!-- Carousel controls -->
            <a class="carousel-control-prev" href="#myCarousel1" id="mycarousel1-prev" data-slide="next">
                <i class="fa fa-angle-left"></i>
            </a>
            <a class="carousel-control-next" href="#myCarousel1" id="mycarousel1-next" data-slide="next">
                <i class="fa fa-angle-right"></i>
            </a>

        </div>
        </div>
    </div>
    
        
    </div>
              
                </div>
            </div>
        <!---</div>-->
        </div>
    </div>
</div>
</div>
<!-- trust-safe -->
<div class="trust-safe">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="safe-mode mb-5">
                    <div class="row">
                        <div class="col-md-4 safe mt-4">
                            <h6 class="text-center">Trust is Safe</h6>
                            <p class="text-center">Offering you the finest ornaments, designed with taste
                            </p>
                        </div>
                        <div class="col-md-2 safe-border text-center">
                            <img src="{{url('/assetsnew/img/necklace (3).png')}}" alt="">
                            <div class="safe-text">
                                <p>Customize Jewellery</p>
                            </div>
                        </div>
                        <div class="col-md-2 safe-border text-center">
                            <img src="{{url('/assetsnew/img/earth.png')}}" alt="">
                            <div class="safe-text">
                                <p>Shiping <br> worldwide</p>
                            </div>
                        </div>
                        <div class="col-md-2 safe-border text-center">
                            <img src="{{url('/assetsnew/img/reliability.png')}}" alt="" class="pl-2 pt-3">
                            <div class="safe-text">
                                <p>75 Years <br> Trust</p>
                            </div>
                        </div>
                        <div class="col-md-2 safe-border text-center">
                            <img src="{{url('/assetsnew/img/price-tag.png')}}" alt="">
                            <div class="safe-text">
                                <p>Transparent Lowest Price</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--make-to-order-->

<div class="sr-jeweller">
    <div class="container">
        <div class="row pb-5 pt-5">
            <div class="col-md-4 crop-img">
                <img src="{{url('/assetsnew/img/Layer 2.png')}}" alt="">
                                

            </div>
            <div class="col-md-1 crop-img">
            </div>
            <div class="col-md-7">
               <div class="row">
                    <div class="col-md-1">
                    </div>
                   
                    <div class="col-md-7">
                          <div class="srjeweller-text" style="text-align: center;">
                    <span>2021 Collections</span>
                    <h3>Make To Order</h3>
                    
                </div>
                    </div>
                </div>
                <div class="srjeweller-text">
                   
                    <p>Customized Jewellery - We make jewellery your way. You can purchase jewellery from us that are customized to your specifications. We help create the dream jewellery piece you long for. You tell us the design and we will do it for you.</p>
                    <div class="row">
                    <div class="col-md-1">
                    </div>
                   
                    <div class="col-md-7">
                               <div class="jwellery-btn1 join-btn text-center">
            <a href="{{ route('customer.make.order') }}" tabindex="0">Make to Order</a>
        </div>
                    
                </div>
                    </div>
                </div>
                
                </div>
            </div>
          
        </div>

        
    </div>
</div>


<!--store-locater-->
<div class="store-locater">
    <div class="container">
        <div class="row pb-5 pt-5">

            <div class="col-md-6">
                <div class="cs-locater" style="padding-left:20px">
                    <h4>Store Locator</h4>
                    <div  class="cs-google col-md-6">
                        <iframe width="100%" height="300" frameborder="0" scrolling="no"  
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.991054484593!2d80.2306659497048!3d13.03624121694033!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a526655437b316d%3A0xe22c27a1d2f7c219!2sOm%20Sairam%20Silver%20Shop%20Jewellers!5e0!3m2!1sen!2sin!4v1629295423866!5m2!1sen!2sin"></iframe></div>
                </div>
            </div>
            <div class="col-md-6">
                <h4>Featured Collections</h4>
                <div class="row">
                      @foreach($products as $i=>$product)
                      @if($i<2)
                    @php
                    $collection = $product->prices;
                    $last = $collection->last();
                    $last_price = (int)$silver_price->silver_price * (int)$last['weight'];
                        $url = route('product.details', [ 'price_id' => (@$silver_price->id ? @$silver_price->id : 'all'), 'slug' => $product->slug ]);
                        $show  =false;
                        $first = $collection->first();
                    
                    @endphp
                    <?php
                    if($last['weight']==null)
                        {
                            $price = $last['price'] ;
                        }
                        else
                        {
                            $price = (int)$first['weight'] * $silver_price->silver_price;
                        }?>
                    <div class="col-md-6 update
                    ">
                     <div class="card">
  <img src="{{ $product->ThumbnailUrl }}" class="card-img-top" alt="..." height="280px">
  <div class="card-body">
    <h6 class="card-title">{{ $product->name }}</h6>
    <a href="{{$url}}" class="btn btn-link" >View More</a>
  </div>
</div>
                    </div>
                    @endif
                    @endforeach
                   
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal" tabindex="-1" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <img src="{{url('/assetsnew/img/8410e2dd-1c98-48d7-a5cc-1826b59401df.JPG')}}" width="100%" height="100%">
      </div>
     
    </div>
  </div>
</div>
                   <div id="fb-root"></div>

<script type="text/javascript" src="{{ url('assetsnew/js/jquery-2.2.3.min.js')}}"></script>

<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v12.0" nonce="n7vawa4e"></script>
<script>
// $(document).ready(function ()
// {
//          ShowDialog(true);
        
// });
// function ShowDialog(modal) {
//    setTimeout(function(){
//        $('#myModal').modal('show');
//    });
// }

// function HideDialog() {
//      $('#myModal').modal('hide');
// }

</script>

@endsection