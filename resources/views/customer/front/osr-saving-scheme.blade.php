@extends('layouts.app-front-1')
@section('content')
<style>
@media (max-width: 575.98px) {
    .jew-banner{
     background-size: 100%;

}
}
ul.post li {
    
    line-height: 24px;
    
}
@media (max-width: 767.98px) {    .value-rigt {
    top: 8%;
}

}
@media only screen and (max-width: 600px) {
    .value-rigt {
    top: 8%;
}
ul.post {
    padding-top: 10px;
}.col-md-6.condition-border {
    position: relative;
    margin-top: -50px;
}
    	.cs-directer::before {
    content: "";
    position: absolute;
    top: 16px;
    left: 0px;
    border: 1px solid #A12123;
    min-width: calc(32%);
}
.cs-directer h4::before {
    content: "";
    position: absolute;
    top: 12px;
    left: 32%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}
.cs-directer h4::after {
    content: "";
    position: absolute;
    top: 12px;
    right: 32%;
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
    min-width: 32%;
}
}
@media only screen and (min-width: 600px) {
	.cs-directer::before {
    content: "";
    position: absolute;
    top: 16px;
    left: 0px;
    border: 1px solid #A12123;
    min-width: calc(32%);
}
.cs-directer h4::before {
    content: "";
    position: absolute;
    top: 12px;
    left: 32%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}
.cs-directer h4::after {
    content: "";
    position: absolute;
    top: 12px;
    right: 32%;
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
    min-width: 32%;
}
}
@media only screen and  (max-width: 768px) {

	.cs-directer::before {
    content: "";
    position: absolute;
    top: 16px;
    left: 0px;
    border: 1px solid #A12123;
    min-width: calc(12%);
}

.cs-directer::after {
    content: "";
    position: absolute;
    top: 16px;
    right: 0px;
    border: 1px solid #A12123;
    min-width: 12%;
}

.cs-directer h4::before {
    content: "";
    position: absolute;
    top: 12px;
    left:12%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}
.cs-directer h4::after {
    content: "";
    position: absolute;
    top: 12px;
    right: 12%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}
}
.cs-directer1::before {
    content: "";
    position: absolute;
    top: 10px;
    left: 0px;
    border: 1px solid #A12123;
    min-width: calc(32%);
}

.cs-directer1::after {
    content: "";
    position: absolute;
    top: 10px;
    right: 0px;
    border: 1px solid #A12123;
    min-width: 32%;
}

.cs-directer1 h4::before {
    content: "";
    position: absolute;
    top: 26px;
    left: 32%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}
.cs-directer1 h4::after {
    content: "";
    position: absolute;
    top: 26px;
    right: 32%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;
}

.value-rigt::before {
    content: "";
    position: absolute;
    top: 8%;
    left: 26.1px;
    z-index: -2;
    min-width: 92%;
    min-height: 80%;
    background-color: #e4e1e1;
    visibility: hidden;
    -webkit-transform: scale(0);
    -ms-transform: scale(0);
    transform: scale(0);
    -webkit-transition: .3s ease;
    transition: .3s ease;
    cursor: pointer;
    filter: opacity(0.5);
}
.value-lft::before {

    content: "";
    position: absolute;
    top: 8%;
    left: 26.1px;
    z-index: -2;
    min-width: 92%;
    min-height: 80%;
    background-color: #e4e1e1;
    visibility: hidden;
    -webkit-transform: scale(0);
    -ms-transform: scale(0);
    transform: scale(0);
    -webkit-transition: .3s ease;
    transition: .3s ease;
    cursor: pointer;
    filter: opacity(0.5);

}
h6::before {
    font-size: 15px;
    line-height: 24px;
    font-style: normal;
    color: #fff;
    font-weight: 500;
    font-family: 'Montserrat', sans-serif;
}
.flow-chart {
    margin-bottom: 1rem;
}.mb-5 {
    margin-bottom: 1rem !important;
}
ul.chart-item li::before{
content: "";
position: absolute;
    top: 0px;
    right: 100%;
}
ul.chart-item li i::before {
color:#a12123;
opacity:0.8;
position: absolute;
    top:7px;
    right: 100%;

}
ul.chart-item li i::after {
color:#a12123;
opacity:0.8;
position: absolute;
top:7px;
left:7px;
}
ul.post li::before {
    content: "";
    position: absolute;
    right: 100%;
}
ul.post li i:before  {
color:#a12123;
position: absolute;
    top:5px;
    right: 100%;
}
ul.post li i:after  {
color:#a12123;
position: absolute;
    top:7px;
left:7px;
}
 .chit{
     width:1250px;

}
@media (max-width: 767.98px) {
    .chit{
     width:400px;

}
}
</style>
<!-- cs-banner -->
<div class="banner-cs">
	<section class="coins-banner">
	</section>
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="coin-text text-center">
					<h6>Om Sairam</h6>
					<h4>Savings Flexi Plan Description</h4>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- ors-saving -->
