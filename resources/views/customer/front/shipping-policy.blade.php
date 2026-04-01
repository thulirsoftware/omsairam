@extends('layouts.app-front-1')
@section('content')
<style>
    ul.post li i::before {
color:#a12123;
opacity:0.8;
position: absolute;
    top:7px;
    right: 100%;

}
ul.post li::before {
    content: "";
    position: absolute;
    right: 100%;
}
.p-3 {
    padding: 2rem !important;
}
.cs-condition .container {
    background-color: #F3F3F3;
    max-width: 1260px;
    color: "#3c3535";
}
p{
    line-height:30px;
}
</style>
<div class="direct-message mb-4  mt-4">
    <div class="container">
        <div class="row">
					<h4 class="text-center">Shipping <span style="color:#a12123;">Policy</span></h4>
        </div>
    </div>
</div>
	<div class="row">
				    <div class="col-md-1">
				        </div>
					<div class="col-md-10">
<div class="cs-condition">
	<div class="container p-3">
                            <h6>All our products are safely packed and shipped  and will be delivered pan India by 3-7 working days.</h6>
                            <p>All our products are covered under transit insurance</p>
                            <br>
                            <h6>For International shipping it will take 3-4 weeks depending upon the location , and it will be an insured shipping. </h6>
                            <h6>If the Article value is below 5000 shipping charges 300 will be applied for PAN India  Delivery</h6>
                            <p>Customer has to give the correct details of Recipient Name (as stated in the photo identification) with complete Address, nearby landmark, pin code and contact number for hassle free delivery.</p>
                            <p>At the time of delivery, the recipient will have to provide any of the below mentioned identity proofs to collect the product, if requested by the courier agent. Customers are expected to cooperate with them to ensure safe delivery:</p>
                           <ul>
                               <li>Passport</li>
                               <li>PAN Card</li>
                               <li>Driver License</li>
                               <li>Voters ID</li>
                               <li>Aadhaar Card</li>
                           </ul>
                           <div class="pt-4">
                      <p>International Shipping Charges</p>
                           <p  style="padding-left:25px"><i class="fa fa-check" aria-hidden="true" style="color:#c72525"></i> &nbsp;0 to 2 kg – 15000 RS</p>
                           <p style="padding-left:25px"><i class="fa fa-check" aria-hidden="true" style="color:#c72525"></i> &nbsp;2 to 4 kg – 30000 RS</p>
                           <p style="padding-left:25px"><i class="fa fa-check" aria-hidden="true" style="color:#c72525"></i> &nbsp;4 to 6 kg  - 50000 RS</p>
                    </div>
                    </div>

                <!-- End About Section-->

            </div>

        </div>
</div>
@endsection