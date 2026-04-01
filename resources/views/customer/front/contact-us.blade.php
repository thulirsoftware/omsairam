@extends('layouts.app-front')
@section('content')
<style>
.wocommerce-prodcut-contact .form-control {
    width: 90%;
   
    border-radius: 0.75rem;
}
.wocommerce-prodcut-contact {
    border-radius: 0.25rem;
}

@media (max-width: 575.98px) {
.slide-text{
        padding-left: 10px;
        padding-top: 0px;
}
.jew-banner1{
     background-size: 100% 40%;
}
.jew-banner1.product-listing {
    margin-bottom: 80rem;
}
.jew-banner1 {
    background-image: url("assetsnew/img/contact.png");
    background-repeat: no-repeat;
    background-size: cover;
    height: 250px;
}
.wocommerce-prodcut-contact
{
      padding-top:2rem;
      padding-left:2rem;
} 
.contact-map{
   padding-right: 40px;
}
}
@media (min-width: 576px) {
    
    .slide-text{
        padding-left: 10px;
padding-top: 0px;
    }
    .contact-map{
   padding-right:40px;
}
 
     .jew-banner1{
     background-size: 100% 40%;
}
.jew-banner1 {
    background-image: url("assetsnew/img/contact.png");
    background-repeat: no-repeat;
    background-size: cover;
    height: 250px;
}
.wocommerce-prodcut-contact
{
      padding-top:2rem;
      padding-left:2rem;
}
}
@media (min-width: 768px) {
   .jew-banner1 {
    background-image: url("assetsnew/img/contact.png");
    background-repeat: no-repeat;
    background-size: cover;
    height: 70vh;
} 
.wocommerce-prodcut-contact
{
      padding-top:2rem;padding-left:2rem;
}
}
.jew-banner1.product-listing {
    margin-bottom: 30rem;
}
@media (max-width: 767.98px) {
.jew-banner1.product-listing {
    margin-bottom: 78rem;
}
}
</style>
<!--jewllery-banner-->
<div class="jew-banner1 product-listing">
    <div class="container">
        <div class="row">
            <div class="col-md-12 mt-5 pt-5">
                        <div class="slide-text">
                            <h4>Contact Us</h4>
                            
                        </div>
                        
                            
                </div>
            </div>
            <div class="row mb-5">
                 @if(session('success'))
   <center> <h6 class="alert alert-success">{{session('success')}}</h6></center>
@endif
@if(session('warning'))
    <center><h6 class="alert alert-danger">{{session('warning')}}</h6></center>
@endif
            <div class="col-md-12">
                <div class="wocommerce-prodcut-contact">
            <div class="row">
            <div class="col-md-5">
                <form action="{{ route('contact') }}" method="POST" onsubmit="return validateCaptcha()" id="orderForm">

                                    @csrf
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required="">
                </div><br>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" name="mobile_number" class="form-control" maxlength="10"  onkeypress="return onlyNumberKey(event)"
                                    required required="">
                </div><br>
                <div class="form-group">
                    <label>Email Id</label>
                    <input type="email" name="email" class="form-control" required="">
                </div>
                <br>
                <div class="form-group">
                    <label>Feedback</label>
                    <textarea  name="notes" class="form-control" required=""></textarea>
                </div><br>
                <div class="form-group">
                    <div class="g-recaptcha" data-sitekey="6LdXbDIpAAAAAM6k4JbzqyFmq9XYTnhIhTLeY6ll"></div>
                    </br>
                    <input type="submit" class="btn btn-danger" onclick="validateCaptcha()" name="Submit" value="Submit" style="background-color: #fd6982;border-radius: 25px;border:1px solid #fd6982">
                </div>
            </form>
                    <div class="row" style="padding-top:2rem;padding-bottom:1rem">
                <span  style=" font-size:17px;"><p style="font-weight:600">Om Sairam Jewellery Palace</p>
Old No. 3/8, New No. 19/8,<br>
Mothilal Street,<br>
T.Nagar, Chennai – 600017.</span>
</div>
            </div>
            
            <div class="col-md-5  contact-map">
                <iframe class="d-none" width="100%" height="300" frameborder="0" scrolling="no"  
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.991054484593!2d80.2306659497048!3d13.03624121694033!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a526655437b316d%3A0xe22c27a1d2f7c219!2sOm%20Sairam%20Silver%20Shop%20Jewellers!5e0!3m2!1sen!2sin!4v1629295423866!5m2!1sen!2sin">
                            
                    </iframe>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3886.9952807362047!2d80.2286290857138!3d13.035972154501568!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTPCsDAyJzA5LjUiTiA4MMKwMTQnMDAuNiJF!5e0!3m2!1sen!2sin!4v1739453651744!5m2!1sen!2sin" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div class="row" style="padding-top:2rem;padding-bottom:1rem">
                    <p><i class="fa fa-envelope" style="color:#A12123;">&nbsp;<span style="color:black">omsairamsilvershop33@gmail.com</span></i></p>
                        
                    </div>
                    <div class="row" style="padding-bottom:1rem">

                    <p><i class="fa fa-phone" style="color:#A12123;">&nbsp;<span style="color:black;">+91-82208 32758</span></i></p>
                    </div>
                    <div class="row" style="padding-bottom:2rem;">
                        <div class="col-md-12"><i class="fa fa-clock-o" style="color:#A12123;font-size:23px;">&nbsp;<span style="color:black;">Shop Hours</span></i><br><br>
                            <p style="padding-left:1rem;font-size:14px">Monday - Saturday : 10am - 9pm</p>
                            <p style="padding-left:1rem;font-size:14px">Sunday : <span style="color:#A12123">10am - 7pm</span></p>
                            
                        </div>
                        
                        
                    </div>
                </div>
            </div>
            
                </div>
            </div>
        </div>
        </div>
    
    </div>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
    function validateCaptcha() {
        var response = grecaptcha.getResponse();

        if (response.length === 0) {
            // Captcha not verified
            alert('Please verify the captcha.');
            return false;
        } else {
            // Captcha verified, submit the form
            document.getElementById("orderForm").submit();
            return true;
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
</script>
@endsection