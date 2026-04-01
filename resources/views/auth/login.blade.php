@extends('layouts.app-front')
@section('content')
<style>
    .login-popup .lost-link {
    text-align: right;
    color: #d26e4b;
    text-decoration: none;
}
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
        height: max-content;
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
.field-icon {
  float: right;
  margin-left: -25px;
  margin-top: -25px;
  position: relative;
  z-index: 2;
}

</style>

 <div class="container pt-5">
   
    @if(Request::path()!="loginAsGuest")
      <div class="row pb-5">
            <div class=" col-md-10">
                Login as a user and get benefited against life time discounted offer at wholesale prices and much more customized services
                </div>
                 <div class="col-md-2">
                    
                </div>
                
    </div>
     <div class="row pb-5">
            <div class=" col-md-10">
               Join our osr savings flexi plan online and purchase your favourite gold , silver & diamonds at wholesale prices
                </div>
              
    </div>
        <div class="row">
            <div class="login-popup col-md-5">
                <div class="form-box">
                    <h4 align="center">Login</h4>
                    <div class="tab-pane active" id="signin">
                        <form action="{{ route('login') }}" method="post">
                            <div class="form-group">
                                <label for="singin-email">Email address:</label>
                                <input type="email" class="form-control" id="singin-email" name="email"
                                    required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" value="{{old('email')}}"/>
                                    @if(Session::get('form') == 'login') 
                                        @error('email') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                            <div class="form-group">
                                <label for="singin-password">Password:</label>
                                <input type="password" class="form-control" id="singin-password"
                                    name="password" required />

                                   @if(Session::get('form') == 'signup') 
                                        @error('email') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
<span toggle="#password-field" class="fa fa-eye-slash field-icon toggle-password" id="login_pwd"></span>
                            </div>

                             
                            <button class="btn mybtn btn-primary btn-block" type="submit">Sign in</button>
                                <div class="mt-4">
                    
                    <div class="d-flex justify-content-center links">
                       <a href="{{ url('password/reset') }}"
                                    class="lost-link font-secondary">Forgot your password?</a>
                    </div>
                </div>
                            
                        </form>
                       
                      
                    </div>
                </div>
            </div>
            <div class="col-md-1">
            </div>
            <div class="login-popup col-md-5">
                <div class="form-box">
                  
                    <h4 align="center">Sign Up</h4>
                    <div class="tab-pane active" id="register">
                        <form action="{{ route('register') }}" method="post">
                            <div class="form-group">
                                <label for="singin-email">Name:</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    required  onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" value="{{old('name')}}"/>
                                    @if(Session::get('form') == 'signup') 
                                        @error('name') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>

                            <div class="form-group">
                                <label for="singin-email">Your email address:</label>
                                <input type="email" class="form-control" id="email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                     value="{{old('email')}}" required/>
                                    @if(Session::get('form') == 'signup') 
                                        @error('email') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>

                            <div class="form-group">
                                <label for="singin-email">Mobile Number:</label>
                                <input type="tel" class="form-control" id="mobile" name="mobile" maxlength="10"  onkeypress="return onlyNumberKey(event)" value="{{old('mobile')}}"
                                    required />
                                    @if(Session::get('form') == 'signup') 
                                        @error('mobile') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                            <div class="form-group">
                                <label for="singin-email">Alternative Mobile Number:</label>
                                <input type="tel" class="form-control" id="alternative_no" name="alternative_no" maxlength="10" value="{{old('alternative_no')}}"  onkeypress="return onlyNumberKey(event)"
                                     />
                                    
                            </div>
                            @if(Request::path()=="loginAsGuest")
                            <div class="form-group">
                                <label for="password">Password:</label>
                                <input type="password" class="form-control" id="password"
                                    name="password" value="Omsairam123$" disabled />
                                    @if(Session::get('form') == 'signup') 
                                        @error('password') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                                  
                            </div>
                            @else

                            <div class="form-group">
                                <label for="password">Password:</label>
                                <input type="password" class="form-control" id="password"
                                    name="password"  pattern=".{6,}" required/>
                                    @if(Session::get('form') == 'signup') 
                                        @error('password') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                                    <span toggle="#password" class="fa fa-eye-slash field-icon toggle-password1" id="login_pwd"></span>
                                    <small for="password" style="color:green">Password Must be 6 characters</small>

                            </div>
                            @endif
                            <div class="form-group pt-3">
    <label for="singin-password">Address:</label>
    <textarea class="form-control" name="address" id="address" required>{{ old('address') }}</textarea>
   
    @if(Session::get('form') == 'signup')
        @error('address')
            @if($message == 'The address field is required.') <!-- Check the specific error message for 'required' validation -->
                <span style="color:red;">Custom error message for empty address field</span>
            @else
                <span style="color:red;">{{ $message }}</span>
            @endif
        @enderror 
    @endif
