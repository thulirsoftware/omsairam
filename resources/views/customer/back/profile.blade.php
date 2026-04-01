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
}.form-control {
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

                        @if(Session::has('success'))
                        <div class="alert alert-success" role="alert" style="color: white;">{{ Session::get('success') }}</div> <br>
                        @endif
                        @if(Session::has('error'))
                        <div class="alert alert-danger" role="alert">{{ Session::get('error') }}</div> <br>
                        @endif

                        <form action="{{ route('customer.profile.update') }}" method="post" class="form">
                            <h5>My Profile</h5>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Name *</label>
                                    <input type="text" class="form-control" name="name"
                                        value="{{ ucfirst($profile->name) }}" required="">
                                </div>
                                <div class="col-sm-6">
                                    <label>Email</label>
                                    <input type="text" class="form-control" name="email" value="{{ $profile->email }}"
                                        disabled>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Mobile *</label>
                                    <input type="text" class="form-control" name="mobile" value="{{ $profile->mobile }}"
                                        required="">
                                </div>
                            </div><br><br>
                            <h5>Change Password</h5>

                            <label>Current password (leave blank to leave unchanged)</label>
                            <input type="password" class="form-control" name="current_password">

                            <label>New password (leave blank to leave unchanged)</label>
                            <input type="password" class="form-control" name="password">

                            <label>Confirm new password</label>
                            <input type="password" class="form-control" name="password_confirmation"><br>

                            <button type="submit" class="btn btn-primary btn-reveal-right">SAVE CHANGES <i
                                    class="d-icon-arrow-right"></i></button>
                        </form><br>
                    </div>
                    <!-- my profile -->
                </div>
            </div>
        </div>
    </div>
<br><br>
@endsection