<div class="ors-saving">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="saving-text">
                    <p>OSR Savings Flexi Plan is one of the best options to purchase and accumulate gold or silver.  Under this scheme, there is a Gold and  Silver plan where customers can opt to join any one of the plans. It can be either Gold Savings Plan or Silver Savings Plan under OSR Savings Flexi Plan. Both plans cannot be combined in one OSR Savings Flexi Plan.</p>
					 <p>This is a twelve months scheme where you need to select the plan for opening this scheme. You have two options: value-based option /weight-based option.</p>
					 <p>In Gold /Silver value-based option, you need to pay a fixed amount and as per the gold/ silver rate on that day.</p>
					 <p>In Gold/Silver weight-based option, you need to pay a variable amount in monthly installments based upon the weight upon the weight of the gold/silver.  This scheme lets you buy gold/silver in grams, hence you get protected from the gold rate fluctuations.</p>
					 <p>OSR Savings Flexi Plan builds your gold /silver assets and creates financial stability. Systematic investment in gold/silver at regular intervals helps to build commitment and discipline in customers and thereby enjoy fruits of wealth through planned strategy.</p>
					<p>Duration of the scheme is 12 Months , Minimum Monthly Premium is 500 and maximum 10000. If the customer chooses a 1000 plan amount every month has to pay the allotted amount can’t pay more or less.</p>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- cs-member -->
<div class="direct-message mb-5">
    <div class="container">
        <div class="row">
            <div class="cs-directer text-center">
                <h4 style="color:#770D0F">Weight or value Based Option</h4>
            </div>
        </div>
    </div>
</div>

<!-- cs-value -->
<div class="cs-value">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<div class="value-lft">
					<h6>Weight Based Option</h6>
					<p>In weight-based option, you need to pay a variable amount in monthly installments based upon the chosen weight of the gold/silver.</p>
					
				</div>
			</div>
			<div class="col-md-6">
				<div class="value-rigt">
					<h6>Value Based Option</h6>
					<p>In value-based option, you need to pay a fixed amount in monthly installments and as per the amount the gold/silver weight will get accumulated.</p>
					
				</div>
			</div>
		</div>
	</div>
</div>
<div class="cs-value">
	<div class="container">
	    	<img src="{{url('assetsnew/img/chitu-01.jpg')}}" class="chit"  alt="pic1">
	    </div>
</div>

