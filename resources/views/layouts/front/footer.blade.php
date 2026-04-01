<style>
#return-to-top {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: rgb(0, 0, 0);
    background: #25D366;
    width: 50px;
    height: 50px;
    display: none;
    text-decoration: none;
    -webkit-border-radius: 35px;
    -moz-border-radius: 35px;
    border-radius: 35px;
    -webkit-transition: all 0.3s linear;
    -moz-transition: all 0.3s ease;
    -ms-transition: all 0.3s ease;
    -o-transition: all 0.3s ease;
    transition: all 0.3s ease;
    line-height: 45px;
    z-index: 99;
}
#return-to-top i {
    color: #fff;
    margin: 0;
    position: relative;
    left: 16px;
    top: 13px;
    font-size: 19px;
    -webkit-transition: all 0.3s ease;
    -moz-transition: all 0.3s ease;
    -ms-transition: all 0.3s ease;
    -o-transition: all 0.3s ease;
    transition: all 0.3s ease;
}
#return-to-top:hover {
     background: #fff;
  color: #25D366
}
#return-to-top:hover i {
    color: #fff;
    top: 5px;
}

    .fa-whatsapp {
  background: #25D366;
  color: white;
  text-align: center;
  position: relative;
}
   .fa-whatsapp:hover {
  background: #fff;
  color: #25D366;
  text-align: center;
  position: relative;
}
.copyright.text-center img {
    max-width: 100%;
}
.watsapp-mobile {
        display: none !important; /* !important is used to override the jQuery style */
    }
    .desktop-whatsapp
    {
        display: block !important;
    }
@media (max-width: 600px), (max-height 700px) {
   .watsapp-mobile {
    display: block !important;
    float: right;
    margin-top: 20px;
    margin-right: 10px;
}
.scroll-top.show {
    visibility: visible;
    opacity: 1;
    transform: translateY(0);
    margin-right: 20px;
}
 .desktop-whatsapp
    {
        display: none !important;
    }
    #return-to-top {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: rgb(0, 0, 0);
    background: #25D366;
    width: 50px;
    height: 50px;
    display: block;
    text-decoration: none;
    -webkit-border-radius: 35px;
    -moz-border-radius: 35px;
    border-radius: 35px;
    -webkit-transition: all 0.3s linear;
    -moz-transition: all 0.3s ease;
    -ms-transition: all 0.3s ease;
    -o-transition: all 0.3s ease;
    transition: all 0.3s ease;
    line-height: 45px;
   z-index: 99;
}
#return-to-top i {
    color: #fff;
    margin: 0;
    position: relative;
    left: 16px;
    top: 13px;
    font-size: 19px;
    -webkit-transition: all 0.3s ease;
    -moz-transition: all 0.3s ease;
    -ms-transition: all 0.3s ease;
    -o-transition: all 0.3s ease;
    transition: all 0.3s ease;
}
#return-to-top:hover {
   background: #25D366;
  color: #fff
}
#return-to-top:hover i {
    color: #fff;
    top: 5px;
}
}

</style>
<footer class="jew-footer  text-center">
    <div class="container">
        <div class="row mb-3">

            <div class="col-md-3">
                <div class="logo-brand  text-center">
                    <img src="{{url('/assetsnew/img/Vector Smart Object.png')}}" class="non-download" alt="" height="120px">
                </div>
            </div>
            <div class="col-md-7">
                <div class="footer-text  text-center mt-5">
                    <p>
Driven by uncompromised quality in products and services, trust and transparency, we outperform the industry standards and are the beacon of trust to our customers.
                    </p>
                </div>
            </div>
            <div class="col-md-2">
               
                <ul class="top-media mt-5 pt-3 text-center">
                    <a href="https://www.facebook.com/omsairamsilvershopjewellers/" class="fa fa-facebook" target="_blank"></a>
