@extends('layouts.app-front')
@section('content')
<style>
.jew-banner1.product-listing {
    margin-bottom: 3rem;
}.login-popup .btn {
    height: 3.9rem;
    padding: 0;
    font-size: 1.3rem;
}
.btn.btn-block {
    display: block;
    padding-left: 0;
    padding-right: 0;
    width: 100%;
}
.login-popup .btn {
    height: 3.9rem;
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
    border-color: #26b;
    background-color: #26b;
}
a:hover{
    text-decoration: none;
}
a{
    text-decoration: none;
}
.btn-link:hover{
    text-decoration: none;
    color: white;
}
.btn-link{
    text-decoration: none;
}
  #sidebar {
    padding: 15px 0px 15px 0px;
    border-radius: 10px
}

#sidebar .h4 {
    font-weight: 500;
    padding-left: 15px
}

#sidebar ul {
    list-style: none;
    margin: 0;
    padding-left: 0rem
}

#sidebar ul li {
    padding: 10px 0;
    display: block;
    padding-left: 1rem;
    padding-right: 1rem;
    border-left: 5px solid transparent;
    color: black;
}

#sidebar ul li.active {
    border-left: 5px solid #ff5252;
    color: white;
}

#sidebar ul li a {
    display: block;
    color: black;
}

#sidebar ul li a .fas,
#sidebar ul li a .far {
    color: #ddd
}

#sidebar ul li a .link {
    color: #fff;
    font-weight: 500;
    color: black;
}
#sidebar ul li a .link .active {
    color: #fff;
    font-weight: 500;
    color: white;
}

#sidebar ul li a .link-desc {
    font-size: 0.8rem;
    color: black;
}


.order {
    padding: 10px 30px;
    min-height: 150px
}

.order .order-summary {
    height: 100%
}

.order .blue-label {
    background-color: #aeaeeb;
    color: #0046dd;
    font-size: 0.9rem;
    padding: 0px 3px
}

.order .green-label {
    background-color: #a8e9d0;
    color: #008357;
    font-size: 0.9rem;
    padding: 0px 3px
}

.order .fs-8 {
    font-size: 0.85rem
}

.order .rating img {
    width: 20px;
    height: 20px;
    object-fit: contain
}

.order .rating .fas,
.order .rating .far {
    font-size: 0.9rem
}

.order .rating .fas {
    color: #daa520
}

.order .status {
    font-weight: 600
}

.order .btn.btn-primary {
    background-color: #fff;
    color: #4e2296;
    border: 1px solid #4e2296
}

.order .btn.btn-primary:hover {
    background-color: #4e2296;
    color: #fff
}

.order .progressbar-track {
    margin-top: 20px;
    margin-bottom: 20px;
    position: relative
}

.order .progressbar-track .progressbar {
    list-style: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-left: 0rem
}

.order .progressbar-track .progressbar li {
    font-size: 1.5rem;
    border: 1px solid #333;
    padding: 5px 10px;
    border-radius: 50%;
    background-color: #dddddd;
    z-index: 100;
    position: relative
}

.order .progressbar-track .progressbar li.green {
    border: 1px solid #007965;
    background-color: #d5e6e2
}

.order .progressbar-track .progressbar li::after {
    position: absolute;
    font-size: 0.9rem;
    top: 50px;
    left: 0px
}

#tracker {
    position: absolute;
    border-top: 1px solid #bbb;
    width: 100%;
    top: 25px
}

#step-1::after {
    content: 'Placed'
}

#step-2::after {
    content: 'Accepted';
    left: -10px
}

#step-3::after {
    content: 'Packed'
}

#step-4::after {
    content: 'Shipped'
}

#step-5::after {
    content: 'Delivered';
    left: -10px
}

.bg-purple {
    background-color: #55009b
}

.bg-light1 {
    background-color: #f0ecec !important
}

.green {
    color: #007965 !important
}

@media(max-width: 1199.5px) {
    nav ul li {
        padding: 0 10px
    }
}

@media(max-width: 500px) {
    .order .progressbar-track .progressbar li {
        font-size: 1rem
    }

    .order .progressbar-track .progressbar li::after {
        font-size: 0.8rem;
        top: 35px
    }

    #tracker {
        top: 20px
    }
}

@media(max-width: 440px) {
    #main-content {
        padding: 20px
    }

    .order {
        padding: 20px
    }

    #step-4::after {
        left: -5px
    }
}

@media(max-width: 395px) {
    .order .progressbar-track .progressbar li {
        font-size: 0.8rem
    }

    .order .progressbar-track .progressbar li::after {
        font-size: 0.7rem;
        top: 35px
    }

    #tracker {
        top: 15px
    }

    .order .btn.btn-primary {
        font-size: 0.85rem
    }
}

@media(max-width: 355px) {
    #main-content {
        padding: 15px
    }

    .order {
        padding: 10px
    }
}
.btn-primary {
    color: #fff;
    border-color: #c72525;
    background-color: #c72525;
}
</style>

