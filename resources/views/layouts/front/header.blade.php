<style>
.cont{
    width: 100%;
    overflow: hidden;
}

.scorri{
    position: relative;
    display: flex;
    width: 100%;
    justify-content: space-between;
}

.tithome{
    animation-name: marquee;
    animation-duration: 20s;
    animation-iteration-count: infinite;
    animation-timing-function: linear;
    flex-shrink: 0;
}

.tithome li{
    width: fit-content;
    display: inline-block;
    list-style: none;
    line-height:40px;
    font-size: 20px;
     -moz-transform: translateX(100%);
            -webkit-transform: translateX(100%);
            transform: translateX(100%);
            -moz-animation: scroll-left 2s linear infinite;
            -webkit-animation: scroll-left 2s linear infinite;
            animation: scroll-left 20s linear infinite;
}

@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-100%); }
}
#content {
  width: 100%;
  position: relative;
  margin-right: 0;
}
@media (max-width: 991.98px) {
    
    #desktop_search{
        display: none !important;

}
#desktop_img{
    display: none !important;
}
 #mobile_mno{
        display: block !important;
        text-align: right;
    }
.mobile_search{
    display: flex !important;
    width: 90% !important;;
}  
#mobile_list {
    display: flex !important;
    list-style: none;
}
#mobile_list1 {
    display: flex !important;
    list-style: none;
    padding-left: 25%;
}
.navbar-light .navbar-brand {
    margin-right: 2rem;
}
}
/* Sidebar Styles */

#sidebar {
  z-index: 1000;
  height: max-content;
  overflow-y: auto;
  background: #f2b80c;
  -webkit-transition: all 0.5s ease;
  -moz-transition: all 0.5s ease;
  -o-transition: all 0.5s ease;
  transition: all 0.5s ease;
}

#sidebar header {
  background-color: #263238;
  font-size: 20px;
  line-height: 52px;
  text-align: center;
}

#sidebar  a {
  color: #fff;
  display: block;
  text-decoration: none;
}

#sidebar header a:hover {
  color: #fff;
}

#sidebar .nav{
  
}

#sidebar .nav a{
  background: none;
  color: #fff;
  font-size: 14px;
  padding: 10px 24px;
  font-weight: bold;
}

#sidebar .nav a:hover{
  background: none;
  color: #fff;
}

#sidebar .nav a i{
  margin-right: 16px;
}
.cs-btn > .wpcf7-form-control {
    position: absolute;
    bottom: 41%;
    left: 67%;
    padding: 5px 10px;
    background: #a12123;
    border: none;
    color: white;
    outline: none;
}
.jew-banner1.product-listing {
    margin-bottom: 65rem;
}

@media (max-width: 767.98px) {  
#desktop_search{
        display: none !important;

}
#desktop_img{
    display: none !important;
}
 #mobile_mno{
        display: block !important;
        text-align: right;
    }
.mobile_search{
    display: flex !important;
    width: 90% !important;;
}  
#mobile_list {
    display: flex !important;
    list-style: none;
}
#mobile_list1 {
    display: flex !important;
    list-style: none;
    padding-left: 25%;
}
.navbar-light .navbar-brand {
    margin-right: 2rem;
}
}
@media (min-width:600px) { 

.jew-banner1.product-listing {
    margin-bottom: 65rem;
}
.navbar-toggler {

    margin-right: 15px;
}
nav.navbar.navbar-dark .nav-link:hover {
    color: #f4e172 !important;
}
.nav-link::before {
  transition: 300ms;
  height: 3px;
  content: "";
  position: absolute;
  background-color: gold;
}

nav.navbar.navbar-light  .nav-link:hover {
  
    color: #fff !important;
     display: inline-block;
    margin: 0 10px;

}
}
@media (max-width:600px) { 
cs-skar.sriram.mb-3 {
    max-width: 410px;
}
.jew-banner1.product-listing {
    margin-bottom: 65rem;
}
.navbar-toggler {

    margin-right: 15px;
}
nav.navbar.navbar-dark  .nav-link:hover {
    color: #f4e172 !important;
    border-bottom: 2px solid #f4e172;
}
}
nav.navbar.navbar-dark .active .nav-link {
    color: #f4e172 !important;
}
nav.navbar.navbar-dark  .nav-link {
    color: #fff !important;
     display: inline-block;
    margin: 0 10px;
}
nav.navbar.navbar-dark  .nav-link {
    color: #fff !important;
     display: inline-block;
    margin: 0 10px;
}
nav.navbar.navbar-light  .nav-link {
  
     display: inline-block;
    margin: 0 10px;

}
.scroll-top {
    width: 40px;
    height: 40px;
    font-size: 16px;
    color: #fff;
    text-align: center;
    line-height: 40px;
    opacity: 0;
    transition: transform 0.3s, visibility 0.3s, opacity 0.3s;
    transform: translateY(40px);
    background-color: #c72525;
}
.scroll-top.show {
    visibility: visible;
    opacity: 1;
    transform: translateY(0);
}
.mobile_search {
    position: relative;
    display: none;
    flex-wrap: wrap;
    align-items: stretch;
    width: 100%;
}
#mobile_list {
    display: none;
    }
    #mobile_list1 {
    display: none;
    }
    .navbar-brand{
        display: block;
    }
    #mobile_mno{
        display: none;
    }

    
        @-moz-keyframes scroll-left {
            0% {
                -moz-transform: translateX(100%);
            }
            100% {
                -moz-transform: translateX(-100%);
            }
        }
        
        @-webkit-keyframes scroll-left {
            0% {
                -webkit-transform: translateX(100%);
            }
            100% {
                -webkit-transform: translateX(-100%);
            }
        }
        
        @keyframes scroll-left {
            0% {
                -moz-transform: translateX(100%);
                -webkit-transform: translateX(100%);
                transform: translateX(100%);
            }
            100% {
                -moz-transform: translateX(-100%);
                -webkit-transform: translateX(-100%);
                transform: translateX(-100%);
            }
        }
      }
   .navbar {

    background-color: #c72525;
  border-bottom: 1px solid #BBBBBB;
}