<!-- flow-chart -->
<div class="flow-chart">
	<div class="container">
		<div class="row">
			<div class="col-md-4">
                <h5>Hasini Thanga Mangai</h5>
				<div class="chart-bx">
					<div class="bx-img">
						<img src="{{url('assetsnew/img/pic1.png')}}" alt="pic1">
					</div>
				
					<div class="overlay"></div>
					<ul class="chart-item">
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Hasini Thanga Mangai is a Gold weight based Flexi plan</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Choose a specific weight and the variable amount has to be paid monthly.</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Every month the accumulated weight will be added against the daily market rates</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> After 12 months customer can purchase gold for the accumulated weight</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Silver gifts will be provided after completion of savings scheme.</li><br>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> The below table is for the monthly payment of 10,000 RS converted in to gms against the todays rate.</li><br>
						<li><table class="table table-bordered">
                                    <thead>
                                        <th>Month</th>
                                        <th>Rate of gold</th>
                                        <th>Grams</th>
                                        <th>Installment</th>
                                         
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>4506</td>
                                            <td>2.22</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>2</td>
                                            <td>4517</td>
                                            <td>2.21</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>3</td>
                                            <td>4678</td>
                                            <td>2.13</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>4</td>
                                            <td>4512</td>
                                            <td>2.21</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>5</td>
                                            <td>4357</td>
                                            <td>2.29</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>6</td>
                                            <td>4218</td>
                                            <td>2.37</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>7</td>
                                            <td>4477</td>
                                            <td>2.23</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>8</td>
                                           	<td>4389</td>
                                            <td>2.28</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>9</td>
                                            <td>4521</td>
                                            <td>2.21</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>10</td>
                                            <td>4688</td>
                                            <td>2.13</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>11</td>
                                            <td>4717</td>
                                            <td>2.11</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>12</td>
                                            <td>4611</td>
                                            <td>2.17</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td colspan="3">Total Accumulated Weight</td>
                                            <td>26.56</td>
                                            
                                        </tr>

                                    </tbody>
                                </table></li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Note :</li>
                                <li>The prices mentioned here are examples only. Prices are subject to change during the purchase.</li>
                                 <li>Applicable GST will be added during the purchase</li><br>
						<div class="value-btn mt-2 pull-right mb-2">
                    	<a href="{{ route('savings.pay') }}">Join Now</a>
                    	</div>
					</ul>
					
				</div>
			</div>
			<div class="col-md-4">
                 <h5>Teertha Velli Vaibhoagam</h5>
				<div class="chart-bx">
					<div class="bx-img bx-red">
						<img src="{{url('assetsnew/img/pic2.png')}}" alt="pic1">
					</div>
				
					<ul class="chart-item">
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Teertha Velli Vaibhoagam is a Silver Weight based Flexi plan</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Choose a specific weight and the variable amount has to be paid monthly</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Every month the accumulated weight will be added against the daily market rates</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> After 12 months customer can purchase silver for the accumulated weight</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Silver gifts will be provided after completion of savings scheme.</li><br>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> The below table is for the monthly payment of 5000 RS converted in to gms against the todays rate.</li><br>
						<li><table class="table table-bordered">
                                    <thead>
                                        <th>Month</th>
                                        <th>Rate of silver</th>
                                        <th>Grams</th>
                                        <th>Installment</th>
                                         
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>66</td>
                                            <td>75.75</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>2</td>
                                            <td>67</td>
                                            <td>74.62</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>3</td>
                                            <td>64</td>
                                            <td>78.12</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>4</td>
                                            <td>61</td>
                                            <td>81.96</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>5</td>
                                            <td>68</td>
                                            <td>73.52</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>6</td>
                                            <td>74</td>
                                            <td>67.56</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>7</td>
                                            <td>71</td>
                                            <td>70.42</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                             <td>8</td>
                                             <td>76</td>
                                             <td>65.78</td>
                                             <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>9</td>
                                            <td>65</td>
                                            <td>76.92</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>10</td>
                                            <td>64</td>
                                            <td>78.12</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>11</td>
                                            <td>63</td>
                                            <td>79.36</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>12</td>
                                            <td>64</td>
                                            <td>78.12</td>
                                            <td>5000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td colspan="3">Total Accumulated Weight</td>
                                            <td>900.25</td>
                                            
                                        </tr>

                                    </tbody>
                                </table></li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Note :</li>
                                <li>The prices mentioned here are examples only. Prices are subject to change during the purchase.</li>
                                 <li>Applicable GST will be added during the purchase</li><br>
						<div class="value-btn mt-2 pull-right mb-2">
                    	<a href="{{ route('savings.pay') }}">Join Now</a>
                    	</div>
					</ul>
				</div>
			</div>
			<div class="col-md-4">
                <h5>Mokshitha  Maha Sangamam</h5>
				<div class="chart-bx">
					<div class="bx-img">
						<img src="{{url('assetsnew/img/pic3.png')}}" alt="pic1">
					</div>
					
					<ul class="chart-item">
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Mokshitha  Maha Sangamam is a Gold Silver Double Dhamaka Value based Flexi plan</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Choose a specific amount and that has to paid every month as 12 installments.</li>
					
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> After 12 months customer can purchase silver, gold & diamond for the accumulated amount.</li>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> Silver gifts will be provided after completion of savings scheme.</li><br>
						<li><i class="fa fa-asterisk" aria-hidden="true"></i> The below table is for the monthly payment of 10,000 RS in value based can Purchase Gold and Silver at the end of the Savings plan against the Market rate</li><br>
						<li><table class="table table-bordered">
                                    <thead>
                                        <th>Month</th>
                                        <th>Installment</th>
                                         
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>2</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>3</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>4</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>5</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>6</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>7</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                             <td>8</td>
                                             <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>9</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>10</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>11</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>12</td>
                                            <td>10000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>Total Accumulated Amount</td>
                                            <td>120000</td>
                                            
                                        </tr>

                                    </tbody>
                                </table></li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Note :</li>
                                <li>The prices mentioned here are examples only. Prices are subject to change during the purchase.</li>
                                 <li>Applicable GST will be added during the purchase</li><br>
							<div class="value-btn mt-2 pull-right mb-2">
                    	<a href="{{ route('savings.pay') }}">Join Now</a>
                    	</div>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="flow-chart">
	<div class="container">
		<div class="row">
		    <div class="col-md-8">
			</div>
			<div class="col-md-4">
			   <p>The value of Rs. 1,20,000 is splitted into 60000 each , you can buy gold , silver & diamond in one plan</p>
			</div>
		</div>
	</div>