<div class="container pt-5">
        <div class="row">
            
           <div class="col-md-3 pt-5">
                 @include('customer.back.common.sidebar')
            </div>
            <div class="col-md-9 pt-5">

                    <!-- my profile -->
                    <div class="tab-pane active in" id="profile">
                        <h2 class="title title-simple text-left pt-3">Order Details</h2>
                        <div class="order-details mb-1">
                            <table class="table">
                                <thead>
                                    <tr class="summary-subtotal">
                                        <td class="summary-subtitle">Product</td>
                                        <td class="summary-subtitle"></td>
                                        <td class="summary-subtitle">Price</td>
                                        <td class="summary-subtitle">Quantity</td>
                                        <td class="product-price"><b>
                                                <h5>Amount</h5>
                                            </b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(@$order->order_details as $order_detail)
                                    @php
                                    $productUrl = route('product.details', [ 'slug' => @$order_detail->product->slug, 'price_id' => @$order_detail->product_price_id ]);
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{$productUrl}}">
                                                <img src="{{ @$order->order_detail->product->ThumbnailUrl }}" width="50"
                                                    height="50" alt="{{ @$order->order_detail->product->name }}">
                                            </a>
                                        </td>
                                        <td> <a href="{{$productUrl}}">{{ @$order_detail->product->name }}</a> </td>
                                        <td>{{ number_format($order_detail->amount, 2) }}</td>
                                        <td>{{ @$order_detail->quantity }}</td>
                                        <td class="product-price">₹ {{ number_format($order->sub_total, 2) }}</td>
                                    </tr>
                                    @endforeach

                                    <tr class="summary-subtotal">
                                        <td colspan="3"></td>
                                        <td class="summary-subtitle">Subtotal: </td>
                                        <td class="summary-subtotal-price">₹
                                            {{ number_format($order->sub_total, 2) }}</td>
                                    </tr>
                                    @if($order->discount_amount!=0)
                                    <?php 
                                        $rem_amount = $order->sub_total - $order->discount_amount;
                                    ?>
                                     <tr class="summary-subtotal" style="color:green">
                                        <td colspan="3"></td>
                                        <td class="summary-subtitle" >Discount: </td>
                                        <td class="summary-subtotal-price">₹
                                            {{ number_format($order->discount_amount, 2) }}</td>
                                    </tr>
                                     <tr class="summary-subtotal">
                                        <td colspan="3"></td>
                                        <td class="summary-subtitle">Remaining Amount: </td>
                                        <td class="summary-subtotal-price">₹
                                            {{ number_format($rem_amount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr class="summary-subtotal">
                                        <td colspan="3"></td>
                                        <td class="summary-subtitle">Shipping: </td>
                                        
                                                <td class="summary-subtotal-price">₹
                                            {{ number_format($order->shipping_charge, 2) }}</td>
                                    </tr>
                                    <tr class="summary-subtotal">
                                        <td colspan="3"></td>
                                        <td class="summary-subtitle">GST: </td>
                                        <td class="summary-subtotal-price">₹
                                            {{ number_format($order->tax, 2) }}</td>
                                    </tr>
                                    <tr class="summary-subtotal">
                                        <td colspan="3"></td>
                                        <td class="summary-subtitle">Total</h4>
                                        </td>
                                        <td>
                                            <p class="summary-total-price">₹ {{ number_format($order->net_amount, 2) }}
                                            </p>
                                        </td>
                                    </tr>
                                    <tr class="summary-subtotal">
                                        <td colspan="3"></td>
                                        <td class="summary-subtitle">Payment Status: </td>
                                        <td class="summary-subtotal-price">{{ $order->status }}</td>
                                    </tr>
                                    <tr class="summary-subtotal">
                                        <td colspan="3"></td>
                                        <td class="summary-subtitle">Delivery Status: </td>
                                        <td class="summary-subtotal-price">{{ $order->delivery_status }}</td>
                                    </tr>
                                    <tr class="summary-subtotal">
                                        <td colspan="3">
                                            <h2 class="title title-simple text-left pt-8">Delivery Details</h2>
                                            <div class="address-info">
                                                <p class="address-detail">
                                                    <b>Courier: </b> {{ $order->courier }} <br>
                                                    <b>Tracking Number: </b> {{ $order->tracking_number }}
                                                </p>
                                            </div>
                                        </td>
                                        <td colspan="3">
                                            <h2 class="title title-simple text-left pt-8">Billing Address</h2>
                                            <div class="address-info">
                                                <p class="address-detail pb-2">
                                                    {{ $order->address->address }}, <br>
                                                    {{ $order->address->city }} - {{ $order->address->postcode }},
                                                    {{ $order->address->country }}
                                                </p>
                                            </div>
                                        </td>

                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <a href="{{ route('customer.orders') }}" class="btn btn-icon-left btn-primary btn-md mb-4"><i
                                class="d-icon-arrow-left"></i> Back to List</a>
                    </div>
                    <!-- my profile -->
                </div>
            </div>
        </div>
    </div>
</main>

@endsection