</div>

                             <div class="form-group pt-3">
                                <label for="singin-password">Country :</label>
                               <select class="form-select" name="country" onchange="CountryChange(this.value)">
                                <option value="">Select Country</option>
                                <option value="India" {{ old('country') == "India" ? 'selected' : '' }}>India</option>
                                <option value="Other" {{ old('company') == "Other" ? 'selected' : '' }}>Other</option>
                               </select>
                            </div>
                            <div class="form-group pt-3">
                                <label for="singin-password"  id="companySelectLabel">Are you Company :</label>
                               <select class="form-select" id="companySelect" onchange="CompanyChange(this.value)">
                                <option value="">Select</option>
                                <option value="Y">Yes</option>
                                <option value="N">No</option>
                               </select>
                            </div>
                            <div class="form-group pt-3"  id="company_no" style="display:none">
                                <label for="company_no">Company No:</label>
                                <input type="text" class="form-control"
                                    name="company_no" maxlength="10"  onkeypress="return onlyNumberKey(event)"/>
                                    @if(Session::get('form') == 'signup') 
                                        @error('company_no') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                             <div class="form-group pt-3"  id="gst_no" style="display:none">
                                <label for="company_no">GST No:</label>
                                <input type="text" class="form-control"
                                    name="gst_no" />
                                    @if(Session::get('form') == 'signup') 
                                        @error('gst_no') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                             <div class="form-group pt-3"  id="aadhar_no" style="display:none">
                                <label for="company_no">Aadhar No:</label>
                                <input type="text" class="form-control"
                                    name="aadhar_no" maxlength="12"  onkeypress="return onlyNumberKey(event)"  />
                                    @if(Session::get('form') == 'signup') 
                                        @error('aadhar_no') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                            <div class="form-group pt-3"  id="pan_no" style="display:none">
                                <label for="company_no">Pan No:</label>
                                <input type="text" class="form-control"
                                    name="pan_no" />
                                    @if(Session::get('form') == 'signup') 
                                        @error('pan_no') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div><br>
                   
                            



                            <button class="btn mybtn btn-primary btn-block" type="submit">Sign up</button>
                        </form>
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
        @else
         <div class="row">
            <div class="col-md-3">
               </div>
            <div class="login-popup col-md-5">
                <div class="form-box">
                  
                    <h6 align="center">Please provide following details</h6>
                    <div class="tab-pane active" id="register">
                        <form action="{{ route('register') }}" method="post">
                            <div class="form-group">
                                <label for="singin-email">Name:</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    required  onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)"  value="{{old('name')}}"/>
                                    @if(Session::get('form') == 'signup') 
                                        @error('name') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>

                            <div class="form-group">
                                <label for="singin-email">Your email address:</label>
                                <input type="email" class="form-control" id="email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"  value="{{old('email')}}"  required />
                                    @if(Session::get('form') == 'signup') 
                                        @error('email') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>

                            <div class="form-group">
                                <label for="singin-email">Mobile Number:</label>
                                <input type="tel" class="form-control" id="mobile" name="mobile" maxlength="10"  onkeypress="return onlyNumberKey(event)"   value="{{old('mobile')}}"
                                    required />
                                    @if(Session::get('form') == 'signup') 
                                        @error('mobile') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                            <div class="form-group">
                                <label for="singin-email">Alternative Mobile Number:</label>
                                <input type="tel" class="form-control" id="alternative_no" name="alternative_no" maxlength="10" value="{{old('alternative_no')}}"  onkeypress="return onlyNumberKey(event)"
                                     />
                                    
                            </div>
                            <div class="form-group">
                               
                                   <input type="hidden" class="form-control" id="password"
                                    name="password" value="Omsairam123$"  />
                            </div>

                             <div class="form-group pt-3">
    <label for="singin-password">Address:</label>
    <textarea class="form-control" name="address" id="address" required>{{ old('address') }}</textarea>
   
    @if(Session::get('form') == 'signup')
        @error('address')
            @if($message == 'The address field is required.') <!-- Check the specific error message for 'required' validation -->
                <span style="color:red;">Custom error message for empty address field</span>
            @else
                <span style="color:red;">{{ $message }}</span>
            @endif
        @enderror 
    @endif