.nav-link {
  text-decoration: none;
  color: white;
  padding: 20px 0px;
  margin: 0px 20px;
  display: inline-block;
  position: relative;
}

.nav-link:hover {
  opacity: 1;
  color:gold;
}

.nav-link::before {
  transition: 300ms;
  height: 3px;
  content: "";
  position: absolute;
  background-color: gold;
}

.text-nowrap::before {
  width: 0%;
  bottom: 10px;
}

.text-nowrap:hover::before {
  width: 100%;
}   
</style><!--First navbar-->
   <nav class="navbar navbar-expand-lg 
                navbar-light justify-content-center" style="background-color:#f8f9fa;">
                <a class="navbar-brand" href="/" ><img src="{{url('/assetsnew/img/Vector Smart Object.png')}}" alt="" width="80px" id="desktop_img"></a>
   <ul id="mobile_list">
        <li><a class="navbar-brand"  href="/" ><img src="{{url('/assetsnew/img/Vector Smart Object.png')}}" alt="" width="80px"></a></li>
       
     <li>
        <form action="{{ route('product.search') }}" class="d-flex pt-4">
         <div class="input-group mb-3 mobile_search"> <input type="text"  name="search"  class="form-control input-text" placeholder="Search" aria-label="Recipient's username" aria-describedby="basic-addon2">
                <div class="input-group-append"> <button class="btn btn-outline-warning btn-lg" type="submit"><i class="fa fa-search"></i></button> </div>
            </div>
             </form></li>
        <li class="pt-4"> <a class="nav-link" href="{{ route('contact-us') }}"><img src="{{url('/assetsnew/img/phone-g827e2650d_1920.png')}}"  width="42px" alt=""></a></li>
    </ul>
        
  
        <div class="collapse navbar-collapse" 
                id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto flex-nowrap">
                
                 <li class="nav-item" id="desktop_search">
                    <div class="header-form">
                                <form action="{{ route('product.search') }}" class="d-flex pt-4">
                                <input class="form-control" type="search" name="search" placeholder="Search" aria-label="Search">
                                <button class="btn btn-danger" type="submit"><i class="fa fa-search"></i></button>
                              </form>
                              </div>
                              </li>
                <li class="nav-item  mt-4">
                    <a href="tel:+91-7708822875" class="nav-link " aria-current="page" style="font-weight:bold;color:black;font-size: 15px !important;"><i class="fa fa-phone"></i>+91 82208 32758 <span>(INDIA)&nbsp;</span></a>
                </li>
                <li class="nav-item  mt-2">
                   <a class="nav-link" href="{{ route('cart') }}"><img src="{{url('/assetsnew/img/cart3.png')}}"  width="52px" alt=""></a>
                </li>
                <li class="nav-item  mt-2">
                   @if(Auth::user())
                                <a  class="nav-link  mt-3" href="{{ route('customer.profile') }}">
                          
                                    <span>{{ Auth::user()->name }}</span>
                                </a>
                            @else
                                <a class="nav-link" href="{{ route('login') }}">
                                    <img src="{{url('/assetsnew/img/user.png')}}"   width="52px" alt="">
                                </a>
                            @endif
                </li>
                <li class="nav-item  mt-2">
                   <a class="nav-link" href="{{ route('osr-saving-scheme') }}"><img src="{{url('/assetsnew/img/inr.png')}}"  width="52px" alt=""></a>
                </li>
                  <li class="nav-item  mt-4">
                   <a class="nav-link" href="https://api.whatsapp.com/send?phone=+91 8220832758" ><i class="fa fa-whatsapp" style="font-size: 36px;background-color: #f8f9fa;color: #25D366;"></i></a>
                </li>
               
            </ul>
  
            
        </div>
    </nav>
  <div class="marquee">
     <?php
        $dt = \Carbon\Carbon::now();
        $today =  $dt->toDateString();
     
        $coupon = App\PromoCode::where('end_date','>=',$today)->first();

    ?>
     <div class="cont">