</div>
	
<div class="flow-chart">
	<div class="container">
		<div class="row">
		    <div class="col-md-8">
			</div>
			<div class="col-md-4">
			    <img src="{{url('assetsnew/img/Gold.png')}}" alt="pic1" width="400px">
			</div>
		</div>
	</div>
</div>
<div class="direct-message mb-5">
    <div class="container">
        <div class="row">
            <div class="cs-directer text-center">
					<h4>Terms and <span style="color:#a12123;">Conditions</span></h4>
            </div>
        </div>
    </div>
</div>
<div class="cs-term  mb-5">
	<div class="container">
		<div class="row">
			<div class="col-md-12 text-center">
				
			</div>
		</div>
	</div>
</div>
<!-- cs-condition -->
<div class="cs-condition">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="row">
					<div class="col-md-6">
						<ul class="post">
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> Post the 12th month, you can utilize the accumulated deposit to purchase the jewelleryof your choice without any wastage or value addition charges.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> If the wastage exceeds 18% in case of pure gold, the addition/difference will be borne bythe customer.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> It is a Gold/Silver Weight and value based Monthly Savings Scheme under the scheme Gold / Silver gets Credited in your account against your Monthly Installment Plan</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> Gold/Diamond Jewellerys can be done via order under the Savings Plan</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> There is no cash refund available.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> You can purchase the jewellery post the 12th month.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> The installments are compulsory.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> All Kind of Stone charges & GST will be applicable.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> You can avail for a discount on purchase only post the installment phase.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> In case you discontinue between Minimum Wastage/Making charges will be applicable</li>
						</ul>
					</div>
					<div class="col-md-6 condition-border">
						<ul class="post">
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> Making and wastage charges will be applicable for gold and silver that exceeds the saved/accumulated amount or weight, in the scheme</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> Members have the option to purchase gold coins also under the Jewellery Purchase Plan.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> In case of balance in grams, if any, left out in the Jewellery Purchase Plan account after adjusting the purchase item, various items shall be made available such as gold coins and silver coins for the members to purchase. Balance money will not be refunded in cash / Carried forward for the next Purchase</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> Payment can be done via online , Cash , Card (2% will be charged )</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> For Online Payments Screenshot the Transaction made to the Whatsapp Number provided</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> Your investment is protected from the fluctuating prices of gold / Silver.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> In case there is no purchase made on the 12th month, the entire amount will be refunded to the customer via Cash or cheque.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> Members can redeem at the showroom or Via Online Purchase.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> The terms and conditions can be altered/modified as per the discretion of Om Sairam Jewellery Palace.</li>
							<li><i class="fa fa-asterisk" aria-hidden="true"></i> All disputes are subject to jurisdiction of the competent courts in Chennai.</li>
						</ul>
					</div>
				</div>
                <h6><span style="color:red">* &nbsp;</span>Note : </h6>
                             <ul id="modal-select-your-position">
                                <li> If the customer chooses 1000 plan amount every month  has to pay the allotted amount cant pay more or less.</li>
                                 <li> For instance&nbsp;- </li>
                            </ul>
                            <ul>
                                <table class="table table-bordered">
                                    <thead>
                                        <th>Month</th>
                                         <th><i class="fa fa-check" aria-hidden="true" style="color:green"></i></th>
                                          <th><i class="fa fa-times" aria-hidden="true" style="color:red"></i></th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>1000</td>
                                            <td>1000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>2</td>
                                            <td>1000</td>
                                            <td>500</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>3</td>
                                            <td>1000</td>
                                            <td>1000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>4</td>
                                            <td>1000</td>
                                            <td>2000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>5</td>
                                            <td>1000</td>
                                            <td>4000</td>
                                            
                                        </tr>

                                    </tbody>
                                </table>
                            </ul>
                            <ul id="modal-select-your-position">
                                <li> If the customer breaks the plan minimum wastage ,Making charges will be barred.</li>
                                 <li> For instance- if the customer pays for Continuos 6 month (April to June), if he skips and pays after