</div>
                            <div class="form-group pt-3">
                                <label for="singin-password">Country :</label>
                               <select class="form-select" name="country">
                                <option value="">Select Country</option>
                                <option value="India" {{ old('country') == "India" ? 'selected' : '' }}>India</option>
                                <option value="Other" {{ old('company') == "Other" ? 'selected' : '' }}>Other</option>
                               </select>
                            </div>
                            <div class="form-group pt-3"  id="company_no" style="display:none">
                                <label for="company_no">Company No:</label>
                                <input type="text" class="form-control"
                                    name="company_no" maxlength="10"  onkeypress="return onlyNumberKey(event)"/>
                                    @if(Session::get('form') == 'signup') 
                                        @error('company_no') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                             <div class="form-group pt-3"  id="gst_no" style="display:none">
                                <label for="company_no">GST No:</label>
                                <input type="text" class="form-control"
                                    name="gst_no" />
                                    @if(Session::get('form') == 'signup') 
                                        @error('gst_no') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                             <div class="form-group pt-3"  id="aadhar_no" style="display:none">
                                <label for="company_no">Aadhar No:</label>
                                <input type="text" class="form-control"
                                    name="aadhar_no" maxlength="12"  onkeypress="return onlyNumberKey(event)"  />
                                    @if(Session::get('form') == 'signup') 
                                        @error('aadhar_no') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                            <div class="form-group pt-3"  id="pan_no" style="display:none">
                                <label for="company_no">Pan No:</label>
                                <input type="text" class="form-control"
                                    name="pan_no" />
                                    @if(Session::get('form') == 'signup') 
                                        @error('pan_no') <span style="color:red;">{{ $message }}</span> @enderror 
                                    @endif
                            </div>
                          <br>
                   
                            



                            <button class="btn mybtn btn-primary btn-block" type="submit">Submit</button>
                        </form>
                      
                    </div>
                </div>
            </div>
        </div>

        @endif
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
<script type="text/javascript" src="{{ url('assetsnew/js/jquery-2.2.3.min.js')}}"></script>

<script>
$(document).ready(function(){
   $(".toggle-password").click(function() {
    icon = document.getElementById('icon');
    $(this).removeClass();
  
  var input = document.getElementById('singin-password');
  console.log(input);
  if (input.type == "password") {
    $(this).toggleClass("fa fa-eye field-icon");
    input.type ="text"
  } else {
    input.type ="password"
    $(this).toggleClass("fa fa-eye-slash field-icon");
  }
});

     $(".toggle-password1").click(function() {
    icon = document.getElementById('icon');
    $(this).removeClass();
  
  var input = document.getElementById('password');
  console.log(input);
  if (input.type == "password") {
    $(this).toggleClass("fa fa-eye field-icon");
    input.type ="text"
  } else {
    input.type ="password"
    $(this).toggleClass("fa fa-eye-slash field-icon");
  }
});
});
function CountryChange(country)
{
    if(country =="Other")
        {
            var z = document.getElementById("companySelectLabel");
            z.style.display = "none";
            var z = document.getElementById("companySelect");
            z.style.display = "none";
             var z = document.getElementById("aadhar_no");
            z.style.display = "none";
            var z = document.getElementById("pan_no");
            z.style.display = "none";
            var z = document.getElementById("company_no");
            z.style.display = "none";
            var z = document.getElementById("gst_no");
            z.style.display = "none";
          
        }
        else
        {
            var z = document.getElementById("companySelectLabel");
            z.style.display = "block";
            var z = document.getElementById("companySelect");
            z.style.display = "block";
          
        }
}
function CompanyChange(status)
    {
        if(status =="Y")
        {
            var z = document.getElementById("aadhar_no");
            z.style.display = "none";
            var z = document.getElementById("pan_no");
            z.style.display = "none";
            var z = document.getElementById("company_no");
            z.style.display = "block";
            var z = document.getElementById("gst_no");
            z.style.display = "block";
        }
        else if(status =="N")
        {
            var z = document.getElementById("aadhar_no");
            z.style.display = "block";
            var z = document.getElementById("pan_no");
            z.style.display = "block";
            var z = document.getElementById("company_no");
            z.style.display = "none";
            var z = document.getElementById("gst_no");
            z.style.display = "none";
        }
        else
        {
            var z = document.getElementById("aadhar_no");
            z.style.display = "none";
            var z = document.getElementById("pan_no");
            z.style.display = "none";
            var z = document.getElementById("company_no");
            z.style.display = "none";
            var z = document.getElementById("gst_no");
            z.style.display = "none";
        }
    }
</script>
<style>
.login-popup {
    max-width: none;
}
</style>

@endsection