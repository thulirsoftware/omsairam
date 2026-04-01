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
</style>

<div class="container pt-5">
        <div class="row">
            
            <div class="col-md-3 pt-5">
                 @include('customer.back.common.sidebar')
            </div>
            <div class="col-md-9 pt-5">

                    <!-- my profile -->
                    <div class="tab-pane active in" id="profile">
                        <div class="page-content pt-10 pb-10">
                                @if(Session::has('success'))
                                    <div>
                                        <div class="order-success" role="alert">
                                            <div class="thank">Thank You!</div> <br>
                                            <div class="success-message">{{ Session::get('success') }}</div>
                                            <br>
                                            <a href="{{ route('customer.orders') }}" class="btn btn-primary"> Order List</a>
                                        </div>  
                                    </div>
                                    <style>
                                        .order-success{   
                                            padding: 20px;                                         
                                            width: 100%;
                                            text-align: center;
                                        }
                                        .thank {
                                            font-size: 50px;
                                        }
                                        .success-message {
                                            color: green;
                                            font-size: 25px;
                                        }
                                    </style>
                                @else
                                    <h5>My Orders List</h5>
                                    <table class="table wishlist-table mt-2 mb-4">
                                        <thead>
                                            <tr>
                                                <th class="product-name"><span>Product</span></th>
                                                <th></th>
                                                <th class="product-add-to-cart">Item</th>
                                                <th class="product-price"><span>Total Amount</span></th>
                                                <th class="product-stock-status"><span>status / Date</span></th>
                                                <th class="product-add-to-cart">Order Details</th>
                                            </tr>
                                        </thead>
                                        <tbody class="wishlist-items-wrapper">
                                            @foreach(@$orders as $order)
                                            @if($order->order_detail!=null)
                                                @php
                                                    $productUrl =  route('product.details', [ 'slug' => @$order->order_detail->product->slug, 'price_id' => @$order->order_detail->product_price_id ]);
                                                @endphp
                                                <tr>
                                                    <td class="product-thumbnail">
                                                        <a href="{{$productUrl}}">
                                                            <figure>
                                                                <img src="{{ @$order->order_detail->product->ThumbnailUrl }}" width="100"
                                                                    height="100" alt="{{ @$order->order_detail->product->name }}">
                                                            </figure>
                                                        </a>                                                
                                                    </td>
                                                    <td class="product-name">
                                                        <a href="{{$productUrl}}">{{ @$order->order_detail->product->name }}</a>
                                                    </td>
                                                    <td class="product-name">{{ @$order->items }}</td>
                                                    <td class="product-price">
                                                        <span class="amount">₹ {{ number_format($order->net_amount, 2) }}</span>
                                                    </td>
                                                    <td class="product-stock-status">
                                                        <span>
                                                            {{ @$order->delivery_status }} <br>
                                                            <date class="wishlist-in-stock">{{ @$order->created_at->format('d/m/Y') }}</date>
                                                        </span>
                                                    </td>
                                                    <td class="product-add-to-cart">
                                                        <a href="{{ route('customer.orderdetails', [ 'id' => $order->id ]) }}" class="btn-product"><span>View</span></a>
                                                    </td>
                                                </tr>
                                                @endif
                                            @endforeach
                                                <tr>
                                                    <td class="product-thumbnail"></td>
                                                    <td class="product-name"></td>
                                                    <td class="product-name"></td>
                                                    <td class="product-price"></td>
                                                    <td colspan="2">{{ $orders->links() }}</td>
                                                </tr>
                                        </tbody>
                                    </table>
                                @endif
                        </div>

                    </div>
                    <!-- my profile -->
                </div>
            </div>
        </div>
    </div>
</main>

@endsection