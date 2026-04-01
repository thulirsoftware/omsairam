@extends('layouts.app-front-demo2')
@section('content')
<style>
@media (max-width: 767.98px) {
    .cs-skar.sriram.mb-3 {
    background-image: url("/assetsnew/img/Group 155.png");
    background-repeat: no-repeat;
    background-size: cover;
    max-width: 450px;
    position: absolute;
    line-height: 19px;
    min-height: 1px;
    transform: translate(22px, -20px);
    top: 0%;
    right: 0px;
    padding: 10px 1px;
    color: white;
    font-weight: 400;
    font-family: 'Montserrat';
}
.center-borders{
    display:none;
}
}
@media (max-width: 767px) {
    .cs-directer::before {
    content: "";
    position: absolute;
    top: 16px;
    left: 0px;
    border: 1px solid #A12123;
    min-width: calc(17%);
}
.cs-skar.sriram.mb-3 {
    background-image: url("../img/Group 155.png");
    background-repeat: no-repeat;
    background-size: cover;
    max-width: 570px;
    position: absolute;
    line-height: 19px;
    min-height: 51px;
    transform: translate(12px, -20px);
    top: 0%;
    right: 0px;
    padding: 10px 10px;
    color: white;
    font-weight: 400;
    font-family: 'Montserrat';
}
.cs-directer h4::before {
    content: "";
    position: absolute;
    top: 11px;
    left: 17%;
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
    min-width: 17%;
}
.cs-directer h4::after {

    content: "";
    position: absolute;
    top: 12px;
    right: 17%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;

}

}
.cs-directer1::before {
    content: "";
    position: absolute;
    top: 16px;
    left: 0px;
    border: 1px solid #A12123;
    min-width: calc(27%);
}

.cs-directer1 h4::before {

    content: "";
    position: absolute;
    top: 11px;
    left: 27%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;

}
.cs-directer1::after {
    content: "";
    position: absolute;
    top: 16px;
    right: 0px;
    border: 1px solid #A12123;
    min-width: 27%;
}

.cs-directer1 h4::after {

    content: "";
    position: absolute;
    top: 12px;
    right: 27%;
    border: 1px solid #A12123;
    min-width: 10px;
    min-height: 10px;
    border-radius: 100%;

}
@media only screen and (max-width: 600px) {
.cs-skar.sriram.mb-3 {
    background-image: url("/assetsnew/img/Group 155.png");
    background-repeat: no-repeat;
    background-size: cover;
    max-width: 450px;
    position: absolute;
    line-height: 19px;
    min-height: 51px;
    transform: translate(12px, -20px);
    top: 0%;
    right: 0px;
    padding: 10px 10px;
    color: white;
    font-weight: 400;
    font-family: 'Montserrat';
}
.be-sakar {
    margin-right: 40px;
}
.vision {
    padding:30px 30px;
}
.mission {
    padding:30px 30px;
}
.cs-btn > .wpcf7-form-control {
    position: absolute;
    bottom: 41%;
    left: 69%;
    padding: 5px 10px;
    background: #a12123;
    border: none;
    color: white;
    outline: none;
}
.center-borders{
    display:none;
}
.cs-person {
  
    padding-top: 3rem !important;
}
}
 p,h1,h2,h3,h4,h5,h6,li,span,div {
        -webkit-user-select: none;
        -webkit-touch-callout: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }
</style>
<br><br>

<div class="cs-founder">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="founder-text mb-5 border-bottom">
                    
                    <p>The humble journey of Om Sairam Jewellery began as early as 1980 and has now grown to be Chennai's most trusted and renowned jewellery house. However, it was in 2008, that the first silver jewellery showroom was opened in T. Nagar, Chennai.  Having ventured into silver jewellery retailing in the initial stages, soon, Om Sairam Jewellery gained widespread reputation for their exquisite silver jewellery of unique craftsmanship and awe-inspiring designs of exceptional quality.</p>

                    <p>Owing to overwhelming customer demand and patronage they started selling gold and diamond jewelry. With a deep understanding of local tastes and preferences, Om Sairam Jewellery crafted an array of traditional and contemporary jewellery designs in silver, gold and, diamonds.  All their jewellery pieces bear licensed certification. They have successfully catered to customers from every walk of life and have proved themselves to be jewellery designers par excellence.</p>

<p>Having known for timeless craftsmanship, contemporary designs and exceptional product quality, OM Sairam Jewellery has customers from  Tamilnadu , Karnataka , Andhra Pradesh , Maharashtra , Delhi and also from USA , Australia , Malaysia. Their ethical, honest, transparent business practices have paved way to earn the trust and confidence of innumerable customers in India and worldwide.</p>

