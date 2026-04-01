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
             <div class="col-md-3">
            </div>
            
            <div class="col-md-5">
                <div class="pt-3">
                     <a href="{{route('login')}}" class="btn btn-primary btn-block">Login As User</a>
                </div>
                 <div class="pt-3">
                      <a href="{{route('guest.login')}}" class="btn btn-primary btn-block">Login As Guest</a>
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