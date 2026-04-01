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
					<h4 class="text-center">Privacy <span style="color:#a12123;">Policy</span></h4>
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
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> We Collect personal data including Name, Address, email id, etc from you when you register on our site.</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> The information collected from you may be used</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> to help us to better respond to your individual needs</li>
                                        <li><i class="fa fa-asterisk" aria-hidden="true"></i> to deliver items ordered through our website.</li>
                                        <li><i class="fa fa-asterisk" aria-hidden="true"></i> to improve your service request and needs.</li>
                                        <li><i class="fa fa-asterisk" aria-hidden="true"></i> to process transactions</li>
                                        <li><i class="fa fa-asterisk" aria-hidden="true"></i> to send periodic emails, notifications and other communications.</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> We use cookies to store session data</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> We implement various security measures to maintain the safety of your personal information.</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> The information that you share with us is not sold, trade or otherwise transferred to outside parties</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> Privacy policy applies to the information collected through our website or mobile apps and not to information collected by other means</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> If we make any changes to our privacy policy, we will post the same on our website</li>
                                <li><i class="fa fa-asterisk" aria-hidden="true"></i> If you have any questions regarding this privacy policy, you may contact us by sending mail to omsairamsilvershop.com</li>
                            </ul>
                       
                    </div>
                </div>
                </div>
                 <div class="col-md-1">
				        </div>
                <!-- End About Section-->

        </div>
@endsection