<p>Om Sairam Jewellery`s values extend beyond the business of jewellery design. They have been involved in corporate social responsibilities like flood relief, donations towards CM& PM Relief funds and catering to the underprivileged sections of the society. They have also provided food to the needy during Covid pandemic.</p>
                </div>
            </div>
        </div>
        <div class="row founder-persons mb-5">
            <div class="col-md-4">
                <div class="cs-person text-center">
                    <img src="{{url('/assetsnew/img/_DSC0960-min.jpeg')}}" alt="">
                </div>
            </div>
            <div class="col-md-8 pt-5">
                <div class="be-sakar">
                    <div class="cs-skar mb-3"><strong>B Sekar</strong>-Founder , Chairman</div>
                    <p>From a rural Kilpennathur-Thiruvannamalai District came to chennai with his hardwork and dedication became one of the leading jewellers in the town.</p>
                    <p>After handling Various works like manufacturing, Working in shops, Achari works, dealer works with lots of experience gathered with his hardwork begined the showroom</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="direct-message">
    <div class="container">
        <div class="row">
            <div class="cs-directer text-center">
                <h4 class="director_message">Director Message</h4>
            </div>
        </div>
    </div>
</div>
<!--cs-feedback-->
<div class="cs-story mb-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="story-text">
                    <p>It is a great pleasure and honour to welcome you to our online store – Om Sairam Jewellery</p>
                    <p>With the blessings of Sairam and my parents,  we have been able to
establish a successful jewellery showroom today. Owing to our
exceptional product quality and purity, we have earned our customers
trust and confidence.</p>
                    <p>We understand the ever-changing style and preferences of generations and
so we focus on constant innovation to provide you with a beautiful
experience in product design.  At Om Sairam jewellery, we always present
you with the finest jewellery that is indeed exclusive and exquisite.</p>
                    <p>We bring you our online store to explore our wide collection of
jewellery and I assure you that you will have an unparalleled experience
in shopping our products of great design and craftsmanship.</p>
                    <p>I would like to thank you for showing interest in Om Sairam Jewellery
and  would like to hear your suggestions and feedback in order to serve
you better.</p>
<p>Kindly write to me at –sriragavendra14@gmail.com for your opinion and
feedback.</p>
                  </div>  
                 </div>   
                 </div>
                 </div>
                 </div>

<div class="cs-sriram">
    <div class="container">
        <div class="border-top mb-5"></div>
        <div class="row founder-persons mb-5">
            <div class="col-md-8 pt-5">
                <div class="be-sakar">
                    <div class="cs-skar sriram mb-3"><strong>S Sriram</strong>– Managing Director , E Commerce Operations</div>
                    
                    <p style="text-align:left;text-align:justify"><span style="color: #a12123;font-weight: bolder;">Sriram</span> finished his MBA at SRM University in Chennai before joining his father`s business. Today, he administers OM Sairam Jewellery`s online
business operations. He has imbibed his values and business acumen from his father, B.Sekar. He has taken up initiatives to create new
enchanting pieces of jewellery of exclusive product design that would delight the customers and gain their satisfaction. Placing the customer
first, he works to build an undying bond with them by crafting jewellery of uncompromising quality and purity. He plans to expand the online
market and also open more showrooms by way of introducing the latest innovative jewellery designs and patterns to attract more customers in
India and worldwide.</p>
                </div>
            </div>
            <div class="col-md-4 pt-5">
                <div class="cs-person text-center">
                    <img src="{{url('/assetsnew/img/_M6A9017-min.jpeg')}}" alt="">
                </div>
            </div>
        </div>
        <div class="border-bottom mt-5 mb-5"></div>
    </div>
</div>

<div class="cs-vision">
    <div class="container">
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-4 vision">
                <h5>Vision</h5>
                <p>We value each of our customers and want them to become part of our
legacy. By crafting jewellery of exquisite and legendary designs, we
want to carve a way for the brand Om Sai Ram Jewellery to enter each
household and become their favourite jeweller for generations to come.</p>
            </div>
            <div class="col-md-2 text-center">
                <div class="center-borders"></div>
            </div>
            <div class="col-md-5 mission">
                <h5>Mission</h5>
                <p> We aim to attain growth through customer satisfaction by providing
jewellery of uncompromising quality and craftsmanship along with
continuous improvement of our products and services.</p>
            </div>
        </div>
        <div class="border-bottom mt-5 mb-5"></div>
    </div>
</div>
<div class="direct-message mb-4">
    <div class="container">
        <div class="row">
            <div class="cs-directer text-center">
                <h4>Success Story</h4>
            </div>
        </div>
    </div>
</div>
<div class="cs-story mb-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="story-text">
                    <p> The reason behind our success is our Beloved Customers with their trust towards Om Sairam Jewellery Palace and continous referrals from them to acquire new customers.</p>
                    <p> Working Staffs , Website Team , Promotional Team their hard work passion dedication towards the company is tremendous and giving new ideas to improve the service is like a award winning to the OSR Jewellers Shop </p>
                    <p> Momentoes received from Associations , Corporates , Temples are the Gifts towards our Hardworking Team , Visit our Showroom to take a look at it .</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="border-bottom mt-1 mb-5"></div>
        </div>
    </div>
</div>

<div class="cs-story mb-5">
    <div class="container"  style="background-color:#1d2147;color:white">
        <div class="row">
            <div class="col-md-6">
                <div class="story-text">
                    <h6>What we do?</h6>
                    <p>Customised gold and diamond jewellers</p>
                </div>  
            </div>   
                <div class="col-md-6">
                
                <img class="non-download" src="{{url('assetsnew/img/3cup.png')}}" alt="" height="190px" style="float:right;object-fit: cover;">
            </div>   
        </div>
    </div>
</div>
@endsection