<div class="scorri">
  <ul class="tithome">
    <li> Apply Coupon Code OSRSILVER during checkout and get Discounted Price. Limited period offer</li>
  </ul>
</div>
</div>
    </div>
    <nav class="navbar navbar-expand-lg 
        navbar-dark" style="background-color:#c72525;">
          <a class="navbar-brand"  href="/" style="height:80px"><img src="{{url('/assetsnew/img/Vector Smart Object.png')}}" alt="" width="80px" style="display: none;"></a>
               <ul id="mobile_list1">
        <li class="pt-3"><a class="nav-link" href="{{ route('cart') }}"><img src="{{url('/assetsnew/img/cart3.png')}}"  width="42px" alt=""></a></li>
       
     <li  class="pt-3"> 
                                <a class="nav-link" href="{{ route('login') }}">
                                    <img src="{{url('/assetsnew/img/user.png')}}"   width="42px" alt="">
                                </a>
                           </li>
        <li class="pt-4"><button class="navbar-toggler ms-auto flex-nowrap" 
            type="button" data-toggle="collapse" 
            data-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup" 
            aria-expanded="false" 
            aria-label="Toggle navigation">
              
            <span class="navbar-toggler-icon"></span>
        </button></li>
    </ul>
        
        
  
        <div class="collapse navbar-collapse" 
            id="navbarNavAltMarkup">
             @php
                    use App\Category;
                    $cats = Category::orderBy('id', 'asc')->where('status', 'Active')->get();
                    use App\Settings;
                    $settings = Settings::orderBy('id', 'desc')->limit(1)->first();
                @endphp

            <ul class="navbar-nav ms-auto flex-nowrap">
                <li class="nav-item @if(request()->segment(1) == '') active @endif">
                            <a class="nav-link  text-nowrap" href="/">Home <span class="sr-only">(current)</span></a>
                          </li>
                          <li class="nav-item @if(request()->segment(1) == 'about-us') active @endif" >
                            <a class="nav-link  text-nowrap" href="{{ url('about-us') }}">About Us</a>
                          </li>
                 <li class="nav-item dropdown nav-item dropdown @if(request()->segment(2) == 'categories') active @endif">
                    <a class="nav-link dropdown-toggle" 
                        href="#" id="navbarDropdown"
                        role="button"
                        data-toggle="dropdown" 
                        aria-haspopup="true" 
                        aria-expanded="false">
                        Products
                    </a>
  
                    <div class="dropdown-menu" 
                        aria-labelledby="navbarDropdown">
                         @foreach($cats as $c => $cat)
                        <a class="dropdown-item" href="{{ route('products', [ 'menu' => 'categories', 'slug' => $cat->slug, 'sub_slug' => 'all' ]) }}">{{ $cat->category }}</a>
                        @endforeach
                          
                      
                    </div>
                </li>
                <li class="nav-item @if(request()->segment(1) == 'know-your-silver') active @endif">
                            <a class="nav-link text-nowrap"  href="{{ route('know-your-silver') }}" >Know Your Silver</a>
                          </li>
                         
                         <li class="nav-item @if(request()->segment(1) == 'osr-saving-scheme') active @endif">
                            <a class="nav-link  text-nowrap" href="{{ route('osr-saving-scheme') }}">OSR Saving Scheme
                            </a>
                          </li>
                           <li class="nav-item @if(request()->segment(1) == 'contact-us') active @endif">
                            <a class="nav-link  text-nowrap" href="{{ route('contact-us') }}">Contact Us</a>
                          </li>
            </ul>
        </div>
    </nav>
  

      <?php
        $dt = \Carbon\Carbon::now();
        $today =  $dt->toDateString();
        $today =  date('d/m/Y');
        $product_price = App\cfgGoldSilverPrice::orderby('id','desc')->first();

    ?>
       
     <div class="cont">
<div class="scorri">
  <ul class="tithome">
    <li> Today's gold price 22 carat - {{$product_price->gold_price}} per gram, silver price - {{$product_price->silver_price}} per gram - Updated on  {{$product_price->fetch_date}}</li>
  </ul>
</div>
</div>