<a href="https://twitter.com/omsairamsilvers" class="fa fa-twitter"  target="_blank"></a>
<a href="https://www.instagram.com/omsairamsilvershopjewellers/" class="fa fa-instagram"  target="_blank"></a>
                    
                  </ul>
            </div>
        </div>
        <div class="border-top pb-5"></div>
        <div class="row">
            <div class="col-md-4">
                <div class="cs-subcribe">
                    <h6>Subcribe your Newsletter</h6>
                    <div role="form" class="wpcf7" id="wpcf7-f365-o1" lang="en-US" dir="ltr">
                    <div class="screen-reader-response">
                    <p role="status" aria-live="polite" aria-atomic="true"></p> <ul></ul></div>
                    <form action="{{url('subscription/save')}}"  method="post" class="wpcf7-form init"  data-status="init">
                   
                    
                        <div class="input-group mb-3 cs-btn">
                    <input type="text" class="form-control" style="background:#f3f3f3" name="mobile_no"  placeholder="Enter Your Mobile No" aria-label="Recipient's username" aria-describedby="button-addon2" required>
                    <button class="btn" style="background: #a12123;color:white" type="submit" value="submit" id="button-addon2">submit</button>
                  </div>
                  
                    
                    <div class="wpcf7-response-output" aria-hidden="true"></div></form></div>
                    <p>@Copyright  2021 By Jewellery. All right reserved</p>
                </div>
            </div>
            <div class="col-md-2">
                <div class="widgets">
                    <h6>Quick Links</h6>
                    <ul class="quick-links">
                        <li class="nav-items @if(request()->segment(1) == 'product-info') active @endif"><a href="{{ url('product-info') }}" class="nav-link">Product Info</a></li>
                        <li class="nav-items @if(request()->segment(1) == 'privacy-policy') active @endif"><a href="{{ url('privacy-policy') }}" class="nav-link">Privacy Policy</a></li>
                        <li class="nav-items @if(request()->segment(1) == 'terms-conditions') active @endif"><a href="{{ url('terms-conditions') }}" class="nav-link">Term Of Uses</a></li>
                        <li class="nav-items @if(request()->segment(1) == 'refund-policy') active @endif"><a href="{{ url('refund-policy') }}" class="nav-link">Return Policy</a></li>
                       
                    </ul>
                </div>
            </div>
            <div class="col-md-2">
                    <div class="widgets">
                    <h6>OSR Jewellery</h6>
                    <ul class="quick-links">
                         <li class="nav-items @if(request()->segment(1) == 'shipping-policy') active @endif"><a href="{{ url('shipping-policy') }}" class="nav-link">Shipping Policy</a></li>
                        <li class="nav-items"><a href="{{ url('about-us') }}" class="nav-link">About Us</a></li>
                        <li class="nav-items"><a href="{{ route('osr-saving-scheme') }}" class="nav-link">Saving Schemes</a></li>
                       
                        <li class="nav-items"><a href="{{ route('contact-us') }}" class="nav-link">Contact us</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="widgets">
                    <h6>Contact</h6>
                    <ul class="quick-links">
                        <li class="nav-items"><a href="#" class="nav-link"><i class="fa fa-map-marker"></i> Om Sairam Jewellery Palace,<br>
No. 3/8, Mothilal Street,<br>
T Nagar,<br>
Chennai – 600017</a></li>
                        <li class="nav-items"><a href="omsairamsilvershop33@gmail.com" class="nav-link">omsairamsilvershop33@gmail.com</a></li>
                        <li class="nav-items"><a href="Tel:+91-7708822875 (India)
                            " class="nav-link">Phone - +91 82208 32758 (India)
                        </a></li>
                        
                    </ul>
                </div>
            </div>
        </div>
                <div class="border-top pb-3"></div>

    </div>
    <div class="row">
        <div class="col-md-3">
            
        </div>
        <div class="col-md-4">
             <div class="copyright text-center">
                    <a href="#"><img src="{{url('/assetsnew/img/new-june-Payment-icons.png')}}" alt=""></a>
            </div><br>
        </div>
        <div class="col-md-2">
            </div>
         <div class="col-md-1 desktop-whatsapp">
             <ul class="top-media">
                 <h6 class="pt-2">Support&nbsp;:</h6>&nbsp;&nbsp;
                  
                   <a href="https://api.whatsapp.com/send?phone=+91 8220832758" class="fa fa-whatsapp"  target="_blank"></a>
                   </ul>

            </div>
            
            
        <div class="col-md-1">
            <a id="scroll-top" href="#top" title="Top" role="button" class="scroll-top show pull-right"><i class="fa fa-chevron-up"></i>
            </a>

        </div>
          <div class="col-md-1">
             

            </div>
        
    </div>
     <div class="row">
         <div class="col-md-1">
             </div>
          <div class="col-md-4">
               
                 <p>Powered By <a href="https://thulirsoft.com/" target="_blank" style="color:blue;text-decoration: none;">Thulirsoft</a> </p>
            </div>
         </div>
     <div class="row">
          <div class="col-md-10">
           

        </div>
          <div class="col-md-1">
               <ul class="top-media">

                   <a id="return-to-top" href="https://api.whatsapp.com/send?phone=+91 8220832758" class="fa fa-whatsapp" target="_blank"></a>
                   </ul>


            </div>
         </div>
   
</footer>
<!-- google map -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
 <script>
//Get the button
// ===== Scroll to Top ==== 
$(window).scroll(function() {
    if ($(this).scrollTop() >= 50) {        // If page is scrolled more than 50px
        $('#return-to-top').fadeIn(200);    // Fade in the arrow
    } else {
        $('#return-to-top').fadeOut(200);   // Else fade out the arrow
    }
});
$('#return-to-top').click(function() {      // When arrow is clicked
    $('body,html').animate({
        scrollTop : 0                       // Scroll to top of body
    }, 500);
});
</script>