<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title>OSR Jewellery</title>

    <meta name="keywords" content="{{ @$title }}" id="keywords" />
    <meta name="description" content="{{ @$title }}" id="description">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">


  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

	<!-- Toaster -->
		<script src="https://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
		{!! Toastr::message() !!}
		<link rel="stylesheet" href="https://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css">
		<!-- Toaster -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assetsnew/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assetsnew/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assetsnew/css/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assetsnew/css/slick-theme.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assetsnew/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assetsnew/css/silver.css') }}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assetsnew/zbox-master/jquery.zbox.css') }}">

<style>

 p,h1,h2,h3,h4,h5,h6,li,span {
        -webkit-user-select: none;
        -webkit-touch-callout: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }
  


 p,h1,h2,h3,h4,h5,h6,li,span {
        -webkit-user-select: none;
        -webkit-touch-callout: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }
  
.dropdown > a:hover{
    background-color: #c72525;
    border: none;
}

ul.navbar-nav.btm-header li .dropdown-menu a:hover  {
    color: #c72525 !important;
    border: none;
}
ul.navbar-nav.btm-header li .dropdown-menu a::before  {
    color: #f4e172 !important;
    border: none;
}

.btm-header {
    background: #c72525;
    padding: 0px 0px;
    margin-left: auto;
        
}
 


        .jew-banner.product-listing {
    margin-bottom: 0;
}
 ul.top-media .fa {
   position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 20px;
  width: 40px;
  height: 40px;
  text-align: center;
  text-decoration: none;
  margin: 1px 1px;
  border-radius: 50%;
  line-height: 2px;
  text-align: center;
}

.fa:hover {
    opacity: 0.7;
}

.fa-facebook {
  background: #3B5998;
  color: white;
  text-align: center;
    position: relative;
}

.fa-twitter {
  background: #55ACEE;
  color: white;
  text-align: center;
  position: relative;
}

.fa-google-plus {
  background: #dd4b39;
  color: white;
  text-align: center;
  position: relative;
}

.fa-instagram {
  background: #125688;
  color: white;
  text-align: center;
  position: relative;
}
.fa-facebook:hover {
  background: #fff;
  color: #3B5998;
  text-align: center;
}

.fa-twitter:hover {
  background: #fff;
  color: #55ACEE;
}

.fa-google-plus:hover {
  background: #ffff;
  color: #dd4b39;
}

.fa-instagram:hover {
  background: #fff;
  color: #125688;
}
.non-download{
    pointer-events: none;
}
 .cs-story .container{
        padding: 40px 30px !important;
   }
.feedback {
    padding-top: 0rem;
    background-image: none;
    background: #F3F3F3 0% 0% no-repeat padding-box;
}
.feedback-text.text-center.mt-3.pt-3 p {
    color: black;
    line-height: 34px;
    opacity: 1;
}

p{
    text-align:justify;
    font-family: 'Montserrat';
}
.be-sakar p {
    font-style: normal;
    font-size: 14px;
    line-height: 21px;
    font-family: 'Montserrat';
    font-weight: 400;
}
@media only screen and (max-width: 720px) {
.
        .cs-directer::before {
    content: "";
    position: absolute;
    top: 16px;
    left: 0px;
    border: 1px solid #A12123;
    min-width: 15%;
}
.cs-directer h4::before {
    content: "";
    position: absolute;
    top: 11px;
    left: 15%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}
.cs-directer::after {
    content: "";
    position: absolute;
    top: 16px;
    right: 0px;
    border: 1px solid #A12123;
    min-width: 15%;
}
.cs-directer h4::after {
    content: "";
    position: absolute;
    top: 11px;
   right: 15%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}

}

    @media only screen and (max-width: 600px) {
        .cs-directer::before {
    content: "";
    position: absolute;
    top: 16px;
    left: 0px;
    border: 1px solid #A12123;
    min-width: 15%;
}
.cs-directer h4::before {
    content: "";
    position: absolute;
    top: 11px;
    left: 15%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}
.cs-directer::after {
    content: "";
    position: absolute;
    top: 16px;
    right: 0px;
    border: 1px solid #A12123;
    min-width: 15%;
}
.cs-directer h4::after {
    content: "";
    position: absolute;
    top: 11px;
   right: 15%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}


.cs-skar.sriram.mb-3 {
    background-image: asset("assetsnew/img/Group 154.png");
    background-repeat: no-repeat;
background-size: cover;
min-width: 270px;
position: absolute;
line-height: 19px;
min-height: 51px;
transform: translate(-63px, -20px);
top: 0%;
left:11%;
padding: 10px 10px;
color: white;
font-weight: 400;
font-family: 'Montserrat';
}
.be-sakar {
    background: #F3F3F3;
    padding: 40px;
    position: relative;
    left:4%;

}
}
/*=====jew-banner==========*/

.jew-banner1{
    background-image: asset("assetsnew/img/contact.png");
    background-repeat: no-repeat;
    background-size: cover;
    height:50vh;

}

.jew-banner1 .product-listing{
    background-image: asset(../img/);
}
.btm-header {
    background: #c72525;
    padding: 0px 0px;
    margin-left: auto;
        
}

.sr-catagories1{
    background-color: #f6f6f6;
    margin-bottom: 2rem;
    margin-top:1rem;
}
.btn-primary {
    color: #fff;
    border-color: #c72525;
    background-color: #c72525;
}

@media (max-width: 767px) {



    .top-header {
     display: block;
   }


}
</style>


</head>

<body class="home">
    <!-- <div class="loading-overlay">
        <div class="bounce-loader">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
            <div class="bounce4"></div>
        </div>
    </div> -->
    <div class="page-wrapper">
        <h1 class="d-none">Thought Feast</h1>

        @include('layouts.front.header')
        @yield('content')
        @include('layouts.front.footer')
    </div>

    <!-- Scroll Top -->


</body>

<!-- Main JS File -->
<script type="text/javascript" src="{{ asset('assetsnew/js/jquery-2.2.3.min.js')}}"></script>

<script type="text/javascript" src="{{ asset('assetsnew/js/slick.js')}}"></script>
<script type="text/javascript" src="{{ asset('assetsnew/js/jquery.mycart.js')}}"></script>
<script type="text/javascript" src="{{ asset('assetsnew/js/jquery.mycart.min.js')}}"></script>


<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>

<script type="text/javascript" src="{{ asset('assetsnew/js/slick.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('assetsnew/js/bootstrap.js')}}"></script>
<script type="text/javascript" src="{{ asset('assetsnew/js/bootstrap.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('assetsnew/js/script.js')}}"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.2/jquery.min.js"></script>

  <script type="text/javascript" src="{{ asset('assetsnew/zbox-master/jquery.zbox.js')}}"></script>

</html>