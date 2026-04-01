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
</style>
<div class="direct-message mb-4  mt-4">
    <div class="container">
        <div class="row">
                    <h4 class="text-center">Product <span style="color:#a12123;">Info</span></h4>
        </div>
    </div>
</div>
    <div class="row">
                    <div class="col-md-1">
                        </div>
                    <div class="col-md-10">
<div class="cs-condition">
    <div class="container">

                        <ul class="post">
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> The product weight varies and adjusted with the overall order </li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> The product price is calculated with the gram rate and  piece rate</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Product price are calculated according to daily rates by the association</li>
                                        <li><i class="fa fa-asterisk" aria-hidden="true"></i> All our silver products are straight from the manufacturing unit and sold at a affordable price.</li>
                                        <li><i class="fa fa-asterisk" aria-hidden="true"></i> Silver toys are sold in piece rate because of the product quality</li>
                                        <li><i class="fa fa-asterisk" aria-hidden="true"></i> Some products may appear larger or smaller depending upon the weight sizes variation</li>
                                        <li><i class="fa fa-asterisk" aria-hidden="true"></i> Product Size , images varies because every computer/ mobile makes are different.</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Use Computer desktop site for better experience.</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Products that you order may slightly be different sometimes depending upon the availability, </li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Product update trend changes everytime , we will intimate you in that circumstances, for eg – image of the Kamatchi Lamp in the site  may be slight get differed from ur order , the flower or engraving design changes </li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> If the products are out of stock we will take it as order and will be delivered to you within 3- 4 weeks time</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Cancellation can be made by OSR due to quantity unavailability </li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Prices on our website are quoted in Indian Rupees (INR), United States Dollar (USD), British Pound (GBP) and Euro (EUR), but payment will be accepted only in Indian Rupees Your payment card will be debited for your order on the day we send you the formal order confirmation.</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> For international payments , payments should be transferred to our  current bank accounts , For Credit card card /payapal gateway  payments coversion and other charges will be applied 
For international payments you may required to submit photocopy of passport , driving licence </li>
                            </ul>
                       
                    </div>
                </div>
                </div>
                 <div class="col-md-1">
                        </div>
                <!-- End About Section-->

        </div>
@endsection