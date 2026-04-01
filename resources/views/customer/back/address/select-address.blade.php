@extends('layouts.app-front')
@section('content')
<style>
    .btn-primary {
    color: #fff;
    border-color: #c72525;
    background-color: #c72525;
}
.form-control {
    border-radius: 5px;
}
</style>
<br>
    <!-- End PageHeader -->
    <div class="container">
        <div class="row">
            @if(count($addresses)>0)
            <div class="col-lg-4 mb-3">
        <h5>Choose Address For Delivery</h5>
    </div>
    @endif
    <div class="col-lg-4 mb-3">
         <h5>Add Address For Delivery</h5>
     </div>
            <div class="row">
                @foreach($addresses as $address)
                <div class="col-lg-4 mb-3">
                    <div class="card card-address">
                        <div class="card-body">
                            @if($address->city!=null)
                            <h5 class="card-title">{{ $address->city }} - {{ $address->country }}</h5>
                            <p>{{ $address->address }}, {{ $address->city }} - {{ $address->postcode }},
                                {{ $address->country }} </p>
                            @else
                                <p>{{ $address->address }},{{ $address->country }}</p>
                            @endif
                            <a href="{{ route('customer.address.edit', [ 'id' => $address->id, 'type' => request()->segment(2) ]) }}"
                                class="btn btn-sm btn-secondary"><i class="fa fa-edit"></i> Edit</a>
                            <a href="{{ route('cart.order.update.address-fare', [ 'id' => $address->id ]) }}" style="float: right;" class="btn btn-sm btn-primary pull-right">Select <i
                                    class="fa fa-arrow"> </i> > </a>
                        </div>
                    </div>
                </div>
                @endforeach
                <div class="col-lg-8 mb-3">
                            @include('customer.back.address.layouts.add-address')
                </div>
            </div>
            <div class="tab tab-vertical">

                <div class="tab-content">
                    <div class="tab-pane active" id="address">
                        <div class="row">

                            @if(Session::has('success'))
                            <div class="alert alert-success" role="alert">{{ Session::get('success') }}</div>
                            @endif
                            @if(Session::has('error'))
                            <div class="alert alert-error" role="alert">{{ Session::get('error') }}</div>
                            @endif
                            
                        </div>
                    </div>
                    <!-- Address -->
                </div>
            </div>

        </div>
    </div>
</main>


<script>
    function onlyNumberKey(evt) {
          
        // Only ASCII character in that range allowed
        var ASCIICode = (evt.which) ? evt.which : evt.keyCode
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
            return false;
        return true;
    }
</script>
<style>
    .alert{    
        position: relative;
        padding: .75rem 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid transparent;
        border-radius: .25rem;
    }
    .alert-success{
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    .alert-error{
        color: #dc0a0a;
        background-color: #f7c6c6;
        border-color: #ff9a9a;
    }
</style>

@endsection