@extends('layouts.app-front-1')
@section('content')
<!-- / -->
<style>
@media (max-width: 575.98px) {
    .row.template-group img {
    max-width: 80%;
    box-shadow: 1px 1px 2px 1px gray;
    margin-top: 20px;
}
   .row.template-group {
    margin-left: 1rem;
}
.bird-bx.text-center {
    padding: 10px !important;
}
.bx1 {
    position: relative;
    left: 4px;
    top: 12px;
}
 
}
@media (max-width: 767.98px) {
     .row.template-group
{
    padding-top:20px;
}
        .row.template-group img {
    max-width: 80%;
    box-shadow: 1px 1px 2px 1px gray;
}
   .row.template-group {
    margin-left: 1rem;
}
.bird-bx.text-center {
    padding: 10px !important;
}
.bx1 {
    position: relative;
    left: 4px;
    top: 32px;
}
}
@media (max-width: 767px) {
    .slick-list {
   overflow: unset;
}
    .row.template-group img {
    max-width: 80%;
    box-shadow: 1px 1px 2px 1px gray;
}
   .row.template-group {
    margin-left: 1rem;
    padding-left: 1rem;
}
}
@media (max-width: 767.98px) {
    .sliver-banner {
    background-image: url("assetsnew/img/diamond.jpg");
    background-repeat: no-repeat;
    background-size: cover;
    height: 220px;
}
.sliver-template {
    margin-top: -1rem;
}
.bird-img img {
    max-width: 38%;
    transform: translate(20px, -98px);
    position: absolute;
}

}
 .row.template-group img {
    box-shadow: 1px 1px 2px 1px gray;
}
@media only screen and (max-width: 600px) {
    .maintain-sliver , .cs-birds{
        text-align:center;
    }
  
.bx1 {
    position: relative;
    left: 4px;
}
.slick-slide {
   
    padding-left: 12px;
}
.bird-img img {
   max-width:12%;
    padding: 42px;
}
.tips-text::before {
    min-width: calc(28.1%) !important;
}
.tips-text::after {
    min-width: calc(28.1%) !important;
}
.sliver-banner1{
     background-size: 100% 40%;
}

}

@media only screen and (min-width: 600px) {
.sliver-template {
 margin-top: -10rem;
}
.sliver-banner{
   background-size: 100% 80%;
}
.row.template-group {
    padding-left: 0rem;
}
.slick-list {
   overflow: unset;
}
.bird-img img {
    max-width: 28%;
    transform: translate(20px, -98px);
    position: absolute;
}
.birds-slider .slick-prev {
    left: 8px;
}
</style>
<div class="sliver-banner" style="background-image: url('/assetsnew/img/banners/dining.jpg');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="sliver-text">
                    
                </div>
            </div>
        </div>
    </div>
</div>

<div class="sliver-template mb-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6 temple-text">
                <p>Silver has great value and its aesthetic appeal in ancient cultures used to make jewellery, figureness, tablewares, and virtual objects</p>
                <p>Silver is used in trade or to store the wealth as an daily use or investment</p>
                <p>Silver used to control infections, spoilage, healing wounds, and control diseases</p>
                <p>Silver Articals is our ancient Tradition used by our Grand Parents for more than 100 Years</p>
                <p>Silver has been used as an antibacterial agent dating back to the era of its discovery</p>
                <p>Sliver used for auspicieous things like gem stone and other purposes,</p>
            </div>
            <div class="col-md-6">
                <div class="row template-group">
                    <div class="col-md-4">
                        <img src="{{url('storage/product/3 Kothu Kinnam 36,57,72.jpg')}}" alt="">
                        <div class="inner-img mt-3">
                            <img src="{{url('storage/product/Kungumam Box 111,17,23,33,42,53.jpg')}}" alt="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <img src="{{url('storage/product/2 Kothu Kinnam 33 ,57,.jpg')}}" alt="">
                        <div class="inner-img mt-3">
                            <img src="{{url('storage/product/Nei Aarthi 32,57,77,108.jpg')}}" alt="">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <img src="{{url('storage/product/Sanguchakaram Bell 57,81,107,133,162.jpg')}}" alt="">
                        <div class="inner-img mt-3">
                            <img src="{{url('storage/product/Spl Kungumam Box 32,57.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="border-area">
    
</div>
<div class="maintain-sliver mb-4">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <img src="{{url('storage/product/2 Kothu Kinnam 33 ,57,.jpg')}}" alt="" height="416">
            </div>
            <div class="col-md-6 maintain-text">
                <h5>Maintaining Silver</h5>
                <p>Learn how to maintain the Precious metal, keep the shine everlasting !!!</p>
            </div>
        </div>
    </div>
</div>
<div class="tips-for">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="tips-text">
                    <h4>Tips For</h4>
                    <h3>Maintaining Silver</h3>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="cs-birds">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="birds-slider mt-2">
                    <div class="birds-for">
                        <div>
                            <div class="bird-bx text-center">
                                <strong>#1</strong>
                                <p>Polish the silver articles regularly using soft cleaning cloth, luke warm water, vessel cleaning ingrediants</p>
                            </div>
                        </div>
                        <div>
                            <div class="bird-bx text-center">
                                <strong>#2</strong>
                                <p>Don&#8217;t expose your silverware to harsh chemicals</p>
                            </div>
                        </div>
                        <div>
                            <div class="bird-bx text-center">
                                <strong>#3</strong>
                                <p>When you are not using the sliverware avoid exposing it to the direct sunlight</p>
                            </div>
                        </div>
                        <div>
                            <div class="bird-bx text-center">
                                <strong>#4</strong>
                                <p>Pack them in a Zip covers, paper bags, cloth pouches to help prevent both tarnishing and scratching</p>
                            </div>
                        </div>
                        <div>
                            <div class="bird-bx text-center">
                                <strong>#5</strong>
                                <p>Store in dry and cool place or normal temporature</p>
                            </div>
                        </div>
                    </div>
                    <div class="bird-nav">
                        <div>
                            <div class="bx1">
                                <span>#1</span>
                            </div>
                        </div>
                        <div>
                            <div class="bx1">
                                <span>#2</span>
                            </div>
                        </div>
                        <div>
                            <div class="bx1">
                                <span>#3</span>
                            </div>
                        </div>
                        <div>
                            <div class="bx1">
                                <span>#4</span>
                            </div>
                        </div>
                        <div>
                            <div class="bx1">
                                <span>#5</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-1"></div>
            <div class="col-md-5">
                <div class="bird-img">
                <img src="{{url('storage/product/Astalakshmi KamatchiLamp 57,81,109 gms.jpg')}}" alt="" >
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection