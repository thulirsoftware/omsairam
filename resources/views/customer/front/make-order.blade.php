@extends('layouts.app-front')
@section('content')
<style>
.jew-banner1.product-listing {
    margin-bottom: 3rem;
}
.login-popup .tab-pane {
    padding-top: 2.8rem;
    padding-bottom: 0;
}.login-popup {
    max-width: none;    display: -ms-flexbox;
        display: flex;
        padding: 1rem;
        -ms-flex-direction: column;
        flex-direction: column;
        pointer-events: auto;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0,0,0,.2);
        border-radius: 1.1rem;
        outline: 0;
}
.tab-pane {
    line-height: 1.72;
}.social-links {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
}.fab {
    color: white;
    font-size: 25px;
}.login-popup form {
    margin-bottom: 2.3rem;
}
.fa-google-plus {
    background: none;
    color: black;
    text-align: center;
    position: relative;
}
.login-popup .btn {
    height: 2.9rem;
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
    border-color: #c72525;
    background-color: #c72525;
}
.btn-primary:hover {
    color: #fff;
    border-color: #c72525;
    background-color: #c72525;
}
.form-control {
    display: block;
    width: 100%;
    padding: .375rem .75rem;
    font-size: 1rem;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: .25rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
}label {
    display: inline-block;
    margin-bottom: .5rem;
}.form-group {
    margin-bottom: 1rem;
}
.btn-primary {
    color: #fff;
    border-color: #c72525;
    background-color: #c72525;
}
 .google {
         color:#666;
         width:100%;
         height:40px;
         text-align:center;
         outline:none;
         border: 1px solid lightgrey;
         }
         .mybtn{
         border-radius:50px;
         }
   
         .login-or {
         position: relative;
         color: #aaa;
         margin-top: 10px;
         margin-bottom: 10px;
         padding-top: 10px;
         padding-bottom: 10px;
         }
         .span-or {
         display: block;
         position: absolute;
         left: 50%;
         top: -2px;
         margin-left: -25px;
         background-color: #fff;
         width: 50px;
         text-align: center;
         }
         .hr-or {
         height: 1px;
         margin-top: 0px !important;
         margin-bottom: 0px !important;
         } .login-popup .btn {
    height: 2.9rem;
    padding: 0.3rem;
    font-size: 1.3rem;
}
</style>

 <div class="container pt-5">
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
            <div class="col-md-3">
              
            </div>
            
            <div class="login-popup col-md-6">
                <div class="form-box">
                    <h4 align="center">Make Order</h4>
                    <div class="tab-pane active" id="register">
                        <form action="{{ route('make.order.save') }}" method="post" enctype="multipart/form-data" onsubmit="return validateCaptcha()" id="orderForm">
                            <div class="form-group">
                                <label for="singin-email">Name:</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    required />
                                    @if(Session::get('form') == 'signup') 
                                        @error('name') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>


                            <div class="form-group">
                                <label for="singin-email">Mobile Number:</label>
                                <input type="tel" class="form-control" id="mobile" name="mobile" maxlength="10"  onkeypress="return onlyNumberKey(event)"
                                    required />
                                    @if(Session::get('form') == 'signup') 
                                        @error('mobile') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                             <div class="form-group">
                                <label for="singin-email">Address:</label>
                               <textarea  class="form-control" id="address" name="address" required></textarea>
                            </div>
                             <div class="form-group">
                                <label for="singin-email">Description:</label>
                               <textarea  class="form-control" id="description" name="description" required></textarea>
                            </div>
                            <div class="form-group">
                             <label for="formFile" class="form-label">Attachment</label>
  <input class="form-control" type="file" name="attachments" id="formFile" accept="image/*" required>
</div>


<div class="g-recaptcha" data-sitekey="6LdXbDIpAAAAAM6k4JbzqyFmq9XYTnhIhTLeY6ll"></div>
</br>
   <button class="btn mybtn btn-primary btn-block" type="button" onclick="validateCaptcha()">Make Order</button>

                        </form>
                        <h5 style="color:red">*Note</h5>
                        <p>&nbsp;&nbsp;All kind of Gold, Silver and Diamond products can be done via pre-order within 2 to 3 weeks</p>
                        <!-- <div class="form-choice text-center">
                            <label class="font-secondary">Sign in with social account</label>
                            <div class="social-links">
                                <a href="#" class="social-link social-facebook fab fa-facebook-f"></a>
                                <a href="#" class="social-link social-twitter fab fa-twitter"></a>
                                <a href="#" class="social-link social-google fab fa-google"></a>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
<br>
@if (count($errors) > 0)
<script type="text/javascript">
$(document).ready(function() {
    $('#exampleModal2').modal('show');
});
</script>
@endif
<script>
    function onlyNumberKey(evt) {
          
        // Only ASCII character in that range allowed
        var ASCIICode = (evt.which) ? evt.which : evt.keyCode
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
            return false;
        return true;
    }
</script>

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

<style>
.login-popup {
    max-width: none;
}
</style>

@endsection