3 months (ie from October) plan can be carry forwarded but minimum charges will be barred </li>
                            </ul>
                            <ul>
                                <table class="table table-bordered">
                                    <thead>
                                        <th>Month</th>
                                         <th><i class="fa fa-check" aria-hidden="true" style="color:green"></i></th>
                                          <th><i class="fa fa-times" aria-hidden="true" style="color:red"></i></th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>1000</td>
                                            <td>1000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>2</td>
                                            <td>1000</td>
                                            <td>1000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>3</td>
                                            <td>1000</td>
                                            <td>1000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>4</td>
                                            <td>1000</td>
                                            <td>-</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>5</td>
                                            <td>1000</td>
                                            <td>-</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>6</td>
                                            <td>1000</td>
                                            <td>-</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>7</td>
                                            <td>1000</td>
                                            <td>1000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>8</td>
                                            <td>1000</td>
                                            <td>1000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>9</td>
                                            <td>1000</td>
                                            <td>1000</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>10</td>
                                            <td>1000</td>
                                            <td>-</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>11</td>
                                            <td>1000</td>
                                            <td>-</td>
                                            
                                        </tr>
                                         <tr>
                                            <td>12</td>
                                            <td>1000</td>
                                            <td>1000</td>
                                            
                                        </tr>

                                    </tbody>
                                </table>
                            </ul>
                            <ul id="modal-select-your-position">
                                <li> At the end of 12 months, you can purchase gold jewellery / Silver articlas of the value/grams equal to 15 installment</li>
                                 
                            </ul>
                              
                           
			</div>
		</div>
	</div>
</div>
    <div class="container">
 
                            </div>
@endsection